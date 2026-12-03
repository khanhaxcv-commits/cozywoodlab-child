(function ($) {
    'use strict';

    if (!$ || document.documentElement.dataset.cvnNavigationReady) return;
    document.documentElement.dataset.cvnNavigationReady = 'true';

    let clickedAccordion = null;
    let accordionClickTime = 0;

    // Giữ toggle/ARIA native, chỉ bỏ lệnh tự cuộn sau khi mở FAQ trên mobile.
    if (typeof $.scrollTo === 'function') {
        const originalScrollTo = $.scrollTo;
        const stableScrollTo = function (target) {
            const element = target && target.jquery ? target[0] : target;
            if (clickedAccordion && element === clickedAccordion && performance.now() - accordionClickTime < 1000) {
                return $(window);
            }
            return originalScrollTo.apply(this, arguments);
        };
        Object.assign(stableScrollTo, originalScrollTo);
        $.scrollTo = stableScrollTo;
    }

    function updateAnchorOffsets() {
        const header = document.getElementById('header');
        const headerHeight = Math.max(
            header ? header.getBoundingClientRect().height : 0,
            parseInt(window.flatsomeVars && window.flatsomeVars.sticky_height, 10) || 0
        );
        document.querySelectorAll('span.scroll-to').forEach(function (marker) {
            if (marker.dataset.offsetType === 'custom' && !marker.dataset.cvnAutoOffset) return;
            marker.dataset.cvnAutoOffset = 'true';
            marker.dataset.offsetType = 'custom';
            // Flatsome tự cộng chiều cao admin bar; thêm khoảng thở cho form/card.
            marker.dataset.offset = String(Math.ceil(headerHeight + 40));
        });
    }

    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) return;
        const title = event.target.closest('.accordion-title');
        if (title) {
            clickedAccordion = title;
            accordionClickTime = performance.now();
        }
        if (event.target.closest('a[href*="#"]')) updateAnchorOffsets();
    }, true);

    updateAnchorOffsets();
    window.addEventListener('resize', updateAnchorOffsets, { passive: true });
})(window.jQuery);
