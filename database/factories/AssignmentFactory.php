<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => 'Test Assignment',
            'description' => 'Test Description',
            'deadline' => now()->addDays(7),
            'max_attempts' => 3,
            'created_by' => User::factory(),
            'is_published' => true,
        ];
    }
}
