<?php

/** Phần hiển thị; dữ liệu được chuẩn bị tại module gọi. */

defined('ABSPATH') || exit;

$terms = $args['terms'];
$columns = $args['columns'];
$taxonomy = $args['taxonomy'];
?>

    <div class="ishen-dmsp-con-wrap container" style="--dmsp-columns: <?php echo esc_attr($columns); ?>;">

        <?php foreach ($terms as $term) : ?>

            <?php
            if (! $term instanceof WP_Term) {
                continue;
            }

            $term_link = get_term_link($term, $taxonomy);

            if (is_wp_error($term_link)) {
                continue;
            }

            // Decode tên danh mục trước khi đưa ra frontend để không bị hiện dạng Ch&#432;a c&#7853;p nh&#7853;t.
            $term_name = ishen_decode_vietnamese_text($term->name);

            $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);

            if ($thumbnail_id) {
                $image_html = wp_get_attachment_image(
                    $thumbnail_id,
                    'medium',
                    false,
                    array(
                        'class'   => 'ishen-dmsp-con-img-tag',
                        'alt'     => esc_attr($term_name),
                        'loading' => 'lazy',
                    )
                );
            } else {
                $image_html = '<img class="ishen-dmsp-con-img-tag" src="' . esc_url(wc_placeholder_img_src()) . '" alt="' . esc_attr($term_name) . '" loading="lazy">';
            }
            ?>

            <a class="ishen-dmsp-con-item" href="<?php echo esc_url($term_link); ?>">

                <span class="ishen-dmsp-con-img">
                    <?php echo $image_html; ?>
                </span>

                <span class="ishen-dmsp-con-title">
                    <?php echo esc_html($term_name); ?>
                </span>

                <span class="ishen-dmsp-con-count">
                    <span class="ishen-dmsp-con-count-number"><?php echo esc_html(number_format_i18n(absint($term->count))); ?></span>
                    <span><?php echo esc_html__('products', 'woocommerce'); ?></span>
                </span>

            </a>

        <?php endforeach; ?>

    </div>


