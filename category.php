<?php

/** Trang Blog và danh mục bài viết dùng chung bố cục danh sách bài có sidebar. */

defined('ABSPATH') || exit;

get_header();
get_template_part('template-parts/posts/blog-archive');
get_footer();
