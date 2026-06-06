<?php

namespace SakibulHaque\LaravelChatbot\Console;

use Illuminate\Console\Command;
use SakibulHaque\LaravelChatbot\Models\ChatbotAdmin;

class ResetPassword extends Command
{
    protected $signature = 'chatbot:reset-password {username}';

    protected $description = 'Reset a chatbot admin password';

    public function handle(): int
    {
        $admin = ChatbotAdmin::query()
            ->where('username', (string) $this->argument('username'))
            ->first();

        if (! $admin) {
            $this->components->error('Chatbot admin not found.');

            return self::FAILURE;
        }

        $password = $this->secret('Enter new password');
        $confirmed = $this->secret('Confirm password');

        if ($password !== $confirmed) {
            $this->components->error('Passwords do not match.');

            return self::FAILURE;
        }

        $admin->password = $password;
        $admin->save();

        $this->components->info('Password updated.');

        return self::SUCCESS;
    }
}
