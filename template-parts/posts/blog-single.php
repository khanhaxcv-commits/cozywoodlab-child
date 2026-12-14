<?php

/**
 * Nội dung chi tiết bài viết: ảnh đại diện kèm hộp danh mục, H1, ngày đăng;
 * nội dung bài; điều hướng bài trước/sau; sidebar dùng chung với Blog.
 */

defined('ABSPATH') || exit;
?>
<div id="content" class="blog-wrapper blog-single">
    <div class="container div-1796529072901">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $category = cvn_get_post_primary_category(get_the_ID());
            $previous_post = get_previous_post();
            $next_post = get_next_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="div-1796529800001">
                    <?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?>
                    <div class="div-1796529800002">
                        <?php if ($category) : ?>
                            <a class="a-1796529800003" href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
                        <?php endif; ?>
                        <h1 class="h1-1796529800004"><?php the_title(); ?></h1>
                        <p class="p-1796529800005">
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d M Y')); ?></time>
                        </p>
                    </div>
                </div>

                <div class="entry-content div-1796529800006">
                    <?php the_content(); ?>
                    <?php wp_link_pages(); ?>
                </div>

                <?php if ($previous_post || $next_post) : ?>
                    <nav class="nav-1796529800007" aria-label="Bài viết trước và sau">
                        <?php if ($previous_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($previous_post)); ?>" rel="prev"><i class="fa-light fa-arrow-left" aria-hidden="true"></i><span>Previous</span></a>
                        <?php endif; ?>
                        <?php if ($next_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($next_post)); ?>" rel="next"><span>Next</span><i class="fa-light fa-arrow-right" aria-hidden="true"></i></a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>

        <?php get_template_part('template-parts/posts/blog-sidebar'); ?>
    </div>
</div>
