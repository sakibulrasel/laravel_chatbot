@extends('chatbot::admin.layout', ['title' => 'Create Question'])

@section('content')
    <div class="card">
        <h1>Create Question</h1>
        <form method="POST" action="{{ route('chatbot.admin.questionnaires.store') }}">
            @csrf
            @include('chatbot::admin.questionnaires._form', ['submitLabel' => 'Save Question'])
        </form>
    </div>
@endsection
