<?php

/** Nạp trình chọn ảnh cho banner danh mục bài viết trong quản trị. */

defined('ABSPATH') || exit;

add_action('admin_enqueue_scripts', 'cvn_enqueue_post_cat_banner_image_admin');

function cvn_enqueue_post_cat_banner_image_admin($hook)
{
    if (!in_array($hook, array('edit-tags.php', 'term.php'), true)) {
        return;
    }

    $screen = get_current_screen();
    if (!$screen || $screen->taxonomy !== 'category') {
        return;
    }

    wp_enqueue_media();
    $file = '/assets/js/admin/post-category-banner.js';
    $path = get_stylesheet_directory() . $file;
    if (file_exists($path)) {
        wp_enqueue_script('cvn-post-category-banner', get_stylesheet_directory_uri() . $file, array('jquery', 'media-views'), filemtime($path), true);
    }
}
