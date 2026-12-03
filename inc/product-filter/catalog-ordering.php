<?php

/**
 * Tích hợp sắp xếp catalog với bộ lọc sản phẩm.
 */

defined('ABSPATH') || exit;

/**
 * Mặc định sắp xếp sản phẩm có giá từ thấp đến cao.
 *
 * Logic posts_clauses của archive và AJAX sẽ tiếp tục đẩy sản phẩm giá 0
 * (hiển thị "Liên hệ") xuống sau toàn bộ sản phẩm có giá.
 *
 * @return string
 */
function product_filter_default_catalog_orderby()
{
    return 'price';
}
add_filter('woocommerce_default_catalog_orderby', 'product_filter_default_catalog_orderby');

/**
 * Lấy các lựa chọn sắp xếp và giá trị mặc định đang có hiệu lực.
 *
 * @return array
 */
function product_filter_get_ordering_data()
{
    $default_orderby = apply_filters(
        'woocommerce_default_catalog_orderby',
        get_option('woocommerce_default_catalog_orderby', 'menu_order')
    );
    $show_default = 'menu_order' === $default_orderby;
    $options = apply_filters('woocommerce_catalog_orderby', array(
        'menu_order' => __('Default sorting', 'woocommerce'),
        'popularity' => __('Sort by popularity', 'woocommerce'),
        'rating' => __('Sort by average rating', 'woocommerce'),
        'date' => __('Sort by latest', 'woocommerce'),
        'price' => __('Sort by price: low to high', 'woocommerce'),
        'price-desc' => __('Sort by price: high to low', 'woocommerce'),
    ));

    if (!$show_default) {
        unset($options['menu_order']);
    }

    if (!wc_review_ratings_enabled()) {
        unset($options['rating']);
    }

    if (!isset($options[$default_orderby])) {
        $default_orderby = (string) array_key_first($options);
    }

    $current_orderby = isset($_GET['orderby'])
        ? wc_clean(wp_unslash($_GET['orderby']))
        : $default_orderby;

    if (!isset($options[$current_orderby])) {
        $current_orderby = $default_orderby;
    }

    return array(
        'options' => $options,
        'default' => $default_orderby,
        'current' => $current_orderby,
    );
}

/**
 * Sắp xếp được render trong thanh lọc/drawer tại các archive được hỗ trợ.
 */
function product_filter_remove_flatsome_header_ordering()
{
    if (product_filter_is_archive()) {
        remove_action('flatsome_category_title_alt', 'flatsome_woocommerce_catalog_ordering', 30);
    }
}
add_action('wp', 'product_filter_remove_flatsome_header_ordering', 20);
