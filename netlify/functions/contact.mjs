/**
 * Приймає форму зі сайту й одразу пересилає її в Telegram.
 * TELEGRAM_BOT_TOKEN і TELEGRAM_CHAT_ID задаються в кабінеті Netlify: Environment variables.
 */
// Не більше 5 відправок за 3 хвилини з однієї IP-адреси: далі Netlify сам відповідає 429.
export const config = {
    path: '/api/contact',
    rateLimit: { windowLimit: 5, windowSize: 180, aggregateBy: ['ip', 'domain'] },
};

const LIMITS = { name: 100, email: 200, message: 5000 };

export default async (request) => {
    if (request.method !== 'POST') return new Response(null, { status: 405 });

    // Чужі сайти не можуть слати форму через відвідувачів.
    const origin = request.headers.get('origin');
    if (origin && origin !== new URL(request.url).origin) return reply(request, 403);

    const fields = new URLSearchParams(await request.text());
    if (fields.get('bot-field')) return reply(request, 200);

    const data = {};
    for (const [name, limit] of Object.entries(LIMITS)) {
        data[name] = (fields.get(name) ?? '').trim();
        if (!data[name] || data[name].length > limit) return reply(request, 422);
    }
    if (!/^\S+@\S+\.\S+$/.test(data.email)) return reply(request, 422);

    return reply(request, (await sendToTelegram(data)) ? 200 : 502);
};

async function sendToTelegram({ name, email, message }) {
    const { TELEGRAM_BOT_TOKEN: token, TELEGRAM_CHAT_ID: chat } = process.env;
    if (!token || !chat) {
        console.error('Telegram не налаштовано: немає TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID');
        return false;
    }

    const text = `Нове повідомлення з сайту\n\n${name}\n${email}\n\n${message}`;
    try {
        const response = await fetch(`https://api.telegram.org/bot${token.trim()}/sendMessage`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chat.trim(), text: text.slice(0, 4096) }),
            signal: AbortSignal.timeout(8000),
        });
        if (response.ok) {
            console.log('Надіслано в Telegram');
            return true;
        }
        console.error('Telegram відповів', response.status);
    } catch (error) {
        // Лише назва помилки: в адресі запиту є токен, йому не місце в логах.
        console.error('Telegram недоступний:', error.name);
    }
    return false;
}

/** Скрипту сайту вистачає коду відповіді, а без JavaScript людина побачить текст. */
function reply(request, status) {
    if (request.headers.get('accept')?.includes('application/json')) return Response.json({ ok: status === 200 }, { status });

    const text = status === 200 ? 'Дякую! Повідомлення надіслано.' : 'Не вдалося надіслати. Поверніться назад і спробуйте ще раз.';
    return new Response(text, { status, headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
}
