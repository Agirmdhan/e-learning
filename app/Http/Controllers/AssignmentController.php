<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use App\Services\TelegramNotificationService;

class AssignmentController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramNotificationService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    public function index(Course $course)
    {
        $this->authorize('view', $course);
        $user = Auth::user();

        $assignments = $course->assignments()
            ->with([
                'creator',
                'submissions' => function ($query) use ($user) {
                    if ($user->isStudent()) {
                        $query->where('student_id', $user->id);
                    }
                },
            ])
            ->when($user->isStudent(), fn ($query) => $query->where('is_published', true))
            ->latest()
            ->paginate(10);

        return view('assignments.index', compact('course', 'assignments'));
    }

    public function create(Course $course)
    {
        $this->authorize('update', $course);
        return view('assignments.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date|after_or_equal:today',
            'max_attempts' => 'integer|min:1|max:5',
            'file' => 'nullable|file|max:102400',
            'is_published' => 'nullable|boolean',
        ]);

        $filePath = null;
        $originalFileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('assignments', 'local');
            $originalFileName = $file->getClientOriginalName();
        }

        $assignment = $course->assignments()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'deadline' => $validated['deadline'],
            'max_attempts' => $validated['max_attempts'] ?? 1,
            'created_by' => Auth::id(),
            'is_published' => $validated['is_published'] ?? false,
            'file_path' => $filePath,
            'file_name' => $originalFileName,
        ]);

        // Kirim notifikasi ke semua mahasiswa yang terhubung Telegram hanya jika tugas dipublikasikan
        if ($validated['is_published']) {
            $this->sendNotificationsToStudents($assignment);
        }

        // Jadwalkan pengingat deadline lewat Telegram
        try {
            Artisan::call('reminders:schedule', ['assignment' => $assignment->id]);
        } catch (\Throwable $e) {
            Log::error('Reminder schedule gagal: ' . $e->getMessage());
        }

        return redirect()
            ->route('courses.assignments.index', $course)
            ->with('success', 'Tugas berhasil dibuat.');
    }

    public function edit(Assignment $assignment)
    {
        $this->authorize('update', $assignment->course);
        $course = $assignment->course;
        return view('assignments.edit', compact('course', 'assignment'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorize('update', $assignment->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date|after_or_equal:today',
            'max_attempts' => 'integer|min:1|max:5',
            'file' => 'nullable|file|max:102400',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            if ($assignment->file_path && Storage::disk('local')->exists($assignment->file_path)) {
                Storage::disk('local')->delete($assignment->file_path);
            }
            $file = $request->file('file');
            $filePath = $file->store('assignments', 'local');
            $assignment->file_path = $filePath;
            $assignment->file_name = $file->getClientOriginalName();
        }

        $assignment->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'deadline' => $validated['deadline'],
            'max_attempts' => $validated['max_attempts'] ?? $assignment->max_attempts,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        // Kirim notifikasi saat draft berubah menjadi publish. Gagal kirim tidak membatalkan simpan tugas.
        if ($validated['is_published'] && $assignment->getOriginal('is_published') !== true) {
            try {
                $this->sendNotificationsToStudents($assignment);
            } catch (\Throwable $e) {
                Log::error('Telegram notif gagal saat update publish: ' . $e->getMessage());
            }
        }

        // Jadwalkan ulang pengingat deadline jika deadline diedit
        try {
            Artisan::call('reminders:schedule', ['assignment' => $assignment->id]);
        } catch (\Throwable $e) {
            Log::error('Reminder schedule gagal: ' . $e->getMessage());
        }

        return redirect()
            ->route('courses.assignments.index', $assignment->course)
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorize('update', $assignment->course);
        $course = $assignment->course;

        if ($assignment->file_path && Storage::disk('local')->exists($assignment->file_path)) {
            Storage::disk('local')->delete($assignment->file_path);
        }

        $assignment->delete();

        return redirect()
            ->route('courses.assignments.index', $course)
            ->with('success', 'Tugas berhasil dihapus.');
    }

    protected function sendNotificationsToStudents(Assignment $assignment)
    {
        $students = $assignment->course->students()->with('telegramConnection')->get();

        foreach ($students as $student) {
            if ($student->isStudent() && $student->telegramConnection?->is_active) {
                $message = "📝 Tugas Baru!\nMata Kuliah: {$assignment->course->name}\nJudul: {$assignment->title}\nDeadline: {$assignment->deadline->format('d F Y H:i')}";
                $this->telegramService->sendToUser($student, $message);
            }
        }
    }

    public function show(Assignment $assignment)
    {
        $this->authorize('view', $assignment->course);
        
        $user = Auth::user();
        
        // Mahasiswa hanya bisa lihat tugas yang published
        if ($user->isStudent() && !$assignment->is_published) {
            abort(403, 'Tugas belum dipublikasikan.');
        }

        $course = $assignment->course;
        
        // Load submission mahasiswa jika student
        $userSubmissions = null;
        if ($user->isStudent()) {
            $userSubmissions = $assignment->submissions()
                ->where('student_id', $user->id)
                ->orderByDesc('submitted_at')
                ->get();
        }

        return view('assignments.show', compact('course', 'assignment', 'userSubmissions'));
    }

    public function download(Assignment $assignment)
    {
        $this->authorize('view', $assignment->course);
        
        $user = Auth::user();
        
        // Mahasiswa hanya bisa download file tugas yang published
        if ($user->isStudent() && !$assignment->is_published) {
            abort(403, 'Tugas belum dipublikasikan.');
        }

        if (!$assignment->file_path || !Storage::disk('local')->exists($assignment->file_path)) {
            abort(404, 'File tugas tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $assignment->file_path,
            $assignment->file_name ?? basename($assignment->file_path)
        );
    }
}
