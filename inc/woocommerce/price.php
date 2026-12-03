<?php

/** Hiển thị liên hệ khi sản phẩm chưa có giá bán. */

defined('ABSPATH') || exit;

// Sản phẩm giá 0 hoặc chưa nhập giá luôn hiển thị "Liên hệ".
// Không render UX Block trong filter giá vì filter này có thể chạy nhiều lần/request.
function chowordpress_wc_custom_get_price_html($price, $product)
{
    if (!$product instanceof WC_Product) {
        return $price;
    }

    $raw_price = $product->get_price();

    if ($raw_price === '' || (float) $raw_price <= 0) {
        $price = '<span class="lienhe"><a href="' . esc_url(home_url('/lien-he/')) . '">' . esc_html__('Liên hệ', 'woocommerce') . '</a></span>';
    }

    return $price;
}
add_filter('woocommerce_get_price_html', 'chowordpress_wc_custom_get_price_html', 10, 2);
