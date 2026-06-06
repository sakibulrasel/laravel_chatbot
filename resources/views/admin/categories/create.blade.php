@extends('chatbot::admin.layout', ['title' => 'Create Category'])

@section('content')
    <div class="card">
        <h1>Create Category</h1>
        <form method="POST" action="{{ route('chatbot.admin.categories.store') }}">
            @csrf
            @include('chatbot::admin.categories._form', ['submitLabel' => 'Save Category'])
        </form>
    </div>
@endsection
