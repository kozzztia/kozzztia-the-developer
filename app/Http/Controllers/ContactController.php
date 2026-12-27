<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use App\Support\Telegram;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request, Telegram $telegram): JsonResponse|RedirectResponse
    {
        // Поле-пастка: людина його не бачить, заповнює лише бот.
        if (! $request->filled('bot-field')) {
            $telegram->notify(Message::create($request->safe()->only(['name', 'email', 'message'])));
        }

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : redirect()->to(url()->previous().'#contact')->with('sent', true);
    }
}
