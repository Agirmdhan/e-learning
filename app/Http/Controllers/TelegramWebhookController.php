<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\TelegramLinkToken;
use App\Models\TelegramConnection;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request)
    {
    $secret = $request->header('X-Telegram-Bot-Api-Secret-Token');

    if ($secret !== config('services.telegram.webhook_secret')) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

        $data = $request->all();
        if (isset($data['message']['text']) && str_starts_with($data['message']['text'], '/start')) {
            $parts = explode(' ', $data['message']['text']);
            $token = $parts[1] ?? null;

            if ($token) {
                $tokenHash = hash('sha256', $token);
                $linkToken = TelegramLinkToken::where('token_hash', $tokenHash)
                    ->whereNull('used_at')
                    ->first();

                if ($linkToken && now()->lt($linkToken->expires_at)) {
                    TelegramConnection::updateOrCreate(
                        ['user_id' => $linkToken->user_id],
                        [
                            'telegram_chat_id' => $data['message']['chat']['id'],
                            'telegram_username' => $data['message']['from']['username'] ?? null,
                            'is_active' => true,
                            'linked_at' => now(),
                        ]
                    );

                    $linkToken->update(['used_at' => now()]);

                    $botToken = config('services.telegram.bot_token');
                    Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                        'chat_id' => $data['message']['chat']['id'],
                        'text' => '✅ Akun Telegram berhasil dihubungkan ke Edunotify Universitas Bakrie!',
                    ]);
                }
            }
        }

        return response()->json(['status' => 'success']);
    }
}

