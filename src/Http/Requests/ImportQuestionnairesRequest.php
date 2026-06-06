<?php

namespace SakibulHaque\LaravelChatbot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportQuestionnairesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'create_missing_categories' => ['nullable', 'boolean'],
        ];
    }
}
