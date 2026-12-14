<?php

defined('ABSPATH') || exit;

/** Nạp tài nguyên chung và tài nguyên có điều kiện theo trang. */
add_action('wp_enqueue_scripts', 'cvn_enqueue_page_styles', 30);

function cvn_enqueue_theme_asset($handle, $file, $type = 'style', $dependencies = null)
{
    static $versions = array();

    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();
    $path      = $theme_dir . $file;

    if (!array_key_exists($path, $versions)) {
        $versions[$path] = is_file($path) ? (string) filemtime($path) : null;
    }

    $version = $versions[$path];
    if ($version === null) {
        return false;
    }

    if ($type === 'script') {
        wp_enqueue_script($handle, $theme_uri . $file, $dependencies ?? array(), $version, true);
    } else {
        wp_enqueue_style($handle, $theme_uri . $file, $dependencies ?? array('flatsome-main'), $version);
    }

    return true;
}

function cvn_enqueue_page_styles()
{
    cvn_enqueue_theme_asset('cvn-header', '/assets/css/layout/header.css');

    // Blog, danh mục bài viết và chi tiết bài dùng chung bố cục cột bài + sidebar.
    if (is_home() || is_category() || is_singular('post')) {
        cvn_enqueue_theme_asset('cvn-blog-layout', '/assets/css/components/blog-layout.css');
    }

    if (is_home() || is_category()) {
        cvn_enqueue_theme_asset('cvn-blog-archive', '/assets/css/pages/blog-archive.css');
    }

    if (is_singular('post')) {
        cvn_enqueue_theme_asset('cvn-blog', '/assets/css/pages/blog.css');
    }

    // Single product page
    if (function_exists('is_product') && is_product()) {
        cvn_enqueue_theme_asset('cvn-product', '/assets/css/pages/product.css');
        cvn_enqueue_theme_asset('cvn-product', '/assets/js/pages/product.js', 'script', array('jquery'));
    }

    $is_product_archive = function_exists('is_shop') && (is_shop() || is_product_category());
    if ($is_product_archive) {
        cvn_enqueue_theme_asset('cvn-shop', '/assets/css/pages/shop.css');
    }

    // Banner H1 + breadcrumb và phân trang dùng chung cho Shop, Blog và các danh mục.
    if ($is_product_archive || is_home() || is_category()) {
        cvn_enqueue_theme_asset('cvn-archive-banner', '/assets/css/components/archive-banner.css');
        cvn_enqueue_theme_asset('cvn-pagination', '/assets/css/components/pagination.css');
    }

    // Giỏ hàng và thanh toán dùng banner chung thay dải bước của Flatsome.
    if (function_exists('is_cart') && (is_cart() || is_checkout())) {
        cvn_enqueue_theme_asset('cvn-archive-banner', '/assets/css/components/archive-banner.css');
        cvn_enqueue_theme_asset('cvn-cart-checkout', '/assets/css/pages/cart-checkout.css');
    }

    if (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received')) {
        cvn_enqueue_theme_asset('cvn-checkout', '/assets/js/pages/checkout.js', 'script');
    }

    cvn_site_enqueue_page_layout();
}

// Giữ CSS footer sau stylesheet chính của Flatsome và child theme.
add_action('wp_enqueue_scripts', static function () {
    cvn_enqueue_theme_asset('cvn-footer', '/assets/css/layout/footer.css');
}, 101);

/** Nền tảng form dùng chung, gồm cả form được chèn từ UX Block và Builder. */
function cvn_site_enqueue_form_styles()
{
    if (defined('WPCF7_VERSION')) {
        cvn_enqueue_theme_asset('cvn-form-controls', '/assets/css/components/form-controls.css');
    }

    cvn_enqueue_theme_asset('cvn-input-icon', '/assets/css/components/input-icon.css');
}
add_action('wp_enqueue_scripts', 'cvn_site_enqueue_form_styles', 35);

/** Trạng thái hover/focus thống nhất cho các trang của website. */
function cvn_enqueue_interaction_states()
{
    cvn_enqueue_theme_asset('cvn-interaction-states', '/assets/css/components/interaction-states.css');
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_interaction_states', 100);

/** Khoảng cách H2 và mô tả thống nhất cho các Section Heading Block. */
function cvn_enqueue_section_heading_styles()
{
    if (!is_page()) {
        return;
    }

    cvn_enqueue_theme_asset('cvn-section-heading', '/assets/css/components/section-heading.css');
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_section_heading_styles', 100);

/** Thẻ sản phẩm dùng chung cho Shop, danh mục, trang chủ và sản phẩm liên quan. */
function cvn_enqueue_product_card_styles()
{
    if (!class_exists('WooCommerce')) {
        return;
    }

    cvn_enqueue_theme_asset('cvn-product-card', '/assets/css/components/product-card.css');
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_product_card_styles', 40);

/** Nạp giao diện dấu phân cách breadcrumb thống nhất giữa các loại trang. */
function cvn_enqueue_breadcrumb_styles()
{
    cvn_enqueue_theme_asset('cvn-breadcrumbs', '/assets/css/components/breadcrumbs.css');
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_breadcrumb_styles', 40);

/** Giao diện nút mở/rút gọn cho mô tả danh mục. */
function cvn_enqueue_taxonomy_description_assets()
{
    if (!is_tax('product_cat') && !is_category()) {
        return;
    }

    cvn_enqueue_theme_asset('cvn-taxonomy-description', '/assets/css/components/taxonomy-description.css');
    cvn_enqueue_theme_asset('cvn-taxonomy-description', '/assets/js/components/taxonomy-description.js', 'script');
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_taxonomy_description_assets', 40);

/**
 * Nạp bản Tailwind dùng chung cho toàn bộ child theme.
 *
 * File style.css của child theme vẫn được Flatsome nạp sau và có thể dùng để
 * ghi đè token hoặc style nền tảng khi dự án phát triển thêm.
 */
function enqueue_tailwind_styles()
{
    cvn_enqueue_theme_asset('tailwind-css', '/assets/css/generated/tailwind.css');
}
add_action('wp_enqueue_scripts', 'enqueue_tailwind_styles', 5);

/**
 * Nạp CSS của bộ lọc trên Shop và danh mục sản phẩm.
 */
function product_filter_enqueue_styles()
{
    if (!function_exists('product_filter_is_archive') || !product_filter_is_archive()) {
        return;
    }

    $dependencies = array('tailwind-css');
    if (cvn_enqueue_theme_asset('product-filter-css', '/assets/css/components/product-filter.css', 'style', $dependencies)) {
        $dependencies = array('product-filter-css');
    }

    cvn_enqueue_theme_asset('customize-css', '/assets/css/components/product-filter-results.css', 'style', $dependencies);
}
add_action('wp_enqueue_scripts', 'product_filter_enqueue_styles', 40);

/**
 * CSS chỉ dành cho trang 404.
 */
function cvn_enqueue_404_styles()
{
    if (!is_404()) {
        return;
    }

    cvn_enqueue_theme_asset('cvn-error-404', '/assets/css/pages/error-404.css');
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_404_styles', 40);
