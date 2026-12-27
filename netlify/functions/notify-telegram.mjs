/**
 * Netlify сам запускає formSubmitted після кожної перевіреної заявки з форми.
 * TELEGRAM_BOT_TOKEN і TELEGRAM_CHAT_ID задаються в кабінеті Netlify: Environment variables.
 */
export default {
    async formSubmitted({ data }) {
        const { TELEGRAM_BOT_TOKEN: token, TELEGRAM_CHAT_ID: chat } = process.env;
        if (!token || !chat) {
            console.warn('Telegram не налаштовано: немає TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID');
            return;
        }

        const text = `Нове повідомлення з сайту\n\n${data.name}\n${data.email}\n\n${data.message}`;
        const response = await fetch(`https://api.telegram.org/bot${token}/sendMessage`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chat, text: text.slice(0, 4000) }),
        });

        if (!response.ok) console.error('Telegram відповів', response.status);
    },
};
