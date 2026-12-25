
<nav class="bg-slate-900 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <a href="{{ route('courses.index') }}"
           class="text-xl font-bold tracking-wide">
            Training Institute
        </a>

        <div class="flex items-center gap-6 text-sm font-medium">

            @guest
                <a href="{{ route('register') }}"
                   class="hover:text-sky-300 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="hover:text-sky-300 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="hover:text-sky-300 transition">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="hover:text-sky-300 transition">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
