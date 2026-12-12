<?php

namespace App\Console\Commands;

use App\Models\AssignmentReminder;
use App\Services\TelegramNotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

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
            ->groupBy('user_id');

        $sent = 0;
        $failed = 0;

        foreach ($reminders as $userId => $userReminders) {
            $reminder = $userReminders->sortByDesc('remind_at')->first();
            $assignment = $reminder->assignment;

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

            // Hitung sisa waktu saat dikirim (dalam menit)
            $diffInMinutes = $assignment->deadline->diffInMinutes($now, false); // false = bukan absolute
            $sisaMenit = max(0, round($diffInMinutes));

            // Format waktu deadline di WIB
            $deadlineWIB = $assignment->deadline->timezone('Asia/Jakarta')->format('d F Y, H:i T');
            $sisaFormat = $sisaMenit > 0
                ? ( $sisaMenit >= 60 ? floor($sisaMenit/60) . ' jam ' . $sisaMenit%60 . ' menit' : $sisaMenit . ' menit' )
                : '0 menit';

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
        }

        $this->info("Terkirim: {$sent}, Gagal: {$failed}.");
        return 0;
    }
}
