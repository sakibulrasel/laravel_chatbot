<?php

namespace SakibulHaque\LaravelChatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ChatbotCategory extends Model
{
    protected $table = 'chatbot_categories';

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $category): void {
            if (! $category->slug) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function questionnaires(): HasMany
    {
        return $this->hasMany(ChatbotQuestionnaire::class, 'category_id');
    }
}
