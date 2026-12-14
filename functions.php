<?php

defined('ABSPATH') || exit;

/**
 * Nạp các thành phần mở rộng của child theme.
 *
 * Giữ functions.php gọn và cho phép bổ sung module mới trong tương lai.
 */
$theme_includes = array(
    'inc/shared/bootstrap.php',
    'inc/rewrite/bootstrap.php',
    'inc/admin/bootstrap.php',
    'inc/assets/bootstrap.php',
    'inc/modules/bootstrap.php',
    'inc/integrations/bootstrap.php',
);

$woocommerce_is_active = class_exists('WooCommerce');

if ($woocommerce_is_active) {
    $theme_includes[] = 'inc/woocommerce/bootstrap.php';
    // $theme_includes[] = 'inc/product-filter/bootstrap.php';
}

// Giữ thứ tự callback trên hook wp: WooCommerce trước phần bố cục blog.
$theme_includes[] = 'inc/blog/bootstrap.php';
$theme_includes[] = 'inc/pages/bootstrap.php';

// Nạp cuối để gỡ đúng các hook migration sau khi các nhóm đã đăng ký xong.
$theme_includes[] = 'inc/cleanup/bootstrap.php';

foreach ($theme_includes as $theme_include) {
    $theme_file = get_stylesheet_directory() . '/' . $theme_include;

    if (file_exists($theme_file)) {
        require_once $theme_file;
    }
}
