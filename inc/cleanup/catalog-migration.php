<?php

/** Chặn migration catalog tự chạy sau khi các module đã được nạp. */

defined('ABSPATH') || exit;

/**
 * Không cho catalog migration của product-filter chạy ở mọi request.
 * Log thực tế cho thấy callback này gọi WC_Product->save()/wp_set_object_terms
 * trên hook init và tạo Duplicate entry trong wp_term_relationships.
 * Migration dữ liệu phải chạy thủ công/batch, không chạy theo traffic frontend.
 */
function cvn_disable_runtime_product_filter_migration()
{
    $priority = has_action('init', 'product_filter_run_catalog_migration');

    if ($priority !== false) {
        remove_action('init', 'product_filter_run_catalog_migration', $priority);
    }
}
cvn_disable_runtime_product_filter_migration();
