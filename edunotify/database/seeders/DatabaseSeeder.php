<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@edunotify.test'],
            [
                'name' => 'Admin EduNotify',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $lecturer = User::firstOrCreate(
            ['email' => 'dosen@edunotify.test'],
            [
                'name' => 'Dosen Satu',
                'password' => 'password123',
                'role' => 'lecturer',
                'is_active' => true,
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'mahasiswa@edunotify.test'],
            [
                'name' => 'Mahasiswa Satu',
                'password' => 'password123',
                'role' => 'student',
                'is_active' => true,
            ]
        );

        $course = Course::firstOrCreate(
            ['code' => 'IF101'],
            [
                'name' => 'Pemrograman Web',
                'description' => 'Mata kuliah contoh untuk materi dan tugas.',
                'semester' => 'Ganjil',
                'academic_year' => '2026/2027',
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $course->lecturers()->syncWithoutDetaching([$lecturer->id]);
        $course->students()->syncWithoutDetaching([
            $student->id => ['enrolled_at' => now()->toDateString(), 'role' => 'student'],
        ]);
    }
}
