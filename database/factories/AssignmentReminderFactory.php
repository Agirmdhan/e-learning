<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\AssignmentReminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignmentReminder>
 */
class AssignmentReminderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'assignment_id' => Assignment::factory(),
            'reminder_type' => 'deadline',
            'remind_at' => now()->addDays(7),
            'sent_at' => null,
        ];
    }
}
