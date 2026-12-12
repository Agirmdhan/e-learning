<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotificationService
{
    public function sendToUser(User $user, string $message): bool
    {
        $connection = $user->telegramConnection;

        if (!$connection || !$connection->is_active) {
            return false;
        }

        $botToken = config('services.telegram.bot_token');

        if (!$botToken) {
            Log::error('Telegram bot token belum dikonfigurasi.');
            return false;
        }

        try {
            $response = Http::timeout(15)->post(
                "https://api.telegram.org/bot{$botToken}/sendMessage",
                [
                    'chat_id' => $connection->telegram_chat_id,
                    'text' => $message,
                ]
            );

            if (!$response->successful() || !$response->json('ok')) {
                Log::error('Telegram gagal mengirim pesan.', [
                    'user_id' => $user->id,
                    'response' => $response->json(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Telegram request error: '.$e->getMessage());

            return false;
        }
    }
}
