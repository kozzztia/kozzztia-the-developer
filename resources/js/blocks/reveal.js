/** Запускає анімацію, коли вона з’являється на екрані, і ставить на паузу поза ним. */
export function initReveal() {
    const observer = new IntersectionObserver(
        (entries) => entries.forEach(({ target, isIntersecting }) => target.classList.toggle('is-visible', isIntersecting)),
        { threshold: 0.15 },
    );

    document.querySelectorAll('[data-reveal]').forEach((element) => observer.observe(element));

    initAppear();
}

/** Картки та блоки нижче екрана м’яко виїжджають один раз, коли до них доскролили. */
function initAppear() {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach(({ target }, index) => {
                target.style.setProperty('--delay', `${index * 0.08}s`);
                target.classList.add('has-appeared');
                target.classList.remove('will-appear');
                target.addEventListener('transitionend', () => target.classList.remove('has-appeared'), { once: true });
                observer.unobserve(target);
            });
        },
        { rootMargin: '0px 0px -8% 0px' },
    );

    document.querySelectorAll('.project-grid .project-card, .project-slider__window, .section-head, .text-with-animation__text, .contact, .hobbies').forEach((element) => {
        if (element.getBoundingClientRect().top < innerHeight) return;
        element.classList.add('will-appear');
        observer.observe(element);
    });
}
