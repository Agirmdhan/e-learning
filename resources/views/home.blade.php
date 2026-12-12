@extends('layouts.dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Left Sidebar -->
    <aside class="sidebar-left">
        <ul class="nav-menu">
            <li><a href="{{ route('home') }}" class="active"><i>🏠</i> Dashboard</a></li>
            <li><a href="{{ route('home') }}"><i>🏛️</i> Site home</a></li>
            <li><a href="#"><i>📅</i> Calendar</a></li>
            <li><a href="{{ route('home') }}"><i>📚</i> My courses</a></li>
        </ul>
        
        @if($courses->isNotEmpty())
        <div class="sidebar-section">
            <div class="sidebar-title">My Courses</div>
            @foreach($courses as $course)
                <a href="{{ route('courses.materials.index', $course) }}" class="course-link">
                    {{ $course->code }}
                    <small>{{ $course->name }}</small>
                </a>
            @endforeach
        </div>
        @endif
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- User Info Header -->
        <div class="header-with-logout">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div>
                    <h5 class="mb-0">{{ $user->name }}</h5>
                    <small class="text-muted">{{ $user->email }} • <span class="badge bg-primary">{{ strtoupper($user->role) }}</span></small>
                </div>
            </div>
            <div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i>🚪</i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if($user->isStudent())
        <!-- Notifikasi Telegram Card -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0 fw-bold">🔔 Notifikasi Telegram</h6>
                </div>
                <div class="card-body">
                    @if($user->telegramConnection?->is_active)
                        <div class="alert alert-success">
                            ✅ Telegram sudah terhubung
                        </div>
                        <a href="{{ route('telegram.connect') }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                            Hubungkan ulang
                        </a>
                    @else
                        <a href="{{ route('telegram.connect') }}" class="btn btn-primary btn-sm w-100 mb-3">
                            📱 Hubungkan Telegram
                        </a>
                        <ol class="text-sm mb-0">
                            <li>Klik tombol <strong>"Hubungkan Telegram"</strong>.</li>
                            <li>Di halaman berikutnya, klik <strong>"Buka Bot Telegram"</strong>.</li>
                            <li>Tekan <strong>Start</strong> di bot (atau kirim <code>/start TOKEN</code>).</li>
                            <li>Tunggu balasan <strong>"berhasil dihubungkan"</strong>. Selesai, cukup sekali saja.</li>
                        </ol>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Recently Accessed Courses -->
        @if($recentCourses->isNotEmpty())
        <div class="mb-4">
            <h6 class="mb-3 fw-bold">Recently accessed courses</h6>
            <div class="row g-3">
                @foreach($recentCourses as $course)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #{{ substr(md5($course->code), 0, 6) }} !important;">
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">{{ $course->code }}</h6>
                            <p class="card-text small text-muted mb-3">{{ Str::limit($course->name, 60) }}</p>
                            @if($user->isStudent() && $course->completion_percentage > 0)
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-muted">Progress</small>
                                    <small class="fw-bold">{{ $course->completion_percentage }}%</small>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $course->completion_percentage }}%"></div>
                                </div>
                            </div>
                            @endif
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('courses.materials.index', $course) }}" class="btn btn-sm btn-outline-primary">Materi</a>
                                <a href="{{ route('courses.assignments.index', $course) }}" class="btn btn-sm btn-outline-success">Tugas</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Course Overview -->
        <div class="mb-4">
            <h6 class="mb-3 fw-bold">Course overview</h6>
            @if($coursesWithStats->isEmpty())
                <div class="alert alert-info">
                    <i>ℹ️</i> Belum ada mata kuliah yang terdaftar untuk akun Anda.
                </div>
            @else
                <div class="row g-3">
                    @foreach($coursesWithStats as $course)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header" style="background-color: #{{ substr(md5($course->code), 0, 6) }}15; border-left: 4px solid #{{ substr(md5($course->code), 0, 6) }};">
                                <h6 class="mb-0 fw-bold">{{ $course->code }}</h6>
                            </div>
                            <div class="card-body">
                                <p class="small mb-3">{{ Str::limit($course->name, 50) }}</p>
                                @if($user->isStudent() && $course->completion_percentage > 0)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-muted">Completion</small>
                                        <small class="fw-bold text-primary">{{ $course->completion_percentage }}%</small>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: {{ $course->completion_percentage }}%"></div>
                                    </div>
                                </div>
                                @endif
                                <div class="d-grid gap-2">
                                    <a href="{{ route('courses.materials.index', $course) }}" class="btn btn-sm btn-primary">
                                        📄 Materi
                                    </a>
                                    <a href="{{ route('courses.assignments.index', $course) }}" class="btn btn-sm btn-success">
                                        📝 Tugas
                                    </a>
                                    <a href="{{ route('courses.announcements.index', $course) }}" class="btn btn-sm btn-warning">
                                        📢 Pengumuman
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Available Courses for Students -->
        @if($user->isStudent() && $availableCourses->isNotEmpty())
        <div class="mb-4">
            <h6 class="mb-3 fw-bold">Available courses</h6>
            <div class="row g-3">
                @foreach($availableCourses as $course)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold">{{ $course->code }} - {{ $course->name }}</h6>
                            @if($course->description)
                            <p class="small text-muted mb-3">{{ Str::limit($course->description, 100) }}</p>
                            @endif
                            <form action="{{ route('courses.enroll', $course) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    ➕ Gabung Kelas
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Right Sidebar -->
    <aside class="sidebar-right">
        <!-- Calendar Widget -->
        <div class="sidebar-section">
            <div class="sidebar-title">📅 Calendar</div>
            <div class="text-center">
                <div class="bg-primary text-white p-3 rounded">
                    <div class="display-6 fw-bold">{{ now()->format('d') }}</div>
                    <div>{{ now()->format('F Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        @if($upcomingAssignments->isNotEmpty())
        <div class="sidebar-section">
            <div class="sidebar-title">📌 Upcoming events</div>
            <div class="list-group list-group-flush">
                @foreach($upcomingAssignments as $assignment)
                <div class="mb-3 pb-3 border-bottom">
                    <a href="{{ route('assignments.show', $assignment) }}" class="text-decoration-none">
                        <div class="fw-bold small">{{ Str::limit($assignment->title, 40) }}</div>
                        <div class="small text-muted">{{ $assignment->course->code }}</div>
                        <div class="small text-danger mt-1">
                            <i>⏰</i> {{ $assignment->deadline->format('d M Y, H:i') }}
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Announcements -->
        @if($recentAnnouncements->isNotEmpty())
        <div class="sidebar-section">
            <div class="sidebar-title">📢 Latest announcements</div>
            @foreach($recentAnnouncements->take(3) as $announcement)
            <div class="mb-3 pb-3 border-bottom">
                <div class="fw-bold small">{{ Str::limit($announcement->title, 40) }}</div>
                <div class="small text-muted">{{ $announcement->course->code }}</div>
                <div class="small text-muted">{{ $announcement->published_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Private Files Section -->
        <div class="sidebar-section">
            <div class="sidebar-title">📁 Private files</div>
            <p class="small text-muted mb-0">No files available</p>
        </div>
    </aside>
</div>
@endsection
