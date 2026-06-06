<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use Illuminate\Http\UploadedFile;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Tests\TestCase;

class QuestionnaireImportExportTest extends TestCase
{
    public function test_admin_can_export_questionnaires_as_csv(): void
    {
        $category = ChatbotCategory::query()->create([
            'name' => 'Support',
            'slug' => 'support',
            'status' => true,
        ]);

        ChatbotQuestionnaire::query()->create([
            'question' => 'How do I contact support?',
            'answer' => 'Use the support form.',
            'keywords' => 'support,contact',
            'category_id' => $category->id,
            'status' => true,
            'sort_order' => 2,
        ]);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->get('/chatbot-admin/questionnaires-export');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertSee('question,answer,keywords,category,status,sort_order', false);
        $response->assertSee('How do I contact support?', false);
    }

    public function test_admin_can_import_questionnaires_from_csv(): void
    {
        $csv = implode("\n", [
            'question,answer,keywords,category,status,sort_order',
            '"What are your hours?","We are open 9 AM to 6 PM.","hours,time,open","General","active","1"',
        ]);

        $file = UploadedFile::fake()->createWithContent('questionnaires.csv', $csv);

        $response = $this->withSession(['chatbot_admin_id' => 1])
            ->post('/chatbot-admin/questionnaires-import', [
                'file' => $file,
                'create_missing_categories' => '1',
            ]);

        $response->assertRedirect('/chatbot-admin/questionnaires');

        $this->assertDatabaseHas('chatbot_categories', [
            'name' => 'General',
            'slug' => 'general',
        ]);

        $this->assertDatabaseHas('chatbot_questionnaires', [
            'question' => 'What are your hours?',
            'answer' => 'We are open 9 AM to 6 PM.',
            'status' => 1,
            'sort_order' => 1,
        ]);
    }
}
