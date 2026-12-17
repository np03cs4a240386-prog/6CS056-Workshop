
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Course</h1>
        <p class="text-gray-500 mt-2">Update the course information.</p>
    </div>

    <div class="bg-white shadow-sm rounded-xl p-8">

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/courses/' . $course->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-gray-700 mb-2">Course Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $course->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label class="block font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $course->description) }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-gray-700 mb-2">Duration</label>
                <input type="text" name="duration"
                       value="{{ old('duration', $course->duration) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div class="flex gap-3 pt-3">
                <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                    Update Course
                </button>

                <a href="{{ url('/courses') }}"
                   class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
