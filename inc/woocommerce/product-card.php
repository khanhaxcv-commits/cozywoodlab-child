<?php

/** Thẻ sản phẩm dùng chung (Shop, danh mục, trang chủ, sản phẩm liên quan). */

defined('ABSPATH') || exit;

// Khung nút trên ảnh chỉ còn nút "Add to cart" của child theme.
add_filter('flatsome_product_box_actions_classes', 'cvn_product_card_actions_classes');
function cvn_product_card_actions_classes()
{
    return array('div-1796495816866');
}

/**
 * Nút "Add to cart" hiện trên ảnh khi hover (luôn hiện dưới 850px).
 * Sản phẩm có biến thể dẫn tới trang chi tiết để chọn size.
 */
add_action('flatsome_product_box_actions', 'cvn_product_card_add_to_cart', 5);
function cvn_product_card_add_to_cart()
{
    global $product;

    if (!$product instanceof WC_Product) {
        return;
    }

    $can_buy = $product->is_purchasable() && $product->is_in_stock();
    $classes = array(
        'a-1796495816865',
        'product_type_' . $product->get_type(),
        $can_buy ? 'add_to_cart_button' : '',
        $can_buy && $product->supports('ajax_add_to_cart') ? 'ajax_add_to_cart' : '',
    );

    woocommerce_template_loop_add_to_cart(array('class' => implode(' ', array_filter($classes))));
}

add_filter('woocommerce_product_add_to_cart_text', 'cvn_product_card_add_to_cart_text', 10, 2);
function cvn_product_card_add_to_cart_text($text, $product)
{
    return $product instanceof WC_Product && $product->is_purchasable() && $product->is_in_stock()
        ? 'Add to cart' : $text;
}
