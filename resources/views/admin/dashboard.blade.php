@extends('chatbot::admin.layout', ['title' => 'Chatbot Dashboard'])

@section('content')
    <div class="grid stats">
        <div class="card stat"><span class="muted">Total Questions</span><strong>{{ $stats['total_questions'] }}</strong></div>
        <div class="card stat"><span class="muted">Active Questions</span><strong>{{ $stats['active_questions'] }}</strong></div>
        <div class="card stat"><span class="muted">Total Conversations</span><strong>{{ $stats['total_conversations'] }}</strong></div>
        <div class="card stat"><span class="muted">Unanswered Questions</span><strong>{{ $stats['unanswered_questions'] }}</strong></div>
    </div>

    <div class="card">
        <h2>Recent Messages</h2>
        <table>
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Message</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentMessages as $message)
                    <tr>
                        <td>{{ $message->sender_type }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($message->message, 90) }}</td>
                        <td>{{ $message->created_at?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Most Asked Questions</h2>
        <table>
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Matches</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mostAskedQuestions as $question)
                    <tr>
                        <td>{{ $question->question }}</td>
                        <td>{{ $question->messages_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="muted">No matched questions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
