<?php

namespace SakibulHaque\LaravelChatbot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'chatbot_name' => ['required', 'string', 'max:255'],
            'welcome_message' => ['required', 'string', 'max:1000'],
            'fallback_message' => ['required', 'string', 'max:1000'],
            'widget_position' => ['required', 'in:bottom-right,bottom-left'],
            'primary_color' => ['required', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'show_branding' => ['nullable', 'boolean'],
            'collect_user_email' => ['nullable', 'boolean'],
            'collect_user_name' => ['nullable', 'boolean'],
            'store_conversations' => ['nullable', 'boolean'],
            'enable_widget' => ['nullable', 'boolean'],
        ];
    }
}
