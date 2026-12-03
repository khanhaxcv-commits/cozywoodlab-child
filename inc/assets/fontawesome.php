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

/**
 * Đổi icon trong HTML shortcode ở đầu bài, giữ nguyên liên kết và hành vi form.
 * Logo mạng xã hội dùng Font Awesome Brands đang được website nạp sẵn.
 */
function cvn_single_post_fontawesome_icons($html)
{
    $icons = array(
        'icon-whatsapp' => array('fa-brands', 'fa-whatsapp'),
        'icon-facebook' => array('fa-brands', 'fa-facebook-f'),
        'icon-twitter' => array('fa-brands', 'fa-twitter'),
        'icon-pinterest' => array('fa-brands', 'fa-pinterest-p'),
        'icon-linkedin' => array('fa-brands', 'fa-linkedin-in'),
        'icon-envelop' => array('fa-classic', 'fa-light', 'fa-envelope'),
        'ri-phone-line' => array('fa-classic', 'fa-light', 'fa-phone'),
        'ri-git-repository-private-fill' => array('fa-classic', 'fa-light', 'fa-lock-keyhole'),
    );
    $processor = new WP_HTML_Tag_Processor($html);

    while ($processor->next_tag('I')) {
        foreach ($icons as $original => $replacement) {
            if (!$processor->has_class($original)) {
                continue;
            }

            $processor->remove_class($original);
            foreach ($replacement as $class_name) {
                $processor->add_class($class_name);
            }
            break;
        }
    }

    return $processor->get_updated_html();
}

