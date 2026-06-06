<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use SakibulHaque\LaravelChatbot\Models\ChatbotConversation;
use SakibulHaque\LaravelChatbot\Models\ChatbotMessage;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;
use SakibulHaque\LaravelChatbot\Tests\TestCase;

class AnalyticsTest extends TestCase
{
    public function test_admin_can_view_analytics_page(): void
    {
        $questionnaire = ChatbotQuestionnaire::query()->create([
            'question' => 'How do I contact support?',
            'answer' => 'Use the support form.',
            'status' => true,
            'sort_order' => 0,
        ]);

        $conversation = ChatbotConversation::query()->create([
            'session_id' => 'analytics-1',
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'bot',
            'message' => 'Use the support form.',
            'matched_questionnaire_id' => $questionnaire->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $failedMessage = ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'message' => 'I need a human agent',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        ChatbotUnansweredQuestion::query()->create([
            'conversation_id' => $conversation->id,
            'message_id' => $failedMessage->id,
            'question' => 'I need a human agent',
            'normalized_question' => 'i need a human agent',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->get('/chatbot-admin/analytics?days=7');

        $response->assertOk()
            ->assertSee('Analytics')
            ->assertSee('How do I contact support?')
            ->assertSee('I need a human agent');
    }
}
