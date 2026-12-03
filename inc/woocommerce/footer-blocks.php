<?php

/** UX Block cuối trang sản phẩm và danh mục. */

defined('ABSPATH') || exit;

add_action('truoc_footer_wrapper', 'hien_thi_blocks_theo_dieu_kien', 5);

function hien_thi_blocks_theo_dieu_kien()
{
    if (!is_product() && !is_product_category())
        return;

    $terms = [];

    // Lấy danh mục hiện tại
    if (is_product_category()) {
        $terms[] = get_queried_object();
    } elseif (is_product()) {
        $terms = get_the_terms(get_the_ID(), 'product_cat');
    }

    if ($terms && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            if (kiem_tra_slug_hoac_cha($term, 'cho-thue-may-photocopy')) {
                echo do_shortcode('[block id="ban-muon-thue-may-photo"]');
                break;
            }
        }
    }

    // Luôn hiển thị nếu là trang sản phẩm hoặc danh mục sản phẩm
    echo do_shortcode('[block id="hinh-anh-thuc-the-feeback"]');
}

function kiem_tra_slug_hoac_cha($term, $target_slug)
{
    while ($term) {
        if ($term->slug === $target_slug)
            return true;
        $term = $term->parent ? get_term($term->parent, 'product_cat') : null;
    }
    return false;
}
