<?php

namespace SakibulHaque\LaravelChatbot\Services;

use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;

class ChatbotService
{
    public function __construct(
        protected MatchingService $matchingService,
        protected ConversationService $conversationService
    ) {
    }

    public function reply(string $message, array $context = []): array
    {
        $conversation = $this->conversationService->start($context);
        $userMessage = $this->conversationService->logMessage($conversation, 'user', $message);

        $match = $this->matchingService->match($message);

        if (! $match) {
            $fallback = (string) ChatbotSetting::getValue('fallback_message', config('chatbot.fallback_message'));
            $this->conversationService->logUnansweredQuestion(
                $conversation,
                $userMessage,
                $message,
                $this->matchingService->normalize($message)
            );
            $this->conversationService->logMessage($conversation, 'bot', $fallback);

            return [
                'reply' => $fallback,
                'matched' => false,
                'confidence' => 0,
                'session_id' => $conversation?->session_id ?? ($context['session_id'] ?? null),
            ];
        }

        $reply = $match['questionnaire']->answer;

        $this->conversationService->logMessage(
            $conversation,
            'bot',
            $reply,
            $match['questionnaire']->id,
            $match['score']
        );

        return [
            'reply' => $reply,
            'matched' => true,
            'confidence' => $match['score'],
            'strategy' => $match['strategy'],
            'session_id' => $conversation?->session_id ?? ($context['session_id'] ?? null),
        ];
    }
}
