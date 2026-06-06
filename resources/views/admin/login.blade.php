@extends('chatbot::admin.layout', ['title' => 'Chatbot Admin Login'])

@section('content')
    <div class="card" style="max-width: 440px; margin: 80px auto 0;">
        <h1 style="margin-top: 0;">Chatbot Admin Login</h1>
        <p class="muted">Use the credentials created during `php artisan chatbot:install`.</p>

        <form method="POST" action="{{ route('chatbot.admin.login.store') }}">
            @csrf
            <label>
                Username
                <input type="text" name="username" value="{{ old('username') }}" required>
                @error('username') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label>
                Password
                <input type="password" name="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </label>

            <button class="button" type="submit">Login</button>
        </form>
    </div>
@endsection
