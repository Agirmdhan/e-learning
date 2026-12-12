@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i>🏠</i> Kembali ke Dashboard
        </a>
    </div>

    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <h1 class="text-3xl font-bold">Tugas: {{ $course->name }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('courses.announcements.index', $course) }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                Pengumuman
            </a>
            <a href="{{ route('courses.materials.index', $course) }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Lihat Materi
            </a>
            @can('update', $course)
                <a href="{{ route('courses.assignments.create', $course) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Buat Tugas
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 border border-green-300 text-green-800 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded bg-red-100 border border-red-300 text-red-800 px-4 py-3">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded bg-red-100 border border-red-300 text-red-800 px-4 py-3">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($assignments->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada tugas.</p>
    @else
        <div class="grid gap-4">
            @foreach ($assignments as $assignment)
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
                    <div class="flex justify-between items-start gap-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold">
                                <a href="{{ route('assignments.show', $assignment) }}" class="text-gray-900 hover:text-blue-600">
                                    {{ $assignment->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm mt-1">{{ $assignment->description }}</p>

                            <div class="flex flex-wrap gap-4 mt-3 text-sm">
                                <div>
                                    <span class="font-semibold">Deadline:</span>
                                    <span class="{{ $assignment->isOverdue() ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                                        {{ $assignment->deadline->format('d M Y H:i') }}
                                        @if ($assignment->isOverdue())
                                            (TERLEWAT)
                                        @else
                                            ({{ $assignment->deadline->diffForHumans() }})
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="font-semibold">Max Percobaan:</span>
                                    <span class="text-gray-700">{{ $assignment->max_attempts }}</span>
                                </div>
                            </div>

                            @if ($assignment->file_name)
                                <p class="text-gray-500 text-xs mt-2">
                                    📄 {{ $assignment->file_name }}
                                </p>
                            @endif

                            <p class="text-gray-400 text-xs mt-2">
                                Oleh: {{ $assignment->creator->name }} • {{ $assignment->created_at->format('d M Y H:i') }}
                            </p>

                            <span class="inline-block mt-2 px-2 py-1 text-xs rounded {{ $assignment->is_published ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                {{ $assignment->is_published ? 'Dipublikasikan' : 'Draft' }}
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            @if ($assignment->file_path)
                                <a href="{{ route('assignments.download', $assignment) }}" class="text-green-600 hover:text-green-800">Download File</a>
                            @endif
                            @can('update', $course)
                                <a href="{{ route('assignments.submissions.index', $assignment) }}" class="bg-indigo-600 text-white text-sm px-3 py-1.5 rounded hover:bg-indigo-700">
                                    Pengumpulan ({{ $assignment->submissions->count() }})
                                </a>
                                <a href="{{ route('assignments.edit', $assignment) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                <form action="{{ route('assignments.destroy', $assignment) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </div>

                    @if (Auth::user()->isStudent())
                        @php
                            $mySubmissions = $assignment->submissions->sortByDesc('attempt_number');
                            $attemptsUsed = $mySubmissions->count();
                        @endphp

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-gray-700">
                                    Pengumpulan Anda ({{ $attemptsUsed }}/{{ $assignment->max_attempts }})
                                </span>
                                @if ($attemptsUsed > 0)
                                    <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800">Sudah Dikumpulkan</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800">Belum Dikumpulkan</span>
                                @endif
                            </div>

                            @if ($mySubmissions->isNotEmpty())
                                <div class="space-y-2 mb-4">
                                    @foreach ($mySubmissions as $submission)
                                        <div class="bg-gray-50 border border-gray-200 rounded p-3 text-sm">
                                            <div class="flex flex-wrap justify-between items-center gap-2">
                                                <div>
                                                    <span class="font-medium">Percobaan #{{ $submission->attempt_number }}</span>
                                                    <span class="text-gray-500">• {{ $submission->submitted_at->format('d M Y H:i') }}</span>
                                                    <span class="ml-2 px-2 py-0.5 text-xs rounded {{ $submission->is_late ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                        {{ $submission->is_late ? 'Terlambat' : 'Tepat Waktu' }}
                                                    </span>
                                                </div>
                                                @if ($submission->file_path)
                                                    <a href="{{ route('submissions.download', $submission) }}" class="text-blue-600 hover:underline">
                                                        Download ({{ $submission->original_file_name }})
                                                    </a>
                                                @endif
                                            </div>
                                            @if ($submission->notes)
                                                <p class="text-gray-700 mt-1">{{ $submission->notes }}</p>
                                            @endif
                                            @if (!is_null($submission->grade))
                                                <div class="mt-2 pt-2 border-t border-gray-200 text-gray-800">
                                                    <span class="font-semibold">Nilai:</span> {{ $submission->grade }}
                                                    @if ($submission->feedback)
                                                        <span class="ml-3"><span class="font-semibold">Feedback:</span> {{ $submission->feedback }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($attemptsUsed < $assignment->max_attempts)
                                <form action="{{ route('assignments.submit', $assignment) }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 border border-gray-200 rounded p-4 space-y-3">
                                    @csrf
                                    <div>
                                        <label for="file-{{ $assignment->id }}" class="block text-sm font-medium text-gray-700">
                                            Upload File Tugas (Maks 100 MB)
                                        </label>
                                        <input type="file" name="file" id="file-{{ $assignment->id }}" class="mt-1 block w-full text-sm border border-gray-300 rounded px-3 py-1.5 bg-white">
                                    </div>
                                    <div>
                                        <label for="notes-{{ $assignment->id }}" class="block text-sm font-medium text-gray-700">
                                            Catatan / Jawaban Teks (opsional jika upload file)
                                        </label>
                                        <textarea name="notes" id="notes-{{ $assignment->id }}" rows="2" class="mt-1 block w-full text-sm border border-gray-300 rounded px-3 py-1.5 bg-white" placeholder="Tulis jawaban atau catatan untuk dosen...">{{ old('notes') }}</textarea>
                                    </div>
                                    <button type="submit" class="bg-blue-600 text-white text-sm px-4 py-2 rounded hover:bg-blue-700">
                                        Kumpulkan Tugas
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $assignments->links() }}
        </div>
    @endif
</div>
@endsection
