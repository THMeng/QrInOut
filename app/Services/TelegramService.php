<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    /**
     * Send a plain text message to the company's configured Telegram chat.
     * Uses the bot token + chat id saved on the Company record (Settings page).
     */
    public function send(Company $company, string $message): bool
    {
        if (! $company->telegram_enabled) {
            return false;
        }

        if (empty($company->telegram_bot_token) || empty($company->telegram_chat_id)) {
            return false;
        }

        try {
            $response = Http::timeout(8)->post(
                "https://api.telegram.org/bot{$company->telegram_bot_token}/sendMessage",
                [
                    'chat_id' => $company->telegram_chat_id,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ]
            );

            if (! $response->successful()) {
                Log::warning('Telegram notification failed', [
                    'company_id' => $company->id,
                    'response' => $response->body(),
                ]);
            }

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Telegram notification error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Verify a bot token by calling Telegram's getMe endpoint.
     * Used on the Settings page so admins can test the token before saving.
     */
    public function testToken(string $token): array
    {
        try {
            $response = Http::timeout(8)->get("https://api.telegram.org/bot{$token}/getMe");

            if ($response->successful() && $response->json('ok')) {
                return [
                    'ok' => true,
                    'bot_username' => $response->json('result.username'),
                ];
            }

            return ['ok' => false, 'error' => $response->json('description', 'Invalid token')];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function checkInMessage(\App\Models\User $user, \App\Models\Attendance $attendance): string
    {
        return sprintf(
            "✅ <b>Check-In</b>\n👤 %s\n🏢 %s\n🕒 %s",
            e($user->name),
            e($user->company->name),
            $attendance->check_in_at->format('Y-m-d H:i:s')
        );
    }

    public function checkOutMessage(\App\Models\User $user, \App\Models\Attendance $attendance): string
    {
        $duration = $attendance->check_in_at->diff($attendance->check_out_at)->format('%hh %im');

        return sprintf(
            "🚪 <b>Check-Out</b>\n👤 %s\n🏢 %s\n🕒 %s\n⏱ Duration: %s",
            e($user->name),
            e($user->company->name),
            $attendance->check_out_at->format('Y-m-d H:i:s'),
            $duration
        );
    }
}
