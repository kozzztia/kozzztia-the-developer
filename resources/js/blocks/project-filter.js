/** Фільтр проєктів за технологією. Працює в браузері, тому й на статичному сайті теж. */
export function initProjectFilter() {
    const filter = document.querySelector('[data-filter]');
    if (!filter) return;

    const buttons = [...filter.querySelectorAll('button')];
    const cards = [...document.querySelectorAll('[data-tags]')];
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    filter.hidden = false;

    filter.addEventListener('click', ({ target }) => {
        const button = target.closest('button');
        if (!button) return;

        buttons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
        const { tag } = button.dataset;
        cards.forEach((card) => {
            card.hidden = tag !== '' && !card.dataset.tags.split('|').includes(tag);
            card.classList.remove('will-appear');
        });

        if (calm) return;
        cards.filter((card) => !card.hidden).forEach((card, index) => {
            card.animate(
                { opacity: [0, 1], translate: ['0 20px', '0 0'] },
                { duration: 350, delay: index * 40, easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)', fill: 'backwards' },
            );
        });
    });
}
