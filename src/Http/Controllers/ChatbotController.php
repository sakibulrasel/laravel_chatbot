<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Http\Requests\ChatMessageRequest;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;
use SakibulHaque\LaravelChatbot\Services\ChatbotService;

class ChatbotController extends Controller
{
    public function __construct(protected ChatbotService $chatbotService)
    {
    }

    public function widget(): View
    {
        abort_unless(ChatbotSetting::booleanValue('enable_widget', config('chatbot.enable_widget')), 404);

        return view('chatbot::widget.embed', [
            'settings' => ChatbotSetting::publicSettings(),
            'endpoint' => route('chatbot.message'),
            'configEndpoint' => route('chatbot.config'),
        ]);
    }

    public function config(): JsonResponse
    {
        return response()->json(ChatbotSetting::publicSettings());
    }

    public function message(ChatMessageRequest $request): JsonResponse
    {
        return response()->json(
            $this->chatbotService->reply(
                $request->string('message')->toString(),
                [
                    'session_id' => $request->input('session_id'),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'name' => $request->input('name'),
                    'email' => $request->input('email'),
                ]
            )
        );
    }
}
