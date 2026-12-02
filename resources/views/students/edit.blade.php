
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Edit Student</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ url('/students/' . $student->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}" required>
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
        </div>

        <div>
            <label>Phone:</label>
            <input type="text" name="phone" value="{{ old('phone', $student->phone) }}">
        </div>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address', $student->address) }}</textarea>
        </div>

        <button type="submit">Update Student</button>
    </form>

    <p><a href="{{ url('/students') }}">Back to Students</a></p>
</body>
</html>
