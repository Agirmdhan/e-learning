<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = Auth::user();

        $courses = match (true) {
            $user->isAdmin() => Course::orderBy('code')->Get(),
            $user->isLecturer() => $user->taughtCourses()->orderBy('code')->get(),
            default => $user->enrolledCourses()->orderBy('code')->get(),
        };

        // Add course statistics for each course
        $coursesWithStats = $courses->map(function ($course) use ($user) {
            $totalAssignments = $course->assignments()->where('is_published', true)->count();
            $completedAssignments = 0;
            
            if ($user->isStudent() && $totalAssignments > 0) {
                $completedAssignments = Assignment::whereIn('id', $course->assignments()->where('is_published', true)->pluck('id'))
                    ->whereHas('submissions', function ($query) use ($user) {
                        $query->where('student_id', $user->id);
                    })
                    ->count();
            }
            
            $course->completion_percentage = $totalAssignments > 0 
                ? round(($completedAssignments / $totalAssignments) * 100) 
                : 0;
            
            return $course;
        });

        // Recently accessed courses (last 3 courses)
        $recentCourses = $coursesWithStats->take(3);

        $availableCourses = $user->isStudent()
            ? Course::where('is_active', true)
                ->whereNotIn('id', $courses->pluck('id'))
                ->orderBy('code')
                ->get()
            : collect();

        // Recent announcements (last 7 days)
        $recentAnnouncements = collect();
        if (!$user->isAdmin()) {
            $courseIds = $courses->pluck('id');
            $recentAnnouncements = \App\Models\Announcement::whereIn('course_id', $courseIds)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->where('published_at', '>=', now()->subDays(7))
                ->with('course')
                ->orderByDesc('published_at')
                ->limit(5)
                ->get();
        }

        // Upcoming assignments
        $upcomingAssignments = collect();
        if (!$user->isAdmin()) {
            $courseIds = $courses->pluck('id');
            $upcomingAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('is_published', true)
                ->where('deadline', '>=', now())
                ->with('course')
                ->orderBy('deadline')
                ->limit(5)
                ->get();
        }

        return view('home', compact(
            'user', 
            'courses', 
            'coursesWithStats',
            'recentCourses',
            'availableCourses', 
            'recentAnnouncements',
            'upcomingAssignments'
        ));
    }

    public function enroll(Course $course)
    {
        $user = Auth::user();

        if (! $user->isStudent() || ! $course->is_active) {
            abort(403);
        }

        $user->enrolledCourses()->syncWithoutDetaching([
            $course->id => ['enrolled_at' => now()->toDateString(), 'role' => 'student'],
        ]);

        return redirect()->route('home')->with('status', "Berhasil bergabung ke {$course->code} - {$course->name}.");
    }
}
