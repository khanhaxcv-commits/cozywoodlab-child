<?php

/**
 * Tích hợp bộ lọc với query catalog mặc định của WooCommerce.
 */

defined('ABSPATH') || exit;

/**
 * Áp dụng bộ lọc URL cho lần tải archive không qua AJAX.
 *
 * @param array $tax_query Tax query của WooCommerce.
 * @return array
 */
function product_filter_apply_archive_query($tax_query)
{
    if (is_admin() || !product_filter_is_archive()) {
        return $tax_query;
    }

    $tax_query = is_array($tax_query) ? $tax_query : array();
    $category_id = is_product_category() ? get_queried_object_id() : 0;

    foreach (product_filter_get_active_filters(
        null,
        false,
        product_filter_get_taxonomies($category_id)
    ) as $taxonomy => $term_ids) {
        $tax_query[] = array(
            'taxonomy' => $taxonomy,
            'field' => 'term_id',
            'terms' => $term_ids,
            'operator' => 'IN',
        );
    }

    return $tax_query;
}
add_filter('woocommerce_product_query_tax_query', 'product_filter_apply_archive_query', 10, 1);

