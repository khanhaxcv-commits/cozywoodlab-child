<?php

/** Giữ chính sách phiên bản URL tài nguyên của website. */

defined('ABSPATH') || exit;

function remove_wp_version_strings($src, $handle = '')
{
    // Giữ filemtime để trình duyệt nhận cập nhật JS tương tác.
    if (in_array($handle, array('cvn-interaction-states', 'cvn-navigation-behavior'), true)) {
        return $src;
    }

    // Giữ cache-busting ổn định, tránh nối query string sai dạng ?v=12 sau URL đã có query.
    $src = remove_query_arg('ver', $src);
    return add_query_arg('v', '12', $src);
}
add_filter('style_loader_src', 'remove_wp_version_strings', 20, 2);
add_filter('script_loader_src', 'remove_wp_version_strings', 20, 2);
