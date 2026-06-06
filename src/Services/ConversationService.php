<?php

namespace SakibulHaque\LaravelChatbot\Services;

use Illuminate\Support\Str;
use SakibulHaque\LaravelChatbot\Models\ChatbotConversation;
use SakibulHaque\LaravelChatbot\Models\ChatbotMessage;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;

class ConversationService
{
    public function start(array $context = []): ?ChatbotConversation
    {
        if (! ChatbotSetting::booleanValue('store_conversations', config('chatbot.store_conversations', true))) {
            return null;
        }

        return ChatbotConversation::query()->firstOrCreate(
            ['session_id' => $context['session_id'] ?: (string) Str::uuid()],
            [
                'user_id' => $context['user_id'] ?? null,
                'ip_address' => $context['ip_address'] ?? null,
                'user_agent' => $context['user_agent'] ?? null,
                'started_at' => now(),
            ]
        );
    }

    public function logMessage(?ChatbotConversation $conversation, string $senderType, string $message, ?int $questionnaireId = null, ?float $confidence = null): ?ChatbotMessage
    {
        if (! $conversation) {
            return null;
        }

        return ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => $senderType,
            'message' => $message,
            'matched_questionnaire_id' => $questionnaireId,
            'confidence_score' => $confidence,
        ]);
    }

    public function logUnansweredQuestion(?ChatbotConversation $conversation, ?ChatbotMessage $message, string $question, string $normalizedQuestion): ?ChatbotUnansweredQuestion
    {
        if (! $conversation || ! $message) {
            return null;
        }

        return ChatbotUnansweredQuestion::query()->firstOrCreate(
            [
                'conversation_id' => $conversation->id,
                'normalized_question' => $normalizedQuestion,
                'status' => 'pending',
            ],
            [
                'message_id' => $message->id,
                'question' => $question,
            ]
        );
    }
}
