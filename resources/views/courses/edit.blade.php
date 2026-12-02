
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Edit Course</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ url('/courses/' . $course->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Course Name:</label>
            <input type="text" name="name" value="{{ old('name', $course->name) }}" required>
        </div>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <div>
            <label>Duration:</label>
            <input type="text" name="duration" value="{{ old('duration', $course->duration) }}" required>
        </div>

        <button type="submit">Update Course</button>
    </form>

    <p><a href="{{ url('/courses') }}">Back to Courses</a></p>
</body>
</html>
