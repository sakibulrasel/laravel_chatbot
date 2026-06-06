<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Http\Requests\ImportQuestionnairesRequest;
use SakibulHaque\LaravelChatbot\Http\Requests\QuestionnaireRequest;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;
use SakibulHaque\LaravelChatbot\Services\QuestionnaireImportExportService;

class QuestionnaireController extends Controller
{
    public function __construct(protected QuestionnaireImportExportService $importExportService)
    {
    }

    public function index(Request $request): View
    {
        $questionnaires = ChatbotQuestionnaire::query()
            ->with('category')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = trim((string) $request->input('q'));
                $query->where(function ($innerQuery) use ($term): void {
                    $innerQuery
                        ->where('question', 'like', "%{$term}%")
                        ->orWhere('answer', 'like', "%{$term}%")
                        ->orWhere('keywords', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request): void {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->input('status') === 'active');
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $categories = ChatbotCategory::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view('chatbot::admin.questionnaires.index', compact('questionnaires', 'categories'));
    }

    public function create(): View
    {
        $categories = ChatbotCategory::query()->where('status', true)->orderBy('name')->get();

        return view('chatbot::admin.questionnaires.create', compact('categories'));
    }

    public function store(QuestionnaireRequest $request): RedirectResponse
    {
        ChatbotQuestionnaire::query()->create($this->payload($request->validated()));

        return redirect()
            ->route('chatbot.admin.questionnaires.index')
            ->with('status', 'Question created.');
    }

    public function edit(ChatbotQuestionnaire $questionnaire): View
    {
        $categories = ChatbotCategory::query()->where('status', true)->orderBy('name')->get();

        return view('chatbot::admin.questionnaires.edit', compact('questionnaire', 'categories'));
    }

    public function update(QuestionnaireRequest $request, ChatbotQuestionnaire $questionnaire): RedirectResponse
    {
        $questionnaire->update($this->payload($request->validated()));

        return redirect()
            ->route('chatbot.admin.questionnaires.index')
            ->with('status', 'Question updated.');
    }

    public function destroy(ChatbotQuestionnaire $questionnaire): RedirectResponse
    {
        $questionnaire->delete();

        return redirect()
            ->route('chatbot.admin.questionnaires.index')
            ->with('status', 'Question deleted.');
    }

    public function export(): Response
    {
        $rows = $this->importExportService->exportRows();
        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, ['question', 'answer', 'keywords', 'category', 'status', 'sort_order']);

        foreach ($rows as $row) {
            fputcsv($stream, $row);
        }

        rewind($stream);
        $content = stream_get_contents($stream) ?: '';
        fclose($stream);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="chatbot-questionnaires.csv"',
        ]);
    }

    public function import(ImportQuestionnairesRequest $request): RedirectResponse
    {
        $result = $this->importExportService->importFromCsv(
            $request->file('file'),
            $request->boolean('create_missing_categories', true)
        );

        return redirect()
            ->route('chatbot.admin.questionnaires.index')
            ->with('status', "{$result['imported']} questionnaire record(s) imported.");
    }

    protected function payload(array $data): array
    {
        $data['status'] = (bool) ($data['status'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
