<?php

use Illuminate\Support\Facades\Route;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\AuthController;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\AnalyticsController;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\CategoryController;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\DashboardController;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\QuestionnaireController;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\SettingsController;
use SakibulHaque\LaravelChatbot\Http\Controllers\Admin\UnansweredQuestionController;
use SakibulHaque\LaravelChatbot\Http\Controllers\ChatbotController;

Route::prefix(config('chatbot.route_prefix', 'chatbot-admin'))
    ->middleware(config('chatbot.middleware', ['web']))
    ->name('chatbot.admin.')
    ->group(function (): void {
        if (! config('chatbot.use_host_auth', false)) {
            Route::get('/login', [AuthController::class, 'create'])->name('login');
            Route::post('/login', [AuthController::class, 'store'])->name('login.store');
        }

        Route::middleware(
            config(
                'chatbot.admin_middleware',
                config('chatbot.use_host_auth', false) ? ['web', 'auth'] : ['web', 'chatbot.admin.auth']
            )
        )
            ->group(function (): void {
                if (! config('chatbot.use_host_auth', false)) {
                    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
                }

                Route::get('/dashboard', DashboardController::class)->name('dashboard');
                Route::get('/analytics', AnalyticsController::class)->name('analytics');

                Route::resource('categories', CategoryController::class)
                    ->except(['show']);

                Route::resource('questionnaires', QuestionnaireController::class)
                    ->except(['show']);
                Route::get('/questionnaires-export', [QuestionnaireController::class, 'export'])->name('questionnaires.export');
                Route::get('/questionnaires-sample', [QuestionnaireController::class, 'sample'])->name('questionnaires.sample');
                Route::post('/questionnaires-import', [QuestionnaireController::class, 'import'])->name('questionnaires.import');

                Route::get('/unanswered-questions', [UnansweredQuestionController::class, 'index'])->name('unanswered.index');
                Route::post('/unanswered-questions/{unansweredQuestion}/resolve', [UnansweredQuestionController::class, 'resolve'])->name('unanswered.resolve');
                Route::post('/unanswered-questions/{unansweredQuestion}/dismiss', [UnansweredQuestionController::class, 'dismiss'])->name('unanswered.dismiss');

                Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
                Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
            });
    });

Route::prefix(config('chatbot.public_route_prefix', 'chatbot'))
    ->middleware(config('chatbot.middleware', ['web']))
    ->name('chatbot.')
    ->group(function (): void {
        Route::get('/widget', [ChatbotController::class, 'widget'])->name('widget');
        Route::get('/config', [ChatbotController::class, 'config'])->name('config');
        Route::post('/message', [ChatbotController::class, 'message'])
            ->middleware('throttle:60,1')
            ->name('message');
    });
