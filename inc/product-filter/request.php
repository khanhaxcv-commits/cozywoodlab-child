<?php

/**
 * Chuẩn hóa request của bộ lọc sản phẩm.
 */

defined('ABSPATH') || exit;

/**
 * Chỉ bật bộ lọc tại Shop và danh mục sản phẩm, không áp dụng cho tìm kiếm.
 *
 * @return bool
 */
function product_filter_is_archive()
{
    return function_exists('is_shop')
        && !is_search()
        && (is_shop() || is_product_category());
}

/**
 * Lấy tiền tố query từ config.
 *
 * @return string
 */
function product_filter_get_query_prefix()
{
    $prefix = (string) (product_filter_get_config()['query_prefix'] ?? 'cs_');
    $prefix = preg_replace('/[^a-z0-9_-]/', '', strtolower($prefix));

    return $prefix !== '' ? $prefix : 'cs_';
}

/**
 * Chuyển term ID hoặc slug từ request thành các term ID hợp lệ.
 *
 * @param mixed  $value    Giá trị từ request.
 * @param string $taxonomy Taxonomy của attribute.
 * @return array
 */
function product_filter_get_term_ids($value, $taxonomy)
{
    $values = is_array($value) ? $value : array($value);
    $term_ids = array();

    foreach ($values as $raw_value) {
        if (is_array($raw_value) || is_object($raw_value)) {
            continue;
        }

        foreach (explode(',', (string) $raw_value) as $single_value) {
            $single_value = trim(wp_unslash($single_value));

            if ($single_value === '') {
                continue;
            }

            $term = absint($single_value) > 0
                ? get_term(absint($single_value), $taxonomy)
                : get_term_by('slug', sanitize_title($single_value), $taxonomy);

            if ($term && !is_wp_error($term)) {
                $term_ids[] = (int) $term->term_id;
            }
        }
    }

    return array_values(array_unique(array_filter($term_ids)));
}

/**
 * Làm sạch bộ lọc đang chọn từ URL hoặc dữ liệu AJAX.
 *
 * @param mixed      $raw_filters        Dữ liệu request.
 * @param bool       $allow_unprefixed   AJAX gửi key không có tiền tố query.
 * @param array|null $allowed_taxonomies Danh sách taxonomy được phép.
 * @return array
 */
function product_filter_get_active_filters($raw_filters = null, $allow_unprefixed = false, $allowed_taxonomies = null)
{
    $raw_filters = $raw_filters === null ? $_GET : $raw_filters;

    if (!is_array($raw_filters)) {
        return array();
    }

    if ($allowed_taxonomies === null) {
        $allowed_taxonomies = product_filter_get_taxonomies();
    }

    $allowed = array_fill_keys((array) $allowed_taxonomies, true);
    $active = array();
    $query_prefix = product_filter_get_query_prefix();
    $query_prefix_length = strlen($query_prefix);

    foreach ($raw_filters as $raw_key => $value) {
        $key = sanitize_key(wp_unslash((string) $raw_key));

        if ($query_prefix_length && strpos($key, $query_prefix) === 0) {
            $attribute_key = substr($key, $query_prefix_length);
        } elseif (strpos($key, 'filter_') === 0) {
            $attribute_key = substr($key, 7);
        } elseif ($allow_unprefixed) {
            $attribute_key = $key;
        } else {
            continue;
        }

        $taxonomy = 'pa_' . sanitize_title($attribute_key);

        if (!isset($allowed[$taxonomy]) || !taxonomy_exists($taxonomy)) {
            continue;
        }

        $term_ids = product_filter_get_term_ids($value, $taxonomy);

        if ($term_ids) {
            $active[$taxonomy] = $term_ids;
        }
    }

    ksort($active);

    return $active;
}

