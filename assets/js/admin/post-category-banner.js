jQuery(function($) {
    $(document).on('click', '.cvn-post-cat-banner-image-button', function(e) {
        e.preventDefault();
        var button = $(this);
        var wrap = button.closest('.cvn-post-cat-banner-image-field');
        var frame = wp.media({
            title: 'Chon hinh anh banner',
            button: { text: 'Dung hinh anh nay' },
            multiple: false
        });

        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            wrap.find('.cvn-post-cat-banner-image-id').val(attachment.id);
            wrap.find('.cvn-post-cat-banner-image-preview').html('<img src="' + attachment.url + '" style="max-width:260px;height:auto;display:block;margin-top:10px;border-radius:6px;" />');
            wrap.find('.cvn-post-cat-banner-image-remove').show();
        });

        frame.open();
    });

    $(document).on('click', '.cvn-post-cat-banner-image-remove', function(e) {
        e.preventDefault();
        var wrap = $(this).closest('.cvn-post-cat-banner-image-field');
        wrap.find('.cvn-post-cat-banner-image-id').val('');
        wrap.find('.cvn-post-cat-banner-image-preview').empty();
        $(this).hide();
    });
});
