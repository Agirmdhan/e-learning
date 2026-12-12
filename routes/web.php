<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\TelegramConnectionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

Route::get('/__diag', function () {
    $viewPath = resource_path('views/welcome.blade.php');
    $renderedBytes = null;
    $renderError = null;

    try {
        $renderedBytes = strlen(view('welcome')->render());
    } catch (\Throwable $e) {
        $renderError = get_class($e) . ': ' . $e->getMessage();
    }

    return response()->json([
        'status' => 'diagnostic',
        'laravel_version' => app()->version(),
        'php_version' => PHP_VERSION,
        'environment' => app()->environment(),
        'view_exists' => file_exists($viewPath),
        'view_file_bytes' => file_exists($viewPath) ? filesize($viewPath) : null,
        'rendered_html_bytes' => $renderedBytes,
        'render_error' => $renderError,
        'vite_manifest_exists' => file_exists(public_path('build/manifest.json')),
        'maintenance_file_exists' => file_exists(storage_path('framework/maintenance.php')),
    ]);
});

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Telegram Webhook
Route::post('/api/telegram/webhook', [TelegramWebhookController::class, 'handle']);

Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/enroll', [HomeController::class, 'enroll'])->name('courses.enroll');
    Route::get('/courses/{course}/materials', [MaterialController::class, 'index'])->name('courses.materials.index');
    Route::get('/courses/{course}/materials/create', [MaterialController::class, 'create'])->name('courses.materials.create');
// Koneksi Telegram
    Route::get('/telegram/connect', [TelegramConnectionController::class, 'createToken'])
    ->name('telegram.connect');
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])->name('courses.materials.store');
    Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');

    // Tugas per course
    Route::get('/courses/{course}/assignments', [AssignmentController::class, 'index'])->name('courses.assignments.index');
    Route::get('/courses/{course}/assignments/create', [AssignmentController::class, 'create'])->name('courses.assignments.create');
    Route::post('/courses/{course}/assignments', [AssignmentController::class, 'store'])->name('courses.assignments.store');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::get('/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/assignments/{assignment}/download', [AssignmentController::class, 'download'])->name('assignments.download');

    // Pengumpulan tugas (submissions)
    Route::post('/assignments/{assignment}/submit', [SubmissionController::class, 'store'])->name('assignments.submit');
    Route::get('/assignments/{assignment}/submissions', [SubmissionController::class, 'index'])->name('assignments.submissions.index');
    Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
    Route::get('/submissions/{submission}/download', [SubmissionController::class, 'download'])->name('submissions.download');

    // Pengumuman per course
    Route::get('/courses/{course}/announcements', [AnnouncementController::class, 'index'])->name('courses.announcements.index');
    Route::get('/courses/{course}/announcements/create', [AnnouncementController::class, 'create'])->name('courses.announcements.create');
    Route::post('/courses/{course}/announcements', [AnnouncementController::class, 'store'])->name('courses.announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

Route::post('/cron/reminders/send', function (Request $request) {
    // Baca CRON_SECRET dari config, tolak semua request kalau kosong
    $cronSecret = config('services.cron.secret');

    if (empty($cronSecret)) {
        return response()->json(['status' => 'error', 'message' => 'CRON_SECRET not configured on server'], 403);
    }

    $secret = request('token') ?? $request->header('X-Cron-Secret');

    if ($secret !== $cronSecret) {
        abort(403);
    }

    $exitCode = Artisan::call('reminders:send');

    return response()->json([
        'status' => 'ok',
        'exit_code' => $exitCode,
    ]);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
});

