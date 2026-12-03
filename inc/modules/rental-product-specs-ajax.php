<?php

/**
 * PHP gọi WooCommerce v3 trên host, trả riêng thông số công khai cho popup.
 * Key/secret được đọc từ wp-config.php và không gửi xuống trình duyệt.
 */

defined('ABSPATH') || exit;

function cvn_fetch_rental_product_specs($product_id)
{
    $cache_key = 'cvn_rental_specs_v3_' . $product_id;
    $cached = get_transient($cache_key);
    if (is_array($cached)) {
        return $cached;
    }

    if (!defined('CVN_WC_CONSUMER_KEY') || !defined('CVN_WC_CONSUMER_SECRET')
        || !CVN_WC_CONSUMER_KEY || !CVN_WC_CONSUMER_SECRET) {
        return new WP_Error('cvn_specs_not_configured', 'Thông số chưa sẵn sàng. Vui lòng thử lại sau.', array('status' => 503));
    }

    $url = add_query_arg(
        '_fields',
        'id,name,status,password,meta_data',
        'https://copiersvn.com/wp-json/wc/v3/products/' . $product_id
    );
    $response = wp_safe_remote_get($url, array(
        'timeout'             => 12,
        'redirection'         => 0,
        'sslverify'           => true,
        'limit_response_size' => 1024 * 1024,
        'headers'             => array(
            'Accept'        => 'application/json',
            'Authorization' => 'Basic ' . base64_encode(CVN_WC_CONSUMER_KEY . ':' . CVN_WC_CONSUMER_SECRET),
        ),
    ));

    if (is_wp_error($response)) {
        return new WP_Error('cvn_specs_connection_failed', 'Không thể kết nối máy chủ thông số. Vui lòng thử lại.', array('status' => 502));
    }

    $status = wp_remote_retrieve_response_code($response);
    if ($status !== 200) {
        return new WP_Error(
            $status === 401 || $status === 403 ? 'cvn_specs_upstream_auth' : 'cvn_specs_upstream_error',
            $status === 404 ? 'Không tìm thấy sản phẩm.' : 'Không thể tải thông số sản phẩm. Vui lòng thử lại.',
            array('status' => $status === 404 ? 404 : 502)
        );
    }

    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($data) || !isset($data['id']) || (int) $data['id'] !== $product_id
        || !isset($data['meta_data']) || !is_array($data['meta_data'])) {
        return new WP_Error('cvn_specs_invalid_response', 'Không thể đọc thông số sản phẩm. Vui lòng thử lại.', array('status' => 502));
    }

    // API v3 có thể đọc cả bản nháp; popup chỉ công khai sản phẩm đã xuất bản.
    if (($data['status'] ?? '') !== 'publish' || !empty($data['password'])) {
        return new WP_Error('cvn_specs_product_not_found', 'Không tìm thấy sản phẩm.', array('status' => 404));
    }

    $html = '';
    foreach ($data['meta_data'] as $meta) {
        if (is_array($meta) && ($meta['key'] ?? '') === 'thong_so') {
            $html = isset($meta['value']) && is_string($meta['value']) ? wp_kses_post($meta['value']) : '';
            break;
        }
    }

    $specs = array(
        'id'       => $product_id,
        'name'     => isset($data['name']) && is_string($data['name'])
            ? html_entity_decode(wp_strip_all_tags($data['name']), ENT_QUOTES | ENT_HTML5, 'UTF-8') : '',
        'thong_so' => $html,
    );
    set_transient($cache_key, $specs, 5 * MINUTE_IN_SECONDS);

    return $specs;
}

function cvn_ajax_rental_product_specs()
{
    $raw_id = isset($_GET['product_id']) && is_string($_GET['product_id'])
        ? wp_unslash($_GET['product_id']) : '';
    $product_id = filter_var($raw_id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    if ($product_id === false) {
        wp_send_json_error(array('code' => 'cvn_specs_invalid_id', 'message' => 'ID sản phẩm không hợp lệ.'), 400);
    }

    $specs = cvn_fetch_rental_product_specs($product_id);
    if (is_wp_error($specs)) {
        $error_data = $specs->get_error_data();
        wp_send_json_error(array(
            'code'    => $specs->get_error_code(),
            'message' => $specs->get_error_message(),
        ), isset($error_data['status']) ? $error_data['status'] : 502);
    }

    wp_send_json_success($specs);
}
// Đọc thông số công khai, dành cho cả khách và người dùng đã đăng nhập.
add_action('wp_ajax_cvn_rental_product_specs', 'cvn_ajax_rental_product_specs');
add_action('wp_ajax_nopriv_cvn_rental_product_specs', 'cvn_ajax_rental_product_specs');
