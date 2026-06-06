<?php

namespace SakibulHaque\LaravelChatbot\Console;

use Illuminate\Console\Command;

class PublishAssets extends Command
{
    protected $signature = 'chatbot:publish-assets {--force : Overwrite existing published assets}';

    protected $description = 'Publish chatbot frontend assets';

    public function handle(): int
    {
        $this->call('vendor:publish', [
            '--tag' => 'chatbot-assets',
            '--force' => (bool) $this->option('force'),
        ]);

        $this->components->info('Chatbot assets published.');

        return self::SUCCESS;
    }
}
