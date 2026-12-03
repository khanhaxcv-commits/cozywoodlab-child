<?php

/** Dọn định dạng tự động và thông tin generator mặc định của WordPress. */

defined('ABSPATH') || exit;

add_action('init', function () {
    remove_filter('the_content', 'wpautop');
    remove_filter('the_excerpt', 'wpautop');
    remove_filter('comment_text', 'wpautop', 30);
});

remove_action('wp_head', 'wp_generator');

/**
 * SECURITY: Đã loại bỏ khối "Encrypted File Editor" từng nằm cuối file.
 * Không đặt file manager/backdoor chạy trực tiếp trong functions.php.
 */
