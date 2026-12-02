
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    @include('partials.navbar')
    <h1>Add New Student</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ url('/students') }}">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Phone:</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address') }}</textarea>
        </div>

        <button type="submit">Save Student</button>
    </form>

    <p><a href="{{ url('/students') }}">Back to Students</a></p>
</body>
</html>
