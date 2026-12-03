<?php

/** Ảnh đại diện, tiêu đề và breadcrumb đầu bài viết. */

defined('ABSPATH') || exit;

add_action('flatsome_before_blog', 'cvn_render_single_post_header', 20);
function cvn_render_single_post_header()
{
    if (!is_singular('post')) {
        return;
    }

    $post_id = get_queried_object_id();
    $thumbnail_html = get_the_post_thumbnail($post_id, 'large', array('loading' => 'eager'));
    $thumbnail_url = get_the_post_thumbnail_url($post_id, 'full') ?: cvn_get_default_post_thumbnail_url();
    $hero_class = $thumbnail_html !== '' ? 'cvn-single-hero' : 'cvn-single-hero cvn-single-hero--no-image';

    ob_start();
    if (function_exists('ishen_shared_single_post_breadcrumb')) {
        ishen_shared_single_post_breadcrumb();
    }
    $breadcrumb_html = trim(ob_get_clean());
    get_template_part('template-parts/posts/single-header', null, array(
        'breadcrumb_html' => $breadcrumb_html,
        'hero_class' => $hero_class,
        'thumbnail_html' => $thumbnail_html,
        'thumbnail_url' => $thumbnail_url,
    ));
}
