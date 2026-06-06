<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Http\Requests\ResolveUnansweredQuestionRequest;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Models\ChatbotUnansweredQuestion;

class UnansweredQuestionController extends Controller
{
    public function index(Request $request): View
    {
        $unansweredQuestions = ChatbotUnansweredQuestion::query()
            ->with('conversation')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = trim((string) $request->input('q'));
                $query->where('question', 'like', "%{$term}%");
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', (string) $request->input('status'));
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $categories = ChatbotCategory::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view('chatbot::admin.unanswered.index', compact('unansweredQuestions', 'categories'));
    }

    public function resolve(ResolveUnansweredQuestionRequest $request, ChatbotUnansweredQuestion $unansweredQuestion): RedirectResponse
    {
        $data = $request->validated();

        $questionnaire = ChatbotQuestionnaire::query()->create([
            'question' => $unansweredQuestion->question,
            'answer' => $data['answer'],
            'keywords' => $data['keywords'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'status' => (bool) ($data['status'] ?? true),
            'sort_order' => 0,
        ]);

        $unansweredQuestion->update([
            'status' => 'resolved',
            'resolved_questionnaire_id' => $questionnaire->id,
            'resolved_at' => now(),
        ]);

        return back()->with('status', 'Unanswered question converted into a questionnaire.');
    }

    public function dismiss(ChatbotUnansweredQuestion $unansweredQuestion): RedirectResponse
    {
        $unansweredQuestion->update([
            'status' => 'dismissed',
            'resolved_at' => now(),
        ]);

        return back()->with('status', 'Unanswered question dismissed.');
    }
}
