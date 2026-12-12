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
            ->get();

        $sent = 0;
        $failed = 0;

        foreach ($reminders as $reminder) {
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

            $message = "⏰ Pengingat Tugas {$reminder->reminder_type}!\nMata Kuliah: {$assignment->course->name}\nJudul: {$assignment->title}\nDeadline: {$assignment->deadline->format('d F Y H:i')}\n";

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