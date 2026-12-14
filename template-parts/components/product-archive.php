<?php

/**
 * UI dùng chung cho trang Shop và danh mục sản phẩm.
 *
 * Giữ main query, product loop và hook của WooCommerce; bổ sung bộ lọc AJAX và
 * pagination hiện tại của child theme.
 *
 * @package Ishen_WordPress_Base
 */

defined('ABSPATH') || exit;

$product_filter_enabled = function_exists('product_filter_is_archive')
    && product_filter_is_archive();
$per_page = max(1, absint(wc_get_loop_prop('per_page')));
?>
<div class="row">
    <div class="col large-12">
        <?php
        // Trang gốc lặp tên trang/danh mục trên lưới; H1 đã nằm trong banner.
        $archive_title = is_product_category() ? single_term_title('', false) : woocommerce_page_title(false);
        ?>
        <p class="p-1796495816864"><?php echo esc_html($archive_title); ?></p>
        <?php
        do_action('flatsome_products_before');
        do_action('woocommerce_before_main_content');

        if (fl_woocommerce_version_check('8.8.0')) {
            do_action('woocommerce_shop_loop_header');
        } else {
            do_action('woocommerce_archive_description');
        }

        if ($product_filter_enabled) {
            product_filter_render_bar();

            $category_id = is_product_category() ? get_queried_object_id() : 0;
            $ordering_data = product_filter_get_ordering_data();
        ?>
            <div id="product-filter-results" class="product-filter-results relative" data-category-id="<?php echo esc_attr($category_id); ?>" data-per-page="<?php echo esc_attr($per_page); ?>" data-default-orderby="<?php echo esc_attr($ordering_data['default']); ?>" aria-live="polite" aria-busy="false">
                <div class="product-filter-loading" hidden aria-hidden="true"><span class="product-filter-loading__spinner"></span></div>
                <div class="product-filter-results__content">
                    <?php if (woocommerce_product_loop()) : ?>
                        <?php
                        do_action('woocommerce_before_shop_loop');
                        woocommerce_product_loop_start();

                        if (wc_get_loop_prop('total')) {
                            while (have_posts()) {
                                the_post();
                                do_action('woocommerce_shop_loop');
                                wc_get_template_part('content', 'product');
                            }
                        }

                        woocommerce_product_loop_end();
                        product_filter_render_pagination(
                            wc_get_loop_prop('current_page'),
                            wc_get_loop_prop('total_pages')
                        );
                        ?>
                    <?php else : ?>
                        <?php do_action('woocommerce_no_products_found'); ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php

            if (woocommerce_product_loop()) {
                remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
                do_action('woocommerce_after_shop_loop');
                add_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
            }
        } elseif (woocommerce_product_loop()) {
            do_action('woocommerce_before_shop_loop');
            woocommerce_product_loop_start();

            if (wc_get_loop_prop('total')) {
                while (have_posts()) {
                    the_post();
                    do_action('woocommerce_shop_loop');
                    wc_get_template_part('content', 'product');
                }
            }

            woocommerce_product_loop_end();
            do_action('woocommerce_after_shop_loop');
        } else {
            do_action('woocommerce_no_products_found');
        }

        do_action('flatsome_products_after');
        do_action('woocommerce_after_main_content');
        ?>
    </div>
</div>
