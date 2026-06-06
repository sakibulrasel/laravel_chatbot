<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    public function test_admin_can_create_category(): void
    {
        $response = $this->withSession(['chatbot_admin_id' => 1])->post('/chatbot-admin/categories', [
            'name' => 'Support',
            'slug' => 'support',
            'status' => '1',
        ]);

        $response->assertRedirect('/chatbot-admin/categories');

        $this->assertDatabaseHas('chatbot_categories', [
            'name' => 'Support',
            'slug' => 'support',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $category = ChatbotCategory::query()->create([
            'name' => 'General',
            'slug' => 'general',
            'status' => true,
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])->put("/chatbot-admin/categories/{$category->id}", [
            'name' => 'General FAQ',
            'slug' => 'general-faq',
            'status' => '1',
        ]);

        $response->assertRedirect('/chatbot-admin/categories');

        $this->assertDatabaseHas('chatbot_categories', [
            'id' => $category->id,
            'name' => 'General FAQ',
            'slug' => 'general-faq',
        ]);
    }
}
