<?php

/**
 * Standalone module bootstrap.
 */

defined('ABSPATH') || exit;

$standalone_modules = array(
    'rental-product-specs-ajax.php',
    'section-background-url.php',
    'image-url.php',
    'office-rental-catalogue.php',
);

$site_host = wp_parse_url(home_url(), PHP_URL_HOST);
$is_local_environment = (
    $site_host === 'localhost'
    || $site_host === '127.0.0.1'
    || substr($site_host, -6) === '.local'
    || substr($site_host, -5) === '.test'
);

if ($is_local_environment) {
    $standalone_modules[] = 'tailwind-database-content.php';
}

foreach ($standalone_modules as $standalone_module) {
    $standalone_module_file = __DIR__ . '/' . $standalone_module;

    if (file_exists($standalone_module_file)) {
        require_once $standalone_module_file;
    }
}
