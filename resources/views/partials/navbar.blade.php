
<nav class="bg-white shadow-md border-b border-gray-200 mb-6">
    <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">

        <a href="/" class="text-2xl font-bold text-indigo-600">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-6 text-sm font-medium">
            <a href="/courses" class="text-gray-700 hover:text-indigo-600 transition">
                Courses
            </a>

            <a href="/students" class="text-gray-700 hover:text-indigo-600 transition">
                Students
            </a>

            @guest
                <a href="/login" class="text-gray-700 hover:text-indigo-600">
                    Login
                </a>

                <a href="/register" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Register
                </a>
            @endguest

            @auth
                <span class="text-gray-600">
                    Welcome, {{ auth()->user()->name }}
                </span>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
