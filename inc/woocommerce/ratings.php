<?php

/** Số sao hiển thị trong danh sách sản phẩm. */

defined('ABSPATH') || exit;

// thêm đánh giá - sao cho Sp
add_filter('woocommerce_product_get_rating_html', 'loop_product_get_rating_html', 100, 3);
//add_action( 'woocommerce_after_shop_loop_item_title', 'loop_product_get_rating_html', 10 );
function loop_product_get_rating_html($html, $rating)
{
    if (!is_product()) {
        global $product;
        if (0 < $rating) {
            // Nếu có đánh giá, hiển thị sao và bỏ số lượng đánh giá
            $html = '<div class="container-rating"><div class="star-rating">';
            $html .= wc_get_star_rating_html($rating, 0); // 0 được sử dụng để không hiển thị số lượng đánh giá
            $html .= '</div></div>';
        } else {
            // Nếu không có đánh giá, hiển thị sao với 0 đánh giá
            $html = '<div class="container-rating"><div class="star-rating">';
            $html .= wc_get_star_rating_html($rating, 0); // Hiển thị sao mà không có đánh giá nào
            $html .= '</div></div>';
        }
    }
    return $html;
}
