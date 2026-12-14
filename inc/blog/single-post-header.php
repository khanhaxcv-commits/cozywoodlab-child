<?php

/** Dải breadcrumb sau header của bài viết, cùng kiểu dải của trang tĩnh và sản phẩm. */

defined('ABSPATH') || exit;

add_action('flatsome_after_header', 'cvn_render_single_post_breadcrumb', 6);

function cvn_render_single_post_breadcrumb()
{
    if (!is_singular('post') || !function_exists('ishen_shared_single_post_breadcrumb')) {
        return;
    }

    ob_start();
    ishen_shared_single_post_breadcrumb();
    $breadcrumb = trim((string) ob_get_clean());

    if ($breadcrumb !== '') {
        echo '<div class="div-1796492647946"><div class="container">' . $breadcrumb . '</div></div>';
    }
}
