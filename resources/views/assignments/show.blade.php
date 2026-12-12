@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('courses.assignments.index', $assignment->course) }}" class="text-gray-600 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-3xl font-bold">{{ $assignment->title }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('courses.materials.index', $assignment->course) }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Lihat Materi
            </a>
            @can('update', $assignment->course)
                <a href="{{ route('assignments.edit', $assignment) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Edit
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

    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
        <div class="flex justify-between items-start gap-4">
            <div class="flex-1">
                <h3 class="text-xl font-semibold">{{ $assignment->title }}</h3>
                <p class="text-gray-600 text-sm mt-1">{{ $assignment->description }}</p>