<?php

/** Cấu hình UX Block và nội dung đầu danh mục sản phẩm. */

defined('ABSPATH') || exit;

/**
 * Product Category - Flatsome Block After Header
 * 
 * Cho phép chọn block để hiển thị sau header trên trang danh mục sản phẩm.
 * Nếu không chọn → hiển thị tên danh mục, mô tả Rank Math (trống thì dùng tiêu đề SEO) và form số điện thoại.
 */

// ===== Hooks =====
add_action('product_cat_add_form_fields', 'cvn_product_cat_block_add_field');
add_action('product_cat_edit_form_fields', 'cvn_product_cat_block_edit_field');
add_action('created_product_cat', 'cvn_save_product_cat_block');
add_action('edited_product_cat', 'cvn_save_product_cat_block');
add_action('flatsome_after_header', 'cvn_show_product_cat_block_after_header', 5);

// ===== Get Blocks =====
/**
 * Lấy tất cả Flatsome UX Blocks
 */
function cvn_get_flatsome_blocks_for_select()
{
    return get_posts([
        'post_type' => 'blocks',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
}

// ===== Admin UI =====
/**
 * Render dropdown select block
 */
function cvn_render_product_cat_block_select($selected_block = '')
{
    $blocks = cvn_get_flatsome_blocks_for_select();
    ?>
    <select name="cvn_product_cat_block_id" id="cvn_product_cat_block_id" class="widefat">
        <option value="">— Không chọn —</option>
        <?php foreach ($blocks as $block): ?>
            <option value="<?php echo esc_attr($block->post_name); ?>" <?php selected($selected_block, $block->post_name); ?>>
                <?php echo esc_html($block->post_title . ' [' . $block->post_name . ']'); ?>
            </option>
        <?php endforeach; ?>
    </select>
<?php
}

/**
 * Hiển thị meta box khi thêm category
 */
function cvn_product_cat_block_add_field()
{
    wp_nonce_field('cvn_save_product_cat_block', 'cvn_product_cat_block_nonce');
?>
    <div class="form-field term-cvn-block-wrap">
        <label for="cvn_product_cat_block_id">Block sau header</label>
        <?php cvn_render_product_cat_block_select(); ?>
        <p>Chọn Flatsome UX Block để hiển thị sau header. Không chọn = hiển thị tên danh mục, mô tả Rank Math SEO (trống thì dùng tiêu đề SEO) và form số điện thoại.</p>
    </div>
<?php
}

/**
 * Hiển thị meta box khi edit category
 */
function cvn_product_cat_block_edit_field($term)
{
    $selected_block = (string) get_term_meta($term->term_id, '_cvn_product_cat_block_id', true);
    wp_nonce_field('cvn_save_product_cat_block', 'cvn_product_cat_block_nonce');
?>
    <tr class="form-field term-cvn-block-wrap">
        <th scope="row"><label for="cvn_product_cat_block_id">Block sau header</label></th>
        <td>
            <?php cvn_render_product_cat_block_select($selected_block); ?>
            <p class="description">Chọn Flatsome UX Block để hiển thị sau header. Không chọn = hiển thị tên danh mục, mô tả Rank Math SEO (trống thì dùng tiêu đề SEO) và form số điện thoại.</p>
        </td>
    </tr>
<?php
}

// ===== Save Data =====
/**
 * Lưu block_id vào term_meta
 */
function cvn_save_product_cat_block($term_id)
{
    // 1. Verify nonce
    $nonce = $_POST['cvn_product_cat_block_nonce'] ?? '';
    if (!$nonce || !wp_verify_nonce($nonce, 'cvn_save_product_cat_block')) {
        return;
    }

    // 2. Check permissions
    if (
        !current_user_can('manage_product_terms') &&
        !current_user_can('manage_woocommerce') &&
        !current_user_can('manage_options')
    ) {
        return;
    }

    // 3. Get & sanitize block_id
    $block_id = isset($_POST['cvn_product_cat_block_id'])
        ? sanitize_title(wp_unslash($_POST['cvn_product_cat_block_id']))
        : '';

    // 4. Save or delete
    if ($block_id !== '') {
        update_term_meta($term_id, '_cvn_product_cat_block_id', $block_id);
    } else {
        delete_term_meta($term_id, '_cvn_product_cat_block_id');
    }
}

// ===== Frontend Display =====
/**
 * Lấy block_id từ database
 * @return string Block ID hoặc rỗng ''
 */
function cvn_get_product_cat_block_id($term_id)
{
    return (string) get_term_meta($term_id, '_cvn_product_cat_block_id', true);
}

/**
 * Hiển thị block sau header trên trang danh mục sản phẩm
 */
function cvn_show_product_cat_block_after_header()
{
    // 1. Chỉ chạy trên trang danh mục sản phẩm
    if (!is_tax('product_cat')) {
        return;
    }

    // 2. Lấy category hiện tại
    $term = get_queried_object();
    if (!$term || empty($term->term_id)) {
        return;
    }

    // 3. Lấy block_id
    $block_id = cvn_get_product_cat_block_id((int) $term->term_id);

    // 4. Hai nhánh loại trừ nhau: khối mặc định hoặc UX Block đã chọn.
    if ($block_id === '') {
        get_template_part('template-parts/components/product-category-intro', null, array('term' => $term));
        return;
    }

    // 5. Hiển thị block
    echo '<div class="cvn-product-cat-after-header-block">';
    echo do_shortcode('[block id="' . esc_attr($block_id) . '"]');
    echo '</div>';
}
