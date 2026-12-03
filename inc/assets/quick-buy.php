<?php

/** Nạp tài nguyên đúng lúc nút mua ngay xuất hiện, kể cả trong shortcode sản phẩm. */

defined('ABSPATH') || exit;

function cvn_site_enqueue_quick_buy_assets()
{
    $file = '/assets/css/components/quick-buy.css';
    $path = get_stylesheet_directory() . $file;
    if (file_exists($path)) {
        wp_enqueue_style('cvn-quick-buy', get_stylesheet_directory_uri() . $file, array(), filemtime($path));
        // Hook render có thể chạy sau wp_head; in stylesheet tại đúng vị trí cũ.
        wp_print_styles('cvn-quick-buy');
    }

    $file = '/assets/js/components/quick-buy.js';
    $path = get_stylesheet_directory() . $file;
    if (file_exists($path)) {
        wp_enqueue_script('cvn-quick-buy', get_stylesheet_directory_uri() . $file, array('jquery'), filemtime($path), true);
    }
}
