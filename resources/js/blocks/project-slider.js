import Swiper from 'swiper';
import { A11y, Autoplay, Navigation, Pagination } from 'swiper/modules';

/** Нескінченна стрічка проєктів. Сама гортається, але зупиняється, коли на неї навели або перейшли з клавіатури. */
export function initProjectSlider(slider) {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    const swiper = new Swiper(slider.querySelector('.swiper'), {
        modules: [A11y, Autoplay, Navigation, Pagination],
        loop: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        spaceBetween: 20,
        speed: calm ? 0 : 700,
        grabCursor: true,
        autoplay: calm ? false : { delay: 3500, disableOnInteraction: false },
        navigation: { prevEl: slider.querySelector('[data-prev]'), nextEl: slider.querySelector('[data-next]') },
        pagination: { el: slider.querySelector('[data-dots]'), clickable: true },
        a11y: {
            prevSlideMessage: 'Попередній проєкт',
            nextSlideMessage: 'Наступний проєкт',
            paginationBulletMessage: 'Проєкт {{index}}',
        },
    });

    if (calm) return;

    const pause = () => swiper.autoplay.stop();
    const resume = () => {
        if (!slider.matches(':hover, :focus-within')) swiper.autoplay.start();
    };
    slider.addEventListener('pointerenter', pause);
    slider.addEventListener('pointerleave', resume);
    slider.addEventListener('focusin', pause);
    slider.addEventListener('focusout', () => setTimeout(resume));
}
