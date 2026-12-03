<?php

defined('ABSPATH') || exit;

add_action('wp_ajax_load_filtered_products', 'product_filter_ajax_request');
add_action('wp_ajax_nopriv_load_filtered_products', 'product_filter_ajax_request');

/**
 * Lấy URL gốc của Shop hoặc danh mục sản phẩm.
 *
 * @param int $category_id ID danh mục; 0 là Shop.
 * @return string
 */
function product_filter_get_archive_url($category_id = 0)
{
    $category_id = absint($category_id);

    if ($category_id) {
        $archive_url = get_term_link($category_id, 'product_cat');

        if (!is_wp_error($archive_url)) {
            return $archive_url;
        }
    }

    return wc_get_page_permalink('shop');
}

/**
 * Tạo base URL cho pagination sau khi kết quả được thay bằng AJAX.
 *
 * Link phân trang giữ filter/sort hiện tại nhưng vẫn là link tải trang thông thường.
 *
 * @param int    $category_id ID danh mục; 0 là Shop.
 * @param array  $filters     Giá trị lọc từ AJAX.
 * @param string $orderby     Kiểu sắp xếp hiện tại.
 * @return string
 */
function product_filter_get_pagination_base($category_id, $filters, $orderby)
{
    $archive_url = product_filter_get_archive_url($category_id);
    $query_args = array();
    $query_prefix = product_filter_get_query_prefix();
    $active_filters = product_filter_get_active_filters(
        $filters,
        true,
        product_filter_get_taxonomies($category_id)
    );

    foreach ($active_filters as $taxonomy => $term_ids) {
        $attribute_key = strpos($taxonomy, 'pa_') === 0
            ? substr($taxonomy, 3)
            : $taxonomy;
        $query_args[$query_prefix . $attribute_key] = implode(',', array_map('absint', $term_ids));
    }

    $ordering_data = product_filter_get_ordering_data();

    if (isset($ordering_data['options'][$orderby]) && $orderby !== $ordering_data['default']) {
        $query_args['orderby'] = $orderby;
    }

    $large_number = 999999999;

    if (get_option('permalink_structure')) {
        $page_url = trailingslashit($archive_url) . 'page/' . $large_number . '/';
    } else {
        $page_url = add_query_arg('paged', $large_number, $archive_url);
    }

    if ($query_args) {
        $page_url = add_query_arg($query_args, $page_url);
    }

    return esc_url_raw(str_replace((string) $large_number, '%#%', $page_url));
}

/**
 * Render pagination Flatsome/WooCommerce.
 *
 * @param int    $current_page Trang hiện tại.
 * @param int    $total_pages  Tổng số trang.
 * @param string $base         Base URL tùy chỉnh cho phản hồi AJAX.
 */
function product_filter_render_pagination($current_page, $total_pages, $base = '')
{
    $current_page = max(1, absint($current_page));
    $total_pages = max(1, absint($total_pages));

    if ($total_pages <= 1) {
        return;
    }

    if ($base === '') {
        woocommerce_pagination();
        return;
    }

    wc_get_template('loop/pagination.php', array(
        'total' => $total_pages,
        'current' => $current_page,
        'base' => $base,
        'format' => '',
    ));
}

/**
 * Thêm bộ lọc đã cấu hình vào tax query của AJAX.
 *
 * @param array $filters     Giá trị lọc từ AJAX.
 * @param int   $category_id ID danh mục hiện tại, 0 là Shop.
 * @return array
 */
function product_filter_get_ajax_tax_query($filters, $category_id = 0)
{
    $tax_query = WC()->query->get_tax_query();
    $tax_query = is_array($tax_query) ? $tax_query : array();

    foreach (product_filter_get_active_filters(
        $filters,
        true,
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

/**
 * Giữ cùng thứ tự với archive: giá tăng dần, "Liên hệ", rồi hết hàng.
 *
 * @param array    $clauses Các mệnh đề SQL.
 * @param WP_Query $query   Đối tượng query.
 * @return array
 */
function product_filter_ajax_zero_price_last($clauses, $query)
{
    if (!$query->get('product_filter_ajax_query')) {
        return $clauses;
    }

    global $wpdb;

    if (strpos($clauses['join'], 'wc_product_meta_lookup') === false) {
        $clauses['join'] .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} wc_product_meta_lookup ON {$wpdb->posts}.ID = wc_product_meta_lookup.product_id ";
    }

    $current_orderby = trim((string) ($clauses['orderby'] ?? ''));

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
add_filter('posts_clauses', 'product_filter_ajax_zero_price_last', 10000, 2);

/**
 * Render toàn bộ vùng kết quả và pagination để AJAX thay thế.
 *
 * @param WP_Query $product_query   Query sản phẩm.
 * @param string   $pagination_base Base URL pagination.
 * @return string
 */
function product_filter_get_results_html($product_query, $pagination_base)
{
    ob_start();

    if ($product_query->have_posts()) {
        do_action('woocommerce_before_shop_loop');
        woocommerce_product_loop_start();

        while ($product_query->have_posts()) {
            $product_query->the_post();
            do_action('woocommerce_shop_loop');
            wc_get_template_part('content', 'product');
        }

        woocommerce_product_loop_end();
        product_filter_render_pagination(
            1,
            $product_query->max_num_pages,
            $pagination_base
        );
    } else {
        do_action('woocommerce_no_products_found');
    }

    return ob_get_clean();
}

/**
 * Endpoint AJAX cho lọc và sắp xếp. Mọi thay đổi luôn trả về trang 1.
 */
function product_filter_ajax_request()
{
    check_ajax_referer('product_filter_ajax', 'nonce');

    if (!class_exists('WooCommerce') || !function_exists('WC')) {
        wp_send_json_error(array('message' => 'WooCommerce chưa sẵn sàng.'), 500);
    }

    $category_id = isset($_POST['category_id']) ? absint($_POST['category_id']) : 0;
    $paged = 1;
    $per_page = isset($_POST['per_page']) ? absint($_POST['per_page']) : 12;
    $per_page = max(1, min(100, $per_page));
    $filters = isset($_POST['filters']) && is_array($_POST['filters'])
        ? wc_clean(wp_unslash($_POST['filters']))
        : array();

    $ordering_data = product_filter_get_ordering_data();
    $orderby = isset($_POST['orderby'])
        ? wc_clean(wp_unslash($_POST['orderby']))
        : $ordering_data['default'];

    if (!isset($ordering_data['options'][$orderby])) {
        $orderby = $ordering_data['default'];
    }

    $ordering_args = WC()->query->get_catalog_ordering_args($orderby, '');
    $tax_query = product_filter_get_ajax_tax_query($filters, $category_id);

    if ($category_id) {
        $category = get_term($category_id, 'product_cat');

        if (!$category || is_wp_error($category)) {
            wp_send_json_error(array('message' => 'Danh mục sản phẩm không hợp lệ.'), 400);
        }

        $tax_query[] = array(
            'taxonomy' => 'product_cat',
            'field' => 'term_id',
            'terms' => array($category_id),
            'include_children' => true,
            'operator' => 'IN',
        );
    }

    $meta_query = WC()->query->get_meta_query();
    $query_args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $per_page,
        'paged' => $paged,
        'orderby' => $ordering_args['orderby'],
        'order' => $ordering_args['order'],
        'tax_query' => is_array($tax_query) ? $tax_query : array(),
        'meta_query' => is_array($meta_query) ? $meta_query : array(),
        'ignore_sticky_posts' => true,
        'no_found_rows' => false,
        'update_post_meta_cache' => true,
        'update_post_term_cache' => true,
        'product_filter_ajax_query' => 1,
    );

    if (!empty($ordering_args['meta_key'])) {
        $query_args['meta_key'] = $ordering_args['meta_key'];
    }

    $product_query = new WP_Query(apply_filters(
        'product_filter_ajax_query_args',
        $query_args,
        $filters,
        $orderby,
        $category_id,
        'replace'
    ));

    wc_set_loop_prop('current_page', $paged);
    wc_set_loop_prop('is_paginated', true);
    wc_set_loop_prop('per_page', $per_page);
    wc_set_loop_prop('total', (int) $product_query->found_posts);
    wc_set_loop_prop('total_pages', (int) $product_query->max_num_pages);
    wc_set_loop_prop('columns', wc_get_default_products_per_row());

    global $wp_query;
    $original_wp_query = $wp_query;
    $wp_query = $product_query;

    $pagination_base = product_filter_get_pagination_base($category_id, $filters, $orderby);
    $html = product_filter_get_results_html($product_query, $pagination_base);

    wp_reset_postdata();
    $wp_query = $original_wp_query;

    $dynamic_filters = product_filter_get_filters($category_id, $filters);

    wp_send_json_success(array(
        'html' => $html,
        'filters' => product_filter_prepare_filters_for_json($dynamic_filters),
        'foundProducts' => (int) $product_query->found_posts,
        'currentPage' => 1,
        'maxPages' => (int) $product_query->max_num_pages,
    ));
}
