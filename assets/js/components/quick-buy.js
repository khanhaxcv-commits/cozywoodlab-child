jQuery(document).ready(function() {
    jQuery('.is_buy_now').val('0');
    jQuery('body').on('click', '.buy_now_button', function(e) {
        e.preventDefault();
        var thisParent = jQuery(this).parents('form.cart');
        if (jQuery('.single_add_to_cart_button', thisParent).hasClass('disabled')) {
            jQuery('.single_add_to_cart_button', thisParent).trigger('click');
            return false;
        }
        thisParent.addClass('devvn-quickbuy');
        jQuery('.is_buy_now', thisParent).val('1');
        jQuery('.single_add_to_cart_button', thisParent).trigger('click');
    });
});
jQuery(document.body).on('added_to_cart', function(e, fragments, cart_hash, addToCartButton) {
    let thisForm = addToCartButton.closest('.cart');
    let is_buy_now = parseInt(jQuery('.is_buy_now', thisForm).val()) || 0;
    if (is_buy_now === 1 && typeof wc_add_to_cart_params !== "undefined") {
        window.location = wc_add_to_cart_params.cart_url;
    }
});
