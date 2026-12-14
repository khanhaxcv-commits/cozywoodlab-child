<?php

/**
 * Trang Blog và danh mục bài viết: banner H1 + breadcrumb trên ảnh nền như Shop,
 * 5 bài mỗi trang, cột bài bên trái và sidebar (tìm kiếm, danh mục, bài mới).
 */

defined('ABSPATH') || exit;

add_action('wp', 'cvn_register_blog_archive_hooks', 30);
add_action('pre_get_posts', 'cvn_blog_archive_posts_per_page');

function cvn_is_blog_archive()
{
    return is_home() || is_category();
}

function cvn_register_blog_archive_hooks()
{
    if (!cvn_is_blog_archive()) {
        return;
    }

    add_action('flatsome_after_header', 'cvn_render_blog_archive_banner', 4);
}

/** @param WP_Query $query */
function cvn_blog_archive_posts_per_page($query)
{
    if (is_admin() || !$query->is_main_query() || !($query->is_home() || $query->is_category())) {
        return;
    }

    $query->set('posts_per_page', 5);
}

/** Breadcrumb Home > Blog (> danh mục cha > danh mục) như trang gốc. */
function cvn_get_blog_archive_breadcrumb_items()
{
    $blog_id = (int) get_option('page_for_posts');
    $blog_label = $blog_id ? get_the_title($blog_id) : 'Blog';
    $home = array('Home', home_url('/'));

    if (!is_category()) {
        return array($home, array($blog_label, ''));
    }

    $term_items = function_exists('ishen_shared_get_breadcrumb_items')
        ? ishen_shared_get_breadcrumb_items('post_category', null, '')
        : array(array(single_cat_title('', false), ''));

    return array_merge(
        array($home, array($blog_label, $blog_id ? get_permalink($blog_id) : '')),
        $term_items
    );
}

function cvn_render_blog_archive_banner()
{
    $blog_id = (int) get_option('page_for_posts');

    get_template_part('template-parts/components/archive-banner', null, array(
        'title' => is_category() ? single_cat_title('', false) : ($blog_id ? get_the_title($blog_id) : 'Blog'),
        'breadcrumb' => function_exists('ishen_shared_get_breadcrumb_html')
            ? ishen_shared_get_breadcrumb_html(array('items' => cvn_get_blog_archive_breadcrumb_items()))
            : '',
    ));
}

/**
 * Danh mục chính của bài: ưu tiên danh mục chính của Rank Math.
 *
 * @return WP_Term|null
 */
function cvn_get_post_primary_category($post_id)
{
    $primary_id = (int) get_post_meta($post_id, 'rank_math_primary_category', true);
    $primary = $primary_id ? get_term($primary_id, 'category') : null;
    if ($primary instanceof WP_Term) {
        return $primary;
    }

    $categories = get_the_category($post_id);
    return $categories ? $categories[0] : null;
}
