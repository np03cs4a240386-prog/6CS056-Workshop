
@extends('layouts.app')

@section('title', 'Course Management')

@section('content')

<div class="flex flex-wrap justify-between items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Course Management</h1>
        <p class="text-gray-500 mt-2">Welcome, {{ auth()->user()->name }}!</p>
    </div>

    <a href="{{ url('/courses/create') }}"
       class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">
        + Add New Course
    </a>
</div>

@if (session('success'))
    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm p-6">

    <h2 class="text-xl font-semibold text-gray-800 mb-5">All Courses</h2>

    <div class="mb-6">
        <label for="course-search" class="block text-sm font-medium text-gray-700 mb-2">
            Search Courses
        </label>

        <input type="search" id="course-search"
               placeholder="Search by course name..."
               class="w-full md:w-1/2 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-sm">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Course Name</th>
                    <th class="p-4">Description</th>
                    <th class="p-4">Duration</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200 text-sm">
                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4">{{ $course->id }}</td>
                        <td class="p-4 font-medium">{{ $course->name }}</td>
                        <td class="p-4">{{ $course->description }}</td>
                        <td class="p-4">{{ $course->duration }}</td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-3 items-center">
                                <a class="text-blue-600 hover:underline"
                                   href="{{ url('/courses/' . $course->id) }}">View</a>

                                <a class="text-indigo-600 hover:underline"
                                   href="{{ url('/courses/' . $course->id . '/edit') }}">Edit</a>

                                <form method="POST"
                                      action="{{ url('/courses/' . $course->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline" type="submit">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;
let courseController = null;

async function searchCourses(search) {
    if (courseController) courseController.abort();

    courseController = new AbortController();

    const params = new URLSearchParams({ search: search });

    try {
        const response = await fetch(
            `{{ route('courses.search') }}?${params.toString()}`,
            { signal: courseController.signal }
        );

        if (!response.ok) throw new Error('Failed to search courses.');

        const courses = await response.json();

        if (courses.length === 0) {
            courseResults.innerHTML =
                '<tr><td colspan="5" class="p-6 text-center">No courses found.</td></tr>';
            return;
        }

        courseResults.innerHTML = courses.map(buildTableRow).join('');

    } catch (error) {
        if (error.name === 'AbortError') return;

        console.error(error);
        courseResults.innerHTML =
            '<tr><td colspan="5" class="p-6 text-center">Something went wrong.</td></tr>';
    }
}

function buildTableRow(course) {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');

    return `
        <tr class="hover:bg-gray-50">
            <td class="p-4">${course.id}</td>
            <td class="p-4 font-medium">${escapeHTML(course.name)}</td>
            <td class="p-4">${escapeHTML(course.description || '')}</td>
            <td class="p-4">${escapeHTML(course.duration)}</td>
            <td class="p-4">
                <div class="flex flex-wrap gap-3">
                    <a class="text-blue-600 hover:underline" href="/courses/${course.id}">View</a>
                    <a class="text-indigo-600 hover:underline" href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this course?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="text-red-600 hover:underline" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `;
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[character]);
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchCourses(this.value), 300);
});
</script>

@endsection
