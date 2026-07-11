<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $company = auth()->user()->company;

        return view('admin.settings', compact('company'));
    }

    /**
     * The single shared QR code for the whole organization. Print/display this
     * one poster anywhere (entrance, break room) - staff scan it with their own
     * phone, log in if needed, and tap Check In / Check Out.
     */
    public function orgQrCode()
    {
        $company = auth()->user()->company;
        $checkinUrl = route('org.checkin.show', $company);

        return view('admin.org-qr', compact('company', 'checkinUrl'));
    }

    public function update(Request $request, TelegramService $telegram)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telegram_bot_token' => ['nullable', 'string', 'max:255'],
            'telegram_chat_id' => ['nullable', 'string', 'max:255'],
            'telegram_enabled' => ['nullable', 'boolean'],
        ]);

        $company = auth()->user()->company;
        $company->update([
            'name' => $data['name'],
            'telegram_bot_token' => $data['telegram_bot_token'] ?? $company->telegram_bot_token,
            'telegram_chat_id' => $data['telegram_chat_id'] ?? $company->telegram_chat_id,
            'telegram_enabled' => $request->boolean('telegram_enabled'),
        ]);

        return back()->with('status', 'Settings saved.');
    }

    /**
     * Simple AJAX endpoint the settings page calls to test the bot token
     * before saving, and to send a "test message" to confirm the chat id.
     */
    public function testTelegram(Request $request, TelegramService $telegram)
    {
        $request->validate([
            'telegram_bot_token' => ['required', 'string'],
            'telegram_chat_id' => ['nullable', 'string'],
        ]);

        $result = $telegram->testToken($request->input('telegram_bot_token'));

        if ($result['ok'] && $request->filled('telegram_chat_id')) {
            $company = auth()->user()->company;
            $company->telegram_bot_token = $request->input('telegram_bot_token');
            $company->telegram_chat_id = $request->input('telegram_chat_id');
            $company->telegram_enabled = true;

            $sent = $telegram->send($company, "✅ Test message from {$company->name}'s Check-In System.");
            $result['message_sent'] = $sent;
        }

        return response()->json($result);
    }
}
