<?php

namespace App\Http\Controllers;

use App\Models\TelegramLinkToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TelegramConnectionController extends Controller
{
    public function createToken()
    {
        $user = Auth::user();

        // Nonaktifkan token lama yang belum digunakan.
        TelegramLinkToken::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        // Buat token acak.
        $token = Str::random(40);

        TelegramLinkToken::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addMinutes(10),
        ]);

        return view('telegram.connect', [
            'token' => $token,
            'botUsername' => config('services.telegram.bot_username'),
        ]);
    }
}
