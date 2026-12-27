/** Відправляє форму без перезавантаження: у Laravel або у функцію Netlify, залежно від action. */
export function initContact() {
    const form = document.querySelector('[data-contact]');
    if (!form) return;

    const status = form.querySelector('[data-status]');
    const button = form.querySelector('button');

    const say = (text, isError = false) => {
        status.textContent = text;
        status.classList.toggle('is-error', isError);
        status.animate({ opacity: [0, 1], translate: ['0 8px', '0 0'] }, { duration: 300, easing: 'ease-out' });
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        button.disabled = true;
        say('Надсилаю…');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(new FormData(form)),
            });
            if (!response.ok) throw new Error(String(response.status));

            form.reset();
            say('Дякую! Повідомлення надіслано.');
        } catch {
            say('Не вдалося надіслати. Текст зберігся, спробуйте ще раз за хвилину.', true);
        } finally {
            button.disabled = false;
        }
    });
}
