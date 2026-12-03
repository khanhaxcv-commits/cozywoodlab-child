<?php

defined('ABSPATH') || exit;

add_action('wp', 'cvn_register_product_category_header_hooks', 30);

/**
 * Thay header mặc định để kiểm soát thứ tự nội dung trên danh mục sản phẩm.
 */
function cvn_register_product_category_header_hooks()
{
    if (is_shop()) {
        remove_action('flatsome_after_header', 'flatsome_category_header', 10);
        remove_action('flatsome_category_title', 'flatsome_shop_loop_tools_breadcrumbs', 10);
        add_action('flatsome_after_header', 'cvn_render_shop_header', 10);
        return;
    }

    if (!is_product_category()) {
        return;
    }

    remove_action('flatsome_after_header', 'flatsome_category_header', 10);
    remove_action('flatsome_after_header', 'cvn_show_product_cat_block_after_header', 5);
    // H1 thuộc UX Block hoặc khối mặc định, không lặp lại cạnh breadcrumb.
    remove_action('flatsome_category_title', 'flatsome_category_title', 1);
    remove_action('flatsome_category_title_alt', 'flatsome_woocommerce_catalog_ordering', 30);
    // Bộ lọc riêng đã có ô sắp xếp trong thanh lọc khi được bật.
    if (!function_exists('product_filter_is_archive') || !product_filter_is_archive()) {
        add_action('woocommerce_before_shop_loop', 'cvn_render_product_category_ordering', 30);
    }
    add_action('flatsome_after_header', 'cvn_render_product_category_header', 10);
}

function cvn_render_shop_header()
{
    $custom_header = get_theme_mod('html_shop_page');
    if ($custom_header && !is_search() && !is_paged()) {
        echo do_shortcode('<div class="custom-page-title">' . $custom_header . '</div>');
    }

    get_template_part('template-parts/components/shop-header');
}

/**
 * Sắp xếp ngay trên product loop.
 */
function cvn_render_product_category_ordering()
{
    if (!get_theme_mod('category_show_catalog_ordering', 1)) {
        return;
    }

    ob_start();
    woocommerce_catalog_ordering();
    $ordering_html = trim(ob_get_clean());

    if ($ordering_html !== '') {
        echo '<div class="div-1794548673000">' . $ordering_html . '</div>';
    }
}

/**
 * Loại shortcode danh mục con khỏi nội dung header để render lại đúng vị trí.
 *
 * @param string $content Nội dung header danh mục của Flatsome.
 * @return string
 */
function cvn_remove_product_subcategory_shortcode($content)
{
    if (!has_shortcode($content, 'dmsp_con')) {
        return $content;
    }

    $pattern = get_shortcode_regex(array('dmsp_con'));

    return (string) preg_replace_callback(
        '/' . $pattern . '/s',
        'strip_shortcode_tag',
        $content
    );
}

/**
 * Render breadcrumb, nội dung đầu danh mục và danh mục con trực tiếp.
 */
function cvn_render_product_category_header()
{
    $category_header_style = get_theme_mod('category_title_style');

    if (get_theme_mod('category_header_transparent', 0) && !$category_header_style) {
        $category_header_style = 'featured';
    }

    // Breadcrumb luôn đứng đầu header danh mục.
    wc_get_template_part('layouts/headers/category-title', $category_header_style);

    if (function_exists('cvn_show_product_cat_block_after_header')) {
        cvn_show_product_cat_block_after_header();
    }

    $current_category = get_queried_object();

    if (!$current_category instanceof WP_Term) {
        return;
    }

    $category_meta = get_term_meta($current_category->term_id, 'cat_meta');
    $header_content = !empty($category_meta[0]['cat_header'])
        ? (string) $category_meta[0]['cat_header']
        : '';

    if ($header_content !== '') {
        $header_content = cvn_remove_product_subcategory_shortcode($header_content);
        $rendered_header = do_shortcode($header_content);

        if ($category_header_style) {
            echo '<div class="custom-category-header">' . $rendered_header . '</div>';
        } else {
            echo $rendered_header;
        }
    }

    // Shortcode tự lấy các term có parent là danh mục hiện tại.
    echo do_shortcode('[dmsp_con]');
}
