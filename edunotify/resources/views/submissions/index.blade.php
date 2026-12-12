@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('courses.assignments.index', $course) }}" class="text-gray-600 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold">Pengumpulan Tugas: {{ $assignment->title }}</h1>
                <p class="text-gray-600 text-sm mt-1">{{ $course->code }} - {{ $course->name }}</p>
            </div>
        </div>
        <a href="{{ route('courses.assignments.index', $course) }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Kembali ke Tugas
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 border border-green-300 text-green-800 px-4 py-3">
            {{ session('success') }}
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

    @if ($submissions->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada mahasiswa yang mengumpulkan tugas ini.</p>
    @else
        <div class="grid gap-4">
            @foreach ($submissions as $submission)
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
                    <div class="flex flex-wrap justify-between items-start gap-4">
                        <div>
                            <h3 class="text-lg font-semibold">
                                {{ $submission->student->name }} ({{ $submission->student->email }})
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Percobaan #{{ $submission->attempt_number }} • Dikumpulkan: {{ $submission->submitted_at->format('d M Y H:i') }}
                                <span class="ml-2 px-2 py-0.5 text-xs rounded {{ $submission->is_late ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ $submission->is_late ? 'Terlambat' : 'Tepat Waktu' }}
                                </span>
                            </p>
                            @if ($submission->notes)
                                <p class="text-gray-700 text-sm mt-2">{{ $submission->notes }}</p>
                            @endif
                            @if ($submission->file_path)
                                <p class="mt-2 text-sm">
                                    <a href="{{ route('submissions.download', $submission) }}" class="text-blue-600 hover:underline">
                                        📄 Download {{ $submission->original_file_name }}
                                    </a>
                                </p>
                            @endif
                        </div>

                        <form action="{{ route('submissions.grade', $submission) }}" method="POST" class="flex flex-wrap items-end gap-2">
                            @csrf
                            <div>
                                <label class="block text-xs text-gray-600">Nilai (0-100)</label>
                                <input type="number" name="grade" min="0" max="100" step="0.01" required value="{{ old('grade', $submission->grade) }}" class="w-24 border border-gray-300 rounded px-2 py-1 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600">Feedback</label>
                                <input type="text" name="feedback" value="{{ old('feedback', $submission->feedback) }}" placeholder="Catatan nilai..." class="w-56 border border-gray-300 rounded px-2 py-1 text-sm">
                            </div>
                            <button type="submit" class="bg-blue-600 text-white text-sm px-3 py-1.5 rounded hover:bg-blue-700">
                                Simpan Nilai
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
