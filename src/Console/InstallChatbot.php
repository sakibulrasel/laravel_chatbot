<?php

namespace SakibulHaque\LaravelChatbot\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use SakibulHaque\LaravelChatbot\Models\ChatbotAdmin;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;

class InstallChatbot extends Command
{
    protected $signature = 'chatbot:install';

    protected $description = 'Install the Laravel chatbot package';

    public function handle(): int
    {
        $this->callSilent('vendor:publish', ['--tag' => 'chatbot-config', '--force' => true]);
        $this->callSilent('vendor:publish', ['--tag' => 'chatbot-migrations', '--force' => true]);
        $this->callSilent('vendor:publish', ['--tag' => 'chatbot-assets', '--force' => true]);

        $this->components->info('Running chatbot migrations...');
        Artisan::call('migrate');
        $this->output->write(Artisan::output());

        $username = $this->ask('Enter chatbot admin username');
        $password = $this->secret('Enter chatbot admin password');
        $confirmed = $this->secret('Confirm password');

        if ($password !== $confirmed) {
            $this->components->error('Passwords do not match.');

            return self::FAILURE;
        }

        ChatbotAdmin::query()->updateOrCreate(
            ['username' => $username],
            ['password' => $password, 'status' => true]
        );

        $this->seedDefaultSettings();

        if ($this->confirm('Do you want to install demo questions?', false)) {
            $this->seedDemoData();
        }

        $this->components->info('Laravel Chatbot installed successfully.');

        return self::SUCCESS;
    }

    protected function seedDefaultSettings(): void
    {
        foreach ([
            'chatbot_name' => config('chatbot.chatbot_name'),
            'welcome_message' => config('chatbot.welcome_message'),
            'fallback_message' => config('chatbot.fallback_message'),
            'widget_position' => config('chatbot.widget_position'),
            'primary_color' => config('chatbot.primary_color'),
            'show_branding' => config('chatbot.show_branding'),
            'collect_user_email' => config('chatbot.collect_user_email'),
            'collect_user_name' => config('chatbot.collect_user_name'),
            'store_conversations' => config('chatbot.store_conversations'),
            'enable_widget' => config('chatbot.enable_widget'),
        ] as $key => $value) {
            ChatbotSetting::setValue($key, $value);
        }
    }

    protected function seedDemoData(): void
    {
        $category = ChatbotCategory::query()->firstOrCreate(
            ['slug' => 'general'],
            ['name' => 'General', 'status' => true]
        );

        ChatbotQuestionnaire::query()->updateOrCreate(
            ['question' => 'What are your working hours?'],
            [
                'answer' => 'We are open from 9 AM to 6 PM.',
                'keywords' => 'working hours,open time,close time,office time',
                'category_id' => $category->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );
    }
}
