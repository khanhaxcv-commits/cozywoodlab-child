<?php

/** Nạp các module WooCommerce của child theme. */

defined('ABSPATH') || exit;

$woocommerce_modules = array(
    'subcategory-shortcode.php',
    'archive-description.php',
    'primary-category.php',
    'single-product.php',
    'quick-buy.php',
    'checkout-fields.php',
    'price.php',
    'ratings.php',
    'product-tabs.php',
    'footer-blocks.php',
    'catalog-ordering.php',
    'category-block.php',
    'category-header.php',
);

foreach ($woocommerce_modules as $woocommerce_module) {
    $woocommerce_module_file = __DIR__ . '/' . $woocommerce_module;

    if (file_exists($woocommerce_module_file)) {
        require_once $woocommerce_module_file;
    }
}
