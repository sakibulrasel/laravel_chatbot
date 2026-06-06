<?php

namespace SakibulHaque\LaravelChatbot\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;

class QuestionnaireImportExportService
{
    public function exportRows(): array
    {
        return ChatbotQuestionnaire::query()
            ->with('category')
            ->orderBy('id')
            ->get()
            ->map(function (ChatbotQuestionnaire $questionnaire): array {
                return [
                    'question' => $questionnaire->question,
                    'answer' => $questionnaire->answer,
                    'keywords' => $questionnaire->keywords,
                    'category' => $questionnaire->category?->name,
                    'status' => $questionnaire->status ? 'active' : 'inactive',
                    'sort_order' => $questionnaire->sort_order,
                ];
            })
            ->all();
    }

    public function importFromCsv(UploadedFile $file, bool $createMissingCategories = true): array
    {
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            throw new RuntimeException('Unable to open the uploaded CSV file.');
        }

        try {
            $header = fgetcsv($handle);

            if (! is_array($header)) {
                throw new RuntimeException('The CSV file is empty.');
            }

            $normalizedHeader = array_map(
                fn ($value) => Str::of((string) $value)->trim()->lower()->toString(),
                $header
            );

            $requiredColumns = ['question', 'answer'];

            foreach ($requiredColumns as $column) {
                if (! in_array($column, $normalizedHeader, true)) {
                    throw new RuntimeException("Missing required CSV column: {$column}.");
                }
            }

            $imported = 0;

            DB::transaction(function () use ($handle, $normalizedHeader, $createMissingCategories, &$imported): void {
                while (($row = fgetcsv($handle)) !== false) {
                    if ($this->isEmptyRow($row)) {
                        continue;
                    }

                    $payload = $this->mapRow($normalizedHeader, $row);

                    Validator::make($payload, [
                        'question' => ['required', 'string', 'max:1000'],
                        'answer' => ['required', 'string'],
                        'keywords' => ['nullable', 'string', 'max:1000'],
                        'category' => ['nullable', 'string', 'max:255'],
                        'status' => ['nullable', 'string'],
                        'sort_order' => ['nullable', 'integer', 'min:0'],
                    ])->validate();

                    $categoryId = $this->resolveCategoryId($payload['category'] ?? null, $createMissingCategories);

                    ChatbotQuestionnaire::query()->updateOrCreate(
                        ['question' => $payload['question']],
                        [
                            'answer' => $payload['answer'],
                            'keywords' => $payload['keywords'] ?? null,
                            'category_id' => $categoryId,
                            'status' => $this->normalizeStatus($payload['status'] ?? null),
                            'sort_order' => (int) ($payload['sort_order'] ?? 0),
                        ]
                    );

                    $imported++;
                }
            });

            return ['imported' => $imported];
        } finally {
            fclose($handle);
        }
    }

    protected function mapRow(array $header, array $row): array
    {
        $mapped = [];

        foreach ($header as $index => $column) {
            $mapped[$column] = isset($row[$index]) ? trim((string) $row[$index]) : null;
        }

        return $mapped;
    }

    protected function resolveCategoryId(?string $categoryName, bool $createMissingCategories): ?int
    {
        if (! $categoryName) {
            return null;
        }

        $category = ChatbotCategory::query()
            ->where('name', $categoryName)
            ->orWhere('slug', Str::slug($categoryName))
            ->first();

        if (! $category && $createMissingCategories) {
            $category = ChatbotCategory::query()->create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'status' => true,
            ]);
        }

        if (! $category) {
            throw new RuntimeException("Category not found for imported row: {$categoryName}.");
        }

        return $category->id;
    }

    protected function normalizeStatus(?string $status): bool
    {
        return in_array(Str::lower((string) $status), ['1', 'true', 'active', 'yes'], true);
    }

    protected function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
