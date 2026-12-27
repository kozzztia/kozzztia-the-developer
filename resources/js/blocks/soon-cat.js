/** Кіт на заглушці грається, поки на картку наведено, і завжди дограє рух до кінця. */
export function initSoonCats() {
    document.querySelectorAll('.project-card--soon').forEach((card) => {
        card.addEventListener('pointerenter', () => card.classList.add('is-playing'));
        card.addEventListener('animationiteration', () => {
            if (!card.matches(':hover')) card.classList.remove('is-playing');
        });
    });
}
