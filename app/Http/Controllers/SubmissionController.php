<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index(Assignment $assignment)
    {
        $this->authorize('update', $assignment->course);

        $course = $assignment->course;
        $submissions = $assignment->submissions()
            ->with(['student', 'grader'])
            ->orderByDesc('submitted_at')
            ->get();

        return view('submissions.index', compact('course', 'assignment', 'submissions'));
    }

    public function store(Request $request, Assignment $assignment)
    {
        $this->authorize('view', $assignment->course);

        $user = Auth::user();

        if (! $user->isStudent() || ! $assignment->is_published) {
            abort(403);
        }

        $attemptsUsed = $assignment->submissions()
            ->where('student_id', $user->id)
            ->count();

        if ($attemptsUsed >= $assignment->max_attempts) {
            return redirect()
                ->route('courses.assignments.index', $assignment->course)
                ->with('error', 'Batas maksimal percobaan pengumpulan sudah tercapai.');
        }

        $validated = $request->validate([
            'file' => 'required_without:notes|nullable|file|max:102400',
            'notes' => 'nullable|string|max:5000',
        ]);

        $filePath = null;
        $originalFileName = null;
        $mimeType = null;
        $fileSize = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store("submissions/assignment_{$assignment->id}", 'local');
            $originalFileName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();
        }

        $submittedAt = now();

        $assignment->submissions()->create([
            'student_id' => $user->id,
            'attempt_number' => $attemptsUsed + 1,
            'notes' => $validated['notes'] ?? null,
            'file_path' => $filePath,
            'original_file_name' => $originalFileName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'submitted_at' => $submittedAt,
            'is_late' => $submittedAt->isAfter($assignment->deadline),
        ]);

        return redirect()
            ->route('courses.assignments.index', $assignment->course)
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function grade(Request $request, Submission $submission)
    {
        $this->authorize('update', $submission->assignment->course);

        $validated = $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:5000',
        ]);

        $submission->update([
            'grade' => $validated['grade'],
            'feedback' => $validated['feedback'] ?? null,
            'graded_by' => Auth::id(),
            'graded_at' => now(),
        ]);

        return redirect()
            ->route('assignments.submissions.index', $submission->assignment)
            ->with('success', 'Nilai pengumpulan berhasil disimpan.');
    }

    public function download(Submission $submission)
    {
        $user = Auth::user();
        $isOwner = $submission->student_id === $user->id;

        if (! $isOwner && ! $user->can('update', $submission->assignment->course)) {
            abort(403);
        }

        if (! $submission->file_path || ! Storage::disk('local')->exists($submission->file_path)) {
            abort(404, 'File pengumpulan tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $submission->file_path,
            $submission->original_file_name ?? basename($submission->file_path)
        );
    }
}
