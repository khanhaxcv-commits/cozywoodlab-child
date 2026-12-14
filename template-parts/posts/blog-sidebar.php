<?php

/** Sidebar Blog và bài viết: tìm kiếm, danh mục kèm số bài, 5 bài viết mới. */

defined('ABSPATH') || exit;

$recent_posts = get_posts(array(
    'post_type' => 'post',
    'numberposts' => 5,
    'no_found_rows' => true,
    'ignore_sticky_posts' => true,
));
$blog_categories = get_categories(array(
    'hide_empty' => true,
    'orderby' => 'term_id',
    'exclude' => array((int) get_option('default_category')),
));
?>
<aside>
    <form class="form-1796529072909" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="search" name="s" placeholder="Search..." aria-label="Search posts" value="<?php echo esc_attr(get_search_query()); ?>">
        <input type="hidden" name="post_type" value="post">
        <button type="submit" aria-label="Search"><i class="fa-light fa-magnifying-glass" aria-hidden="true"></i></button>
    </form>

    <?php if ($blog_categories) : ?>
        <div class="div-1796529072910">
            <h3 class="h3-1796529072911">Categories</h3>
            <ul class="ul-1796529072912">
                <?php foreach ($blog_categories as $blog_category) : ?>
                    <li><a href="<?php echo esc_url(get_term_link($blog_category)); ?>"><span><?php echo esc_html($blog_category->name); ?></span><span>(<?php echo (int) $blog_category->count; ?>)</span></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($recent_posts) : ?>
        <h3 class="h3-1796529072911">Recent Posts</h3>
        <?php foreach ($recent_posts as $recent_post) : ?>
            <a class="a-1796529072913" href="<?php echo esc_url(get_permalink($recent_post)); ?>">
                <?php echo get_the_post_thumbnail($recent_post, 'thumbnail', array('alt' => esc_attr(get_the_title($recent_post)))); ?>
                <span>
                    <span><?php echo esc_html(get_the_title($recent_post)); ?></span>
                    <span class="span-1796529072914"><?php echo esc_html(get_the_date('d M Y', $recent_post)); ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</aside>
