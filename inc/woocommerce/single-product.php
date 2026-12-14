<?php

/** Các hook trên trang chi tiết sản phẩm, dựng theo bố cục trang gốc. */

defined('ABSPATH') || exit;

add_action('wp', 'cvn_register_single_product_hooks');
function cvn_register_single_product_hooks()
{
    if (!is_product()) {
        return;
    }

    // Bỏ cụm chia sẻ mặc định của Flatsome.
    remove_action('woocommerce_share', 'flatsome_product_share', 10);

    // Giá đứng trên tên sản phẩm; mô tả ngắn chuyển vào mục "Item Detail" trong form.
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
    add_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 4);

    add_action('woocommerce_before_add_to_cart_quantity', 'cvn_single_product_quantity_open');
    add_action('woocommerce_after_add_to_cart_quantity', 'cvn_single_product_quantity_close');
    add_action('woocommerce_after_add_to_cart_quantity', 'cvn_single_product_item_detail', 20);

    // Dải cam kết dịch vụ tràn hết chiều ngang nên đặt ngoài khung .container của
    // phần tab; sản phẩm liên quan chuyển xuống sau dải này, trong khung riêng.
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
    add_action('woocommerce_after_single_product', 'cvn_single_product_services', 5);
    add_action('woocommerce_after_single_product', 'cvn_single_product_related', 6);
}

/** Nhãn cột chọn biến thể, cùng vai trò với nhãn "Quantity". */
add_action('woocommerce_before_variations_form', 'cvn_single_product_variations_label');
function cvn_single_product_variations_label()
{
    echo '<div class="div-1796495816867">Select an Option</div>';
}

function cvn_single_product_quantity_open()
{
    echo '<div class="div-1796495816868"><div class="div-1796495816867">Quantity</div>';
}

function cvn_single_product_quantity_close()
{
    echo '</div>';
}

function cvn_single_product_item_detail()
{
    global $product;

    if (!$product instanceof WC_Product) {
        return;
    }

    $short_description = apply_filters('woocommerce_short_description', $product->get_short_description());
    if (trim(wp_strip_all_tags($short_description)) === '') {
        return;
    }

    echo '<div class="div-1796495816869"><h3>Item Detail</h3>' . $short_description . '</div>';
}

function cvn_single_product_services()
{
    echo do_shortcode('[block id="product-services"]');
}

function cvn_single_product_related()
{
    echo '<div class="container">';
    woocommerce_output_related_products();
    echo '</div>';
}

/** Tab như trang gốc: "Description" và "Reviews [n]", bỏ tab thông tin bổ sung. */
add_filter('woocommerce_product_tabs', 'cvn_single_product_tabs', 98);
function cvn_single_product_tabs($tabs)
{
    global $product;

    unset($tabs['additional_information']);

    if (isset($tabs['description'])) {
        $tabs['description']['title'] = 'Description';
    }

    if (isset($tabs['reviews']) && $product instanceof WC_Product) {
        $tabs['reviews']['title'] = sprintf('Reviews [%d]', $product->get_review_count());
    }

    return $tabs;
}

add_filter('woocommerce_product_related_products_heading', 'cvn_single_product_related_heading');
function cvn_single_product_related_heading()
{
    return 'Related Products';
}

add_filter('woocommerce_product_single_add_to_cart_text', 'cvn_single_product_add_to_cart_text');
function cvn_single_product_add_to_cart_text()
{
    return 'Add To Cart';
}

/** Ảnh nhỏ trong gallery giữ tỉ lệ 4:3 của ảnh gốc thay vì bản cắt vuông 100x100. */
add_filter('woocommerce_gallery_thumbnail_size', 'cvn_single_product_gallery_thumbnail_size');
function cvn_single_product_gallery_thumbnail_size()
{
    return 'medium';
}
