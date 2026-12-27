<?php

namespace App\Http\Requests;

use App\Models\Experience;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExperienceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'kind' => ['required', Rule::in(array_keys(Experience::KINDS))],
            'title' => ['required', 'string', 'max:200'],
            'place' => ['required', 'string', 'max:200'],
            'period' => ['nullable', 'string', 'max:50'],
            'body' => ['nullable', 'string', 'max:10000'],
            'sort' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return ['required' => 'Заповніть це поле.', 'max' => 'Забагато символів.'];
    }
}
