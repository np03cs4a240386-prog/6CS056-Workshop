
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ url('/courses') }}" class="text-indigo-600 hover:underline">
            ← Back to Courses
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-xl p-8">

        <span class="text-sm font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
            Course Details
        </span>

        <h1 class="text-3xl font-bold text-gray-800 mt-5 mb-6">
            {{ $course->name }}
        </h1>

        <div class="space-y-5">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">Description</h3>
                <p class="text-gray-700 mt-2">
                    {{ $course->description ?: 'No description available.' }}
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase">Duration</h3>
                <p class="text-gray-700 mt-2">{{ $course->duration }}</p>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <a href="{{ url('/courses/' . $course->id . '/edit') }}"
               class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                Edit Course
            </a>
        </div>

    </div>
</div>

@endsection
