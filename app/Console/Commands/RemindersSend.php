<?php

namespace App\Console\Commands;

use App\Models\AssignmentReminder;
use App\Services\TelegramNotificationService;
use Illuminate\Console\Command;

class RemindersSend extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Kirim pengingat deadline yang waktunya tiba.';

    public function handle(TelegramNotificationService $telegramService): int
    {
        $now = now();

        $reminders = AssignmentReminder::whereNull('sent_at')
            ->where('remind_at', '<=', $now)
            ->with(['assignment.course', 'user'])
            ->get()
            ->groupBy(fn ($r) => $r->user_id.'-'.$r->assignment_id);

        $sent = 0;
        $failed = 0;

        foreach ($reminders as $key => $groupReminders) {
            try {
                // Ambil reminder paling dekat dengan deadline (remind_at terbesar)
                $reminder = $groupReminders->sortByDesc('remind_at')->first();
                $assignment = $reminder->assignment;

                // Tandai reminder lain di grup yang sama (yang lebih awal) sebagai sudah terkirim
                foreach ($groupReminders as $r) {
                    if ($r->id !== $reminder->id) {
                        $r->sent_at = $now;
                        $r->save();
                    }
                }

                // Stop jika tugas tidak dipublish atau deadline sudah lewat
                if (!$assignment->is_published || $assignment->deadline->isPast()) {
                    $reminder->sent_at = $now;
                    $reminder->save();
                    continue;
                }

                $user = $reminder->user;

                // Kirim hanya jika masih connect Telegram aktif dan belum mengumpulkan
                if (!$user->telegramConnection?->is_active) {
                    $reminder->sent_at = $now;
                    $reminder->save();
                    continue;
                }

                if ($assignment->submissions()->where('student_id', $user->id)->exists()) {
                    $reminder->sent_at = $now;
                    $reminder->save();
                    continue;
                }

                // Hitung sisa waktu saat dikirim (dalam menit) - arah benar: now -> deadline, bulatkan ke atas
                $sisaMenit = (int) ceil($now->diffInMinutes($assignment->deadline, false));

                // Format sisa waktu: 1 hari, 12 jam, 6 jam, 3 jam, 1 jam, 30 menit, 10 menit, atau gabungan
                $sisaFormat = $this->formatSisaWaktu($sisaMenit);

                // Format waktu deadline di WIB
                $deadlineWIB = $assignment->deadline->timezone('Asia/Jakarta')->format('d F Y, H:i T');

                $message = "⏰ Pengingat Tugas!\n"
                    . "Mata Kuliah: {$assignment->course->name}\n"
                    . "Tugas: {$assignment->title}\n"
                    . "Sisa waktu: {$sisaFormat}\n"
                    . "Deadline: {$deadlineWIB}\n";

                $success = $telegramService->sendToUser($user, $message);

                if ($success) {
                    $reminder->sent_at = $now;
                    $reminder->save();
                    $sent++;
                } else {
                    $failed++;
                }
            } catch (\Exception $e) {
                report($e);
            }
        }

        $this->info("Terkirim: {$sent}, Gagal: {$failed}.");
        return 0;
    }

    public function formatSisaWaktu(int $totalMenit): string
    {
        if ($totalMenit <= 0) {
            return '0 menit';
        }

        $parts = [];

        // Hari (1440 menit = 1 hari)
        if ($totalMenit >= 1440) {
            $hari = (int) floor($totalMenit / 1440);
            $parts[] = $hari === 1 ? '1 hari' : "{$hari} hari";
            $totalMenit %= 1440;
        }

        // Jam
        if ($totalMenit >= 60) {
            $jam = (int) floor($totalMenit / 60);
            $parts[] = $jam === 1 ? '1 jam' : "{$jam} jam";
            $totalMenit %= 60;
        }

        // Menit sisa
        if ($totalMenit > 0) {
            $parts[] = $totalMenit === 1 ? '1 menit' : "{$totalMenit} menit";
        }

        return implode(' ', $parts);
    }
}
