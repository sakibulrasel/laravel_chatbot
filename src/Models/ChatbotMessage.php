<?php

namespace SakibulHaque\LaravelChatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChatbotMessage extends Model
{
    protected $table = 'chatbot_messages';

    protected $fillable = [
        'conversation_id',
        'sender_type',
        'message',
        'matched_questionnaire_id',
        'confidence_score',
    ];

    protected $casts = [
        'confidence_score' => 'float',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatbotConversation::class, 'conversation_id');
    }

    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(ChatbotQuestionnaire::class, 'matched_questionnaire_id');
    }

    public function unansweredQuestion(): HasOne
    {
        return $this->hasOne(ChatbotUnansweredQuestion::class, 'message_id');
    }
}
