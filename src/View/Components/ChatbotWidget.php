<?php

namespace SakibulHaque\LaravelChatbot\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;

class ChatbotWidget extends Component
{
    public function render(): View
    {
        return view('chatbot::widget.embed', [
            'settings' => ChatbotSetting::publicSettings(),
            'endpoint' => route('chatbot.message'),
            'configEndpoint' => route('chatbot.config'),
        ]);
    }
}
