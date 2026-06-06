<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Http\Requests\AdminLoginRequest;
use SakibulHaque\LaravelChatbot\Models\ChatbotAdmin;

class AuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (session()->has('chatbot_admin_id')) {
            return redirect()->route('chatbot.admin.dashboard');
        }

        return view('chatbot::admin.login');
    }

    public function store(AdminLoginRequest $request): RedirectResponse
    {
        $admin = ChatbotAdmin::query()
            ->where('username', $request->string('username')->toString())
            ->where('status', true)
            ->first();

        if (! $admin || ! Hash::check($request->string('password')->toString(), $admin->password)) {
            return back()
                ->withInput($request->safe()->except('password'))
                ->withErrors(['username' => 'Invalid credentials.']);
        }

        $admin->forceFill(['last_login_at' => now()])->save();
        $request->session()->put('chatbot_admin_id', $admin->id);
        $request->session()->regenerate();

        return redirect()->route('chatbot.admin.dashboard');
    }

    public function destroy(): RedirectResponse
    {
        request()->session()->forget('chatbot_admin_id');
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('chatbot.admin.login');
    }
}
