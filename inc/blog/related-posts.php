<?php

/** Shortcode bài viết cùng chuyên mục. */

defined('ABSPATH') || exit;

// bài cùng chuyên mục
// bài cùng chuyên mục có hình - flatsome.xyz
add_shortcode('baicungchuyenmuc', 'show_baicungchuyenmuc');
function show_baicungchuyenmuc()
{
    $categories = get_the_category(get_the_ID());
    if (empty($categories)) {
        return '';
    }

    $category_ids = wp_list_pluck($categories, 'term_id');
    $related_query = new WP_Query(array(
        'category__in' => $category_ids,
        'post__not_in' => array(get_the_ID()),
        'posts_per_page' => 6,
        'ignore_sticky_posts' => true,
        'no_found_rows'          => true,
        'update_post_meta_cache' => true,
        'update_post_term_cache' => false,
    ));

    if (!$related_query->have_posts()) {
        return '';
    }

    ob_start();
    get_template_part('template-parts/posts/related-posts', null, array('related_query' => $related_query));
    wp_reset_postdata();

    return ob_get_clean();
}
