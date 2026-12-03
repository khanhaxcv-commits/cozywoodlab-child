<?php
/**
 * Khối tư vấn riêng ở đầu bài viết; không sửa template Contact Form 7 dùng chung.
 */

defined('ABSPATH') || exit;

if (!shortcode_exists('contact-form-7')) {
    return;
}

$form_html = do_shortcode('[contact-form-7 id="fc17c5b" title="Số điện thoại"]');
$processor = new WP_HTML_Tag_Processor($form_html);

while ($processor->next_tag('INPUT')) {
    if ($processor->has_class('contact-input__hotline')) {
        $processor->set_attribute('aria-label', 'Số điện thoại của bạn');
        $processor->set_attribute('autocomplete', 'tel');
    }

    if ($processor->has_class('contact-button__hotline')) {
        $processor->set_attribute('value', 'Nhận tư vấn');
    }
}
?>
<section class="row-1794391836599" aria-labelledby="contact-title-1794391836599">
    <div class="ux_text-1794391836600">
        <h3 id="contact-title-1794391836599">Nhận tư vấn &amp; báo giá</h3>
        <p>Để lại số điện thoại, Copiersvn sẽ gọi lại sau 5 phút để tư vấn cho bạn.</p>
    </div>
    <?php echo cvn_single_post_fontawesome_icons($processor->get_updated_html()); ?>
</section>
