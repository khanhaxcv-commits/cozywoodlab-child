<?php

/** Nạp các module dành cho trang tĩnh (page). */

defined('ABSPATH') || exit;

$page_modules = array(
    'page-breadcrumb.php',
);

foreach ($page_modules as $page_module) {
    $page_module_file = __DIR__ . '/' . $page_module;

    if (file_exists($page_module_file)) {
        require_once $page_module_file;
    }
}
