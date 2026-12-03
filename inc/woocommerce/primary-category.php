<?php

/** Danh mục ưu tiên cho breadcrumb sản phẩm và trường quản trị tương ứng. */

defined('ABSPATH') || exit;

// 1. Thêm meta box — dùng add_meta_boxes_product để chắc chắn chỉ load ở màn hình product
add_action('add_meta_boxes_product', 'fcv_add_primary_product_cat_box');

function fcv_add_primary_product_cat_box()
{
    add_meta_box(
        'fcv_primary_product_cat_box',
        'Danh mục ưu tiên (Breadcrumb)',
        'fcv_primary_product_cat_box_html',
        'product',
        'side',
        'default'
    );
}

function fcv_primary_product_cat_box_html($post)
{
    wp_nonce_field('fcv_save_primary_product_cat', 'fcv_primary_product_cat_nonce');

    $selected_cat = (int) get_post_meta($post->ID, '_fcv_primary_product_cat', true);

    echo '<p style="margin-top:0;font-size:13px;">Chọn danh mục hiển thị trong breadcrumb.</p>';

    wp_dropdown_categories(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'name' => 'fcv_primary_product_cat',
        'id' => 'fcv_primary_product_cat',
        'selected' => $selected_cat,
        'show_option_none' => '— WooCommerce tự chọn —',
        'option_none_value' => 0,
        'hierarchical' => true,
        'orderby' => 'name',
        'order' => 'ASC',
        'class' => 'widefat',
    ));

    echo '<p style="font-size:12px;color:#666;margin-bottom:0;">Danh mục cần được tick ở mục Danh mục sản phẩm bên trên.</p>';
}

// 2. Lưu — dùng cả hai hook để tương thích classic editor và WooCommerce mới
add_action('save_post_product', 'fcv_save_primary_product_cat', 20, 2);
add_action('woocommerce_process_product_meta', 'fcv_save_primary_product_cat_wc', 20);

function fcv_save_primary_product_cat($post_id, $post)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    _fcv_do_save_primary_cat($post_id);
}

function fcv_save_primary_product_cat_wc($post_id)
{
    _fcv_do_save_primary_cat($post_id);
}

function _fcv_do_save_primary_cat($post_id)
{
    if (!isset($_POST['fcv_primary_product_cat_nonce'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['fcv_primary_product_cat_nonce'], 'fcv_save_primary_product_cat')) {
        return;
    }

    $cat_id = isset($_POST['fcv_primary_product_cat']) ? absint($_POST['fcv_primary_product_cat']) : 0;

    if ($cat_id <= 0) {
        delete_post_meta($post_id, '_fcv_primary_product_cat');
        return;
    }

    $term = get_term($cat_id, 'product_cat');
    if (!$term || is_wp_error($term)) {
        delete_post_meta($post_id, '_fcv_primary_product_cat');
        return;
    }

    update_post_meta($post_id, '_fcv_primary_product_cat', $cat_id);
}

// 3. Ép breadcrumb WooCommerce dùng danh mục ưu tiên
add_filter('woocommerce_breadcrumb_main_term', 'fcv_use_primary_cat_for_breadcrumb', 99, 2);

function fcv_use_primary_cat_for_breadcrumb($main_term, $terms)
{
    if (!is_singular('product')) {
        return $main_term;
    }

    $post_id = get_the_ID();
    if (!$post_id) {
        return $main_term;
    }

    $primary_cat_id = (int) get_post_meta($post_id, '_fcv_primary_product_cat', true);
    if ($primary_cat_id <= 0 || empty($terms) || is_wp_error($terms)) {
        return $main_term;
    }

    foreach ($terms as $term) {
        if ((int) $term->term_id === $primary_cat_id) {
            return $term;
        }
    }

    return $main_term;
}
