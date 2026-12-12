@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('courses.assignments.index', $assignment->course) }}" class="text-gray-600 hover:text-gray-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-3xl font-bold">Edit Tugas: {{ $assignment->title }}</h1>
    </div>

    <form action="{{ route('assignments.update', $assignment) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Judul Tugas</label>
            <input type="text" name="title" id="title" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('title') border-red-500 @enderror" value="{{ old('title', $assignment->title) }}">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('description') border-red-500 @enderror">{{ old('description', $assignment->description) }}</textarea>
            @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline</label>
            <input type="datetime-local" name="deadline" id="deadline" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('deadline') border-red-500 @enderror" value="{{ old('deadline', $assignment->deadline->format('Y-m-d\TH:i')) }}">
            @error('deadline')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="max_attempts" class="block text-sm font-medium text-gray-700">Maksimal Percobaan</label>
            <input type="number" name="max_attempts" id="max_attempts" min="1" max="5" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('max_attempts') border-red-500 @enderror" value="{{ old('max_attempts', $assignment->max_attempts) }}">
            @error('max_attempts')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="file" class="block text-sm font-medium text-gray-700">File Attachment (Maks 100 MB)</label>
            @if ($assignment->file_name)
                <p class="text-sm text-gray-600 mb-2">File saat ini: {{ $assignment->file_name }}</p>
            @endif
            <input type="file" name="file" id="file" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('file') border-red-500 @enderror">
            @error('file')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300" @checked(old('is_published', $assignment->is_published))>
                <span class="ml-2 text-sm text-gray-700">Publikasikan</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
            <a href="{{ route('courses.assignments.index', $assignment->course) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
