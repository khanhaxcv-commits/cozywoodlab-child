/**
 * Trang sản phẩm: giá trên đầu cột thông tin đổi theo size đang chọn,
 * bỏ chọn thì trở về giá thấp nhất.
 */
jQuery(function ($) {
  var $form = $('.product-info form.variations_form');
  var $price = $('.product-info > .price-wrapper > .price').first();

  if (!$form.length || !$price.length) {
    return;
  }

  var defaultHtml = $price.html();

  $form.on('found_variation', function (event, variation) {
    if (variation && variation.price_html) {
      $price.html($(variation.price_html).html() || defaultHtml);
    }
  });

  $form.on('reset_data', function () {
    $price.html(defaultHtml);
  });
});
