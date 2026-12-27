/** Власне вікно підтвердження замість системного: форми з data-confirm. */
const dialog = document.querySelector('[data-confirm-dialog]');
let pending = null;

document.addEventListener('submit', (event) => {
    const question = event.target.dataset.confirm;
    if (!question) return;

    event.preventDefault();
    pending = event.target;
    dialog.returnValue = '';
    dialog.querySelector('p').textContent = question;
    dialog.showModal();
});

dialog.addEventListener('close', () => {
    // submit() не викликає подію submit, тому вікно не відкриється вдруге.
    if (dialog.returnValue === 'yes') pending.submit();
    pending = null;
});

// Клік повз вікно закриває його.
dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
});
