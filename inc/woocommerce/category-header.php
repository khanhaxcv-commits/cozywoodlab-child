<?php

defined('ABSPATH') || exit;

add_action('wp', 'cvn_register_product_category_header_hooks', 30);

/**
 * Shop và danh mục sản phẩm dùng chung banner có H1 và breadcrumb, không có
 * ô sắp xếp hay số kết quả như trang gốc.
 */
function cvn_register_product_category_header_hooks()
{
    if (!is_shop() && !is_product_category()) {
        return;
    }

    remove_action('flatsome_after_header', 'flatsome_category_header', 10);
    remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
    remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
    add_action('flatsome_after_header', 'cvn_render_product_archive_banner', 4);

    if (is_product_category()) {
        add_action('flatsome_after_header', 'cvn_render_product_category_header', 10);
    }
}

function cvn_render_product_archive_banner()
{
    $is_category = is_product_category();
    get_template_part('template-parts/components/archive-banner', null, array(
        'title' => $is_category ? single_term_title('', false) : woocommerce_page_title(false),
        'breadcrumb' => function_exists('ishen_shared_get_breadcrumb_html')
            ? ishen_shared_get_breadcrumb_html(array(
                'context' => $is_category ? 'product_category' : 'shop',
                'home_label' => 'Home',
            ))
            : '',
    ));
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
 * Sau banner: nội dung đầu danh mục (cat_header của Flatsome) và danh mục con trực tiếp.
 * UX Block chọn riêng cho danh mục do category-block.php hiển thị.
 */
function cvn_render_product_category_header()
{
    $current_category = get_queried_object();

    if (!$current_category instanceof WP_Term) {
        return;
    }

    $category_meta = get_term_meta($current_category->term_id, 'cat_meta');
    $header_content = !empty($category_meta[0]['cat_header'])
        ? (string) $category_meta[0]['cat_header']
        : '';

    if ($header_content !== '') {
        echo do_shortcode(cvn_remove_product_subcategory_shortcode($header_content));
    }

    // Shortcode tự lấy các term có parent là danh mục hiện tại.
    echo do_shortcode('[dmsp_con]');
}
