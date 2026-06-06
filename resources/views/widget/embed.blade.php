<link rel="stylesheet" href="{{ asset('vendor/chatbot/chatbot-widget.css') }}">
<div
    data-laravel-chatbot-widget
    data-config='@json($settings)'
    data-endpoint="{{ $endpoint }}"
></div>
<script src="{{ asset('vendor/chatbot/chatbot-widget.js') }}" defer></script>
