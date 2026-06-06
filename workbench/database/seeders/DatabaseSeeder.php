<?php

namespace Workbench\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use SakibulHaque\LaravelChatbot\Models\ChatbotAdmin;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;
use Workbench\Database\Factories\UserFactory;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        UserFactory::new()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        ChatbotAdmin::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => 'password',
                'name' => 'Workbench Admin',
                'email' => 'admin@example.com',
                'status' => true,
            ]
        );

        foreach ([
            'chatbot_name' => 'Workbench Support Bot',
            'welcome_message' => 'Hello from the package workbench. Ask about hours, support, or pricing.',
            'fallback_message' => 'I could not match that yet. The unanswered question review will capture it.',
            'widget_position' => 'bottom-right',
            'primary_color' => '#2563eb',
            'show_branding' => true,
            'collect_user_email' => false,
            'collect_user_name' => false,
            'store_conversations' => true,
            'enable_widget' => true,
        ] as $key => $value) {
            ChatbotSetting::setValue($key, $value);
        }

        $general = ChatbotCategory::query()->firstOrCreate(
            ['slug' => 'general'],
            ['name' => 'General', 'status' => true]
        );

        $support = ChatbotCategory::query()->firstOrCreate(
            ['slug' => 'support'],
            ['name' => 'Support', 'status' => true]
        );

        $pricing = ChatbotCategory::query()->firstOrCreate(
            ['slug' => 'pricing'],
            ['name' => 'Pricing', 'status' => true]
        );

        foreach ([
            [
                'question' => 'What are your working hours?',
                'answer' => 'We are open from 9 AM to 6 PM, Sunday to Thursday.',
                'keywords' => 'hours,time,open,close,working hours',
                'category_id' => $general->id,
                'sort_order' => 1,
            ],
            [
                'question' => 'How can I contact support?',
                'answer' => 'You can contact support by email at support@example.com.',
                'keywords' => 'support,contact,help,email',
                'category_id' => $support->id,
                'sort_order' => 2,
            ],
            [
                'question' => 'Do you have custom pricing?',
                'answer' => 'Yes. Please contact sales@example.com for custom pricing.',
                'keywords' => 'pricing,custom pricing,sales,enterprise',
                'category_id' => $pricing->id,
                'sort_order' => 3,
            ],
        ] as $questionnaire) {
            ChatbotQuestionnaire::query()->updateOrCreate(
                ['question' => $questionnaire['question']],
                $questionnaire + ['status' => true]
            );
        }
    }
}
