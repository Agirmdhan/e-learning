<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndAssignmentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_access_denied_for_non_admin_to_admin_routes(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student)->get('/admin/users')->assertStatus(403);
    }

    public function test_access_granted_for_admin_to_admin_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/users')->assertStatus(200);
    }

    public function test_students_can_view_assignment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'student']);
        $course = Course::create(['code' => 'IF101', 'name' => 'Web', 'is_active' => true, 'created_by' => $admin->id]);
        $course->students()->attach($user->id, ['enrolled_at' => now(), 'role' => 'student']);
        $assignment = Assignment::create(['course_id' => $course->id, 'title' => 'Tugas', 'description' => 'Desc', 'deadline' => now()->addDay(), 'max_attempts' => 1, 'created_by' => $admin->id, 'is_published' => true]);

        $this->actingAs($user)->get(route('assignments.show', $assignment))->assertStatus(200);
    }
}
