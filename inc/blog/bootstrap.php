<?php

/** Nạp các module dành riêng cho bài viết và archive blog. */

defined('ABSPATH') || exit;

$blog_modules = array(
    'related-posts.php',
    'category-banner.php',
    'single-post-header.php',
    'author-breadcrumb.php',
    'post-thumbnail.php',
);

foreach ($blog_modules as $blog_module) {
    $blog_module_file = __DIR__ . '/' . $blog_module;

    if (file_exists($blog_module_file)) {
        require_once $blog_module_file;
    }
}
