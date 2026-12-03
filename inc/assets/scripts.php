<?php

/**
 * Nạp JavaScript của child theme.
 */

defined('ABSPATH') || exit;

/** Giữ vị trí khi mở FAQ và bù header cho neo cuộn native. */
function cvn_enqueue_navigation_behavior()
{
    cvn_enqueue_theme_asset('cvn-navigation-behavior', '/assets/js/components/navigation-behavior.js', 'script', array('jquery', 'flatsome-js'));
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_navigation_behavior', 100);

function product_filter_enqueue_scripts()
{
    if (!function_exists('product_filter_is_archive') || !product_filter_is_archive()) {
        return;
    }

    if (!cvn_enqueue_theme_asset('product-filter', '/assets/js/components/product-filter.js', 'script')) {
        return;
    }

    wp_localize_script('product-filter', 'productFilterAjax', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('product_filter_ajax'),
        'queryPrefix' => product_filter_get_query_prefix(),
    ));
}
add_action('wp_enqueue_scripts', 'product_filter_enqueue_scripts', 40);

