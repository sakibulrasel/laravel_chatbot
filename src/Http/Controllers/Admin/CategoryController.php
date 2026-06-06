<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Http\Requests\CategoryRequest;
use SakibulHaque\LaravelChatbot\Models\ChatbotCategory;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ChatbotCategory::query()
            ->withCount('questionnaires')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = trim((string) $request->input('q'));
                $query->where(function ($innerQuery) use ($term): void {
                    $innerQuery
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->input('status') === 'active');
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('chatbot::admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('chatbot::admin.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        ChatbotCategory::query()->create($this->payload($request->validated()));

        return redirect()
            ->route('chatbot.admin.categories.index')
            ->with('status', 'Category created.');
    }

    public function edit(ChatbotCategory $category): View
    {
        return view('chatbot::admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, ChatbotCategory $category): RedirectResponse
    {
        $category->update($this->payload($request->validated()));

        return redirect()
            ->route('chatbot.admin.categories.index')
            ->with('status', 'Category updated.');
    }

    public function destroy(ChatbotCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('chatbot.admin.categories.index')
            ->with('status', 'Category deleted.');
    }

    protected function payload(array $data): array
    {
        $data['status'] = (bool) ($data['status'] ?? false);

        return $data;
    }
}
