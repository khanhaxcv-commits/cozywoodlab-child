<?php

/** Hiển thị giá: liên hệ khi chưa có giá, giá thấp nhất cho sản phẩm có biến thể. */

defined('ABSPATH') || exit;

// Sản phẩm giá 0 hoặc chưa nhập giá hiển thị liên kết "Contact us" tới trang Contact.
// Không render UX Block trong filter giá vì filter này có thể chạy nhiều lần/request.
function cvn_wc_custom_get_price_html($price, $product)
{
    if (!$product instanceof WC_Product) {
        return $price;
    }

    $raw_price = $product->get_price();

    if ($raw_price === '' || (float) $raw_price <= 0) {
        $contact_page = get_page_by_path('contact');
        $contact_url = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
        $price = '<span class="lienhe"><a href="' . esc_url($contact_url) . '">' . esc_html__('Contact us', 'woocommerce') . '</a></span>';
    }

    return $price;
}
add_filter('woocommerce_get_price_html', 'cvn_wc_custom_get_price_html', 10, 2);

/**
 * Sản phẩm có biến thể hiển thị giá biến thể rẻ nhất kèm giá gốc gạch ngang
 * như trang gốc, thay cho khoảng giá "thấp nhất – cao nhất".
 */
function cvn_wc_variable_lowest_price_html($price, $product)
{
    $min_price = $product->get_variation_price('min', true);
    if ($min_price === '' || (float) $min_price <= 0) {
        return $price;
    }

    $min_regular = $product->get_variation_regular_price('min', true);
    if ($min_regular !== '' && (float) $min_regular > (float) $min_price) {
        return wc_format_sale_price($min_regular, $min_price) . $product->get_price_suffix();
    }

    return wc_price($min_price) . $product->get_price_suffix();
}
add_filter('woocommerce_variable_price_html', 'cvn_wc_variable_lowest_price_html', 10, 2);
