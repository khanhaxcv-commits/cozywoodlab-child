<?php

/** Mã đơn (nút sao chép) và hướng dẫn thanh toán thủ công ở trang đặt hàng xong. */

defined('ABSPATH') || exit;

$order_number = (string) ($args['order_number'] ?? '');
$instructions = (string) ($args['instructions'] ?? '');
?>
<div class="div-1796531000001">
    <p class="p-1796531000002">
        <strong>Order ID: <span><?php echo esc_html($order_number); ?></span></strong>
        <button type="button" class="button-1796531000003" data-copy="<?php echo esc_attr($order_number); ?>" aria-label="Copy order ID">
            <i class="fa-light fa-copy" aria-hidden="true"></i>
        </button>
    </p>
    <?php if (trim($instructions) !== '') : ?>
        <?php echo wp_kses_post(wpautop(wptexturize($instructions))); ?>
    <?php endif; ?>
</div>
