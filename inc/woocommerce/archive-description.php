<?php

/** Đặt mô tả Shop và danh mục dưới danh sách sản phẩm. */

defined('ABSPATH') || exit;

/**
 * Đẩy mô tả danh mục sản phẩm và mô tả shop page xuống dưới danh sách sản phẩm
 */
add_action('wp', 'custom_move_wc_archive_description_to_bottom');

function custom_move_wc_archive_description_to_bottom()
{

    if (! is_shop() && ! is_product_category() && ! is_product_tag()) {
        return;
    }

    remove_action('woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10);
    remove_action('woocommerce_archive_description', 'woocommerce_product_archive_description', 10);

    add_action('woocommerce_after_shop_loop', 'woocommerce_taxonomy_archive_description', 20);
    add_action('woocommerce_after_shop_loop', 'woocommerce_product_archive_description', 20);
}
