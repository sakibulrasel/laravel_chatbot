<?php

namespace SakibulHaque\LaravelChatbot;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use SakibulHaque\LaravelChatbot\Console\CreateAdmin;
use SakibulHaque\LaravelChatbot\Console\InstallChatbot;
use SakibulHaque\LaravelChatbot\Console\PublishAssets;
use SakibulHaque\LaravelChatbot\Console\ResetPassword;
use SakibulHaque\LaravelChatbot\Http\Middleware\AuthenticateChatbotAdmin;
use SakibulHaque\LaravelChatbot\Services\ChatbotService;
use SakibulHaque\LaravelChatbot\Services\ConversationService;
use SakibulHaque\LaravelChatbot\Services\MatchingService;
use SakibulHaque\LaravelChatbot\Services\QuestionnaireImportExportService;
use SakibulHaque\LaravelChatbot\View\Components\ChatbotWidget;

class ChatbotServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/chatbot.php', 'chatbot');

        $this->app->singleton(MatchingService::class);
        $this->app->singleton(ConversationService::class);
        $this->app->singleton(ChatbotService::class);
        $this->app->singleton(QuestionnaireImportExportService::class);
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('chatbot.admin.auth', AuthenticateChatbotAdmin::class);

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'chatbot');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        Blade::component('chatbot-widget', ChatbotWidget::class);

        $this->publishes([
            __DIR__ . '/../config/chatbot.php' => config_path('chatbot.php'),
        ], 'chatbot-config');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'chatbot-migrations');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/chatbot'),
        ], 'chatbot-views');

        $this->publishes([
            __DIR__ . '/../resources/assets' => public_path('vendor/chatbot'),
        ], 'chatbot-assets');

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallChatbot::class,
                CreateAdmin::class,
                ResetPassword::class,
                PublishAssets::class,
            ]);
        }
    }
}
