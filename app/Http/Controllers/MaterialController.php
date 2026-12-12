<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('view', $course);
        $materials = $course->materials()
            ->when(Auth::user()->isStudent(), fn ($query) => $query->where('is_published', true))
            ->latest()
            ->paginate(10);
        return view('materials.index', compact('course', 'materials'));
    }

    public function create(Course $course)
    {
        $this->authorize('update', $course);
        return view('materials.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:102400',
            'is_published' => 'nullable|boolean',
        ]);

        $filePath = null;
        $originalFileName = null;
        $fileSize = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('materials', 'local');
            $originalFileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
        }

        $course->materials()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'file_name' => $originalFileName,
            'file_size' => $fileSize,
            'uploaded_by' => Auth::id(),
            'is_published' => $validated['is_published'] ?? false,
        ]);

        return redirect()
            ->route('courses.materials.index', $course)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        $this->authorize('update', $material->course);
        $course = $material->course;
        return view('materials.edit', compact('course', 'material'));
    }

    public function update(Request $request, Material $material)
    {
        $this->authorize('update', $material->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:102400',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path && Storage::disk('local')->exists($material->file_path)) {
                Storage::disk('local')->delete($material->file_path);
            }
            $file = $request->file('file');
            $filePath = $file->store('materials', 'local');
            $material->file_path = $filePath;
            $material->file_name = $file->getClientOriginalName();
            $material->file_size = $file->getSize();
        }

        $material->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        return redirect()
            ->route('courses.materials.index', $material->course)
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        $this->authorize('update', $material->course);
        $course = $material->course;

        if ($material->file_path && Storage::disk('local')->exists($material->file_path)) {
            Storage::disk('local')->delete($material->file_path);
        }

        $material->delete();

        return redirect()
            ->route('courses.materials.index', $course)
            ->with('success', 'Materi berhasil dihapus.');
    }

    public function download(Material $material)
    {
        $this->authorize('view', $material->course);

        $user = Auth::user();
        
        // Mahasiswa hanya bisa download materi yang published
        if ($user->isStudent() && !$material->is_published) {
            abort(403, 'Materi belum dipublikasikan.');
        }

        if (!$material->file_path || !Storage::disk('local')->exists($material->file_path)) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $material->file_path,
            $material->file_name ?? basename($material->file_path)
        );
    }
}

