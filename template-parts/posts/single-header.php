<?php

/** Phần hiển thị; dữ liệu được chuẩn bị tại module gọi. */

defined('ABSPATH') || exit;

$breadcrumb_html = $args['breadcrumb_html'];
$hero_class = $args['hero_class'];
$thumbnail_html = $args['thumbnail_html'];
$thumbnail_url = $args['thumbnail_url'];
?>
    <?php if ($breadcrumb_html !== ''): ?>
        <div class="cvn-single-breadcrumb-bar">
            <div class="container">
                <?php echo $breadcrumb_html; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="cvn-single-header">
        <div class="<?php echo esc_attr($hero_class); ?>">
            <div class="cvn-single-hero__content">
                <h1 class="cvn-single-title"><?php the_title(); ?></h1>
            </div>

            <?php if ($thumbnail_html !== '') : ?>
                <a class="cvn-single-hero__image" href="<?php echo esc_url($thumbnail_url); ?>">
                    <?php echo $thumbnail_html; ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
