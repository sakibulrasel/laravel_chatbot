<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Models\ChatbotConversation;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $days = in_array((int) $request->input('days', 7), [7, 30, 90], true)
            ? (int) $request->input('days', 7)
            : 7;

        $since = now()->subDays($days - 1)->startOfDay();

        $dailyConversations = ChatbotConversation::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->where('created_at', '>=', $since)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('day')
            ->get();

        $topMatchedQuestions = ChatbotQuestionnaire::query()
            ->withCount(['messages' => fn ($query) => $query->where('created_at', '>=', $since)])
            ->orderByDesc('messages_count')
            ->limit(10)
            ->get();

        $topFailedQuestions = ChatbotUnansweredQuestion::query()
            ->select('normalized_question')
            ->selectRaw('MIN(question) as example_question')
            ->selectRaw('COUNT(*) as total')
            ->where('created_at', '>=', $since)
            ->groupBy('normalized_question')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $summary = [
            'conversations' => ChatbotConversation::query()->where('created_at', '>=', $since)->count(),
            'resolved_failures' => ChatbotUnansweredQuestion::query()->where('status', 'resolved')->where('created_at', '>=', $since)->count(),
            'pending_failures' => ChatbotUnansweredQuestion::query()->where('status', 'pending')->where('created_at', '>=', $since)->count(),
        ];

        return view('chatbot::admin.analytics', compact(
            'days',
            'dailyConversations',
            'topMatchedQuestions',
            'topFailedQuestions',
            'summary'
        ));
    }
}
