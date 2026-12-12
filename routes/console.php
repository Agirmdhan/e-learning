<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('telegram:test {email}', function ($email) {
    $user = \App\Models\User::where('email', $email)->first();

    if (!$user) {
        $this->error('User tidak ditemukan.');
        return;
    }

    $service = app(\App\Services\TelegramNotificationService::class);

    $sent = $service->sendToUser(
        $user,
        '🔔 Tes notifikasi EduNotify berhasil! Bot Telegram kamu sudah terhubung.'
    );

    if ($sent) {
        $this->info('Pesan Telegram berhasil dikirim.');
    } else {
        $this->error('Pesan gagal dikirim. Periksa koneksi Telegram user dan log Laravel.');
    }
})->purpose('Test Telegram notification');
