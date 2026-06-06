<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotConversation;
use SakibulHaque\LaravelChatbot\Models\ChatbotMessage;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;
use SakibulHaque\LaravelChatbot\Tests\TestCase;

class UnansweredQuestionReviewTest extends TestCase
{
    public function test_admin_can_resolve_unanswered_question_into_questionnaire(): void
    {
        $category = ChatbotCategory::query()->create([
            'name' => 'Support',
            'slug' => 'support',
            'status' => true,
        ]);

        $conversation = ChatbotConversation::query()->create([
            'session_id' => 'conversation-1',
            'started_at' => now(),
        ]);

        $message = ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'message' => 'Can I reach a human agent?',
        ]);

        $unansweredQuestion = ChatbotUnansweredQuestion::query()->create([
            'conversation_id' => $conversation->id,
            'message_id' => $message->id,
            'question' => 'Can I reach a human agent?',
            'normalized_question' => 'can i reach a human agent',
            'status' => 'pending',
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->post("/chatbot-admin/unanswered-questions/{$unansweredQuestion->id}/resolve", [
                'answer' => 'Yes, please contact support@example.com.',
                'keywords' => 'human,support,agent',
                'category_id' => $category->id,
                'status' => '1',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('chatbot_questionnaires', [
            'question' => 'Can I reach a human agent?',
            'answer' => 'Yes, please contact support@example.com.',
            'category_id' => $category->id,
        ]);

        $this->assertDatabaseHas('chatbot_unanswered_questions', [
            'id' => $unansweredQuestion->id,
            'status' => 'resolved',
        ]);
    }
}
