<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentReminder;
use App\Models\TelegramConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class RemindersSendTest extends TestCase
{
    use RefreshDatabase;

    public function test_reminders_send_sends_message_for_overdue_reminder()
    {
        Http::fake();
        config(['services.telegram.bot_token' => 'test_bot_token']);

        $user = User::factory()->create();
        $connection = TelegramConnection::factory()->create([
            'user_id' => $user->id,
            'is_active' => true,
        ]);
        $assignment = Assignment::factory()->create([
            'user_id' => $user->id,
            'is_published' => true,
            'deadline' => now()->addDays(1), // future deadline
        ]);

        $reminder = AssignmentReminder::factory()->create([
            'user_id' => $user->id,
            'assignment_id' => $assignment->id,
            'remind_at' => now()->subMinutes(5), // overdue
        ]);

        $this->artisan('reminders:send');

        Http::assertSent(function ($request) use ($connection, $assignment) {
            return Str::startsWith($request->url(), 'https://api.telegram.org') &&
                $request->data()['chat_id'] === $connection->telegram_chat_id &&
                str_contains($request->data()['text'], $assignment->title);
        });
    }
}