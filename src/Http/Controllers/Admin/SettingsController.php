<?php

namespace SakibulHaque\LaravelChatbot\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SakibulHaque\LaravelChatbot\Http\Requests\SettingsRequest;
use SakibulHaque\LaravelChatbot\Models\ChatbotSetting;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $settings = ChatbotSetting::query()
            ->get()
            ->mapWithKeys(fn (ChatbotSetting $setting) => [$setting->key => ChatbotSetting::getValue($setting->key)])
            ->all();

        return view('chatbot::admin.settings', compact('settings'));
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            ChatbotSetting::setValue($key, $value);
        }

        foreach (['show_branding', 'collect_user_email', 'collect_user_name', 'store_conversations', 'enable_widget'] as $booleanKey) {
            ChatbotSetting::setValue($booleanKey, $request->boolean($booleanKey));
        }

        return back()->with('status', 'Settings updated.');
    }
}
