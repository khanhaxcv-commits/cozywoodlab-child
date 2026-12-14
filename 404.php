<?php
/**
 * Trang 404 của CozyWoodLab.
 */

defined('ABSPATH') || exit;

get_header();
do_action('flatsome_before_404');

$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
?>

<section class="section section-1796496000000">
    <div class="section-content relative">
        <div class="row align-center">
            <div class="col small-12 medium-10 large-7">
                <div class="col-inner text-center">
                    <p class="ux_text-1796496000001" aria-hidden="true">404</p>
                    <h1>Page not found</h1>
                    <p>The page you are looking for may have been moved, renamed or no longer exists.</p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="button primary">
                        <span>Back to home</span>
                    </a>
                    <a href="<?php echo esc_url($shop_url); ?>" class="button primary is-outline">
                        <span>Browse the shop</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php

do_action('flatsome_after_404');
get_footer();
