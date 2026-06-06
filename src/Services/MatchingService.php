<?php

namespace SakibulHaque\LaravelChatbot\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use SakibulHaque\LaravelChatbot\Models\ChatbotQuestionnaire;

class MatchingService
{
    public function normalize(string $value): string
    {
        return Str::of($value)
            ->lower()
            ->squish()
            ->replaceMatches('/[^a-z0-9\s]/', '')
            ->toString();
    }

    public function match(string $message): ?array
    {
        $normalizedMessage = $this->normalize($message);

        $questionnaires = ChatbotQuestionnaire::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->get();

        $exact = $questionnaires->first(fn (ChatbotQuestionnaire $item) => $this->normalize($item->question) === $normalizedMessage);

        if ($exact) {
            return ['questionnaire' => $exact, 'score' => 1.0, 'strategy' => 'exact'];
        }

        $keywordMatch = $this->keywordMatch($questionnaires, $normalizedMessage);

        if ($keywordMatch) {
            return $keywordMatch;
        }

        $similarityMatch = $this->similarityMatch($questionnaires, $normalizedMessage);

        if ($similarityMatch && $similarityMatch['score'] >= 0.55) {
            return $similarityMatch;
        }

        return null;
    }

    protected function keywordMatch(Collection $questionnaires, string $normalizedMessage): ?array
    {
        $best = null;

        foreach ($questionnaires as $questionnaire) {
            $keywords = collect(explode(',', (string) $questionnaire->keywords))
                ->map(fn (string $keyword) => trim($this->normalize($keyword)))
                ->filter();

            $matched = $keywords->filter(fn (string $keyword) => $keyword !== '' && Str::contains($normalizedMessage, $keyword))->count();

            if ($matched === 0) {
                continue;
            }

            $score = min(0.95, 0.6 + ($matched * 0.1));

            if (! $best || $score > $best['score']) {
                $best = ['questionnaire' => $questionnaire, 'score' => $score, 'strategy' => 'keyword'];
            }
        }

        return $best;
    }

    protected function similarityMatch(Collection $questionnaires, string $normalizedMessage): ?array
    {
        $best = null;

        foreach ($questionnaires as $questionnaire) {
            similar_text($normalizedMessage, $this->normalize($questionnaire->question), $percent);
            $score = round($percent / 100, 2);

            if (! $best || $score > $best['score']) {
                $best = ['questionnaire' => $questionnaire, 'score' => $score, 'strategy' => 'similarity'];
            }
        }

        return $best;
    }

}
