<?php

namespace SakibulHaque\LaravelChatbot\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateChatbotAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('chatbot_admin_id')) {
            return redirect()->route('chatbot.admin.login');
        }

        return $next($request);
    }
}
