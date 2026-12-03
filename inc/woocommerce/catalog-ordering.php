<?php

/** Giữ sản phẩm giá liên hệ và hết hàng phía sau catalog. */

defined('ABSPATH') || exit;

/**
 * WooCommerce: Ưu tiên sản phẩm còn hàng theo giá tăng dần,
 * tiếp theo là sản phẩm giá 0 ("Liên hệ"), cuối cùng là sản phẩm hết hàng.
 */
add_action('pre_get_posts', 'cvn_push_zero_price_products_to_bottom_flag');
function cvn_push_zero_price_products_to_bottom_flag($query)
{
    if (is_admin() || !$query instanceof WP_Query || !$query->is_main_query()) {
        return;
    }

    // Dùng chính WP_Query thay vì is_shop()/is_product_* để tránh fatal
    // khi WooCommerce conditional functions chưa sẵn sàng.
    $is_shop_archive = $query->is_post_type_archive('product');
    $is_product_tax  = $query->is_tax(array('product_cat', 'product_tag'));

    if (!$is_shop_archive && !$is_product_tax) {
        return;
    }

    $query->set('cvn_sort_zero_price_last', 1);
}

add_filter('posts_clauses', 'cvn_sort_zero_price_products_last_clauses', 9999, 2);
function cvn_sort_zero_price_products_last_clauses($clauses, $query)
{
    if (is_admin() || !$query->is_main_query() || !$query->get('cvn_sort_zero_price_last')) {
        return $clauses;
    }

    global $wpdb;

    // Join bảng giá WooCommerce nếu chưa có
    if (strpos($clauses['join'], 'wc_product_meta_lookup') === false) {
        $clauses['join'] .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} wc_product_meta_lookup 
                              ON {$wpdb->posts}.ID = wc_product_meta_lookup.product_id ";
    }

    // Sắp xếp:
    // 1. Còn hàng, giá > 0: giữ thứ tự giá tăng dần của WooCommerce.
    // 2. Còn hàng, giá 0 / chưa nhập giá: hiển thị "Liên hệ".
    // 3. Hết hàng: luôn nằm cuối cùng, bất kể giá.
    $current_orderby = isset($clauses['orderby']) ? trim($clauses['orderby']) : '';

    if ($current_orderby === '') {
        $current_orderby = "{$wpdb->posts}.menu_order ASC, {$wpdb->posts}.post_title ASC";
    }

    $clauses['orderby'] = "
        CASE
            WHEN wc_product_meta_lookup.stock_status = 'outofstock' THEN 2
            WHEN wc_product_meta_lookup.min_price IS NULL OR wc_product_meta_lookup.min_price <= 0 THEN 1
            ELSE 0
        END ASC,
        {$current_orderby}
    ";

    return $clauses;
}
