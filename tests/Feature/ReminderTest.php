<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use App\Models\TelegramConnection;
use App\Models\AssignmentReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_cron_reminder_without_secret_returns_403(): void
    {
        Config::set('services.cron.secret', '');
        $response = $this->post('/cron/reminders/send');
        $response->assertStatus(403);
    }

    public function test_cron_reminder_with_valid_secret_runs_command(): void
    {
        $secret = 'supersecret';
        Config::set('services.cron.secret', $secret);

        $this->artisan('reminders:send')->assertExitCode(0);

        $response = $this->post('/cron/reminders/send', ['token' => $secret]);
        $response->assertStatus(200);
    }

    public function test_reminders_schedule_includes_30mnt(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'lecturer']);
        $user = User::factory()->create(['role' => 'student']);

        $course = Course::create([
            'code' => 'IF101',
            'name' => 'Pemrograman Web',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);
        $course->students()->attach($user->id, ['enrolled_at' => now(), 'role' => 'student']);
        TelegramConnection::create([
            'user_id' => $user->id,
            'is_active' => true,
            'telegram_chat_id' => '12345',
        ]);

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Tugas 1',
            'description' => 'Desc',
            'deadline' => now()->addHours(2),
            'max_attempts' => 1,
            'created_by' => $lecturer->id,
            'is_published' => true,
        ]);

        Artisan::call('reminders:schedule', ['assignment' => $assignment->id]);

        $this->assertDatabaseHas('assignment_reminders', [
            'assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'reminder_type' => '30mnt',
        ]);
    }

    public function test_format_sisa_waktu_all_intervals(): void
    {
        $command = new \App\Console\Commands\RemindersSend();

        // Test 1 hari (1440 menit)
        $this->assertEquals('1 hari', $command->formatSisaWaktu(1440));
        // Test 12 jam (720 menit)
        $this->assertEquals('12 jam', $command->formatSisaWaktu(720));
        // Test 6 jam (360 menit)
        $this->assertEquals('6 jam', $command->formatSisaWaktu(360));
        // Test 3 jam (180 menit)
        $this->assertEquals('3 jam', $command->formatSisaWaktu(180));
        // Test 1 jam (60 menit)
        $this->assertEquals('1 jam', $command->formatSisaWaktu(60));
        // Test 30 menit
        $this->assertEquals('30 menit', $command->formatSisaWaktu(30));
        // Test 10 menit
        $this->assertEquals('10 menit', $command->formatSisaWaktu(10));
        // Test gabungan: 1 jam 25 menit (85 menit)
        $this->assertEquals('1 jam 25 menit', $command->formatSisaWaktu(85));
        // Test gabungan: 2 hari 3 jam 15 menit
        $this->assertEquals('2 hari 3 jam 15 menit', $command->formatSisaWaktu(2 * 1440 + 3 * 60 + 15));
        // Test 0 menit
        $this->assertEquals('0 menit', $command->formatSisaWaktu(0));
        // Test negatif
        $this->assertEquals('0 menit', $command->formatSisaWaktu(-5));
    }
}
