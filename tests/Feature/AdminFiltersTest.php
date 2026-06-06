<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotConversation;
use SakibulHaque\LaravelChatbot\Models\ChatbotMessage;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;
use SakibulHaque\LaravelChatbot\Tests\TestCase;

class AdminFiltersTest extends TestCase
{
    public function test_category_list_can_be_filtered_by_search_term(): void
    {
        ChatbotCategory::query()->create([
            'name' => 'Support',
            'slug' => 'support',
            'status' => true,
        ]);

        ChatbotCategory::query()->create([
            'name' => 'Billing',
            'slug' => 'billing',
            'status' => true,
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->get('/chatbot-admin/categories?q=supp');

        $response->assertOk()
            ->assertSee('Support')
            ->assertDontSee('Billing');
    }

    public function test_questionnaire_list_can_be_filtered_by_category_and_status(): void
    {
        $support = ChatbotCategory::query()->create([
            'name' => 'Support',
            'slug' => 'support',
            'status' => true,
        ]);

        $pricing = ChatbotCategory::query()->create([
            'name' => 'Pricing',
            'slug' => 'pricing',
            'status' => true,
        ]);

        ChatbotQuestionnaire::query()->create([
            'question' => 'How do I contact support?',
            'answer' => 'Use the support form.',
            'category_id' => $support->id,
            'status' => true,
            'sort_order' => 0,
        ]);

        ChatbotQuestionnaire::query()->create([
            'question' => 'What is the enterprise plan price?',
            'answer' => 'Contact sales.',
            'category_id' => $pricing->id,
            'status' => false,
            'sort_order' => 0,
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->get("/chatbot-admin/questionnaires?category_id={$support->id}&status=active");

        $response->assertOk()
            ->assertSee('How do I contact support?')
            ->assertDontSee('What is the enterprise plan price?');
    }

    public function test_unanswered_list_can_be_filtered_by_status(): void
    {
        $conversation = ChatbotConversation::query()->create([
            'session_id' => 'conversation-filters',
            'started_at' => now(),
        ]);

        $pendingMessage = ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'message' => 'Pending question',
        ]);

        $resolvedMessage = ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'message' => 'Resolved question',
        ]);

        ChatbotUnansweredQuestion::query()->create([
            'conversation_id' => $conversation->id,
            'message_id' => $pendingMessage->id,
            'question' => 'Pending question',
            'normalized_question' => 'pending question',
            'status' => 'pending',
        ]);

        ChatbotUnansweredQuestion::query()->create([
            'conversation_id' => $conversation->id,
            'message_id' => $resolvedMessage->id,
            'question' => 'Resolved question',
            'normalized_question' => 'resolved question',
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->get('/chatbot-admin/unanswered-questions?status=pending');

        $response->assertOk()
            ->assertSee('Pending question')
            ->assertDontSee('Resolved question');
    }
}
