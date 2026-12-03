<?php
/**
 * Trang 404 với nội dung HTML trực tiếp trong template.
 */

defined('ABSPATH') || exit;

get_header();
do_action('flatsome_before_404');

?>

<section class="section section-1793615644000">
    <div class="section-bg fill">
        <img class="bg" src="https://img.lightshot.app/5fJ9KlnsQQWzCuT03Mqetw.jpg" width="1024" height="572" alt="" decoding="async" fetchpriority="high" />
    </div>

    <div class="section-content relative">
        <div class="row row-full-width align-middle row-1793615644001">
            <div class="col small-12 large-12 show-for-medium col-1793615644002">
                <div class="col-inner">
                    <div class="text ux_text-1793615644003">
                        <p><img src="https://img.lightshot.app/q2l5DncHTS6kZ7yT6IjNTw.png" width="1254" height="1254" alt="Máy photocopy bối rối vì bạn đã đi lạc trang" decoding="async" /></p>
                    </div>
                </div>
            </div>

            <div class="col small-12 medium-12 large-7 col-1793615644004">
                <div class="col-inner text-center">
                    <div class="text ux_text-1793615644005">
                        <p aria-hidden="true">404<i class="icon-search" aria-hidden="true"></i></p>
                    </div>
                    <div class="text ux_text-1793615644006">
                        <h1>Không tìm thấy trang này!</h1>
                    </div>
                    <div class="text ux_text-1793615644007">
                        <p>Trang bạn đang tìm có thể đã bị xóa, đổi tên<br /> hoặc không còn tồn tại.</p>
                    </div>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="button primary button-1793615644008">
                        <i class="fa-solid fa-house" aria-hidden="true"></i>
                        <span>Về Trang Chủ</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php

do_action('flatsome_after_404');
get_footer();
