<?php

/** Kiểm tra số điện thoại và chặn gửi mail spam của Contact Form 7. */

defined('ABSPATH') || exit;

add_filter('wpcf7_contact_form_property_form', static function ($form) {
    if (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)
        || !class_exists('WPCF7_Turnstile') || !WPCF7_Turnstile::get_instance()->is_active()) {
        return $form;
    }

    $tags = WPCF7_FormTagsManager::get_instance();
    if ($tags->filter($form, array('type' => 'turnstile'))) {
        return $form;
    }

    $appearance = wp_get_environment_type() === 'local' ? 'always' : 'interaction-only';
    $widget = '[turnstile appearance:' . $appearance . ' size:normal theme:light]';

    return preg_replace('~(?<!\[)\[submit(?=[\s\]])~u', $widget . "\n$0", $form, 1) ?? $form;
});

add_action('wp_enqueue_scripts', static function () {
    if (wp_script_is('cloudflare-turnstile', 'enqueued')) {
        cvn_enqueue_theme_asset('cvn-turnstile-sizing', '/assets/js/components/turnstile-sizing.js', 'script', array('cloudflare-turnstile'));
    }
}, 40);

add_filter('wpcf7_skip_mail', 'cf7_silent_block_spam_phone_numbers', 10, 2);

function cf7_silent_block_spam_phone_numbers($skip_mail, $contact_form)
{

    $submission = WPCF7_Submission::get_instance();

    if (!$submission) {
        return $skip_mail;
    }

    $posted_data = $submission->get_posted_data();

    // Kiểm tra field số điện thoại trong form của bạn
    if (empty($posted_data['tel-379'])) {
        return $skip_mail;
    }

    $phone = sanitize_text_field($posted_data['tel-379']);

    // Chuẩn hóa số điện thoại
    $normalized_phone = preg_replace('/[^0-9+]/', '', $phone);

    // Quy đổi +84 về 0 để dễ so sánh
    $phone_compare = $normalized_phone;

    if (strpos($phone_compare, '+84') === 0) {
        $phone_compare = '0' . substr($phone_compare, 3);
    }

    // Danh sách số điện thoại spam cần chặn
    $blocked_phones = array(
        '0987654321',
    );

    if (in_array($phone_compare, $blocked_phones, true)) {
        // Không gửi mail nhưng vẫn cho form báo thành công
        return true;
    }

    return $skip_mail;
}

add_filter('wpcf7_validate_tel*', 'custom_vietnam_phone_validation', 20, 2);
add_filter('wpcf7_validate_tel', 'custom_vietnam_phone_validation', 20, 2);

function custom_vietnam_phone_validation($result, $tag)
{
    $tag = new WPCF7_FormTag($tag);
    $name = $tag->name;

    // Chỉ kiểm tra đúng ô input tên là tel-379 (theo ảnh của bạn)
    if ($name == 'tel-379' || $name == 'sodt') {
        $phoneNumber = isset($_POST[$name]) ? trim($_POST[$name]) : '';

        // Regex kiểm tra số điện thoại VN: bắt đầu bằng 0, theo sau là 3|5|7|8|9 và đủ 10 chữ số
        $pattern = '/^(0)(3|5|7|8|9)[0-9]{8}$/';

        if (!empty($phoneNumber) && !preg_match($pattern, $phoneNumber)) {
            $result->invalidate($tag, 'Số điện thoại chưa đúng.');
        }
    }

    return $result;
}
