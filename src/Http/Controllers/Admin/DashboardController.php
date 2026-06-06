<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Models\ChatbotConversation;
use SakibulHaque\LaravelChatbot\Models\ChatbotMessage;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_questions' => ChatbotQuestionnaire::query()->count(),
            'active_questions' => ChatbotQuestionnaire::query()->where('status', true)->count(),
            'total_conversations' => ChatbotConversation::query()->count(),
            'unanswered_questions' => ChatbotUnansweredQuestion::query()->where('status', 'pending')->count(),
        ];

        $recentMessages = ChatbotMessage::query()
            ->latest('id')
            ->limit(10)
            ->get();

        $mostAskedQuestions = ChatbotQuestionnaire::query()
            ->withCount('messages')
            ->orderByDesc('messages_count')
            ->limit(5)
            ->get();

        return view('chatbot::admin.dashboard', compact('stats', 'recentMessages', 'mostAskedQuestions'));
    }
}
