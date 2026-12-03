<?php

/**
 * Giao diện thanh bộ lọc sản phẩm.
 *
 * @var array $buttons          Danh sách nút lọc nhanh.
 * @var array $active_filters  Bộ lọc đang được chọn.
 * @var array $ordering_data   Dữ liệu sắp xếp WooCommerce.
 * @var bool  $has_active_state Trạng thái lọc hoặc sắp xếp đã thay đổi.
 */

defined('ABSPATH') || exit;
?>

<section class="product-filter-wrapper w-full" data-query-prefix="<?php echo esc_attr(product_filter_get_query_prefix()); ?>" data-default-orderby="<?php echo esc_attr($ordering_data['default']); ?>" aria-label="Bộ lọc sản phẩm">
    <div class="product-filter-desktop">
        <div class="rounded-xl border border-solid border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4 !flex items-center justify-between gap-5">
                <div class="!flex items-center gap-3">
                    <span class="!flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange-50 !text-orange-600" aria-hidden="true">
                        <i class="fa-light fa-filter-list !text-lg"></i>
                    </span>
                    <div>
                        <h2 class="m-0 !text-base !font-semibold !leading-tight !text-slate-900">Bộ lọc sản phẩm</h2>
                        <p class="mb-0 mt-1 !text-[13px] !leading-tight !text-slate-500">Chọn tiêu chí phù hợp để thu hẹp sản phẩm</p>
                    </div>
                </div>
                <button type="button" class="clear-desktop-filter !inline-flex h-9 min-h-1 mr-0 mb-0 items-center gap-2 rounded-lg border border-solid border-brand bg-primary-50 px-3.5 !text-[13px] !font-medium !text-primary-700 transition hover:bg-primary-100 <?php echo $has_active_state ? '' : '!hidden'; ?>">
                    <i class="fa-light fa-arrow-rotate-left !text-xs" aria-hidden="true"></i><span>Xóa bộ lọc</span>
                </button>
            </div>
            <?php if ($buttons) : ?>
                <div class="machine-filter-section">
                    <div class="product-filter-group-label">Tình trạng máy</div>
                    <?php product_filter_render_buttons($buttons, $active_filters, false); ?>
                </div>
            <?php endif; ?>
            <div class="product-filter-selects"<?php echo product_filter_has_select_options($filters) ? '' : ' hidden'; ?>>
                <div class="product-filter-grid">
                    <?php product_filter_render_selects($filters, $active_filters, false); ?>
                </div>
            </div>
            <div class="mt-4 !flex items-center justify-end border-t border-slate-200 [border-top-style:solid] pt-4">
                <?php product_filter_render_ordering(false, $ordering_data); ?>
            </div>
        </div>
    </div>

    <button type="button" class="open-filter-drawer" aria-controls="filter-drawer" aria-expanded="false">
        <i class="fa-light fa-sliders" aria-hidden="true"></i>
        <span>Bộ lọc</span>
    </button>

    <div class="filter-drawer-overlay !z-[1000000]" hidden></div>
    <aside id="filter-drawer" class="filter-drawer !z-[1000001]" aria-hidden="true" aria-label="Bộ lọc sản phẩm">
        <div class="filter-drawer-header">
            <strong>Bộ lọc</strong>
            <button type="button" class="close-filter-drawer min-h-1" aria-label="Đóng bộ lọc"><i class="fa-light fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div class="drawer-content">
            <div class="drawer-item drawer-sorting">
                <label for="mobile-product-ordering">Sắp xếp theo</label>
                <?php product_filter_render_ordering(true, $ordering_data); ?>
            </div>
            <?php if ($buttons) : ?>
                <div class="drawer-item machine-filter-drawer-item machine-filter-section">
                    <label>Tình trạng máy</label>
                    <?php product_filter_render_buttons($buttons, $active_filters, true); ?>
                </div>
            <?php endif; ?>
            <?php product_filter_render_selects($filters, $active_filters, true); ?>
        </div>
        <div class="drawer-footer">
            <button type="button" class="clear-mobile-filter">Hủy bộ lọc</button>
            <button type="button" class="apply-mobile-filter">Áp dụng</button>
        </div>
    </aside>
</section>
