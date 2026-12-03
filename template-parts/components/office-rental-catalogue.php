<?php
/** Thẻ sản phẩm động và bộ lọc của trang cho thuê máy. */

defined('ABSPATH') || exit;
$items = isset($args['items']) ? $args['items'] : array();
$filters = array('all' => 'Tất cả máy', 'color' => 'Máy màu', 'fast' => 'Máy tốc độ cao', 'small' => 'Văn phòng nhỏ');
?>
<div class="div-1795273261600" data-rental-catalogue>
    <div class="!flex flex-wrap justify-center gap-2 mb-6" role="group" aria-label="Lọc dòng máy">
        <?php foreach ($filters as $value => $label) : ?>
            <button type="button" class="button-1795273261600" data-rental-filter="<?php echo esc_attr($value); ?>" aria-pressed="<?php echo $value === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html($label); ?></button>
        <?php endforeach; ?>
    </div>
    <div class="div-1795273261601 !grid grid-cols-2 gap-4 desktop:grid-cols-4" data-rental-products>
        <?php foreach ($items as $item) :
            $product = $item['product'];
            $price = $product->get_price();
            ?>
            <article class="article-1795273261600 !flex flex-col overflow-hidden" data-rental-product data-rental-groups="<?php echo esc_attr($item['filters']); ?>">
                <a class="a-1795273261600" href="<?php echo esc_url($product->get_permalink()); ?>" aria-label="<?php echo esc_attr('Xem ' . $item['name']); ?>">
                    <?php echo wp_kses_post($product->get_image('large', array('alt' => $item['name'], 'loading' => 'lazy'))); ?>
                </a>
                <div class="!flex flex-1 flex-col p-3 desktop:px-2 desktop:py-5 xl:px-5">
                    <h3 class="mb-1"><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html($item['name']); ?></a></h3>
                    <?php if ($item['description']) : ?>
                        <p class="mb-2"><?php echo esc_html($item['description']); ?></p>
                    <?php endif; ?>
                    <p class="p-1795273261600 mt-auto mb-3 desktop:!flex desktop:flex-wrap desktop:items-baseline desktop:gap-x-0.5">
                        <?php if ($price !== '') : ?>
                            <strong><?php echo esc_html(number_format_i18n((float) wc_get_price_to_display($product), 0)); ?>đ</strong><span>/tháng</span>
                        <?php else : ?>
                            <strong>Liên hệ báo giá</strong>
                        <?php endif; ?>
                    </p>
                    <a class="button-1795273261601" href="<?php echo esc_url($product->get_permalink()); ?>" aria-label="<?php echo esc_attr('Xem chi tiết ' . $item['name']); ?>"><span>Xem chi tiết</span><i class="fa-light fa-arrow-right !hidden desktop:!block" aria-hidden="true"></i></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="screen-reader-text" aria-live="polite" data-rental-result><?php echo esc_html(sprintf('Hiển thị %d dòng máy.', count($items))); ?></p>
</div>
