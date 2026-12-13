<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255', 'in:Lifestyle,Programming,Tips,IRL'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'in:1,2,3,4'],
            'body' => ['required', 'string'],
        ];
    }
}
