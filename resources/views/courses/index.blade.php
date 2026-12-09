
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    @include('partials.navbar')

    <h1>Course Management</h1>

    <p>Welcome, {{ auth()->user()->name }}!</p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ url('/courses/create') }}">Add New Course</a>
    </p>

    <h2>All Courses</h2>

    <div>
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>
                        <a href="{{ url('/courses/' . $course->id) }}">View</a>

                        <a href="{{ url('/courses/' . $course->id . '/edit') }}">Edit</a>

                        <form method="POST"
                              action="{{ url('/courses/' . $course->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No courses found.</td>
                </tr>
            @endforelse

        </tbody>
    </table>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;
let courseController = null;

async function searchCourses(search) {
    if (courseController) {
        courseController.abort();
    }

    courseController = new AbortController();

    const params = new URLSearchParams({
        search: search
    });

    try {
        const response = await fetch(
            `{{ route('courses.search') }}?${params.toString()}`,
            {
                signal: courseController.signal
            }
        );

        if (!response.ok) {
            throw new Error('Failed to search courses.');
        }

        const courses = await response.json();

        if (courses.length === 0) {
            courseResults.innerHTML =
                '<tr><td colspan="5">No courses found.</td></tr>';
            return;
        }

        courseResults.innerHTML = courses.map(buildTableRow).join('');

    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        courseResults.innerHTML =
            '<tr><td colspan="5">Something went wrong. Please try again.</td></tr>';
    }
}

function buildTableRow(course) {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');

    return `
        <tr>
            <td>${course.id}</td>
            <td>${escapeHTML(course.name)}</td>
            <td>${escapeHTML(course.description || '')}</td>
            <td>${escapeHTML(course.duration)}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>

                <form action="/courses/${course.id}"
                      method="POST"
                      style="display:inline"
                      onsubmit="return confirm('Are you sure you want to delete this course?')">

                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">

                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    `;
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value);
    }, 300);
});
</script>

</body>
</html>
