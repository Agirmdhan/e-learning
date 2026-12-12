@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i>🏠</i> Kembali ke Dashboard
        </a>
    </div>

    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <h1 class="text-3xl font-bold">Materi: {{ $course->name }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('courses.announcements.index', $course) }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                Pengumuman
            </a>
            <a href="{{ route('courses.assignments.index', $course) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Lihat Tugas
            </a>
            @can('update', $course)
                <a href="{{ route('courses.materials.create', $course) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Tambah Materi
                </a>
            @endcan
        </div>
    </div>

    @if ($materials->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada materi.</p>
    @else
        <div class="grid gap-4">
            @foreach ($materials as $material)
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold">{{ $material->title }}</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ $material->description }}</p>
                            @if ($material->file_name)
                                <p class="text-gray-500 text-xs mt-2">
                                    📄 {{ $material->file_name }} ({{ number_format($material->file_size / 1024, 2) }} KB)
                                </p>
                            @endif
                            <p class="text-gray-400 text-xs mt-2">
                                Oleh: {{ $material->uploader->name }} • {{ $material->created_at->format('d M Y H:i') }}
                            </p>
                            <span class="inline-block mt-2 px-2 py-1 text-xs rounded {{ $material->is_published ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                {{ $material->is_published ? 'Dipublikasikan' : 'Draft' }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            @if ($material->file_path)
                                <a href="{{ route('materials.download', $material) }}" class="text-green-600 hover:text-green-800">Download</a>
                            @endif
                            @can('update', $course)
                                <a href="{{ route('materials.edit', $material) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                <form action="{{ route('materials.destroy', $material) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $materials->links() }}
    @endif
</div>
@endsection
