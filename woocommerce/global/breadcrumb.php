<?php
/**
 * Shared breadcrumb renderer with the current page shown as the final item.
 * WooCommerce still builds the trail and runs its filters/structured-data hook.
 *
 * @version 2.3.0
 * @flatsome-version 3.19.9
 */

defined('ABSPATH') || exit;

if (!function_exists('ishen_shared_get_breadcrumb_html')) {
    $parent_template = get_template_directory() . '/woocommerce/global/breadcrumb.php';
    if (file_exists($parent_template)) {
        include $parent_template;
    }
    return;
}

if (!empty($breadcrumb)) {
    do_action('flatsome_before_breadcrumb');
    echo ishen_shared_get_breadcrumb_html(array(
        'items' => $breadcrumb,
        'wrap_before' => $wrap_before,
        'wrap_after' => $wrap_after,
        'before' => $before,
        'after' => $after,
        'current_before' => '<span class="last" aria-current="page">',
        'current_after' => '</span>',
        'use_rank_math' => false,
    ));
    do_action('flatsome_after_breadcrumb');
}
