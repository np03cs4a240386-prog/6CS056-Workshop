
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Course Management</h1>

    <p>Welcome, {{ auth()->user()->name }}!</p>

    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><a href="{{ url('/courses/create') }}">Add New Course</a></p>

    <h2>All Courses</h2>

    @forelse ($courses as $course)
        <div>
            <h3>{{ $course->name }}</h3>
            <p>{{ $course->description }}</p>
            <p>Duration: {{ $course->duration }}</p>

            <a href="{{ url('/courses/' . $course->id) }}">View</a>
            |
            <a href="{{ url('/courses/' . $course->id . '/edit') }}">Edit</a>

            <form method="POST" action="{{ url('/courses/' . $course->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
        <hr>
    @empty
        <p>No courses found.</p>
    @endforelse
</body>
</html>
