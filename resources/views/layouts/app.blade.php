
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    @include('partials.navbar')

    <main class="max-w-7xl mx-auto px-6 py-6">
        @yield('content')
    </main>

    <footer class="text-center text-gray-500 py-6 mt-10">
        &copy; {{ date('Y') }} Training Institute. All rights reserved.
    </footer>

</body>
</html>
