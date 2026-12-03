<?php
/**
 * Posts single.
 *
 * Child theme override: custom post header with breadcrumbs, title, meta and share.
 */

if (have_posts()): ?>

    <?php while (have_posts()):
        the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('cvn-single-post'); ?>>
            <div class="article-inner <?php flatsome_blog_article_classes(); ?>">
                <div class="row-1794389673649">
                    <div class="cvn-single-meta-column">
                        <div class="cvn-single-meta">
                            <time class="cvn-single-date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                Nội dung được cập nhật vào ngày: <?php echo esc_html(get_the_date('d/m/Y')); ?>
                            </time>
                        </div>

                    <?php if (get_theme_mod('blog_share', 1)): ?>
                        <div class="cvn-single-share">
                            <span>Chia sẻ:</span>
                            <?php echo cvn_single_post_fontawesome_icons(do_shortcode('[share]')); ?>
                        </div>
                    <?php endif; ?>
                    </div>
                    <div class="cvn-single-form-column">
                        <?php get_template_part('template-parts/posts/partials/contact', 'single'); ?>
                    </div>
                </div>

                <?php get_template_part('template-parts/posts/content', 'single'); ?>
            </div>
        </article>

    <?php endwhile; ?>

<?php else: ?>

    <?php get_template_part('no-results', 'index'); ?>

<?php endif; ?>
