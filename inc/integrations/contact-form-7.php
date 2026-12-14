<?php

/** Tự chèn Cloudflare Turnstile vào form Contact Form 7. */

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
