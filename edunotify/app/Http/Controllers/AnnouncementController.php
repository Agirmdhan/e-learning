<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('view', $course);

        $user = Auth::user();

        $announcements = $course->announcements()
            ->when($user->isStudent(), fn ($query) => $query->where('published_at', '!=', null)->where('published_at', '<=', now()))
            ->latest('published_at')
            ->paginate(10);

        return view('announcements.index', compact('course', 'announcements'));
    }

    public function create(Course $course)
    {
        $this->authorize('update', $course);
        return view('announcements.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'published' => 'nullable|boolean',
        ]);

        $course->announcements()->create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'created_by' => Auth::id(),
            'published_at' => $validated['published'] ? now() : null,
        ]);

        return redirect()
            ->route('courses.announcements.index', $course)
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('update', $announcement->course);
        $course = $announcement->course;
        return view('announcements.edit', compact('course', 'announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->authorize('update', $announcement->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'published' => 'nullable|boolean',
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => $validated['published'] ? ($announcement->published_at ?? now()) : null,
        ]);

        return redirect()
            ->route('courses.announcements.index', $announcement->course)
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorize('update', $announcement->course);
        $course = $announcement->course;
        $announcement->delete();

        return redirect()
            ->route('courses.announcements.index', $course)
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
