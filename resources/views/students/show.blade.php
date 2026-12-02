
<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Student Details</h1>

    <h2>{{ $student->name }}</h2>

    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>

    <p><a href="{{ url('/students/' . $student->id . '/edit') }}">Edit Student</a></p>

    <p><a href="{{ url('/students') }}">Back to Students</a></p>
</body>
</html>
