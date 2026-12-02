
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Add New Course</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ url('/courses') }}">
        @csrf

        <div>
            <label>Course Name:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label>Duration:</label>
            <input type="text" name="duration" value="{{ old('duration') }}" placeholder="e.g. 3 months" required>
        </div>

        <button type="submit">Save Course</button>
    </form>

    <p><a href="{{ url('/courses') }}">Back to Courses</a></p>
</body>
</html>
