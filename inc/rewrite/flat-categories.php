<?php

/** URL phẳng và rewrite cho danh mục sản phẩm, danh mục bài viết. */

defined('ABSPATH') || exit;

/**
 * 1. Đổi link hiển thị của danh mục sản phẩm WooCommerce
 */
add_filter('term_link', 'custom_flat_product_cat_url', 10, 3);

function custom_flat_product_cat_url($url, $term, $taxonomy)
{

    if ($taxonomy === 'product_cat') {
        return home_url('/' . $term->slug . '/');
    }

    return $url;
}


/**
 * 2. Danh mục bài viết dùng URL phẳng /<slug>/ như web gốc, trừ danh mục mặc định
 * (trùng slug "uncategorized" với danh mục sản phẩm).
 */
add_filter('term_link', 'custom_flat_child_category_url', 10, 3);

function custom_flat_child_category_url($url, $term, $taxonomy)
{
    if ($taxonomy === 'category' && (int) $term->term_id !== (int) get_option('default_category')) {
        return home_url('/' . $term->slug . '/');
    }

    return $url;
}

/** URL cũ /category/<slug>/ chuyển 301 sang URL phẳng. */
add_action('template_redirect', 'cvn_redirect_category_base_url');

function cvn_redirect_category_base_url()
{
    if (!is_category()) {
        return;
    }

    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $base = trim(get_option('category_base') ?: 'category', '/');
    if (strpos($path . '/', $base . '/') !== 0) {
        return;
    }

    $target = get_term_link(get_queried_object());
    if (is_wp_error($target) || strpos(trim((string) wp_parse_url($target, PHP_URL_PATH), '/'), $base . '/') === 0) {
        return;
    }

    $paged = (int) get_query_var('paged');
    wp_safe_redirect($paged > 1 ? trailingslashit($target) . 'page/' . $paged . '/' : $target, 301);
    exit;
}


/**
 * 3 + 4. Rewrite URL phẳng cho product_cat và category con.
 *
 * Quan trọng về hiệu năng:
 * - Không gọi get_terms() trên mỗi request qua hook init.
 * - Chỉ sinh rule khi WordPress thực sự regenerate rewrite rules.
 */
add_filter('rewrite_rules_array', 'cvn_flat_category_rewrite_rules');

function cvn_flat_category_rewrite_rules($rules)
{
    $new_rules = array();

    // Product categories: chỉ lấy slug để giảm bộ nhớ.
    if (taxonomy_exists('product_cat')) {
        $product_slugs = get_terms(array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'fields'     => 'slugs',
        ));

        if (!is_wp_error($product_slugs)) {
            foreach ($product_slugs as $slug) {
                $slug = sanitize_title($slug);
                if ($slug === '') {
                    continue;
                }

                $quoted = preg_quote($slug, '#');
                $new_rules['^' . $quoted . '/?$'] = 'index.php?product_cat=' . $slug;
                $new_rules['^' . $quoted . '/page/([0-9]+)/?$'] = 'index.php?product_cat=' . $slug . '&paged=$matches[1]';
            }
        }
    }

    // Post categories: URL phẳng cho mọi danh mục, trừ danh mục mặc định.
    $categories = get_terms(array(
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'exclude'    => array((int) get_option('default_category')),
    ));

    if (!is_wp_error($categories)) {
        foreach ($categories as $term) {
            if (!$term instanceof WP_Term) {
                continue;
            }

            $slug = sanitize_title($term->slug);
            if ($slug === '') {
                continue;
            }

            $quoted = preg_quote($slug, '#');
            $new_rules['^' . $quoted . '/?$'] = 'index.php?category_name=' . $slug;
            $new_rules['^' . $quoted . '/page/([0-9]+)/?$'] = 'index.php?category_name=' . $slug . '&paged=$matches[1]';
        }
    }

    return $new_rules + $rules;
}

/**
 * Chỉ flush rewrite rules khi taxonomy liên quan thay đổi.
 * Không flush ở frontend.
 */
function cvn_flush_flat_category_rewrite_rules()
{
    flush_rewrite_rules(false);
}

add_action('created_product_cat', 'cvn_flush_flat_category_rewrite_rules', 99);
add_action('edited_product_cat', 'cvn_flush_flat_category_rewrite_rules', 99);
add_action('delete_product_cat', 'cvn_flush_flat_category_rewrite_rules', 99);
add_action('created_category', 'cvn_flush_flat_category_rewrite_rules', 99);
add_action('edited_category', 'cvn_flush_flat_category_rewrite_rules', 99);
add_action('delete_category', 'cvn_flush_flat_category_rewrite_rules', 99);
