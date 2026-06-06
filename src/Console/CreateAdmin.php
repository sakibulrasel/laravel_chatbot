<?php

namespace SakibulHaque\LaravelChatbot\Console;

use Illuminate\Console\Command;
use SakibulHaque\LaravelChatbot\Models\ChatbotAdmin;

class CreateAdmin extends Command
{
    protected $signature = 'chatbot:create-admin {username} {--name=} {--email=}';

    protected $description = 'Create a chatbot admin user';

    public function handle(): int
    {
        $password = $this->secret('Enter chatbot admin password');
        $confirmed = $this->secret('Confirm password');

        if ($password !== $confirmed) {
            $this->components->error('Passwords do not match.');

            return self::FAILURE;
        }

        ChatbotAdmin::query()->updateOrCreate(
            ['username' => (string) $this->argument('username')],
            [
                'password' => $password,
                'name' => $this->option('name'),
                'email' => $this->option('email'),
                'status' => true,
            ]
        );

        $this->components->info('Chatbot admin saved.');

        return self::SUCCESS;
    }
}
