<?php
/** Danh mục thuê lấy ảnh, giá và liên kết hiện tại từ WooCommerce. */

defined('ABSPATH') || exit;

function cvn_site_office_rental_catalogue($atts)
{
    if (!function_exists('wc_get_products')) {
        return '';
    }

    $atts = shortcode_atts(array('ids' => '4556,4555,4554,3141,3139'), $atts, 'cvn_office_rental_catalogue');
    $ids = array_slice(array_unique(array_filter(array_map('absint', explode(',', (string) $atts['ids'])))), 0, 12);
    if (!$ids) {
        return '';
    }

    $products = wc_get_products(array('include' => $ids, 'limit' => count($ids), 'status' => 'publish'));
    $indexed = array();
    foreach ($products as $product) {
        if (get_post_field('post_password', $product->get_id()) !== '') {
            continue;
        }
        $indexed[$product->get_id()] = $product;
    }

    // Thông số của năm model đã duyệt; giá và ảnh không sao chép vào cấu hình.
    $specs = array(
        4556 => array('name' => 'Ricoh IM C6000', 'speed' => 60),
        4555 => array('name' => 'Ricoh IM C4500', 'speed' => 45),
        4554 => array('name' => 'Ricoh IM C3500', 'speed' => 35),
        3141 => array('name' => 'Ricoh MPC 4504', 'speed' => 45),
        3139 => array('name' => 'Ricoh MPC 3004', 'speed' => 30),
    );
    $items = array();
    foreach ($ids as $id) {
        if (!isset($indexed[$id])) {
            continue;
        }
        $product = $indexed[$id];
        $spec = isset($specs[$id]) ? $specs[$id] : null;
        $items[] = array(
            'product' => $product,
            'name' => $spec ? $spec['name'] : $product->get_name(),
            'description' => $spec ? sprintf('In màu A3 · %d trang/phút', $spec['speed']) : '',
            'filters' => $spec ? 'color ' . ($spec['speed'] >= 45 ? 'fast' : 'small') : '',
        );
    }
    if (!$items) {
        return '';
    }

    ob_start();
    get_template_part('template-parts/components/office-rental-catalogue', null, array('items' => $items));
    return ob_get_clean();
}
add_shortcode('cvn_office_rental_catalogue', 'cvn_site_office_rental_catalogue');

function cvn_site_office_rental_catalogue_builder()
{
    if (!function_exists('add_ux_builder_shortcode')) {
        return;
    }

    $layouts = cvn_site_get_page_layouts();
    $styles = array();
    foreach ($layouts['office-rental']['styles'] as $handle => $file) {
        $styles[$handle] = get_stylesheet_directory_uri() . $file;
    }

    add_ux_builder_shortcode('cvn_office_rental_catalogue', array(
        'name' => 'Danh mục máy cho thuê',
        'category' => 'Shop',
        'options' => array(
            'ids' => array(
                'type' => 'textfield',
                'heading' => 'ID sản phẩm theo thứ tự',
                'description' => 'Ngăn cách bằng dấu phẩy. Máy đầu tiên dùng thẻ lớn; ảnh, giá và link lấy từ sản phẩm.',
                'default' => '4556,4555,4554,3141,3139',
            ),
        ),
        'styles' => $styles,
    ));
}
add_action('ux_builder_setup', 'cvn_site_office_rental_catalogue_builder');
