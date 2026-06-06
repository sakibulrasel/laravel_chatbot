<?php

namespace SakibulHaque\LaravelChatbot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionnaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['nullable', 'integer', 'exists:chatbot_categories,id'],
            'status' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
