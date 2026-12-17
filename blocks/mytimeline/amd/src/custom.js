define([], function () {
    "use strict";

    return {
        init: function () {

            const container = document.querySelector('.timeline-content');
            if (!container) {
                return;
            }

            const items = container.querySelectorAll('.timeline-item');
            const prevBtns = document.querySelectorAll('.timeline-content-prev');
            const nextBtns = document.querySelectorAll('.timeline-content-next');

            if (!items.length || !prevBtns.length || !nextBtns.length) {
                return;
            }

            const itemsPerView = 5;
            const totalItems = items.length;
            const maxIndex = Math.ceil(totalItems / itemsPerView) - 1;

            let currentIndex = 0;

            container.style.display = 'flex';
            container.style.transition = 'transform 0.4s ease';

            items.forEach(function (item) {
                item.style.minWidth = '20%';
                item.style.flexShrink = '0';
            });

            function updateCarousel() {
                const percentage = -(currentIndex * 100);
                container.style.transform = 'translateX(' + percentage + '%)';

                prevBtns.forEach(function (btn) {
                    btn.disabled = currentIndex === 0;
                });

                nextBtns.forEach(function (btn) {
                    btn.disabled = currentIndex === maxIndex;
                });
            }

            nextBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (currentIndex < maxIndex) {
                        currentIndex++;
                        updateCarousel();
                    }
                });
            });

            prevBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (currentIndex > 0) {
                        currentIndex--;
                        updateCarousel();
                    }
                });
            });

            updateCarousel();
        }
    };
});
