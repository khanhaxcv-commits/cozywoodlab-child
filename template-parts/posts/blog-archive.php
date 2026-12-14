<?php

/**
 * Danh sách bài viết (Blog và danh mục bài viết): cột bài kèm phân trang và sidebar.
 */

defined('ABSPATH') || exit;
?>
<div id="content" class="blog-wrapper blog-archive">
    <div class="container div-1796529072901">
        <div>
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <?php $category = cvn_get_post_primary_category(get_the_ID()); ?>
                    <article class="article-1796529072902">
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="a-1796529072903" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                <?php the_post_thumbnail('large', array('alt' => the_title_attribute(array('echo' => false)))); ?>
                            </a>
                        <?php endif; ?>
                        <ul class="ul-1796529072904">
                            <li><i class="fa-light fa-user" aria-hidden="true"></i><span><?php the_author(); ?></span></li>
                            <li><i class="fa-light fa-calendar" aria-hidden="true"></i><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d M Y')); ?></time></li>
                            <?php if ($category) : ?>
                                <li><i class="fa-light fa-tag" aria-hidden="true"></i><a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a></li>
                            <?php endif; ?>
                        </ul>
                        <h2 class="h2-1796529072905"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p class="p-1796529072906"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
                        <a class="a-1796529072907" href="<?php the_permalink(); ?>">Read more</a>
                    </article>
                <?php endwhile; ?>
                <?php flatsome_posts_pagination(); ?>
            <?php else : ?>
                <p>No posts found.</p>
            <?php endif; ?>

            <?php if (is_category() && !is_paged()) : ?>
                <?php $description = trim(do_shortcode((string) term_description())); ?>
                <?php if ($description !== '') : ?>
                    <div class="term-description"><?php echo $description; ?></div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php get_template_part('template-parts/posts/blog-sidebar'); ?>
    </div>
</div>
