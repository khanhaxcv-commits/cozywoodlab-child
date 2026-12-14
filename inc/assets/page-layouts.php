<?php

defined('ABSPATH') || exit;

/**
 * Cấu hình dùng chung cho trình sửa trang và trình nạp CSS/JS.
 *
 * Ví dụ thêm một bộ giao diện có nhiều file vào mảng bên dưới:
 *
 * 'service-demo' => array(
 *     'label' => 'Dịch vụ mẫu',
 *     'styles' => array(
 *         'cvn-service-demo' => '/assets/css/pages/service-demo.css',
 *         'cvn-service-demo-form' => '/assets/css/pages/service-demo-form.css',
 *     ),
 *     'scripts' => array(
 *         'cvn-service-demo-gallery' => '/assets/js/pages/service-demo-gallery.js',
 *         'cvn-service-demo-form' => '/assets/js/pages/service-demo-form.js',
 *     ),
 * ),
 *
 * Dùng key bộ giao diện cố định. Tạo các file trước, rồi chọn bộ tương ứng
 * trong mục Bộ giao diện của trang. Mỗi file là một cặp handle => đường dẫn
 * tính từ gốc child theme. Dùng handle riêng cho từng file trong cùng loại CSS hoặc JS.
 *
 * Loader duyệt từng mảng theo thứ tự khai báo. Bỏ 'scripts' nếu trang chỉ cần CSS,
 * hoặc dùng 'styles' => array() nếu trang chỉ cần JS. Nếu một script phụ thuộc
 * script khác, khai báo dependency khi enqueue để WordPress bảo đảm thứ tự tải.
 */
function cvn_site_get_page_layouts()
{
    return array(
        'home' => array(
            'label' => 'Trang chủ',
            'styles' => array('cvn-home' => '/assets/css/pages/home.css'),
        ),
        'about' => array(
            'label' => 'Giới thiệu',
            'styles' => array('cvn-about' => '/assets/css/pages/about.css'),
        ),
        'contact' => array(
            'label' => 'Liên hệ',
            'styles' => array('cvn-contact' => '/assets/css/pages/contact.css'),
        ),
        'store-policies' => array(
            'label' => 'Chính sách cửa hàng',
            'styles' => array('cvn-store-policies' => '/assets/css/pages/store-policies.css'),
        ),
    );
}

function cvn_site_get_current_page_layout()
{
    if (!is_page()) {
        return '';
    }

    return get_post_meta(get_queried_object_id(), '_cvn_layout_key', true);
}

function cvn_site_enqueue_page_layout()
{
    $layout_key = cvn_site_get_current_page_layout();
    $layouts = cvn_site_get_page_layouts();
    $layout = is_string($layout_key) ? ($layouts[$layout_key] ?? null) : null;
    if (!$layout) {
        return;
    }

    foreach ($layout['styles'] as $handle => $file) {
        cvn_enqueue_theme_asset($handle, $file);
    }

    foreach ($layout['scripts'] ?? array() as $handle => $file) {
        if (cvn_enqueue_theme_asset($handle, $file, 'script') && isset($layout['localize'])) {
            $layout['localize']($handle);
        }
    }
}
