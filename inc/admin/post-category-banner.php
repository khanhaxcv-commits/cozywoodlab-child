<?php

/** Trường ảnh banner danh mục bài viết và lưu term meta. */

defined('ABSPATH') || exit;

add_action('category_add_form_fields', 'cvn_post_cat_banner_image_add_field');
add_action('category_edit_form_fields', 'cvn_post_cat_banner_image_edit_field');
add_action('created_category', 'cvn_save_post_cat_banner_image');
add_action('edited_category', 'cvn_save_post_cat_banner_image');

function cvn_render_post_cat_banner_image_field($selected_image_id = 0)
{
    $selected_image_id = absint($selected_image_id);
    $image_url = $selected_image_id ? wp_get_attachment_image_url($selected_image_id, 'medium') : '';
?>
    <div class="cvn-post-cat-banner-image-field">
        <input type="hidden" class="cvn-post-cat-banner-image-id" name="cvn_post_cat_banner_image_id" value="<?php echo esc_attr($selected_image_id); ?>">
        <button type="button" class="button cvn-post-cat-banner-image-button">Chon hinh anh</button>
        <button type="button" class="button cvn-post-cat-banner-image-remove" style="<?php echo $image_url ? '' : 'display:none;'; ?>">Xoa hinh anh</button>
        <div class="cvn-post-cat-banner-image-preview">
            <?php if ($image_url): ?>
                <img src="<?php echo esc_url($image_url); ?>" style="max-width:260px;height:auto;display:block;margin-top:10px;border-radius:6px;" alt="">
            <?php endif; ?>
        </div>
    </div>
<?php
}

function cvn_post_cat_banner_image_add_field()
{
    wp_nonce_field('cvn_save_post_cat_banner_image', 'cvn_post_cat_banner_image_nonce');
?>
    <div class="form-field term-cvn-banner-image-wrap">
        <label>Hinh anh banner sau header</label>
        <?php cvn_render_post_cat_banner_image_field(); ?>
        <p>Chon hinh anh hien thi lam banner tren trang danh muc bai viet.</p>
    </div>
<?php
}

function cvn_post_cat_banner_image_edit_field($term)
{
    $selected_image_id = (int) get_term_meta($term->term_id, '_cvn_post_cat_banner_image_id', true);
    wp_nonce_field('cvn_save_post_cat_banner_image', 'cvn_post_cat_banner_image_nonce');
?>
    <tr class="form-field term-cvn-banner-image-wrap">
        <th scope="row"><label>Hinh anh banner sau header</label></th>
        <td>
            <?php cvn_render_post_cat_banner_image_field($selected_image_id); ?>
            <p class="description">Chon hinh anh hien thi lam banner tren trang danh muc bai viet.</p>
        </td>
    </tr>
<?php
}

function cvn_save_post_cat_banner_image($term_id)
{
    $nonce = $_POST['cvn_post_cat_banner_image_nonce'] ?? '';
    if (!$nonce || !wp_verify_nonce($nonce, 'cvn_save_post_cat_banner_image')) {
        return;
    }

    if (!current_user_can('manage_categories') && !current_user_can('manage_options')) {
        return;
    }

    $image_id = isset($_POST['cvn_post_cat_banner_image_id'])
        ? absint($_POST['cvn_post_cat_banner_image_id'])
        : 0;

    if ($image_id > 0) {
        update_term_meta($term_id, '_cvn_post_cat_banner_image_id', $image_id);
    } else {
        delete_term_meta($term_id, '_cvn_post_cat_banner_image_id');
    }
}
