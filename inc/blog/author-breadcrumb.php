<?php

/** Hiển thị breadcrumb sau header trên trang tác giả. */

defined('ABSPATH') || exit;

add_action('flatsome_after_header', 'cvn_show_author_breadcrumb_after_header', 6);

function cvn_show_author_breadcrumb_after_header()
{
    if (!is_author() || !function_exists('ishen_shared_get_breadcrumb_html')) {
        return;
    }

    $author = get_queried_object();
    if (!$author instanceof WP_User) {
        return;
    }

    $breadcrumb = ishen_shared_get_breadcrumb_html(array(
        'context' => 'author',
    ));

    if ($breadcrumb !== '') {
        echo '<div class="section-1794470000800"><div class="container">' . $breadcrumb . '</div></div>';
    }
}
