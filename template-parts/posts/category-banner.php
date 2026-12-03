<?php

/** Phần hiển thị; dữ liệu được chuẩn bị tại module gọi. */

defined('ABSPATH') || exit;

$breadcrumb_html = $args['breadcrumb_html'];
$banner_url = $args['banner_url'];
$seo_description = $args['seo_description'];
?>
    <?php if ($breadcrumb_html !== '') : ?>
        <div class="div-1794558165000">
            <div class="container"><?php echo $breadcrumb_html; ?></div>
        </div>
    <?php endif; ?>
    <div class="img-1794560512000">
        <img src="<?php echo esc_url($banner_url); ?>" alt="Đội ngũ Công ty Cổ phần Copiers Việt Nam" width="2048" height="1152" loading="eager" decoding="async">
    </div>
    <section class="cvn-post-cat-banner">
        <div class="cvn-post-cat-banner__inner container">
            <h1 class="cvn-post-cat-banner-title"><?php echo esc_html(single_cat_title('', false)); ?></h1>
            <?php if ($seo_description !== '') : ?>
                <p class="cvn-post-cat-banner-desc"><?php echo esc_html($seo_description); ?></p>
            <?php endif; ?>
        </div>
    </section>
