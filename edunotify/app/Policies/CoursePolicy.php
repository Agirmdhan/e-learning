<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CoursePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Course $course): bool
    {
        // Admin bisa view semua course
        if ($user->isAdmin()) {
            return true;
        }

        // Dosen bisa view course yang dia ajar
        if ($user->isLecturer() && $user->taughtCourses->contains($course)) {
            return true;
        }

        // Student bisa view course yang dia ambil
        if ($user->isStudent() && $user->enrolledCourses->contains($course)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Course $course): bool
    {
        // Admin bisa update semua course
        if ($user->isAdmin()) {
            return true;
        }

        // Dosen yang mengajar course ini bisa update
        if ($user->isLecturer() && $user->taughtCourses->contains($course)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }
}
