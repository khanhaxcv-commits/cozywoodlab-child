<?php

/** Tab thông số kỹ thuật và tài liệu sản phẩm. */

defined('ABSPATH') || exit;

// Thêm 3 tabs và Remove tab Reviews
add_filter('woocommerce_product_tabs', 'woo_add_custom_tabs');
function woo_add_custom_tabs($tabs)
{

    // Xóa tab Đánh giá
    //unset( $tabs['reviews'] ); 

    // Thêm tab THÔNG SỐ KỸ THUẬT
    $tabs['tab_details'] = array(
        'title' => __('Thông số kỹ thuật', 'text-domain'),
        'priority' => 20,
        'callback' => 'woo_custom_tab_details_content'
    );

    // Thêm tab CHẾ ĐỘ BẢO HÀNH
    // $tabs['tab_usage'] = array(
    //     'title' => __('Chế độ bảo hành', 'text-domain'),
    //     'priority' => 21,
    //     'callback' => 'woo_custom_tab_usage_content'
    // );

    // Thêm tab TÀI LIỆU-DOWNLOAD DRIVER
    $tabs['tab_video'] = array(
        'title' => __('Tài liệu download ', 'text-domain'),
        'priority' => 22,
        'callback' => 'woo_custom_tab_video_content'
    );

    return $tabs;
}

function get_field_thong_so()
{

    // Nếu plugin ACF chưa bật / chưa load thì không cho website bị lỗi trắng trang
    if (! function_exists('get_field')) {
        echo 'Chưa cập nhật';
        return;
    }

    $field = get_field('thong_so');

    if (! empty($field)) {
        echo wp_kses_post($field);
    } else {
        echo 'Chưa cập nhật';
    }
}

function get_field_tai_lieu()
{
    if (!function_exists('get_field')) {
        echo 'Chưa cập nhật';
        return;
    }

    $field = get_field('tai_lieu');

    if (!empty($field)) {
        echo wp_kses_post($field);
    } else {
        echo 'Chưa cập nhật';
    }
}
function woo_custom_tab_details_content()
{
    // Nội dung bạn muốn hiển thị trong tab này
    echo '<p>THÔNG SỐ KỸ THUẬT</p>';
    echo '<p>';
    echo get_field_thong_so();
    echo '</p>';
}

// Hàm callback cho tab cam kết từ chúng tôi
// function woo_custom_tab_usage_content()
// {
//     // Nội dung bạn muốn hiển thị trong tab này
//     echo '<h2>CHẾ ĐỘ BẢO HÀNH</h2>';
//     echo '<p>';
//     echo do_shortcode('[block id="bao-hanh"]');
//     echo '</p>';
// }

// Hàm callback cho tab Bảo hành - Đổi trả
function woo_custom_tab_video_content()
{
    // Nội dung bạn muốn hiển thị trong tab này
    echo '<p>TÀI LIỆU - DOWNLOAD DRIVER</p>';
    echo '<p>';
    echo get_field_tai_lieu();
    echo '</p>';
}
