<?php

namespace Tests\Feature;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private array $data = ['name' => 'Оля', 'email' => 'olya@example.com', 'message' => 'Потрібен лендинг'];

    public function test_message_is_saved(): void
    {
        $this->postJson('/contact', $this->data)->assertOk();

        $this->assertDatabaseHas('messages', $this->data);
    }

    public function test_message_goes_to_telegram(): void
    {
        config(['site.telegram' => ['token' => 'T', 'chat_id' => '42']]);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);

        $this->postJson('/contact', $this->data)->assertOk();

        Http::assertSent(fn ($request) => $request->url() === 'https://api.telegram.org/botT/sendMessage'
            && $request['chat_id'] === '42'
            && str_contains($request['text'], 'Потрібен лендинг'));
    }

    public function test_message_is_kept_when_telegram_is_down(): void
    {
        config(['site.telegram' => ['token' => 'T', 'chat_id' => '42']]);
        Http::fake(['*' => Http::failedConnection()]);

        $this->postJson('/contact', $this->data)->assertOk();

        $this->assertDatabaseHas('messages', $this->data);
    }

    public function test_telegram_connect_shows_chat_id(): void
    {
        config(['site.telegram' => ['token' => 'T', 'chat_id' => null]]);
        Http::fake(['*' => Http::response(['ok' => true, 'result' => [
            ['message' => ['chat' => ['id' => 777, 'type' => 'private', 'username' => 'kozzztia']]],
        ]])]);

        $this->artisan('telegram:connect')->expectsOutputToContain('TELEGRAM_CHAT_ID=777')->assertSuccessful();
    }

    public function test_bad_email_is_rejected(): void
    {
        $this->postJson('/contact', ['email' => 'not-an-email'] + $this->data)->assertJsonValidationErrors('email');
    }

    public function test_bot_is_ignored(): void
    {
        $this->postJson('/contact', ['bot-field' => 'spam'] + $this->data)->assertOk();

        $this->assertSame(0, Message::count());
    }
}
