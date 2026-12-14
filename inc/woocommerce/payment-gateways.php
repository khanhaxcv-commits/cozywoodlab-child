<?php

/**
 * Hai phương thức thanh toán thủ công như web gốc: PayPal và Cryptocurrency.
 * Khách chuyển tiền thủ công với mã đơn làm nội dung; đơn chờ thanh toán (on-hold)
 * tới khi cửa hàng xác nhận. Nội dung hiển thị chỉnh được trong WooCommerce > Payments.
 */

defined('ABSPATH') || exit;

add_filter('woocommerce_payment_gateways', 'cvn_register_manual_payment_gateways');
add_filter('woocommerce_thankyou_order_received_text', 'cvn_order_received_text');

function cvn_register_manual_payment_gateways($gateways)
{
    if (!class_exists('WC_Payment_Gateway')) {
        return $gateways;
    }

    if (!class_exists('CVN_Manual_Payment_Gateway')) {
        cvn_define_manual_payment_gateways();
    }

    $gateways[] = 'CVN_Gateway_Paypal';
    $gateways[] = 'CVN_Gateway_Crypto';

    return $gateways;
}

function cvn_define_manual_payment_gateways()
{
    abstract class CVN_Manual_Payment_Gateway extends WC_Payment_Gateway
    {
        /** @var string Tên tài khoản dùng trong mô tả mặc định. */
        protected $account_label = '';

        /** @var string */
        public $instructions = '';

        public function __construct()
        {
            $this->has_fields = false;
            $this->method_description = 'Khách chuyển tiền thủ công và ghi mã đơn làm nội dung; đơn chờ thanh toán tới khi cửa hàng xác nhận.';

            $this->init_form_fields();
            $this->init_settings();

            $this->title = $this->get_option('title');
            $this->description = $this->get_option('description');
            $this->instructions = $this->get_option('instructions');

            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
            add_action('woocommerce_thankyou_' . $this->id, array($this, 'thankyou_page'));
            add_action('woocommerce_email_before_order_table', array($this, 'email_instructions'), 10, 3);
        }

        public function init_form_fields()
        {
            $default_text = sprintf(
                'Make payments directly to our %s account. Please use your order ID as payment reference. Your order will not be shipped until payment is completed.',
                $this->account_label
            );

            $this->form_fields = array(
                'enabled' => array(
                    'title' => 'Bật/Tắt',
                    'type' => 'checkbox',
                    'label' => 'Bật phương thức ' . $this->method_title,
                    'default' => 'yes',
                ),
                'title' => array(
                    'title' => 'Tên hiển thị',
                    'type' => 'safe_text',
                    'default' => $this->method_title,
                ),
                'description' => array(
                    'title' => 'Mô tả ở trang thanh toán',
                    'type' => 'textarea',
                    'default' => $default_text,
                ),
                'instructions' => array(
                    'title' => 'Hướng dẫn ở trang đặt hàng xong và email',
                    'type' => 'textarea',
                    'description' => 'Ghi thêm tài khoản hoặc địa chỉ ví nhận tiền tại đây.',
                    'default' => $default_text,
                ),
            );
        }

        /** Mã đơn kèm nút sao chép và hướng dẫn thanh toán. */
        public function thankyou_page($order_id)
        {
            $order = wc_get_order($order_id);
            if (!$order) {
                return;
            }

            get_template_part('template-parts/components/payment-reference', null, array(
                'order_number' => $order->get_order_number(),
                'instructions' => $this->instructions,
            ));
        }

        public function email_instructions($order, $sent_to_admin, $plain_text = false)
        {
            if ($sent_to_admin || $this->id !== $order->get_payment_method() || !$order->has_status('on-hold')) {
                return;
            }

            $text = 'Order ID: ' . $order->get_order_number() . "\n\n" . $this->instructions;
            echo $plain_text
                ? esc_html(wp_strip_all_tags($text)) . PHP_EOL
                : wp_kses_post(wpautop(wptexturize($text))) . PHP_EOL;
        }

        public function process_payment($order_id)
        {
            $order = wc_get_order($order_id);

            if ($order->get_total() > 0) {
                $order->update_status('on-hold', 'Chờ khách thanh toán qua ' . $this->method_title . '.');
            } else {
                $order->payment_complete();
            }

            wc_maybe_reduce_stock_levels($order_id);
            if (WC()->cart && $order->has_cart_hash(WC()->cart->get_cart_hash())) {
                WC()->cart->empty_cart();
            }

            return array(
                'result' => 'success',
                'redirect' => $this->get_return_url($order),
            );
        }
    }

    final class CVN_Gateway_Paypal extends CVN_Manual_Payment_Gateway
    {
        public function __construct()
        {
            $this->id = 'cvn_paypal';
            $this->method_title = 'Paypal';
            $this->account_label = 'Paypal';
            parent::__construct();
        }
    }

    final class CVN_Gateway_Crypto extends CVN_Manual_Payment_Gateway
    {
        public function __construct()
        {
            $this->id = 'cvn_crypto';
            $this->method_title = 'Cryptocurrency';
            $this->account_label = 'Cryptocurrency';
            parent::__construct();
        }
    }
}

/** Lời cảm ơn sau khi đặt hàng, lấy từ cấu hình "Thông báo đặt hàng thành công" của web gốc. */
function cvn_order_received_text()
{
    return 'Thank you for choosing CozyWoodLab! Your order has been successfully placed. We are carefully preparing your handcrafted piece and will update you via email with the shipping details and delivery date very soon!';
}
