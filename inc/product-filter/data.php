<?php

defined('ABSPATH') || exit;

/**
 * Nạp cấu hình bộ lọc một lần trong mỗi request.
 *
 * @return array
 */
function product_filter_get_config()
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    $config_file = __DIR__ . '/settings.php';
    $config = file_exists($config_file) ? require $config_file : array();

    return is_array($config) ? $config : array();
}

/**
 * Lấy danh sách taxonomy được phép hiển thị ở archive hiện tại.
 *
 * Thứ tự xử lý: archives -> override danh mục -> exclude -> priority.
 *
 * @param int|null $category_id ID danh mục; 0 là Shop; null là tự nhận diện.
 * @return array
 */
function product_filter_get_taxonomies($category_id = null)
{
    static $request_cache = array();

    if ($category_id === null) {
        $category_id = function_exists('is_product_category') && is_product_category()
            ? get_queried_object_id()
            : 0;
    }

    $category_id = absint($category_id);

    if (isset($request_cache[$category_id])) {
        return $request_cache[$category_id];
    }

    $config = product_filter_get_config();
    $archives = (array) ($config['archives'] ?? array());
    $taxonomies = $category_id
        ? (array) ($archives['product_category'] ?? array())
        : (array) ($archives['shop'] ?? array());

    if ($category_id) {
        $category = get_term($category_id, 'product_cat');
        $overrides = (array) ($config['override'] ?? array());

        if ($category && !is_wp_error($category) && array_key_exists($category->slug, $overrides)) {
            $taxonomies = (array) $overrides[$category->slug];
        }
    }

    $excluded = array_values(array_unique(array_filter(array_map(
        'sanitize_key',
        (array) ($config['exclude'] ?? array())
    ))));
    $taxonomies = array_values(array_unique(array_filter(array_map(
        'sanitize_key',
        $taxonomies
    ))));
    $taxonomies = array_values(array_filter(
        $taxonomies,
        function ($taxonomy) use ($excluded) {
            return taxonomy_exists($taxonomy)
                && !in_array($taxonomy, $excluded, true);
        }
    ));

    $priority = array_values(array_unique(array_filter(array_map(
        'sanitize_key',
        (array) ($config['priority'] ?? array())
    ))));
    $ordered_taxonomies = array();

    foreach ($priority as $taxonomy) {
        if (in_array($taxonomy, $taxonomies, true)) {
            $ordered_taxonomies[] = $taxonomy;
        }
    }

    foreach ($taxonomies as $taxonomy) {
        if (!in_array($taxonomy, $ordered_taxonomies, true)) {
            $ordered_taxonomies[] = $taxonomy;
        }
    }

    $request_cache[$category_id] = $ordered_taxonomies;

    return $request_cache[$category_id];
}

/**
 * Lấy ID danh mục sản phẩm hiện tại và toàn bộ danh mục con.
 *
 * @param int $category_id Term ID của danh mục.
 * @return array
 */
function product_filter_get_category_scope_ids($category_id)
{
    $category_id = absint($category_id);

    if (!$category_id) {
        return array();
    }

    $term_ids = array($category_id);
    $children = get_term_children($category_id, 'product_cat');

    if (!is_wp_error($children)) {
        $term_ids = array_merge($term_ids, array_map('absint', $children));
    }

    return array_values(array_unique(array_filter($term_ids)));
}

/**
 * Lấy các term hiển thị sản phẩm cần loại khỏi truy vấn catalog.
 *
 * @return array
 */
function product_filter_get_excluded_visibility_ids()
{
    if (!function_exists('wc_get_product_visibility_term_ids')) {
        return array();
    }

    $visibility = wc_get_product_visibility_term_ids();
    $excluded = array();

    if (!empty($visibility['exclude-from-catalog'])) {
        $excluded[] = absint($visibility['exclude-from-catalog']);
    }

    if ('yes' === get_option('woocommerce_hide_out_of_stock_items') && !empty($visibility['outofstock'])) {
        $excluded[] = absint($visibility['outofstock']);
    }

    return array_values(array_unique(array_filter($excluded)));
}

/**
 * Lấy term vẫn còn sản phẩm phù hợp sau khi áp dụng các nhóm lọc khác.
 *
 * @param string $taxonomy       Taxonomy đang được tính lựa chọn.
 * @param int    $category_id    Danh mục hiện tại, 0 là trang Shop.
 * @param array  $active_filters Các taxonomy đang được lọc.
 * @return array
 */
function product_filter_get_available_term_ids($taxonomy, $category_id, $active_filters)
{
    global $wpdb;

    $taxonomy = sanitize_key($taxonomy);
    $category_id = absint($category_id);
    $active_filters = (array) $active_filters;

    $cache_key = 'product_filter_' . md5(wp_json_encode(array(
        'taxonomy' => $taxonomy,
        'category' => $category_id,
        'filters' => $active_filters,
        'version' => product_filter_get_cache_version(),
    )));
    $cached = get_transient($cache_key);

    if ($cached !== false) {
        return is_array($cached) ? $cached : array();
    }

    $sql = "
        SELECT DISTINCT attribute_taxonomy.term_id
        FROM {$wpdb->posts} AS products
        INNER JOIN {$wpdb->term_relationships} AS attribute_relation
            ON products.ID = attribute_relation.object_id
        INNER JOIN {$wpdb->term_taxonomy} AS attribute_taxonomy
            ON attribute_relation.term_taxonomy_id = attribute_taxonomy.term_taxonomy_id
        WHERE products.post_type = 'product'
          AND products.post_status = 'publish'
          AND attribute_taxonomy.taxonomy = %s
    ";
    $prepare_args = array($taxonomy);

    $category_ids = product_filter_get_category_scope_ids($category_id);

    if ($category_ids) {
        $placeholders = implode(', ', array_fill(0, count($category_ids), '%d'));
        $sql .= "
          AND EXISTS (
              SELECT 1
              FROM {$wpdb->term_relationships} AS category_relation
              INNER JOIN {$wpdb->term_taxonomy} AS category_taxonomy
                  ON category_relation.term_taxonomy_id = category_taxonomy.term_taxonomy_id
              WHERE category_relation.object_id = products.ID
                AND category_taxonomy.taxonomy = 'product_cat'
                AND category_taxonomy.term_id IN ({$placeholders})
          )
        ";
        $prepare_args = array_merge($prepare_args, $category_ids);
    }

    $visibility_ids = product_filter_get_excluded_visibility_ids();

    if ($visibility_ids) {
        $placeholders = implode(', ', array_fill(0, count($visibility_ids), '%d'));
        $sql .= "
          AND NOT EXISTS (
              SELECT 1
              FROM {$wpdb->term_relationships} AS visibility_relation
              INNER JOIN {$wpdb->term_taxonomy} AS visibility_taxonomy
                  ON visibility_relation.term_taxonomy_id = visibility_taxonomy.term_taxonomy_id
              WHERE visibility_relation.object_id = products.ID
                AND visibility_taxonomy.taxonomy = 'product_visibility'
                AND visibility_taxonomy.term_id IN ({$placeholders})
          )
        ";
        $prepare_args = array_merge($prepare_args, $visibility_ids);
    }

    foreach ($active_filters as $filter_taxonomy => $term_ids) {
        $filter_taxonomy = sanitize_key($filter_taxonomy);
        $term_ids = array_values(array_unique(array_filter(array_map('absint', (array) $term_ids))));

        if ($filter_taxonomy === $taxonomy || !$term_ids) {
            continue;
        }

        $placeholders = implode(', ', array_fill(0, count($term_ids), '%d'));
        $sql .= "
          AND EXISTS (
              SELECT 1
              FROM {$wpdb->term_relationships} AS filter_relation
              INNER JOIN {$wpdb->term_taxonomy} AS filter_taxonomy
                  ON filter_relation.term_taxonomy_id = filter_taxonomy.term_taxonomy_id
              WHERE filter_relation.object_id = products.ID
                AND filter_taxonomy.taxonomy = %s
                AND filter_taxonomy.term_id IN ({$placeholders})
          )
        ";
        $prepare_args[] = $filter_taxonomy;
        $prepare_args = array_merge($prepare_args, $term_ids);
    }

    $term_ids = $wpdb->get_col($wpdb->prepare($sql, ...$prepare_args));
    $term_ids = array_values(array_unique(array_filter(array_map('absint', (array) $term_ids))));

    if (!empty($active_filters[$taxonomy])) {
        $term_ids = array_values(array_unique(array_merge(
            $term_ids,
            array_map('absint', (array) $active_filters[$taxonomy])
        )));
    }

    set_transient($cache_key, $term_ids, DAY_IN_SECONDS);

    return $term_ids;
}

/**
 * Tạo dữ liệu bộ lọc theo cấu hình dành cho archive hiện tại.
 *
 * @param int        $category_id ID danh mục hiện tại, 0 là Shop.
 * @param array|null $raw_filters Bộ lọc AJAX nếu có.
 * @return array
 */
function product_filter_get_filters($category_id = 0, $raw_filters = null)
{
    $taxonomies = product_filter_get_taxonomies($category_id);

    if (!$taxonomies) {
        return array();
    }

    $active_filters = product_filter_get_active_filters(
        $raw_filters,
        $raw_filters !== null,
        $taxonomies
    );
    $config = product_filter_get_config();
    $custom_labels = (array) ($config['labels'] ?? array());
    $filters = array();

    foreach ($taxonomies as $taxonomy) {
        $available_term_ids = product_filter_get_available_term_ids(
            $taxonomy,
            $category_id,
            $active_filters
        );
        $terms = $available_term_ids
            ? get_terms(array(
                'taxonomy' => $taxonomy,
                'include' => $available_term_ids,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ))
            : array();

        if (is_wp_error($terms)) {
            $terms = array();
        }

        if ($taxonomy === 'pa_toc-do-in') {
            usort($terms, function ($left, $right) {
                return (float) str_replace(',', '.', $left->name) <=> (float) str_replace(',', '.', $right->name);
            });
        }

        $filters[] = array(
            'key' => str_replace('pa_', '', $taxonomy),
            'taxonomy' => $taxonomy,
            'label' => !empty($custom_labels[$taxonomy])
                ? (string) $custom_labels[$taxonomy]
                : wc_attribute_label($taxonomy),
            'terms' => $terms,
        );
    }

    return $filters;
}

/**
 * Chuẩn bị lựa chọn động để trả về JSON an toàn.
 *
 * @param array $filters Dữ liệu các bộ lọc.
 * @return array
 */
function product_filter_prepare_filters_for_json($filters)
{
    $payload = array();

    foreach ((array) $filters as $filter) {
        $terms = array();

        foreach ((array) ($filter['terms'] ?? array()) as $term) {
            $terms[] = array(
                'id' => (int) $term->term_id,
                'name' => (string) $term->name,
                'slug' => (string) $term->slug,
            );
        }

        $payload[] = array(
            'key' => (string) ($filter['key'] ?? ''),
            'label' => (string) ($filter['label'] ?? ''),
            'terms' => $terms,
        );
    }

    return $payload;
}
