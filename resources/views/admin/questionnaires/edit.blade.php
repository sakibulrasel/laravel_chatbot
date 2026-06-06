@extends('chatbot::admin.layout', ['title' => 'Edit Question'])

@section('content')
    <div class="card">
        <h1>Edit Question</h1>
        <form method="POST" action="{{ route('chatbot.admin.questionnaires.update', $questionnaire) }}">
            @csrf
            @method('PUT')
            @include('chatbot::admin.questionnaires._form', ['submitLabel' => 'Update Question'])
        </form>
    </div>
@endsection
