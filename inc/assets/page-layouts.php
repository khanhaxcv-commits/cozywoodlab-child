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
        'copier-rental' => array(
            'label' => 'Cho thuê máy photocopy',
            'styles' => array('cvn-rental' => '/assets/css/pages/rental.css'),
        ),
        'printer-rental' => array(
            'label' => 'Cho thuê máy in',
            'styles' => array('cvn-cho-thue-may-in' => '/assets/css/pages/cho-thue-may-in.css'),
            'scripts' => array('cvn-cho-thue-may-in-js' => '/assets/js/pages/cho-thue-may-in.js'),
            'localize' => static function ($handle) {
                wp_localize_script($handle, 'cvnRentalSpecs', array(
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                ));
            },
        ),
        'scanner-rental' => array(
            'label' => 'Cho thuê máy scan',
            'styles' => array('cvn-cho-thue-may-scan' => '/assets/css/pages/cho-thue-may-scan.css'),
        ),
        'computer-rental' => array(
            'label' => 'Cho thuê laptop, máy tính',
            'styles' => array('cvn-cho-thue-laptop-may-tinh' => '/assets/css/pages/cho-thue-laptop-may-tinh.css'),
        ),
        'repair-service' => array(
            'label' => 'Sửa chữa máy photocopy, máy in',
            'styles' => array('cvn-dich-vu' => '/assets/css/pages/service.css'),
        ),
        'printer-refill' => array(
            'label' => 'Bơm mực máy in',
            'styles' => array('cvn-printer-refill' => '/assets/css/pages/printer-refill.css'),
        ),
        'returns' => array(
            'label' => 'Đổi trả hàng',
            'styles' => array('cvn-doi-hang' => '/assets/css/pages/doi-hang.css'),
        ),
        'privacy' => array(
            'label' => 'Thông tin bảo mật',
            'styles' => array('cvn-info-security' => '/assets/css/pages/info-security.css'),
        ),
        'consulting' => array(
            'label' => 'Tư vấn giải pháp',
            'styles' => array('cvn-tu-van-giai-phap' => '/assets/css/pages/tu-van-giai-phap.css'),
        ),
        'purchase-policy' => array(
            'label' => 'Chính sách mua hàng',
            'styles' => array('cvn-chinh-sach-mua-hang' => '/assets/css/pages/chinh-sach-mua-hang.css'),
        ),
        'recruitment' => array(
            'label' => 'Tuyển dụng',
            'styles' => array('cvn-tuyen-dung' => '/assets/css/pages/tuyen-dung.css'),
            'scripts' => array('cvn-tuyen-dung-js' => '/assets/js/pages/tuyen-dung.js'),
        ),
        'contact' => array(
            'label' => 'Liên hệ',
            'styles' => array('cvn-contact' => '/assets/css/pages/contact.css'),
        ),
        'about' => array(
            'label' => 'Giới thiệu',
            'styles' => array('cvn-about' => '/assets/css/pages/about.css'),
            'scripts' => array('cvn-about-js' => '/assets/js/pages/about.js'),
        ),
        'office-repair' => array(
            'label' => 'Sửa chữa và bảo trì thiết bị văn phòng',
            'styles' => array('cvn-office-repair' => '/assets/css/pages/office-repair.css'),
        ),
        'office-rental' => array(
            'label' => 'Tổng hợp cho thuê thiết bị văn phòng',
            'styles' => array('cvn-office-rental' => '/assets/css/pages/office-rental.css'),
            'scripts' => array('cvn-office-rental' => '/assets/js/pages/office-rental.js'),
        ),
        'printer-repair' => array(
            'label' => 'Sửa chữa máy in',
            'styles' => array('cvn-printer-repair' => '/assets/css/pages/printer-repair.css'),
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
