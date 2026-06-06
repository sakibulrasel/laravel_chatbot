@extends('chatbot::admin.layout', ['title' => 'Categories'])

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; gap: 16px; align-items: center;">
            <div>
                <h1 style="margin: 0;">Categories</h1>
                <p class="muted">Group chatbot questions by topic.</p>
            </div>
            <a class="button" href="{{ route('chatbot.admin.categories.create') }}">Add Category</a>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('chatbot.admin.categories.index') }}" style="display:grid;gap:16px;grid-template-columns:2fr 1fr auto;align-items:end;margin-bottom:20px;">
            <label style="margin-bottom:0;">
                Search
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or slug">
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
                <a class="button secondary" href="{{ route('chatbot.admin.categories.index') }}">Reset</a>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Questions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->status ? 'Active' : 'Inactive' }}</td>
                        <td>{{ $category->questionnaires_count }}</td>
                        <td>
                            <a class="button secondary" href="{{ route('chatbot.admin.categories.edit', $category) }}">Edit</a>
                            <form class="inline" method="POST" action="{{ route('chatbot.admin.categories.destroy', $category) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button" type="submit" onclick="return confirm('Delete this category?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No categories added yet.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 18px;">{{ $categories->links() }}</div>
    </div>
@endsection
