
<header class="bg-slate-900 text-white">

    <div class="mx-auto flex max-w-7xl flex-col px-5 sm:px-8">

        {{-- Brand and navigation --}}
        <div class="flex min-h-16 flex-wrap items-center justify-between gap-4">

            {{-- Brand --}}
            <a href="{{ route('home') }}"
               class="text-lg font-semibold tracking-tight text-white transition-colors hover:text-blue-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-300">

                Training Institute
            </a>

            {{-- Navigation links --}}
            <nav aria-label="Main navigation"
                 class="flex flex-wrap items-center gap-1">

                <a href="{{ route('home') }}"
                   @class([
                       'px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300',
                       'bg-white/10 text-white' => request()->routeIs('home'),
                       'text-slate-300 hover:bg-white/10 hover:text-white' => !request()->routeIs('home'),
                   ])>

                    Overview
                </a>

                @auth

                    <a href="{{ route('students.index') }}"
                       @class([
                           'px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300',
                           'bg-white/10 text-white' => request()->routeIs('students.*'),
                           'text-slate-300 hover:bg-white/10 hover:text-white' => !request()->routeIs('students.*'),
                       ])>

                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                       @class([
                           'px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300',
                           'bg-white/10 text-white' => request()->routeIs('courses.*'),
                           'text-slate-300 hover:bg-white/10 hover:text-white' => !request()->routeIs('courses.*'),
                       ])>

                        Courses
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="cursor-pointer px-3 py-2 text-sm font-medium text-slate-300 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">

                            Log Out
                        </button>
                    </form>

                @endauth

                @guest

                    <a href="{{ route('register') }}"
                       class="cursor-pointer px-3 py-2 text-sm font-medium text-slate-300 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">

                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition-colors hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">

                        Login
                    </a>

                @endguest

            </nav>

        </div>

    </div>

</header>
