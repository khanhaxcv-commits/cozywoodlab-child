<?php

/** Phần hiển thị; dữ liệu được chuẩn bị tại module gọi. */

defined('ABSPATH') || exit;

$related_query = $args['related_query'];
?>
    <section id="related-posts" class="cvn-related-posts" aria-label="Bài viết cùng chuyên mục">
        <div class="relatedcat cvn-related-posts__inner">
            <div class="cvn-related-posts__head">
                <h3 class="highlight-event__title cvn-related-posts__title">Bài viết cùng chuyên mục</h3>
            </div>

            <div class="cvn-related-posts__grid">
                <?php while ($related_query->have_posts()) : ?>
                    <?php $related_query->the_post(); ?>
                    <article <?php post_class('bailienquan cvn-related-post'); ?>>
                        <a class="cvn-related-post__image" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                            <?php the_post_thumbnail('medium_large'); ?>
                        </a>

                        <h4 class="cvn-related-post__title">
                            <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></a>
                        </h4>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

