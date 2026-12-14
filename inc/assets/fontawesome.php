<?php

/**
 * Nạp Font Awesome Pro Light trên toàn bộ giao diện website.
 */

defined('ABSPATH') || exit;

function cvn_enqueue_fontawesome_pro()
{
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();
    $fontawesome_dir = $theme_dir . '/assets/fontawesome-pro-v7';
    $fontawesome_uri = $theme_uri . '/assets/fontawesome-pro-v7';
    $fontawesome_base = $fontawesome_dir . '/css/fontawesome.css';
    $fontawesome_light = $fontawesome_dir . '/css/light.css';

    if (!file_exists($fontawesome_base) || !file_exists($fontawesome_light)) {
        return;
    }

    wp_enqueue_style(
        'fontawesome-pro',
        $fontawesome_uri . '/css/fontawesome.css',
        array(),
        filemtime($fontawesome_base)
    );
    wp_enqueue_style(
        'fontawesome-pro-light',
        $fontawesome_uri . '/css/light.css',
        array('fontawesome-pro'),
        filemtime($fontawesome_light)
    );
}
add_action('wp_enqueue_scripts', 'cvn_enqueue_fontawesome_pro', 39);

