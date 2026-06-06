@extends('chatbot::admin.layout', ['title' => 'Questionnaires'])

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; gap: 16px; align-items: center;">
            <div>
                <h1 style="margin: 0;">Questionnaires</h1>
                <p class="muted">Manage rule-based question and answer pairs.</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="button secondary" href="{{ route('chatbot.admin.questionnaires.export') }}">Export CSV</a>
                <a class="button" href="{{ route('chatbot.admin.questionnaires.create') }}">Add Question</a>
            </div>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('chatbot.admin.questionnaires.import') }}" enctype="multipart/form-data" style="display:grid;gap:16px;grid-template-columns:2fr auto auto;align-items:end;margin-bottom:20px;">
            @csrf
            <label style="margin-bottom:0;">
                Import CSV
                <input type="file" name="file" accept=".csv,text/csv">
                @error('file') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label style="margin-bottom:0;">
                <input type="hidden" name="create_missing_categories" value="0">
                <input type="checkbox" name="create_missing_categories" value="1" checked style="width:auto;margin-right:8px;">
                Create missing categories
            </label>

            <div>
                <button class="button" type="submit">Import</button>
            </div>
        </form>

        <form method="GET" action="{{ route('chatbot.admin.questionnaires.index') }}" style="display:grid;gap:16px;grid-template-columns:2fr 1fr 1fr auto;align-items:end;margin-bottom:20px;">
            <label style="margin-bottom:0;">
                Search
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search question, answer, or keywords">
            </label>

            <label style="margin-bottom:0;">
                Category
                <select name="category_id">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>

            <label style="margin-bottom:0;">
                Status
                <select name="status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </label>

            <div style="display:flex;gap:10px;">
                <button class="button" type="submit">Filter</button>
                <a class="button secondary" href="{{ route('chatbot.admin.questionnaires.index') }}">Reset</a>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($questionnaires as $questionnaire)
                    <tr>
                        <td>{{ $questionnaire->question }}</td>
                        <td>{{ $questionnaire->category?->name ?? 'Uncategorized' }}</td>
                        <td>{{ $questionnaire->status ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a class="button secondary" href="{{ route('chatbot.admin.questionnaires.edit', $questionnaire) }}">Edit</a>
                            <form class="inline" method="POST" action="{{ route('chatbot.admin.questionnaires.destroy', $questionnaire) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button" type="submit" onclick="return confirm('Delete this question?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">No questions added yet.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 18px;">{{ $questionnaires->links() }}</div>
    </div>
@endsection
