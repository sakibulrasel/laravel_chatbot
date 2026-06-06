<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;
use SakibulHaque\LaravelChatbot\Tests\TestCase;

class ChatbotMessageTest extends TestCase
{
    public function test_chatbot_returns_a_matching_answer(): void
    {
        $category = ChatbotCategory::query()->create([
            'name' => 'General',
            'slug' => 'general',
            'status' => true,
        ]);

        ChatbotQuestionnaire::query()->create([
            'question' => 'What are your working hours?',
            'answer' => 'We are open from 9 AM to 6 PM.',
            'keywords' => 'working hours,open time,office time',
            'category_id' => $category->id,
            'status' => true,
            'sort_order' => 0,
        ]);

        $response = $this->postJson('/chatbot/message', [
            'message' => 'what are your working hours',
            'session_id' => 'session-1',
        ]);

        $response->assertOk()
            ->assertJson([
                'matched' => true,
                'reply' => 'We are open from 9 AM to 6 PM.',
            ]);
    }

    public function test_chatbot_logs_unanswered_questions_when_no_match_is_found(): void
    {
        ChatbotSetting::setValue('fallback_message', 'Fallback reply');

        $response = $this->postJson('/chatbot/message', [
            'message' => 'How do I talk to a human?',
            'session_id' => 'session-2',
        ]);

        $response->assertOk()
            ->assertJson([
                'matched' => false,
                'reply' => 'Fallback reply',
            ]);

        $this->assertDatabaseHas('chatbot_unanswered_questions', [
            'question' => 'How do I talk to a human?',
            'status' => 'pending',
        ]);
    }
}
