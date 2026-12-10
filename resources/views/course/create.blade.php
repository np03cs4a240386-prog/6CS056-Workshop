<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
</head>
<body>

<h1>Create Course</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/courses" method="POST">
    @csrf

    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name') }}">
    <br><br>

    <label>Description:</label>
    <textarea name="description">{{ old('description') }}</textarea>
    <br><br>

    <label>Duration (weeks):</label>
    <input type="number" name="duration" min="1" value="{{ old('duration') }}">
    <br><br>

    <label>Fee:</label>
    <input type="number" name="fee" step="0.01" min="0" value="{{ old('fee') }}">
    <br><br>

    <label>Difficulty:</label>
    <select name="difficulty">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" {{ old('difficulty') == $level ? 'selected' : '' }}>{{ $level }}</option>
        @endforeach
    </select>
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
        Active
    </label>
    <br><br>

    <button type="submit">Create Course</button>
</form>

<br>
<a href="/courses">Back to Courses</a>

</body>
</html>
