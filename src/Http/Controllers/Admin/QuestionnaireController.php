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

    public function sample(): Response
    {
        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, ['question', 'answer', 'keywords', 'category', 'status', 'sort_order']);

        $sampleRows = [
            [
                'What are your office hours?',
                'Our office is open from 9:00 AM to 6:00 PM, Sunday to Thursday.',
                'office hours,opening time,business hours',
                'General Support',
                'active',
                '1',
            ],
            [
                'How can I contact Republic Insurance support?',
                'You can contact our support team through the hotline, email, or by visiting the nearest branch.',
                'support,contact,help,hotline,email',
                'Contact',
                'active',
                '2',
            ],
            [
                'Where is your head office located?',
                'Our head office address is available on the Contact Us page of the website.',
                'head office,address,location,office address',
                'Contact',
                'active',
                '3',
            ],
            [
                'What insurance products do you offer?',
                'We offer multiple insurance products including motor, fire, marine cargo, marine hull, engineering, and miscellaneous insurance services.',
                'products,insurance types,motor,fire,marine cargo,marine hull,engineering',
                'Products',
                'active',
                '4',
            ],
            [
                'How do I make an online payment?',
                'You can use the Online Payment option from the website homepage and complete the payment with the required policy information.',
                'online payment,payment,pay premium,bill',
                'Payments',
                'active',
                '5',
            ],
            [
                'How can I submit a motor insurance claim?',
                'To submit a motor claim, contact the claims department immediately and provide your policy details, incident information, and supporting documents.',
                'motor claim,submit claim,claims department,accident claim',
                'Claims',
                'active',
                '6',
            ],
            [
                'What documents are needed for a fire insurance claim?',
                'Claim documents may include the policy copy, incident report, photographs, claim form, and any supporting assessment documents.',
                'fire claim,claim documents,required documents,policy documents',
                'Claims',
                'active',
                '7',
            ],
            [
                'How can I find the nearest branch?',
                'You can view branch information from the branches section on the website or contact support for guidance.',
                'branch,nearest branch,branch address,office branch',
                'Branches',
                'active',
                '8',
            ],
            [
                'Can I renew my insurance policy online?',
                'Please contact our support team or nearest branch to confirm policy renewal steps and payment options.',
                'renew policy,policy renewal,insurance renewal',
                'Policy Service',
                'active',
                '9',
            ],
            [
                'How do I get a quotation for marine cargo insurance?',
                'You can submit a quotation request from the website quote form or contact our underwriting team for marine cargo pricing assistance.',
                'quotation,marine cargo quote,price estimate,premium quote',
                'Sales',
                'active',
                '10',
            ],
            [
                'What is covered under motor insurance?',
                'Motor insurance coverage depends on the policy type and may include accidental damage, third-party liability, and other approved benefits.',
                'motor insurance coverage,car insurance,vehicle policy',
                'Motor Insurance',
                'active',
                '11',
            ],
            [
                'What is covered under fire insurance?',
                'Fire insurance generally covers loss or damage caused by fire and related approved risks, subject to policy terms and conditions.',
                'fire insurance coverage,fire policy,property insurance',
                'Fire Insurance',
                'active',
                '12',
            ],
            [
                'What is marine cargo insurance?',
                'Marine cargo insurance helps protect goods in transit against covered loss or damage during shipment.',
                'marine cargo insurance,cargo cover,shipment insurance',
                'Marine Insurance',
                'active',
                '13',
            ],
            [
                'How long does claim settlement take?',
                'Claim settlement time depends on document completion, survey requirements, and policy verification.',
                'claim settlement,claim processing time,settlement time',
                'Claims',
                'active',
                '14',
            ],
        ];

        foreach ($sampleRows as $row) {
            fputcsv($stream, $row);
        }

        rewind($stream);
        $content = stream_get_contents($stream) ?: '';
        fclose($stream);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="chatbot-questionnaire-sample.csv"',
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
