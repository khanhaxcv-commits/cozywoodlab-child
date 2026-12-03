<?php

defined('ABSPATH') || exit;

function cvn_site_add_page_layout_box()
{
    add_meta_box('cvn-page-layout', 'Bộ giao diện', 'cvn_site_render_page_layout_box', 'page', 'side', 'default');
}
add_action('add_meta_boxes_page', 'cvn_site_add_page_layout_box');

function cvn_site_render_page_layout_box($post)
{
    $key = get_post_meta($post->ID, '_cvn_layout_key', true);
    $layouts = cvn_site_get_page_layouts();
    wp_nonce_field('cvn_save_page_layout_' . $post->ID, 'cvn_page_layout_nonce');
    ?>
    <p><label for="cvn-layout-key">Chọn bộ giao diện cho trang</label></p>
    <select id="cvn-layout-key" name="cvn_layout_key" class="widefat" aria-describedby="cvn-layout-description">
        <option value="default" <?php selected('' === $key || 'default' === $key); ?>>Giao diện chung</option>
        <?php if (is_string($key) && '' !== $key && 'default' !== $key && !isset($layouts[$key])) : ?>
            <option value="<?php echo esc_attr($key); ?>" selected="selected">Bộ giao diện đã lưu không còn khả dụng</option>
        <?php endif; ?>
        <?php foreach ($layouts as $layout_key => $layout) : ?>
            <option value="<?php echo esc_attr($layout_key); ?>" <?php selected($key, $layout_key); ?>><?php echo esc_html($layout['label']); ?></option>
        <?php endforeach; ?>
    </select>
    <p id="cvn-layout-description" class="description">Chọn cùng bộ giao diện ở local và host để nạp đúng CSS/JS. Lựa chọn được lưu khi cập nhật hoặc đăng trang.</p>
    <?php
}

function cvn_site_save_page_layout($post_id)
{
    if (
        (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        || wp_is_post_autosave($post_id)
        || wp_is_post_revision($post_id)
        || !current_user_can('edit_post', $post_id)
        || !isset($_POST['cvn_page_layout_nonce'], $_POST['cvn_layout_key'])
        || !is_string($_POST['cvn_page_layout_nonce'])
        || !is_string($_POST['cvn_layout_key'])
    ) {
        return;
    }

    if (!wp_verify_nonce(wp_unslash($_POST['cvn_page_layout_nonce']), 'cvn_save_page_layout_' . $post_id)) {
        return;
    }

    $key = wp_unslash($_POST['cvn_layout_key']);
    $layouts = cvn_site_get_page_layouts();

    if ('default' === $key || isset($layouts[$key])) {
        update_post_meta($post_id, '_cvn_layout_key', $key);
    }
}
add_action('save_post_page', 'cvn_site_save_page_layout');
