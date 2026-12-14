<?php

/** Hiển thị dải breadcrumb sau header trên các trang tĩnh. */

defined('ABSPATH') || exit;

add_action('flatsome_after_header', 'cvn_show_page_breadcrumb_after_header', 6);

function cvn_show_page_breadcrumb_after_header()
{
    if (!is_page() || is_front_page() || !function_exists('ishen_shared_get_breadcrumb_html')) {
        return;
    }

    // Giỏ hàng, thanh toán, tài khoản đã có tiêu đề/bước riêng của Flatsome.
    if (function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page())) {
        return;
    }

    $breadcrumb = ishen_shared_get_breadcrumb_html(array(
        'context' => 'page',
    ));

    if ($breadcrumb !== '') {
        echo '<div class="div-1796492647946"><div class="container">' . $breadcrumb . '</div></div>';
    }
}
