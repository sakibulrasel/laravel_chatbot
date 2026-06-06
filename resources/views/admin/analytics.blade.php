@extends('chatbot::admin.layout', ['title' => 'Chatbot Analytics'])

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;gap:16px;align-items:end;flex-wrap:wrap;">
            <div>
                <h1 style="margin:0;">Analytics</h1>
                <p class="muted">Conversation volume, matched questions, and failed prompts.</p>
            </div>

            <form method="GET" action="{{ route('chatbot.admin.analytics') }}" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap;">
                <label style="margin-bottom:0;">
                    Period
                    <select name="days">
                        <option value="7" @selected($days === 7)>Last 7 days</option>
                        <option value="30" @selected($days === 30)>Last 30 days</option>
                        <option value="90" @selected($days === 90)>Last 90 days</option>
                    </select>
                </label>
                <button class="button" type="submit">Apply</button>
            </form>
        </div>
    </div>

    <div class="grid stats">
        <div class="card stat"><span class="muted">Conversations</span><strong>{{ $summary['conversations'] }}</strong></div>
        <div class="card stat"><span class="muted">Resolved Failures</span><strong>{{ $summary['resolved_failures'] }}</strong></div>
        <div class="card stat"><span class="muted">Pending Failures</span><strong>{{ $summary['pending_failures'] }}</strong></div>
    </div>

    <div class="card">
        <h2>Daily Conversations</h2>
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dailyConversations as $row)
                    <tr>
                        <td>{{ $row->day }}</td>
                        <td>{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="muted">No conversations in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Top Matched Questions</h2>
        <table>
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Matches</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topMatchedQuestions as $question)
                    <tr>
                        <td>{{ $question->question }}</td>
                        <td>{{ $question->messages_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="muted">No matched questions in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Top Failed Questions</h2>
        <table>
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Failures</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topFailedQuestions as $question)
                    <tr>
                        <td>{{ $question->example_question }}</td>
                        <td>{{ $question->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="muted">No failed questions in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
