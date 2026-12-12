@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-3xl font-bold">Pengumuman: {{ $course->name }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('courses.assignments.index', $course) }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Lihat Tugas
            </a>
            @can('update', $course)
                <a href="{{ route('courses.announcements.create', $course) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Buat Pengumuman
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 border border-green-300 text-green-800 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if ($announcements->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada pengumuman.</p>
    @else
        <div class="grid gap-4">
            @foreach ($announcements as $announcement)
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
                    <div class="flex justify-between items-start gap-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold">{{ $announcement->title }}</h3>
                            <p class="text-gray-600 text-sm mt-2">{{ $announcement->body }}</p>
                            <div class="flex justify-between items-center mt-4">
                                <p class="text-gray-400 text-xs">
                                    Oleh: {{ $announcement->creator->name }} • {{ $announcement->published_at?->format('d M Y H:i') ?? 'Draft' }}
                                </p>
                                @if (!$announcement->isPublished())
                                    <span class="px-2 py-0.5 text-xs rounded bg-gray-200 text-gray-800">
                                        Draft
                                    </span>
                                @endif
                            </div>
                        </div>
                        @can('update', $course)
                            <div class="flex gap-2">
                                <a href="{{ route('announcements.edit', $announcement) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $announcements->links() }}
        </div>
    @endif
</div>
@endsection
