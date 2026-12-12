@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('courses.materials.index', $material->course) }}" class="text-gray-600 hover:text-gray-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-3xl font-bold">Edit Materi: {{ $material->title }}</h1>
    </div>

    <form action="{{ route('materials.update', $material) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Judul Materi</label>
            <input type="text" name="title" id="title" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('title') border-red-500 @enderror" value="{{ old('title', $material->title) }}">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('description') border-red-500 @enderror">{{ old('description', $material->description) }}</textarea>
            @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="file" class="block text-sm font-medium text-gray-700">File (Maks 100 MB)</label>
            @if ($material->file_name)
                <p class="text-sm text-gray-600 mb-2">File saat ini: {{ $material->file_name }}</p>
            @endif
            <input type="file" name="file" id="file" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 @error('file') border-red-500 @enderror">
            @error('file')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300" @checked(old('is_published', $material->is_published))>
                <span class="ml-2 text-sm text-gray-700">Publikasikan</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
            <a href="{{ route('courses.materials.index', $material->course) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
