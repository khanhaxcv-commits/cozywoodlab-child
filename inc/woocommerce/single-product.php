<?php

/** Thông tin và các hook trên trang chi tiết sản phẩm. */

defined('ABSPATH') || exit;

// Single product: bo mo ta ngan mac dinh trong summary de dung noi dung tu UX Block ben duoi.
add_action('wp', 'copiersvn_remove_single_product_short_description');
function copiersvn_remove_single_product_short_description()
{
    if (is_product()) {
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
    }
}

add_action('woocommerce_single_product_summary', 'idc_add_vat_note_below_price', 11);

function idc_add_vat_note_below_price()
{
    echo '<p class="idc-vat-note"><i>( Giá chưa gồm VAT )</i></p>';
}
// 

//
// add hook - gọi lại vào page sản phảm 
add_action('woocommerce_before_add_to_cart_form', 'copiersvn_add_block_before_add_to_cart');

function copiersvn_add_block_before_add_to_cart()
{
    echo do_shortcode('[block id="block-after-product-price"]');
}


add_action('wp', 'replace_flatsome_share_with_shortcode');
function replace_flatsome_share_with_shortcode()
{
    if (is_product()) {
        // 1. Remove default share icons
        remove_action('woocommerce_share', 'flatsome_product_share', 10);

        // 2. Add our shortcode instead
        // add_action('woocommerce_share', 'add_custom_call_back_shortcode');
    }
}

// Doi chu nut Add to cart o trang chi tiet san pham.
add_filter('woocommerce_product_single_add_to_cart_text', 'copiersvn_single_add_to_cart_text');

function copiersvn_single_add_to_cart_text()
{
    return 'Thêm vào giỏ';
}

//
function bdv_display_sku_after_price()
{
    global $product;

    // Kiểm tra xem $product có phải là đối tượng sản phẩm và có tồn tại không
    if (!is_a($product, 'WC_Product')) {
        return;
    }

    $sku = $product->get_sku();

    // Nếu sản phẩm có SKU, hiển thị nó
    if (!empty($sku)) {
        // Thêm class 'product-sku-after-price' để có thể tùy chỉnh CSS
        echo '<div class="product-sku-after-price"> <span>Mã sản phẩm: </span>' . esc_html($sku) . '</div>';
    }
}
// Hook vào woocommerce_single_product_summary
// Giá sản phẩm có độ ưu tiên là 10, mô tả ngắn là 20.
// Chúng ta chọn 15 để chen vào giữa.
add_action('woocommerce_single_product_summary', 'bdv_display_sku_after_price', 6);
