<?php

/** Banner và bố cục danh mục bài viết. */

defined('ABSPATH') || exit;

add_action('flatsome_after_header', 'cvn_show_post_cat_banner_after_header', 6);
add_action('flatsome_after_blog', 'cvn_show_post_cat_description_after_posts', 20);
add_action('wp', 'cvn_maybe_hide_default_post_cat_archive_title');
add_filter('theme_mod_blog_layout', 'cvn_use_full_width_blog_category_layout');
add_shortcode('cvn_post_category_banner_content', 'cvn_post_category_banner_content_shortcode');

function cvn_use_full_width_blog_category_layout($value)
{
    if (is_category()) {
        return '';
    }

    return $value;
}

function cvn_get_post_cat_banner_image_url($term_id)
{
    $image_id = (int) get_term_meta($term_id, '_cvn_post_cat_banner_image_id', true);
    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'full') : '';

    return $image_url ?: 'https://copiersvn.com/wp-content/uploads/2026/08/doi-ngu-cong-ty-cp-copiers-viet-nam.jpg';
}

function cvn_get_post_cat_seo_description($term)
{
    $description = trim((string) get_term_meta($term->term_id, 'rank_math_description', true));
    if ($description === '') {
        return '';
    }

    if (is_callable(array('RankMath\\Helper', 'replace_vars'))) {
        $description = \RankMath\Helper::replace_vars($description, $term);
    }

    $description = wp_specialchars_decode($description, ENT_QUOTES);
    return trim(wp_strip_all_tags(strip_shortcodes($description), true));
}

function cvn_show_post_cat_banner_after_header()
{
    if (!is_category()) {
        return;
    }

    $term = get_queried_object();
    if (!$term || empty($term->term_id)) {
        return;
    }

    $banner_url = cvn_get_post_cat_banner_image_url((int) $term->term_id);
    $breadcrumb_html = function_exists('ishen_shared_get_post_cat_breadcrumb_html')
        ? ishen_shared_get_post_cat_breadcrumb_html($term)
        : '';

    get_template_part('template-parts/posts/category-banner', null, array(
        'breadcrumb_html' => $breadcrumb_html,
        'banner_url' => $banner_url,
        'seo_description' => cvn_get_post_cat_seo_description($term),
    ));
}

function cvn_show_post_cat_description_after_posts()
{
    if (!is_category() || is_paged()) {
        return;
    }

    // Giữ HTML và shortcode của Thẻ mô tả, kể cả shortcode UX Block.
    $description = trim(do_shortcode((string) term_description()));
    if ($description !== '') {
        printf('<div class="row align-center"><div class="large-10 col"><div class="term-description">%s</div></div></div>', $description);
    }
}

function cvn_maybe_hide_default_post_cat_archive_title()
{
    if (!is_category()) {
        return;
    }

    remove_action('flatsome_before_blog', 'flatsome_archive_title', 15);
}

function cvn_post_category_banner_content_shortcode($atts)
{
    if (!is_category()) {
        return '';
    }

    $term = get_queried_object();
    if (!$term || empty($term->term_id)) {
        return '';
    }

    $atts = shortcode_atts(array(
        'desc_words' => 32,
        'show_breadcrumb' => 'yes',
        'show_description' => 'yes',
    ), $atts, 'cvn_post_category_banner_content');

    $description = $atts['show_description'] === 'yes'
        ? wp_trim_words(cvn_get_post_cat_seo_description($term), absint($atts['desc_words']), '...')
        : '';

    ob_start();
?>
    <div class="cvn-post-cat-banner-content">
        <?php if ($atts['show_breadcrumb'] === 'yes' && function_exists('ishen_shared_get_post_cat_breadcrumb_html')): ?>
            <?php echo ishen_shared_get_post_cat_breadcrumb_html($term); ?>
        <?php endif; ?>

        <h1 class="cvn-post-cat-banner-title"><?php echo esc_html(single_cat_title('', false)); ?></h1>

        <?php if ($description !== ''): ?>
            <p class="cvn-post-cat-banner-desc"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
<?php
    return ob_get_clean();
}
