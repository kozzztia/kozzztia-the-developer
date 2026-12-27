<?php

namespace App\Console\Commands;

use App\Support\Telegram;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('telegram:connect')]
#[Description('Дізнатися свій TELEGRAM_CHAT_ID і перевірити бота')]
class TelegramConnect extends Command
{
    public function handle(Telegram $telegram): int
    {
        if (! config('site.telegram.token')) {
            $this->components->error('Спочатку впишіть TELEGRAM_BOT_TOKEN у файл .env.');

            return self::FAILURE;
        }

        if (config('site.telegram.chat_id')) {
            if ($telegram->send('Бот підключено. Сюди приходитимуть повідомлення з сайту.')) {
                $this->components->info('Працює: перевірте Telegram.');

                return self::SUCCESS;
            }

            $this->components->error('Не вдалося надіслати. Перевірте TELEGRAM_BOT_TOKEN і TELEGRAM_CHAT_ID у .env.');

            return self::FAILURE;
        }

        $response = $telegram->call('getUpdates');

        if (! $response?->json('ok')) {
            $this->components->error($response?->status() === 401
                ? 'Telegram не прийняв токен. Скопіюйте його з BotFather ще раз.'
                : 'Немає зв’язку з Telegram. Спробуйте ще раз.');

            return self::FAILURE;
        }

        $chats = $response->collect('result')->pluck('message.chat')->filter()->where('type', 'private')->unique('id');

        if ($chats->isEmpty()) {
            $this->components->warn('Бот ще не отримав повідомлень. Напишіть йому /start у Telegram і запустіть команду знову.');

            return self::FAILURE;
        }

        foreach ($chats as $chat) {
            $this->components->twoColumnDetail('@'.($chat['username'] ?? $chat['first_name'] ?? '?'), 'TELEGRAM_CHAT_ID='.$chat['id']);
        }

        $this->components->info('Скопіюйте свій рядок TELEGRAM_CHAT_ID у файл .env і запустіть команду ще раз для перевірки.');

        return self::SUCCESS;
    }
}
