<?php

defined('ABSPATH') || exit;

/**
 * Chuẩn bị bốn nút lọc đã cấu hình và chỉ giữ các term có sản phẩm.
 *
 * @param array $filters Dữ liệu bộ lọc động của archive hiện tại.
 * @return array
 */
function product_filter_get_buttons($filters)
{
    $terms_by_taxonomy = array();

    foreach ((array) $filters as $filter) {
        $taxonomy = sanitize_key((string) ($filter['taxonomy'] ?? ''));

        foreach ((array) ($filter['terms'] ?? array()) as $term) {
            if ($term instanceof WP_Term) {
                $terms_by_taxonomy[$taxonomy][$term->slug] = $term;
            }
        }
    }

    $buttons = array();

    foreach ((array) (product_filter_get_config()['buttons'] ?? array()) as $button) {
        $taxonomy = sanitize_key((string) ($button['taxonomy'] ?? ''));
        $term_slug = sanitize_title((string) ($button['term_slug'] ?? ''));
        $term = $terms_by_taxonomy[$taxonomy][$term_slug] ?? null;

        if (!$term || is_wp_error($term)) {
            continue;
        }

        $buttons[] = array(
            'label' => (string) ($button['label'] ?? $term->name),
            'key' => str_replace('pa_', '', $taxonomy),
            'taxonomy' => $taxonomy,
            'term_id' => (int) $term->term_id,
            'term_slug' => (string) $term->slug,
            'tone' => sanitize_html_class((string) ($button['tone'] ?? 'orange')),
        );
    }

    return $buttons;
}

/**
 * Lấy các taxonomy đã được hiển thị bằng nhóm nút nhanh.
 *
 * @return array
 */
function product_filter_get_button_taxonomies()
{
    return array_values(array_unique(array_filter(array_map(
        function ($button) {
            return sanitize_key((string) ($button['taxonomy'] ?? ''));
        },
        (array) (product_filter_get_config()['buttons'] ?? array())
    ))));
}

/**
 * Kiểm tra archive hiện tại có select lọc nào chứa lựa chọn hay không.
 *
 * @param array $filters Dữ liệu bộ lọc của archive hiện tại.
 * @return bool
 */
function product_filter_has_select_options($filters)
{
    $button_taxonomies = product_filter_get_button_taxonomies();

    foreach ((array) $filters as $filter) {
        $taxonomy = sanitize_key((string) ($filter['taxonomy'] ?? ''));

        if ($taxonomy
            && !empty($filter['terms'])
            && !in_array($taxonomy, $button_taxonomies, true)) {
            return true;
        }
    }

    return false;
}

/**
 * Render các attribute dạng select, ngoại trừ taxonomy đã dùng làm nút nhanh.
 *
 * @param array $filters        Dữ liệu bộ lọc của archive hiện tại.
 * @param array $active_filters Các bộ lọc đang có trên URL.
 * @param bool  $mobile         Select có nằm trong drawer hay không.
 */
function product_filter_render_selects($filters, $active_filters, $mobile = false)
{
    $button_taxonomies = product_filter_get_button_taxonomies();

    foreach ((array) $filters as $filter) {
        $taxonomy = sanitize_key((string) ($filter['taxonomy'] ?? ''));
        $terms = (array) ($filter['terms'] ?? array());

        if (!$taxonomy || !$terms || in_array($taxonomy, $button_taxonomies, true)) {
            continue;
        }

        $key = (string) ($filter['key'] ?? str_replace('pa_', '', $taxonomy));
        $label = (string) ($filter['label'] ?? wc_attribute_label($taxonomy));
        $selected_ids = array_map('absint', (array) ($active_filters[$taxonomy] ?? array()));
        $select_class = $mobile
            ? 'product-filter-select mobile-filter-select mobile-product-filter-select'
            : 'product-filter-select desktop-product-filter-select';
        ?>
        <div class="product-filter-item<?php echo $mobile ? ' drawer-item' : ''; ?>">
            <label for="<?php echo esc_attr(($mobile ? 'mobile-' : 'desktop-') . $key); ?>"><?php echo esc_html($label); ?></label>
            <select
                id="<?php echo esc_attr(($mobile ? 'mobile-' : 'desktop-') . $key); ?>"
                class="<?php echo esc_attr($select_class); ?>"
                data-filter="<?php echo esc_attr($key); ?>"
                data-taxonomy="<?php echo esc_attr($taxonomy); ?>"
                data-placeholder="<?php echo esc_attr('Tất cả ' . $label); ?>">
                <option value=""><?php echo esc_html('Tất cả ' . $label); ?></option>
                <?php foreach ($terms as $term) : ?>
                    <option value="<?php echo esc_attr($term->term_id); ?>" <?php selected(in_array((int) $term->term_id, $selected_ids, true)); ?>><?php echo esc_html($term->name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
    }
}

/**
 * Render nhóm nút lọc nhanh. Desktop và mobile dùng chung dữ liệu/trạng thái.
 *
 * @param array $buttons        Danh sách nút lọc.
 * @param array $active_filters Các bộ lọc đang có trên URL.
 * @param bool  $mobile        Nhóm nút có nằm trong drawer hay không.
 */
function product_filter_render_buttons($buttons, $active_filters, $mobile = false)
{
    $group_class = $mobile
        ? 'machine-filter-buttons mobile-machine-filter-buttons'
        : 'machine-filter-buttons desktop-machine-filter-buttons';
?>
    <div class="<?php echo esc_attr($group_class); ?>" role="group" aria-label="Tình trạng máy">
        <?php foreach ((array) $buttons as $button) : ?>
            <?php
            $button_tone = sanitize_html_class((string) ($button['tone'] ?? 'orange')) ?: 'orange';
            $is_active = in_array(
                (int) $button['term_id'],
                array_map('absint', (array) ($active_filters[$button['taxonomy']] ?? array())),
                true
            );
            $button_class = 'machine-filter-button machine-filter-button--' . $button_tone;

            if ($is_active) {
                $button_class .= ' active';
            }
            ?>
            <button
                type="button"
                class="<?php echo esc_attr($button_class); ?>"
                data-filter="<?php echo esc_attr($button['key']); ?>"
                data-value="<?php echo esc_attr($button['term_id']); ?>"
                data-term-slug="<?php echo esc_attr($button['term_slug']); ?>"
                aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>"><?php echo esc_html($button['label']); ?></button>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * Render select sắp xếp với nguyên lựa chọn hiện có của WooCommerce.
 *
 * @param bool  $mobile        Select có nằm trong drawer hay không.
 * @param array $ordering_data Dữ liệu sắp xếp hiện tại của WooCommerce.
 */
function product_filter_render_ordering($mobile, $ordering_data)
{
    $options = (array) ($ordering_data['options'] ?? array());
    $current = (string) ($ordering_data['current'] ?? 'menu_order');

    if ($mobile) {
    ?>
        <select id="mobile-product-ordering" class="mobile-ordering-select" data-orderby>
            <?php foreach ($options as $key => $label) : ?>
                <option value="<?php echo esc_attr($key); ?>" <?php selected($current, $key); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
        </select>
    <?php
        return;
    }

    $base_url = remove_query_arg(array('orderby', 'paged', 'product-page'));
    ?>
    <div class="product-filter-ordering custom-product-ordering !flex">
        <label for="product-filter-ordering" class="ordering-label">Sắp xếp theo:</label>
        <div class="ordering-select-wrap">
            <select id="product-filter-ordering" class="product-filter-ordering-select ordering-select" aria-label="Sắp xếp sản phẩm">
                <?php foreach ($options as $key => $label) : ?>
                    <?php $url = add_query_arg('orderby', $key, $base_url); ?>
                    <option value="<?php echo esc_url($url); ?>" data-orderby="<?php echo esc_attr($key); ?>" <?php selected($current, $key); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
<?php
}

/**
 * Render bộ lọc theo thanh desktop và drawer mobile của PCN.
 */
function product_filter_render_bar()
{
    if (!product_filter_is_archive()) {
        return;
    }

    $category_id = is_product_category() ? get_queried_object_id() : 0;
    // Bốn nút thay thế lẫn nhau, nên tính khả dụng độc lập với nút đang active.
    $filters = product_filter_get_filters($category_id, array());
    $buttons = product_filter_get_buttons($filters);
    $active_filters = product_filter_get_active_filters(
        null,
        false,
        product_filter_get_taxonomies($category_id)
    );
    $ordering_data = product_filter_get_ordering_data();
    $has_active_state = !empty($active_filters)
        || $ordering_data['current'] !== $ordering_data['default'];

    $template_file = locate_template(
        'template-parts/components/product-filter/filter-bar.php',
        false,
        false
    );

    if (!$template_file) {
        return;
    }

    require $template_file;
}
