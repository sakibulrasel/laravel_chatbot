<?php

namespace SakibulHaque\LaravelChatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotUnansweredQuestion extends Model
{
    protected $table = 'chatbot_unanswered_questions';

    protected $fillable = [
        'conversation_id',
        'message_id',
        'question',
        'normalized_question',
        'status',
        'resolved_questionnaire_id',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatbotConversation::class, 'conversation_id');
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(ChatbotMessage::class, 'message_id');
    }

    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(ChatbotQuestionnaire::class, 'resolved_questionnaire_id');
    }
}
