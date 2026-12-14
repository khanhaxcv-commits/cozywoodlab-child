<?php

/**
 * Template danh mục sản phẩm custom.
 *
 * Bỏ qua bộ chọn Catalog Layout của Flatsome và luôn dùng UI danh mục riêng
 * của child theme. WooCommerce vẫn quản lý main query, sắp xếp, visibility và
 * trạng thái product loop.
 *
 * Thứ tự render:
 * 1. Header website.
 * 2. Breadcrumb.
 * 3. UX Block sau header hoặc khối mặc định (H1, mô tả Rank Math, form điện thoại).
 *    Mô tả trống thì dùng tiêu đề SEO.
 * 4. Nội dung trên cùng.
 * 5. Danh mục sản phẩm con trực tiếp.
 * 6. Bộ lọc sản phẩm và sắp xếp (căn phải ngay trên danh sách sản phẩm).
 * 7. Product loop.
 * 8. Phân trang.
 * 9. Thẻ mô tả.
 * 10. Nội dung dưới cùng.
 * 11. Footer website.
 *
 * Nhóm header danh mục được render tại hook `flatsome_after_header` bởi
 * inc/woocommerce/category-header.php. Phần archive còn lại dùng template part
 * custom có thể tái sử dụng tại template-parts/components/product-archive.php.
 *
 * @package Ishen_WordPress_Base
 */

defined('ABSPATH') || exit;

get_header('shop');

// Layout custom cố định, không đọc theme mod `category_sidebar` của Flatsome.
get_template_part('template-parts/components/product-archive');

get_footer('shop');
