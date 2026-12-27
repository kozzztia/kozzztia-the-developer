/** Плавно відкриває та закриває <details>. Без JS блок працює як звичайний. */
export function initAccordion() {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.querySelectorAll('[data-accordion]').forEach((details) => {
        const summary = details.querySelector('summary');
        let animation = null;

        summary.addEventListener('click', (event) => {
            event.preventDefault();

            const from = details.offsetHeight;
            const opening = !details.open || details.classList.contains('is-closing');
            animation?.cancel();
            details.classList.toggle('is-closing', !opening);
            details.open = true;

            const to = opening ? details.offsetHeight : summary.offsetHeight;
            animation = details.animate(
                { height: [`${from}px`, `${to}px`] },
                { duration: 350, easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)' },
            );
            animation.onfinish = () => {
                details.open = opening;
                details.classList.remove('is-closing');
                animation = null;
            };
        });
    });
}
