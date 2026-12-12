<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrolled_student_can_submit_assignment_and_lecturer_can_grade_it(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'lecturer']);
        $student = User::factory()->create(['role' => 'student']);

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

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Tugas 1',
            'description' => 'Kerjakan soal 1-5',
            'deadline' => now()->addDay(),
            'max_attempts' => 1,
            'created_by' => $lecturer->id,
            'is_published' => true,
        ]);

        $this->actingAs($student)
            ->get(route('courses.assignments.index', $course))
            ->assertOk()
            ->assertSee('Kumpulkan Tugas');

        $file = UploadedFile::fake()->create('jawaban.pdf', 100, 'application/pdf');

        $this->actingAs($student)
            ->post(route('assignments.submit', $assignment), [
                'file' => $file,
                'notes' => 'Jawaban saya',
            ])
            ->assertRedirect(route('courses.assignments.index', $course))
            ->assertSessionHas('success');

        $submission = Submission::firstOrFail();
        $this->assertSame($student->id, $submission->student_id);
        $this->assertSame(1, $submission->attempt_number);
        $this->assertFalse($submission->is_late);
        Storage::disk('local')->assertExists($submission->file_path);

        // Second attempt blocked when max_attempts = 1
        $this->actingAs($student)
            ->post(route('assignments.submit', $assignment), [
                'notes' => 'Percobaan kedua',
            ])
            ->assertRedirect(route('courses.assignments.index', $course))
            ->assertSessionHas('error');

        $this->assertSame(1, Submission::count());

        // Student cannot access lecturer submissions view
        $this->actingAs($student)
            ->get(route('assignments.submissions.index', $assignment))
            ->assertForbidden();

        // Lecturer can view, download, and grade submission
        $this->actingAs($lecturer)
            ->get(route('assignments.submissions.index', $assignment))
            ->assertOk()
            ->assertSee('jawaban.pdf');

        $this->actingAs($lecturer)
            ->get(route('submissions.download', $submission))
            ->assertOk();

        $this->actingAs($lecturer)
            ->post(route('submissions.grade', $submission), [
                'grade' => 95,
                'feedback' => 'Bagus!',
            ])
            ->assertRedirect(route('assignments.submissions.index', $assignment));

        $submission->refresh();
        $this->assertEquals(95.0, $submission->grade);
        $this->assertSame('Bagus!', $submission->feedback);
    }
}
