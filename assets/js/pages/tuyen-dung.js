(function ($) {
    "use strict";

    function moveJobPopupCloseButton() {
        var $wrap = $(".mfp-wrap");
        var $popup = $wrap.find(".job-popup");

        if (!$popup.length) {
            return;
        }

        var $closeButton = $wrap.children(".mfp-close").first();

        if (!$closeButton.length) {
            $closeButton = $wrap.find(".mfp-close").not($popup.find(".mfp-close")).first();
        }

        if ($closeButton.length) {
            $popup.prepend($closeButton);
        }
    }

    $(document).on("mfpOpen", function () {
        moveJobPopupCloseButton();
        window.setTimeout(moveJobPopupCloseButton, 0);
    });
})(jQuery);
