<nav style="padding: 15px; background: #eeeeee; margin-bottom: 20px;">
    <a href="/courses">Courses</a> |
    <a href="/students">Students</a>

    @guest
        | <a href="/login">Login</a>
        | <a href="/register">Register</a>
    @endguest

    @auth
        | Welcome, {{ auth()->user()->name }}

        <form action="/logout" method="POST" style="display: inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth
</nav>