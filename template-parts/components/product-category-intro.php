<?php
/**
 * Khối đầu danh mục khi không chọn UX Block sau header.
 */

defined('ABSPATH') || exit;

$term = $args['term'] ?? null;
if (!$term instanceof WP_Term || $term->taxonomy !== 'product_cat') {
    return;
}

// Ưu tiên thẻ mô tả đã xử lý biến của Rank Math; trống mới dùng tiêu đề SEO.
$seo_paper = class_exists('RankMath\\Paper\\Paper') ? \RankMath\Paper\Paper::get() : null;
$intro_text = $seo_paper ? $seo_paper->get_description() : '';
// Rank Math đã escape nội dung; giải mã trước khi kiểm tra và xuất HTML.
$intro_text = trim(wp_strip_all_tags(wp_specialchars_decode((string) $intro_text, ENT_QUOTES)));
if ($intro_text === '') {
    $seo_title = $seo_paper ? $seo_paper->get_title() : wp_get_document_title();
    $intro_text = trim(wp_strip_all_tags(wp_specialchars_decode((string) $seo_title, ENT_QUOTES)));
}

$thumbnail_id = 5596;
$thumbnail_html = wp_get_attachment_image($thumbnail_id, 'large', false, array('loading' => 'eager'));
$content_column_class = $thumbnail_html !== '' ? 'col medium-6 small-12 large-6' : 'col small-12 large-12';

$form_html = '';
if (shortcode_exists('contact-form-7')) {
    $form_html = do_shortcode('[contact-form-7 id="fc17c5b" title="Số điện thoại"]');
    $processor = new WP_HTML_Tag_Processor($form_html);

    while ($processor->next_tag('INPUT')) {
        if ($processor->has_class('contact-input__hotline')) {
            $processor->set_attribute('aria-label', 'Số điện thoại của bạn');
            $processor->set_attribute('autocomplete', 'tel');
        }
        if ($processor->has_class('contact-button__hotline')) {
            $processor->set_attribute('value', 'Gửi ngay');
        }
    }
    $form_html = $processor->get_updated_html();
    if (function_exists('cvn_single_post_fontawesome_icons')) {
        $form_html = cvn_single_post_fontawesome_icons($form_html);
    }
}
?>
<section class="section section-1794546718000" aria-labelledby="category-title-1794546718000">
    <div class="section-content relative">
        <div class="row row-1794546718001 align-middle">
            <div class="<?php echo esc_attr($content_column_class); ?>">
                <div class="col-inner text-left">
                    <h1 id="category-title-1794546718000"><?php echo esc_html($term->name); ?></h1>
                    <?php if ($intro_text !== '') : ?>
                        <p class="ux_text-1794546718002"><?php echo esc_html($intro_text); ?></p>
                    <?php endif; ?>
                    <?php if ($form_html !== '') : ?>
                        <div class="col-1794546718003"><?php echo $form_html; ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($thumbnail_html !== '') : ?>
                <div class="col medium-6 small-12 large-6 col-1794554494000">
                    <div class="col-inner">
                        <a class="img-1794554494001" href="<?php echo esc_url(wp_get_attachment_image_url($thumbnail_id, 'full')); ?>">
                            <?php echo $thumbnail_html; ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
