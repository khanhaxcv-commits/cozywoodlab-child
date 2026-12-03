<?php

/** Đồng bộ breadcrumb tác giả hiển thị và schema BreadcrumbList của Rank Math. */

defined('ABSPATH') || exit;

add_filter('rank_math/frontend/breadcrumb/items', 'cvn_author_breadcrumb_items');

function cvn_author_breadcrumb_items($items)
{
    if (!is_author()) {
        return $items;
    }

    $author = get_queried_object();
    if (!$author instanceof WP_User) {
        return $items;
    }

    foreach ($items as &$item) {
        // Mục tác giả của Rank Math thiếu URL; mục phân trang được ẩn khỏi schema.
        if (empty($item[1]) && empty($item['hide_in_schema'])) {
            $item[0] = 'Tác giả: ' . $author->display_name;
            $item[1] = get_author_posts_url($author->ID);
            break;
        }
    }
    unset($item);

    return $items;
}
