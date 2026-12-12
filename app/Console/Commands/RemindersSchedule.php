<?php

namespace App\Console\Commands;

use App\Models\Assignment;
use App\Models\AssignmentReminder;
use Illuminate\Console\Command;

class RemindersSchedule extends Command
{
    protected $signature = 'reminders:schedule {assignment}';

    protected $description = 'Jadwalkan pengingat deadline tugas untuk mahasiswa yang connect Telegram.';

    public function handle(): int
    {
        $assignment = Assignment::find($this->argument('assignment'));

        if (!$assignment) {
            $this->error('Tugas tidak ditemukan.');
            return 1;
        }

        if (!$assignment->is_published) {
            $this->warn('Tugas belum dipublish. Melewati jadwal pengingat.');
            return 0;
        }

        $deadline = $assignment->deadline;
        $now = now();

        if ($deadline->isPast()) {
            $this->warn('Deadline sudah lewat. Tidak ada pengingat yang dijadwalkan.');
            return 0;
        }

        $intervals = [
            ['type' => '24jam', 'hours' => 24],
            ['type' => '12jam', 'hours' => 12],
            ['type' => '6jam', 'hours' => 6],
            ['type' => '3jam', 'hours' => 3],
            ['type' => '1jam', 'hours' => 1],
            ['type' => '30mnt', 'minutes' => 30],
            ['type' => '10mnt', 'minutes' => 10],
        ];

        $students = $assignment->course->students()->with('telegramConnection')->get();

        $scheduled = 0;
        foreach ($students as $student) {
            if (!$student->isStudent() || !$student->telegramConnection?->is_active) {
                continue;
            }

            // Skip jika sudah mengumpulkan tugas ini
            if ($assignment->submissions()->where('student_id', $student->id)->exists()) {
                continue;
            }

            // Dapatkan jadwal yang sudah dibuat untuk mahasiswa ini di tugas ini
            $existing = AssignmentReminder::where('assignment_id', $assignment->id)
                ->where('user_id', $student->id)
                ->pluck('reminder_type');

            foreach ($intervals as $interval) {
                $type = $interval['type'];

                // Kecualikan jadwal yang sudah pernah dibuat untuk mahasiswa ini
                if ($existing->contains($type)) {
                    continue;
                }

                $remindAt = $deadline->copy()->subHours($interval['hours'] ?? 0)->subMinutes($interval['minutes'] ?? 0);

                if ($remindAt->isPast()) {
                    continue; // jadwal sudah lewat, skip
                }

                AssignmentReminder::updateOrCreate(
                    [
                        'assignment_id' => $assignment->id,
                        'user_id' => $student->id,
                        'reminder_type' => $type,
                    ],
                    [
                        'remind_at' => $remindAt,
                        'sent_at' => null,
                    ]
                );

                $scheduled++;
            }
        }

        $this->info("Jadwal pengingat dibuat untuk {$scheduled} entri.");
        return 0;
    }
}