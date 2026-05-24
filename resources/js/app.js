import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-collection-carousel]').forEach((carousel) => {
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const thumbnails = Array.from(carousel.querySelectorAll('[data-carousel-thumbnail]'));
        const activeDotClassName =
            'block size-5 cursor-pointer rounded-full border-2 border-transparent bg-surface appearance-none transition-all duration-200 hover:scale-125 focus:outline-none focus-visible:outline-none focus-visible:ring-0';
        const inactiveDotClassName =
            'block size-4 cursor-pointer rounded-full border-2 border-surface/80 bg-transparent appearance-none transition-all duration-200 hover:scale-125 hover:border-surface hover:bg-surface/40 focus:outline-none focus-visible:outline-none focus-visible:ring-0';

        if (slides.length === 0) {
            return;
        }

        let current = 0;
        let autoPlayTimer = null;

        const showSlide = (activeIndex) => {
            current = (activeIndex + slides.length) % slides.length;

            slides.forEach((slide, index) => {
                slide.classList.toggle('opacity-100', index === current);
                slide.classList.toggle('opacity-0', index !== current);
            });

            dots.forEach((dot, index) => {
                dot.className = index === current ? activeDotClassName : inactiveDotClassName;
            });

            thumbnails.forEach((thumbnail, index) => {
                const ring = thumbnail.querySelector('[data-carousel-thumbnail-ring]');
                if (ring) {
                    ring.classList.toggle('ring-2', index === current);
                    ring.classList.toggle('ring-accent-deep', index === current);
                    ring.classList.toggle('ring-accent-deep/0', index !== current);
                }
            });
        };

        const startAutoPlay = () => {
            if (slides.length <= 1) {
                return;
            }
            autoPlayTimer = setInterval(() => showSlide(current + 1), 6000);
        };

        const resetAutoPlay = () => {
            clearInterval(autoPlayTimer);
            startAutoPlay();
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => { showSlide(index); resetAutoPlay(); });
        });

        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => { showSlide(index); resetAutoPlay(); });
        });

        let touchStartX = 0;
        let touchStartY = 0;

        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            const deltaX = e.changedTouches[0].clientX - touchStartX;
            const deltaY = e.changedTouches[0].clientY - touchStartY;

            if (Math.abs(deltaX) > 50 && Math.abs(deltaX) > Math.abs(deltaY)) {
                showSlide(deltaX < 0 ? current + 1 : current - 1);
                resetAutoPlay();
            }
        }, { passive: true });

        startAutoPlay();


    });
});
