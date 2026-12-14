<?php

/**
 * Giỏ hàng và thanh toán theo web gốc: banner chung, không mã giảm giá,
 * form thanh toán gọn (Full name, địa chỉ, điện thoại, email không bắt buộc).
 */

defined('ABSPATH') || exit;

// Web gốc không dùng mã giảm giá ở giỏ hàng và thanh toán.
add_filter('woocommerce_coupons_enabled', '__return_false');
add_filter('woocommerce_enable_order_notes_field', '__return_false');
// Giao hàng theo địa chỉ thanh toán, không có khối "Ship to a different address".
add_filter('woocommerce_cart_needs_shipping_address', '__return_false');
add_filter('woocommerce_checkout_fields', 'cvn_checkout_fields');
// Tên biến thể không kèm size; size hiện thành dòng "Size: S" dưới tên như web gốc.
add_filter('woocommerce_product_variation_title_include_attributes', '__return_false');
add_filter('woocommerce_cart_item_remove_link', 'cvn_cart_item_remove_icon');
add_filter('gettext_woocommerce', 'cvn_cart_checkout_texts', 10, 2);
add_action('wp', 'cvn_register_cart_checkout_hooks');

function cvn_register_cart_checkout_hooks()
{
    if (!is_cart() && !is_checkout()) {
        return;
    }

    remove_action('woocommerce_cart_actions', 'flatsome_continue_shopping', 10);
    remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10);
}

function cvn_render_cart_checkout_banner()
{
    if (is_cart()) {
        $title = 'Cart';
    } elseif (is_wc_endpoint_url('order-received')) {
        $title = 'Order Complete';
    } else {
        $title = 'Checkout';
    }

    get_template_part('template-parts/components/archive-banner', null, array(
        'title' => $title,
        'breadcrumb' => function_exists('ishen_shared_get_breadcrumb_html')
            ? ishen_shared_get_breadcrumb_html(array('items' => array(array('Home', home_url('/')), array($title, ''))))
            : '',
    ));
}

/**
 * @param array $fields Trường thanh toán của WooCommerce.
 * @return array
 */
function cvn_checkout_fields($fields)
{
    foreach (array('billing_last_name', 'billing_company', 'billing_address_2') as $key) {
        unset($fields['billing'][$key]);
    }

    if (isset($fields['billing']['billing_first_name'])) {
        $fields['billing']['billing_first_name']['label'] = 'Full name';
        $fields['billing']['billing_first_name']['class'] = array('form-row-wide');
        $fields['billing']['billing_first_name']['autocomplete'] = 'name';
    }

    if (isset($fields['billing']['billing_email'])) {
        $fields['billing']['billing_email']['required'] = false;
    }

    return $fields;
}

/** Nút xóa sản phẩm trong giỏ dùng icon thùng rác như web gốc. */
function cvn_cart_item_remove_icon($link)
{
    return str_replace('>&times;</a>', '><i class="fa-light fa-trash-can" aria-hidden="true"></i></a>', $link);
}

/**
 * @param string $translation Chuỗi đã dịch.
 * @param string $text        Chuỗi gốc.
 * @return string
 */
function cvn_cart_checkout_texts($translation, $text)
{
    switch ($text) {
        case 'Cart totals':
            return 'Cart Total';
        case 'Proceed to checkout':
            return 'Check Out';
    }

    return $translation;
}
