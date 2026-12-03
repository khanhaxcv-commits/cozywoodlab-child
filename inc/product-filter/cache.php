<?php

/**
 * Quản lý cache của bộ lọc sản phẩm.
 */

defined('ABSPATH') || exit;

/**
 * Lấy phiên bản cache của các lựa chọn bộ lọc động.
 *
 * @return int
 */
function product_filter_get_cache_version()
{
    return max(1, (int) get_option('product_filter_cache_version', 1));
}

/**
 * Tăng phiên bản để vô hiệu hóa cache sau khi sản phẩm hoặc term thay đổi.
 */
function product_filter_bump_cache_version()
{
    static $bumped = false;

    if ($bumped) {
        return;
    }

    update_option(
        'product_filter_cache_version',
        product_filter_get_cache_version() + 1,
        false
    );

    $bumped = true;
}

/**
 * Đồng bộ cache bộ lọc khi sản phẩm hoặc attribute thay đổi.
 */
function product_filter_maybe_bump_product_cache($post_id)
{
    if (get_post_type((int) $post_id) === 'product') {
        product_filter_bump_cache_version();
    }
}
add_action('save_post_product', 'product_filter_maybe_bump_product_cache', 10, 1);
add_action('before_delete_post', 'product_filter_maybe_bump_product_cache', 10, 1);

function product_filter_maybe_bump_term_cache($object_id, $terms, $tt_ids, $taxonomy)
{
    unset($terms, $tt_ids);

    if (get_post_type((int) $object_id) === 'product'
        && ($taxonomy === 'product_cat' || $taxonomy === 'product_visibility' || strpos($taxonomy, 'pa_') === 0)
    ) {
        product_filter_bump_cache_version();
    }
}
add_action('set_object_terms', 'product_filter_maybe_bump_term_cache', 10, 4);

function product_filter_maybe_bump_changed_term_cache($term_id, $tt_id, $taxonomy)
{
    unset($term_id, $tt_id);

    if ($taxonomy === 'product_cat' || strpos((string) $taxonomy, 'pa_') === 0) {
        product_filter_bump_cache_version();
    }
}
add_action('created_term', 'product_filter_maybe_bump_changed_term_cache', 10, 3);
add_action('edited_term', 'product_filter_maybe_bump_changed_term_cache', 10, 3);
add_action('delete_term', 'product_filter_maybe_bump_changed_term_cache', 10, 3);

