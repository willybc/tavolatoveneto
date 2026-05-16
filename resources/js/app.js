import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-collection-carousel]').forEach((carousel) => {
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));

        if (slides.length === 0) {
            return;
        }

        const showSlide = (activeIndex) => {
            slides.forEach((slide, index) => {
                slide.classList.toggle('opacity-100', index === activeIndex);
                slide.classList.toggle('opacity-0', index !== activeIndex);
            });

            dots.forEach((dot, index) => {
                dot.classList.toggle('size-5', index === activeIndex);
                dot.classList.toggle('bg-surface', index === activeIndex);
                dot.classList.toggle('size-4', index !== activeIndex);
                dot.classList.toggle('border', index !== activeIndex);
                dot.classList.toggle('border-surface/80', index !== activeIndex);
            });
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });
    });
});
