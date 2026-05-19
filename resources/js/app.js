import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-collection-carousel]').forEach((carousel) => {
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const thumbnails = Array.from(carousel.querySelectorAll('[data-carousel-thumbnail]'));
        const activeDotClassName =
            'block size-5 rounded-full border-2 border-transparent bg-surface appearance-none transition-colors focus:outline-none focus-visible:outline-none focus-visible:ring-0';
        const inactiveDotClassName =
            'block size-4 rounded-full border-2 border-surface/80 bg-transparent appearance-none transition-colors focus:outline-none focus-visible:outline-none focus-visible:ring-0';

        if (slides.length === 0) {
            return;
        }

        const showSlide = (activeIndex) => {
            slides.forEach((slide, index) => {
                slide.classList.toggle('opacity-100', index === activeIndex);
                slide.classList.toggle('opacity-0', index !== activeIndex);
            });

            dots.forEach((dot, index) => {
                dot.className = index === activeIndex ? activeDotClassName : inactiveDotClassName;
            });
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });

        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => showSlide(index));
        });
    });
});
