
@extends('layouts.app')

@section('title', 'Student Management')

@section('content')

<div class="flex flex-wrap justify-between items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Student Management</h1>
        <p class="text-gray-500 mt-2">Welcome, {{ auth()->user()->name }}!</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ url('/courses') }}"
           class="bg-gray-200 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-300">
            Manage Courses
        </a>

        @if (auth()->user()->role === 'admin')
            <a href="{{ url('/students/create') }}"
               class="bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700">
                + Add Student
            </a>
        @endif
    </div>
</div>

@if (session('success'))
    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-5">All Students</h2>

    <div class="mb-6">
        <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">
            Search Students
        </label>

        <input type="search" id="student-search"
               placeholder="Search by student name..."
               class="w-full md:w-1/2 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-sm">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Address</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody id="student-results" class="divide-y divide-gray-200 text-sm">
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex justify-between items-center mt-6">
        <button id="previous-page" disabled
                class="px-4 py-2 bg-gray-200 rounded-lg disabled:opacity-40 hover:bg-gray-300">
            Previous
        </button>

        <span id="page-info" class="text-sm text-gray-600">Page 1 of 1</span>

        <button id="next-page" disabled
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg disabled:opacity-40 hover:bg-indigo-700">
            Next
        </button>
    </div>
</div>

<script>
const studentSearch = document.querySelector('#student-search');
const studentResults = document.querySelector('#student-results');
const previousButton = document.querySelector('#previous-page');
const nextButton = document.querySelector('#next-page');
const pageInfo = document.querySelector('#page-info');

let currentStudentPage = 1;
let lastStudentPage = 1;
let studentTimeout;
let studentController = null;

async function loadStudents() {
    if (studentController) studentController.abort();

    studentController = new AbortController();

    const params = new URLSearchParams({
        search: studentSearch.value,
        page: currentStudentPage
    });

    try {
        const response = await fetch(
            `{{ route('students.data') }}?${params.toString()}`,
            { signal: studentController.signal }
        );

        if (!response.ok) throw new Error('Failed to load students.');

        const data = await response.json();

        lastStudentPage = data.last_page;
        renderStudents(data.students);

        pageInfo.textContent =
            `Page ${data.current_page} of ${data.last_page}`;

        previousButton.disabled = data.current_page <= 1;
        nextButton.disabled = data.current_page >= data.last_page;

    } catch (error) {
        if (error.name === 'AbortError') return;

        console.error(error);
        studentResults.innerHTML =
            '<tr><td colspan="6" class="p-6 text-center">Something went wrong.</td></tr>';
    }
}

function renderStudents(students) {
    if (students.length === 0) {
        studentResults.innerHTML =
            '<tr><td colspan="6" class="p-6 text-center">No students found.</td></tr>';
        return;
    }

    studentResults.innerHTML = students.map(student => `
        <tr class="hover:bg-gray-50">
            <td class="p-4">${student.id}</td>
            <td class="p-4 font-medium">${escapeHTML(student.name)}</td>
            <td class="p-4">${escapeHTML(student.email)}</td>
            <td class="p-4">${escapeHTML(student.phone || '')}</td>
            <td class="p-4">${escapeHTML(student.address || '')}</td>
            <td class="p-4">
                <div class="flex flex-wrap gap-3 items-center">
                    <a class="text-blue-600 hover:underline"
                       href="/students/${student.id}">View</a>

                    @if (auth()->user()->role === 'admin')
                        <a class="text-indigo-600 hover:underline"
                           href="/students/${student.id}/edit">Edit</a>

                        <form action="/students/${student.id}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="text-red-600 hover:underline" type="submit">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
    `).join('');
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[character]);
}

studentSearch.addEventListener('input', function () {
    clearTimeout(studentTimeout);
    studentTimeout = setTimeout(() => {
        currentStudentPage = 1;
        loadStudents();
    }, 300);
});

previousButton.addEventListener('click', function () {
    if (currentStudentPage > 1) {
        currentStudentPage--;
        loadStudents();
    }
});

nextButton.addEventListener('click', function () {
    if (currentStudentPage < lastStudentPage) {
        currentStudentPage++;
        loadStudents();
    }
});

loadStudents();
</script>

@endsection
