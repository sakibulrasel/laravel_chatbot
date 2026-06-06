@extends('chatbot::admin.layout', ['title' => 'Edit Category'])

@section('content')
    <div class="card">
        <h1>Edit Category</h1>
        <form method="POST" action="{{ route('chatbot.admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('chatbot::admin.categories._form', ['submitLabel' => 'Update Category'])
        </form>
    </div>
@endsection
