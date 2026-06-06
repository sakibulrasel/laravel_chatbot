@extends('chatbot::admin.layout', ['title' => 'Unanswered Questions'])

@section('content')
    <div class="card">
        <h1>Unanswered Questions</h1>
        <p class="muted">Review failed user prompts and convert them into questionnaire entries.</p>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('chatbot.admin.unanswered.index') }}" style="display:grid;gap:16px;grid-template-columns:2fr 1fr auto;align-items:end;">
            <label style="margin-bottom:0;">
                Search
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search failed questions">
            </label>

            <label style="margin-bottom:0;">
                Status
                <select name="status">
                    <option value="">All statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
                    <option value="dismissed" @selected(request('status') === 'dismissed')>Dismissed</option>
                </select>
            </label>

            <div style="display:flex;gap:10px;">
                <button class="button" type="submit">Filter</button>
                <a class="button secondary" href="{{ route('chatbot.admin.unanswered.index') }}">Reset</a>
            </div>
        </form>
    </div>

    @forelse ($unansweredQuestions as $unansweredQuestion)
        <div class="card">
            <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;">
                <div>
                    <div class="badge">{{ ucfirst($unansweredQuestion->status) }}</div>
                    <h2 style="margin-bottom:8px;">{{ $unansweredQuestion->question }}</h2>
                    <div class="muted">
                        Logged {{ $unansweredQuestion->created_at?->diffForHumans() }}
                        @if ($unansweredQuestion->conversation?->session_id)
                            | Session: {{ $unansweredQuestion->conversation->session_id }}
                        @endif
                    </div>
                </div>

                @if ($unansweredQuestion->status === 'pending')
                    <form method="POST" action="{{ route('chatbot.admin.unanswered.dismiss', $unansweredQuestion) }}">
                        @csrf
                        <button class="button secondary" type="submit">Dismiss</button>
                    </form>
                @endif
            </div>

            @if ($unansweredQuestion->status === 'pending')
                <form method="POST" action="{{ route('chatbot.admin.unanswered.resolve', $unansweredQuestion) }}" style="margin-top:18px;">
                    @csrf
                    <label>
                        Answer
                        <textarea name="answer" rows="4" required>{{ old('answer') }}</textarea>
                        @error('answer') <div class="error">{{ $message }}</div> @enderror
                    </label>

                    <div class="row">
                        <label>
                            Keywords
                            <input type="text" name="keywords" value="{{ old('keywords') }}" placeholder="hours, support, delivery">
                            @error('keywords') <div class="error">{{ $message }}</div> @enderror
                        </label>

                        <label>
                            Category
                            <select name="category_id">
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="error">{{ $message }}</div> @enderror
                        </label>
                    </div>

                    <label>
                        <input type="hidden" name="status" value="1">
                        <input type="checkbox" name="status" value="1" checked style="width: auto; margin-right: 8px;">
                        Create as active question
                    </label>

                    <button class="button" type="submit">Convert to Questionnaire</button>
                </form>
            @else
                <div style="margin-top:14px;" class="muted">
                    @if ($unansweredQuestion->status === 'resolved')
                        Resolved {{ $unansweredQuestion->resolved_at?->diffForHumans() }}.
                    @else
                        Dismissed {{ $unansweredQuestion->resolved_at?->diffForHumans() }}.
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="card">
            <p class="muted">No unanswered questions logged yet.</p>
        </div>
    @endforelse

    <div>{{ $unansweredQuestions->links() }}</div>
@endsection
