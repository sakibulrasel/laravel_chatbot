<?php

namespace SakibulHaque\LaravelChatbot\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotSetting extends Model
{
    protected $table = 'chatbot_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function setValue(string $key, mixed $value): self
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => static::encode($value)]
        );
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return static::decode($setting->value);
    }

    public static function booleanValue(string $key, bool $default = false): bool
    {
        return (bool) static::getValue($key, $default);
    }

    public static function publicSettings(): array
    {
        return [
            'chatbot_name' => static::getValue('chatbot_name', config('chatbot.chatbot_name')),
            'welcome_message' => static::getValue('welcome_message', config('chatbot.welcome_message')),
            'fallback_message' => static::getValue('fallback_message', config('chatbot.fallback_message')),
            'widget_position' => static::getValue('widget_position', config('chatbot.widget_position')),
            'primary_color' => static::getValue('primary_color', config('chatbot.primary_color')),
            'show_branding' => static::getValue('show_branding', config('chatbot.show_branding')),
        ];
    }

    protected static function encode(mixed $value): string
    {
        return is_bool($value) ? ($value ? '1' : '0') : (string) $value;
    }

    protected static function decode(?string $value): mixed
    {
        if ($value === '1' || $value === '0') {
            return $value === '1';
        }

        return $value;
    }
}
