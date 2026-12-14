<?php

/**
 * Banner đầu trang danh sách (Shop, danh mục sản phẩm, Blog, danh mục bài viết):
 * H1 và breadcrumb căn giữa trên ảnh nền. Dữ liệu do module gọi chuẩn bị.
 */

defined('ABSPATH') || exit;

$archive_title = (string) ($args['title'] ?? '');
$breadcrumb = (string) ($args['breadcrumb'] ?? '');
?>
<div class="div-1796495816862">
    <div class="container">
        <h1 class="h1-1796495816863"><?php echo esc_html($archive_title); ?></h1>
        <?php echo $breadcrumb; ?>
    </div>
</div>
