@extends('chatbot::admin.layout', ['title' => 'Chatbot Settings'])

@section('content')
    <div class="card">
        <h1>Settings</h1>
        <form method="POST" action="{{ route('chatbot.admin.settings.update') }}">
            @csrf

            <div class="row">
                <label>
                    Chatbot Name
                    <input type="text" name="chatbot_name" value="{{ old('chatbot_name', $settings['chatbot_name'] ?? config('chatbot.chatbot_name')) }}">
                    @error('chatbot_name') <div class="error">{{ $message }}</div> @enderror
                </label>

                <label>
                    Theme Color
                    <input type="text" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? config('chatbot.primary_color')) }}">
                    @error('primary_color') <div class="error">{{ $message }}</div> @enderror
                </label>
            </div>

            <label>
                Welcome Message
                <textarea name="welcome_message" rows="3">{{ old('welcome_message', $settings['welcome_message'] ?? config('chatbot.welcome_message')) }}</textarea>
                @error('welcome_message') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label>
                Fallback Message
                <textarea name="fallback_message" rows="3">{{ old('fallback_message', $settings['fallback_message'] ?? config('chatbot.fallback_message')) }}</textarea>
                @error('fallback_message') <div class="error">{{ $message }}</div> @enderror
            </label>

            <div class="row">
                <label>
                    Widget Position
                    <select name="widget_position">
                        <option value="bottom-right" @selected(old('widget_position', $settings['widget_position'] ?? config('chatbot.widget_position')) === 'bottom-right')>Bottom Right</option>
                        <option value="bottom-left" @selected(old('widget_position', $settings['widget_position'] ?? config('chatbot.widget_position')) === 'bottom-left')>Bottom Left</option>
                    </select>
                    @error('widget_position') <div class="error">{{ $message }}</div> @enderror
                </label>
            </div>

            @foreach ([
                'show_branding' => 'Show branding',
                'collect_user_email' => 'Collect user email',
                'collect_user_name' => 'Collect user name',
                'store_conversations' => 'Store conversation history',
                'enable_widget' => 'Enable widget',
            ] as $field => $label)
                <label>
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $settings[$field] ?? config("chatbot.$field"))) style="width: auto; margin-right: 8px;">
                    {{ $label }}
                </label>
            @endforeach

            <button class="button" type="submit">Save Settings</button>
        </form>
    </div>
@endsection
