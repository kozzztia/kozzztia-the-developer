<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: $this->input('title', ''), '-', 'uk'),
            'is_featured' => $this->boolean('is_featured'),
            'is_placeholder' => $this->boolean('is_placeholder'),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', Rule::unique('projects')->ignore($this->route('project'))],
            'summary' => ['required', 'string', 'max:600'],
            'body' => ['nullable', 'string', 'max:20000'],
            'role' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'repo_url' => ['nullable', 'url:http,https', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort' => ['required', 'integer', 'min:0'],
            'is_featured' => ['boolean'],
            'is_placeholder' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Заповніть це поле.',
            'slug.unique' => 'Така адреса вже є в іншого проєкту.',
            'url' => 'Вставте повне посилання, з https://',
            'image' => 'Потрібна картинка JPG, PNG або WebP.',
            'mimes' => 'Потрібна картинка JPG, PNG або WebP.',
            'image.max' => 'Картинка має бути до 4 МБ.',
            'max' => 'Забагато символів.',
            'between' => 'Перевірте рік.',
        ];
    }

    public function projectData(): array
    {
        return Arr::except($this->validated(), ['image', 'technologies']);
    }

    /** @return array<int, string> */
    public function technologies(): array
    {
        return explode(',', (string) $this->validated('technologies'));
    }
}
