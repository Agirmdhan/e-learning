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
    $parts = explode(' ', trim($data['message']['text']));
    $token = $parts[1] ?? null;

    $botToken = config('services.telegram.bot_token');
    $chatId = $data['message']['chat']['id'];

    if ($token) {
        $tokenHash = hash('sha256', $token);

        $linkToken = TelegramLinkToken::where('token_hash', $tokenHash)
            ->whereNull('used_at')
            ->first();

        if ($linkToken && now()->lt($linkToken->expires_at)) {
            TelegramConnection::updateOrCreate(
                ['user_id' => $linkToken->user_id],
                [
                    'telegram_chat_id' => $chatId,
                    'telegram_username' => $data['message']['from']['username'] ?? null,
                    'is_active' => true,
                    'linked_at' => now(),
                ]
            );

            $linkToken->update(['used_at' => now()]);

            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => '✅ Akun Telegram berhasil dihubungkan ke CampusConnect Universitas Bakrie!',
            ]);
        } else {
            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => '❌ Token penghubung tidak valid atau sudah kedaluwarsa. Silakan buat token baru dari dashboard EduNotify.',
            ]);
        }
    } else {
        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => "👋 Halo! Selamat datang di CampusConnect Universitas Bakrie.\n\nBot ini akan membantu mengirimkan notifikasi materi dan tugas kuliah.\n\nUntuk menghubungkan akun, silakan buat token penghubung melalui dashboard EduNotify.",
        ]);
    }
}


        return response()->json(['status' => 'success']);
    }
}

