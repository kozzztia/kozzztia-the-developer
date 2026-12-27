<?php

namespace App\Support;

use App\Models\Message;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Telegram
{
    /** Якщо Telegram недоступний, заявка все одно лишається в базі. */
    public function notify(Message $message): void
    {
        if (! config('site.telegram.token') || ! config('site.telegram.chat_id')) {
            return;
        }

        if (! $this->send("Нове повідомлення з сайту\n\n{$message->name}\n{$message->email}\n\n{$message->message}")) {
            Log::warning('Telegram: повідомлення не надіслано', ['message_id' => $message->id]);
        }
    }

    public function send(string $text): bool
    {
        return (bool) $this->call('sendMessage', [
            'chat_id' => config('site.telegram.chat_id'),
            'text' => Str::limit($text, 4000),
        ])?->json('ok');
    }

    /** Відповідь Telegram або null, якщо немає зв’язку. Адресу не логуємо: у ній токен. */
    public function call(string $method, array $data = []): ?Response
    {
        try {
            return Http::timeout(5)->post('https://api.telegram.org/bot'.config('site.telegram.token').'/'.$method, $data);
        } catch (ConnectionException) {
            return null;
        }
    }
}
