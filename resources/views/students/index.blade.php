
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    @include('partials.navbar')

    <h1>Student Management</h1>

    <p>Welcome, {{ auth()->user()->name }}!</p>

    <p><a href="{{ url('/courses') }}">Manage Courses</a></p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (auth()->user()->role === 'admin')
        <p><a href="{{ url('/students/create') }}">Add New Student</a></p>
    @endif

    <h2>All Students</h2>

    <div>
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
            <tr>
                <td colspan="6">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div>
        <button id="previous-page" disabled>Previous</button>
        <span id="page-info">Page 1 of 1</span>
        <button id="next-page" disabled>Next</button>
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
    if (studentController) {
        studentController.abort();
    }

    studentController = new AbortController();

    const params = new URLSearchParams({
        search: studentSearch.value,
        page: currentStudentPage
    });

    try {
        const response = await fetch(
            `{{ route('students.data') }}?${params.toString()}`,
            {
                signal: studentController.signal
            }
        );

        if (!response.ok) {
            throw new Error('Failed to load students.');
        }

        const data = await response.json();

        lastStudentPage = data.last_page;

        renderStudents(data.students);

        pageInfo.textContent =
            `Page ${data.current_page} of ${data.last_page}`;

        previousButton.disabled = data.current_page <= 1;
        nextButton.disabled =
            data.current_page >= data.last_page;

    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        studentResults.innerHTML =
            '<tr><td colspan="6">Something went wrong. Please try again.</td></tr>';
    }
}

function renderStudents(students) {
    if (students.length === 0) {
        studentResults.innerHTML =
            '<tr><td colspan="6">No students found.</td></tr>';
        return;
    }

    studentResults.innerHTML = students.map(student => `
        <tr>
            <td>${student.id}</td>
            <td>${escapeHTML(student.name)}</td>
            <td>${escapeHTML(student.email)}</td>
            <td>${escapeHTML(student.phone || '')}</td>
            <td>${escapeHTML(student.address || '')}</td>
            <td>
                <a href="/students/${student.id}">View</a>

                @if (auth()->user()->role === 'admin')
                    <a href="/students/${student.id}/edit">Edit</a>

                    <form action="/students/${student.id}"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">

                        <input type="hidden" name="_token"
                               value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit">Delete</button>
                    </form>
                @endif
            </td>
        </tr>
    `).join('');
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

// Load students when the page opens
loadStudents();
</script>
</body>
</html>

</body>
</html>
