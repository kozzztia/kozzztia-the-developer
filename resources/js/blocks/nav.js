/** Бургер на телефоні та «плашка», що їздить за курсором у меню. */
export function initNav() {
    const nav = document.querySelector('[data-nav]');
    const burger = document.querySelector('[data-burger]');
    const thumb = nav.querySelector('.site-nav__thumb');
    const current = nav.querySelector('[aria-current]');

    const setOpen = (open) => {
        burger.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
    };

    burger.addEventListener('click', () => setOpen(burger.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            setOpen(false);
            burger.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.site-header')) setOpen(false);
    });

    const moveTo = (link) => {
        nav.querySelector('.is-lit')?.classList.remove('is-lit');
        thumb.style.opacity = link ? '1' : '0';
        if (!link) return;
        link.classList.add('is-lit');
        thumb.style.width = `${link.offsetWidth}px`;
        thumb.style.translate = `${link.offsetLeft}px 0`;
    };

    nav.querySelectorAll('a').forEach((link) => link.addEventListener('pointerenter', () => moveTo(link)));
    nav.addEventListener('pointerleave', () => moveTo(current));
    // Ширина слів змінюється після завантаження шрифту та зміни розміру вікна.
    new ResizeObserver(() => moveTo(current)).observe(nav);
    document.fonts.ready.then(() => moveTo(current));
}
