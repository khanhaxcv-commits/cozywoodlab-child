<?php

/**
 * Third-party integration bootstrap.
 */

defined('ABSPATH') || exit;

$integration_modules = array(
    'all-in-one-wp-migration.php',
);

if (defined('WPCF7_VERSION')) {
    $integration_modules[] = 'contact-form-7.php';
}

if (function_exists('rank_math_get_breadcrumbs')) {
    $integration_modules[] = 'rank-math.php';
}

foreach ($integration_modules as $integration_module) {
    $integration_module_file = __DIR__ . '/' . $integration_module;

    if (file_exists($integration_module_file)) {
        require_once $integration_module_file;
    }
}
