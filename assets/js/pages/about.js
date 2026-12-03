(function () {
    function getStep(track) {
        var firstCard = track.querySelector('.facility-card__about');

        if (!firstCard) {
            return 0;
        }

        var styles = window.getComputedStyle(track);
        var gap = parseFloat(styles.columnGap || styles.gap) || 0;

        return firstCard.getBoundingClientRect().width + gap;
    }

    function keepCardImages(cards) {
        cards.forEach(function (card) {
            var image = card.querySelector('.facility-image');

            if (image && !image.style.backgroundImage) {
                image.style.backgroundImage = window.getComputedStyle(image).backgroundImage;
            }
        });
    }

    function initFacilityCarousel(wrapper) {
        var track = wrapper.querySelector('.facility-grid__about');
        var prevButton = wrapper.querySelector('.slide-btn__about.left');
        var nextButton = wrapper.querySelector('.slide-btn__about.right');
        var originalCards;
        var originalCount;
        var isMoving = false;

        if (!track || track.dataset.carouselReady === 'true') {
            return;
        }

        originalCards = Array.prototype.slice.call(track.querySelectorAll('.facility-card__about'));
        originalCount = originalCards.length;

        if (!originalCount) {
            return;
        }

        track.dataset.carouselReady = 'true';
        keepCardImages(originalCards);

        originalCards.slice().reverse().forEach(function (card) {
            var clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            clone.classList.add('facility-card__clone');
            track.insertBefore(clone, track.firstChild);
        });

        originalCards.forEach(function (card) {
            var clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            clone.classList.add('facility-card__clone');
            track.appendChild(clone);
        });

        function getLoopWidth() {
            return getStep(track) * originalCount;
        }

        function setStartPosition() {
            track.scrollLeft = getLoopWidth();
        }

        function normalizePosition() {
            var loopWidth = getLoopWidth();

            if (!loopWidth) {
                return;
            }

            if (track.scrollLeft >= loopWidth * 2 - 2) {
                track.scrollLeft -= loopWidth;
            }

            if (track.scrollLeft <= 2) {
                track.scrollLeft += loopWidth;
            }
        }

        function scrollOneCard(direction) {
            var step = getStep(track);

            if (isMoving || !step) {
                return;
            }

            isMoving = true;

            track.scrollBy({
                left: step * direction,
                behavior: 'smooth'
            });

            window.setTimeout(function () {
                normalizePosition();
                isMoving = false;
            }, 420);
        }

        setStartPosition();

        window.addEventListener('resize', function () {
            window.setTimeout(setStartPosition, 100);
        });

        if (prevButton) {
            prevButton.addEventListener('click', function (event) {
                event.preventDefault();
                scrollOneCard(-1);
            });
            prevButton.setAttribute('aria-label', 'Slide truoc');
        }

        if (nextButton) {
            nextButton.addEventListener('click', function (event) {
                event.preventDefault();
                scrollOneCard(1);
            });
            nextButton.setAttribute('aria-label', 'Slide tiep theo');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.facility-wrap__about').forEach(initFacilityCarousel);
    });
})();
