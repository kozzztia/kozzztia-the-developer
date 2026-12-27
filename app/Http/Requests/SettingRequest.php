<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    /** @kozzztia, kozzztia або t.me/kozzztia → https://t.me/kozzztia */
    protected function prepareForValidation(): void
    {
        $telegram = trim((string) $this->input('telegram'));

        if (preg_match('~^(?:@|(?:https?://)?t\.me/)?(\w{4,32})/?$~i', $telegram, $match)) {
            $this->merge(['telegram' => 'https://t.me/'.$match[1]]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', 'max:150'],
            'headline' => ['required', 'string', 'max:150'],
            'intro' => ['required', 'string', 'max:600'],
            'about' => ['nullable', 'string', 'max:10000'],
            'story' => ['nullable', 'string', 'max:10000'],
            'hobbies' => ['nullable', 'string', 'max:10000'],
            'email' => ['nullable', 'email', 'max:200'],
            'telegram' => ['nullable', 'url:http,https', 'max:255'],
            'github' => ['nullable', 'url:http,https', 'max:255'],
            'facebook' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Заповніть це поле.',
            'email' => 'Перевірте адресу пошти.',
            'telegram.url' => 'Впишіть нік: @kozzztia',
            'url' => 'Вставте повне посилання, з https://',
            'max' => 'Забагато символів.',
        ];
    }
}
