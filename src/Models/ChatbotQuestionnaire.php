<?php

namespace SakibulHaque\LaravelChatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotQuestionnaire extends Model
{
    protected $table = 'chatbot_questionnaires';

    protected $fillable = [
        'question',
        'answer',
        'keywords',
        'category_id',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ChatbotCategory::class, 'category_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class, 'matched_questionnaire_id');
    }

    public function resolvedUnansweredQuestions(): HasMany
    {
        return $this->hasMany(ChatbotUnansweredQuestion::class, 'resolved_questionnaire_id');
    }
}
