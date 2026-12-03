<?php
/**
 * Posts content single.
 *
 * Child theme override: author card after content.
 */

$author_id = (int) get_post_field('post_author', get_the_ID());
$author_name = get_the_author_meta('display_name', $author_id);
$author_bio = get_the_author_meta('description', $author_id);
$author_url = get_author_posts_url($author_id);
$avatar_admin = get_user_by('login', 'copiersvn');
$author_fallback_avatar = get_avatar_url($avatar_admin ? $avatar_admin->ID : get_option('admin_email'));
// Gravatar's default image URL needs an image extension and no query string.
$author_fallback_avatar = preg_replace('~(/avatar/[a-f0-9]+)(?:\.jpg)?(?:\?.*)?$~i', '$1.jpg', $author_fallback_avatar);
$author_avatar = get_avatar($author_id, 72, $author_fallback_avatar, $author_name);

if (trim(wp_strip_all_tags($author_bio)) === '') {
    $author_bio = 'Chia sẻ kiến thức, kinh nghiệm sử dụng và bảo trì máy photocopy, máy in cùng giải pháp thiết bị văn phòng.';
}

$author_social_links = array();
$author_twitter = ltrim(trim((string) get_user_meta($author_id, 'twitter', true)), '@');
$author_facebook = esc_url((string) get_user_meta($author_id, 'facebook', true), array('http', 'https'));

if ($author_twitter !== '') {
    $author_social_links[] = array('label' => 'Twitter', 'icon' => 'fa-brands fa-x-twitter', 'url' => 'https://x.com/' . rawurlencode($author_twitter));
}
if ($author_facebook !== '') {
    $author_social_links[] = array('label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'url' => $author_facebook);
}

$author_additional_urls = preg_split('/\s+/', trim((string) get_user_meta($author_id, 'additional_profile_urls', true)), -1, PREG_SPLIT_NO_EMPTY);
foreach ($author_additional_urls as $profile_url) {
    $profile_url = esc_url($profile_url, array('http', 'https'));
    $profile_host = strtolower((string) wp_parse_url($profile_url, PHP_URL_HOST));
    if ($profile_host === '' || in_array($profile_url, array_column($author_social_links, 'url'), true)) {
        continue;
    }

    $is_linkedin = $profile_host === 'linkedin.com' || str_ends_with($profile_host, '.linkedin.com');
    $author_social_links[] = array(
        'label' => $is_linkedin ? 'LinkedIn' : preg_replace('/^www\./', '', $profile_host),
        'icon' => $is_linkedin ? 'fa-brands fa-linkedin-in' : 'fa-light fa-globe',
        'url' => $profile_url,
    );
}

?>
<div class="entry-content single-page">

	<?php the_content(); ?>

	<?php
	wp_link_pages();
	?>

</div>

<aside class="row-1794387334481" aria-label="Thông tin tác giả">
    <header>
        <?php if ($author_avatar): ?>
            <?php echo $author_avatar; ?>
        <?php else: ?>
            <img class="avatar" src="<?php echo esc_url($author_fallback_avatar); ?>" width="72" height="72" alt="<?php echo esc_attr($author_name); ?>">
        <?php endif; ?>
        <div>
            <p>Tác giả</p>
            <p class="p-1795779544150"><?php echo esc_html($author_name); ?></p>
            <p class="ux_text-1794388774992">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <circle cx="12" cy="12" r="11" fill="currentColor" />
                    <path d="m7.5 12 3 3 6-6" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span>Đã kiểm duyệt nội dung</span>
            </p>
        </div>
    </header>
    <?php echo wp_kses_post(wpautop($author_bio)); ?>
    <div class="div-1794470000900">
        <?php if ($author_social_links): ?>
            <div class="div-1794470000902">
                <p>Hồ sơ tác giả trên các nền tảng khác</p>
                <nav class="nav-1794470000901" aria-label="Hồ sơ mạng xã hội của <?php echo esc_attr($author_name); ?>">
                    <?php foreach ($author_social_links as $profile): ?>
                        <a href="<?php echo esc_url($profile['url']); ?>" target="_blank" rel="me noopener noreferrer" aria-label="<?php echo esc_attr($profile['label'] . ' của ' . $author_name . ' (mở tab mới)'); ?>">
                            <i class="<?php echo esc_attr($profile['icon']); ?>" aria-hidden="true"></i>
                            <span><?php echo esc_html($profile['label']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        <?php endif; ?>
        <div class="div-1794470000903">
            <a href="<?php echo esc_url($author_url); ?>">
                <span>Xem chi tiết thông tin tác giả</span>
            </a>
        </div>
    </div>
</aside>

<?php if ( get_theme_mod( 'blog_single_footer_meta', 1 ) ) : ?>
	<footer class="entry-meta text-<?php echo get_theme_mod( 'blog_posts_title_align', 'center' ); ?>">
		<?php
		/* translators: used between list items, there is a space after the comma */
		$category_list = get_the_category_list( __( ', ', 'flatsome' ) );

		/* translators: used between list items, there is a space after the comma */
		$tag_list = get_the_tag_list( '', __( ', ', 'flatsome' ) );

		// But this blog has loads of categories so we should probably display them here.
		if ( '' != $tag_list ) {
			$meta_text = __( 'This entry was posted in %1$s and tagged %2$s.', 'flatsome' );
		} else {
			$meta_text = __( 'This entry was posted in %1$s. Bookmark the <a href="%3$s" title="Permalink to %4$s" rel="bookmark">permalink</a>.', 'flatsome' );
		}

		printf( $meta_text, $category_list, $tag_list, get_permalink(), the_title_attribute( 'echo=0' ) );
		?>
	</footer>
<?php endif; ?>

<?php if ( get_theme_mod( 'blog_single_next_prev_nav', 1 ) ) :
	flatsome_content_nav( 'nav-below' );
endif; ?>
