
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Student Management</h1>

    <p>Welcome, {{ auth()->user()->name }}!</p>

    <p><a href="{{ url('/courses') }}">Manage Courses</a></p>

    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><a href="{{ url('/students/create') }}">Add New Student</a></p>

    <h2>All Students</h2>

    @forelse ($students as $student)
        <div>
            <h3>{{ $student->name }}</h3>
            <p>Email: {{ $student->email }}</p>
            <p>Phone: {{ $student->phone }}</p>
            <p>Address: {{ $student->address }}</p>

            <a href="{{ url('/students/' . $student->id) }}">View</a>
            |
            <a href="{{ url('/students/' . $student->id . '/edit') }}">Edit</a>

            <form method="POST" action="{{ url('/students/' . $student->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
        <hr>
    @empty
        <p>No students found.</p>
    @endforelse
</body>
</html>
