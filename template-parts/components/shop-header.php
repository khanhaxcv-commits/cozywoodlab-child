<?php

defined('ABSPATH') || exit;
?>
<div class="div-1796143762738">
    <div class="container">
        <?php flatsome_shop_loop_tools_breadcrumbs(); ?>
    </div>
</div>
<?php
ob_start();
do_action('flatsome_category_title');
$title_tools = trim(ob_get_clean());

ob_start();
do_action('flatsome_category_title_alt');
$sorting_tools = trim(ob_get_clean());
?>
<?php if ($title_tools !== '' || $sorting_tools !== '') : ?>
    <div class="container div-1796143762739">
        <?php if ($title_tools !== '') : ?>
            <div><?php echo $title_tools; ?></div>
        <?php endif; ?>
        <?php if ($sorting_tools !== '') : ?>
            <div class="div-1796143762740"><?php echo $sorting_tools; ?></div>
        <?php endif; ?>
    </div>
<?php endif; ?>
