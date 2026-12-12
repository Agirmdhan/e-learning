<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\TelegramConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentPublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_lecturer_can_publish_assignment_and_student_is_notified(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'lecturer']);
        $student = User::factory()->create(['role' => 'student']);

        TelegramConnection::create([
            'user_id' => $student->id,
            'telegram_chat_id' => '123456789',
            'is_active' => true,
        ]);

        $course = Course::create([
            'code' => 'IF101',
            'name' => 'Pemrograman Web',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $course->lecturers()->attach($lecturer->id);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->toDateString(),
            'role' => 'student',
        ]);

        // Buat tugas langsung dipublish
        $response = $this->actingAs($lecturer)
            ->post(route('courses.assignments.store', $course), [
                'title' => 'Tugas Publis',
                'description' => 'Deskripsi tugas',
                'deadline' => now()->addDays(7)->format('Y-m-d H:i'),
                'max_attempts' => 2,
                'is_published' => true,
            ]);

        $response->assertRedirect(route('courses.assignments.index', $course))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('assignments', [
            'course_id' => $course->id,
            'title' => 'Tugas Publis',
            'is_published' => true,
        ]);

        // Ubah draft menjadi publish
        $draft = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Draft Tugas',
            'deadline' => now()->addDays(7),
            'max_attempts' => 1,
            'created_by' => $lecturer->id,
            'is_published' => false,
        ]);

        $response = $this->actingAs($lecturer)
            ->put(route('assignments.update', $draft), [
                'title' => 'Draft Tugas',
                'deadline' => now()->addDays(7)->format('Y-m-d H:i'),
                'max_attempts' => 1,
                'is_published' => true,
            ]);

        $response->assertRedirect(route('courses.assignments.index', $course))
            ->assertSessionHas('success');

        $this->assertTrue($draft->fresh()->is_published);
    }
}
