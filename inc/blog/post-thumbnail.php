<?php

/** Ảnh thay thế khi bài viết chưa có ảnh đại diện. */
defined('ABSPATH') || exit;

function cvn_get_default_post_thumbnail_url()
{
    $uploads = wp_get_upload_dir();

    return trailingslashit($uploads['baseurl']) . '2026/08/doi-ngu-cong-ty-cp-copiers-viet-nam.jpg';
}

function cvn_post_thumbnail_fallback($html, $post_id, $thumbnail_id, $size, $attr)
{
    if ($html !== '' || is_admin() || get_post_type($post_id) !== 'post') {
        return $html;
    }

    // Chỉ tìm attachment một lần/request, kể cả khi danh sách có nhiều bài thiếu ảnh.
    static $fallback_id = null;
    if ($fallback_id === null) {
        $fallback_id = attachment_url_to_postid(cvn_get_default_post_thumbnail_url());
    }

    $size_class = is_array($size) ? implode('x', array_map('absint', $size)) : sanitize_html_class($size);
    $attr = wp_parse_args($attr, array(
        'class' => 'attachment-' . $size_class . ' size-' . $size_class . ' wp-post-image',
        'alt' => get_the_title($post_id),
    ));

    if ($fallback_id) {
        $fallback_html = wp_get_attachment_image($fallback_id, $size, false, $attr);
        if ($fallback_html !== '') {
            return $fallback_html;
        }
    }

    // URL vẫn dùng được nếu file còn trên máy chủ nhưng attachment chưa có trong Media.
    $loading = isset($attr['loading']) && $attr['loading'] === 'eager' ? 'eager' : 'lazy';

    return sprintf(
        '<img width="2048" height="1152" src="%s" class="%s" alt="%s" loading="%s" decoding="async">',
        esc_url(cvn_get_default_post_thumbnail_url()),
        esc_attr($attr['class']),
        esc_attr($attr['alt']),
        esc_attr($loading)
    );
}
add_filter('post_thumbnail_html', 'cvn_post_thumbnail_fallback', 10, 5);
