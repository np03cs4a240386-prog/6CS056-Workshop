
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Course Details</h1>

    <h2>{{ $course->name }}</h2>

    <p><strong>Description:</strong></p>
    <p>{{ $course->description }}</p>

    <p><strong>Duration:</strong> {{ $course->duration }}</p>

    <p><a href="{{ url('/courses/' . $course->id . '/edit') }}">Edit Course</a></p>

    <p><a href="{{ url('/courses') }}">Back to Courses</a></p>
</body>
</html>
