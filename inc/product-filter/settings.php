<?php

defined('ABSPATH') || exit;

return array(
    /*
    |--------------------------------------------------------------------------
    | Cấu hình chung
    |--------------------------------------------------------------------------
    |
    | query_prefix là tiền tố kỹ thuật trên URL, giữ giống PCN để các link lọc
    | có dạng cs_tinh-trang-may=... và không phụ thuộc tên của dự án.
    |
    */
    'version' => '1.7.0',
    'query_prefix' => 'cs_',

    /*
    |--------------------------------------------------------------------------
    | Bộ lọc mặc định theo loại trang
    |--------------------------------------------------------------------------
    |
    | Chỉ cần thêm, bớt hoặc đổi thứ tự taxonomy tại đây để thay đổi bộ lọc
    | trên Shop và danh mục sản phẩm. Taxonomy phải là global attribute của
    | WooCommerce, ví dụ: pa_thuong-hieu.
    |
    */
    'archives' => array(
        'shop' => array(
            'pa_tinh-trang-may',
            'pa_toc-do-in',
        ),
        'product_category' => array(
            'pa_tinh-trang-may',
            'pa_toc-do-in',
        ),
    ),

    /*
    |--------------------------------------------------------------------------
    | Thứ tự ưu tiên
    |--------------------------------------------------------------------------
    |
    | Taxonomy đứng trước sẽ hiển thị trước. Taxonomy không có trong danh sách
    | này vẫn giữ thứ tự đã khai báo trong archives hoặc override.
    |
    */
    'priority' => array(
        'pa_tinh-trang-may',
        'pa_toc-do-in',
    ),

    /*
    |--------------------------------------------------------------------------
    | Tên hiển thị tùy chỉnh
    |--------------------------------------------------------------------------
    |
    | Dùng khi muốn đổi tên ngoài giao diện mà không đổi tên attribute trong
    | WooCommerce. Nếu không khai báo, hệ thống dùng tên attribute mặc định.
    |
    */
    'labels' => array(
        'pa_tinh-trang-may' => 'Tình trạng máy',
        'pa_toc-do-in' => 'Tốc độ in',
    ),

    /*
    |--------------------------------------------------------------------------
    | Nhóm nút lọc nhanh (chỉ chọn một)
    |--------------------------------------------------------------------------
    |
    | Các lựa chọn có thể thuộc nhiều taxonomy, nhưng ngoài giao diện chúng được
    | trình bày như một nhóm duy nhất và mỗi lần chỉ có một nút được active.
    |
    */
    'buttons' => array(
        array(
            'label' => 'Máy mới',
            'taxonomy' => 'pa_tinh-trang-may',
            'term_slug' => 'may-moi',
            'tone' => 'emerald',
        ),
        array(
            'label' => 'Máy renew',
            'taxonomy' => 'pa_tinh-trang-may',
            'term_slug' => 'may-renew',
            'tone' => 'blue',
        ),
        array(
            'label' => 'Máy kho',
            'taxonomy' => 'pa_tinh-trang-may',
            'term_slug' => 'may-kho',
            'tone' => 'amber',
        ),
        array(
            'label' => 'Máy cho thuê',
            'taxonomy' => 'pa_tinh-trang-may',
            'term_slug' => 'may-cho-thue',
            'tone' => 'violet',
        ),
    ),

    /*
    |--------------------------------------------------------------------------
    | Attribute không muốn hiển thị
    |--------------------------------------------------------------------------
    |
    | Danh sách này được áp dụng sau archives và override.
    |
    */
    'exclude' => array(
        // Ví dụ: 'pa_mau-sac',
    ),

    /*
    |--------------------------------------------------------------------------
    | Override riêng cho từng danh mục
    |--------------------------------------------------------------------------
    |
    | Key là slug danh mục sản phẩm, value là danh sách taxonomy muốn hiển thị.
    | Danh mục không được khai báo sẽ dùng archives.product_category.
    |
    */
    'override' => array(
        /*
        'may-photocopy' => array(
            'pa_tinh-trang-may',
            'pa_thuong-hieu',
        ),
        */
    ),

    /*
    |--------------------------------------------------------------------------
    | Dữ liệu tạo thuộc tính một lần
    |--------------------------------------------------------------------------
    |
    | Phần này phục vụ migration ban đầu. Bộ lọc ngoài giao diện lấy term trực
    | tiếp từ WooCommerce, vì vậy term thêm về sau không cần khai báo lại ở đây.
    |
    */
    'attribute_setup' => array(
        array(
            'attribute_name' => 'Tốc độ in',
            'attribute_slug' => 'toc-do-in',
            'taxonomy' => 'pa_toc-do-in',
            'terms' => array(),
        ),
        array(
            'attribute_name' => 'Tình trạng máy',
            'attribute_slug' => 'tinh-trang-may',
            'taxonomy' => 'pa_tinh-trang-may',
            'terms' => array(
                array('name' => 'Máy mới', 'slug' => 'may-moi'),
                array('name' => 'Máy kho', 'slug' => 'may-kho'),
                array('name' => 'Máy Renew', 'slug' => 'may-renew'),
                array('name' => 'Máy cho thuê', 'slug' => 'may-cho-thue'),
            ),
        ),
    ),
);
