<aside class="sidebar">
    <a href="{{ route('home') }}" class="brand">Training Institute</a>

    <nav class="navigation" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Overview</a>

        @auth
            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'is-active' : '' }}">Students</a>
            <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}">Courses</a>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-link" style="width: 100%; border: 0; background: transparent; text-align: left; cursor: pointer;">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register*') ? 'is-active' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login*') ? 'is-active' : '' }}">Login</a>
        @endguest
    </nav>
</aside>
