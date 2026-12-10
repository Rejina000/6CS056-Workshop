
<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">

        <a href="{{ url('/') }}" class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col md:flex-row items-center gap-3">

            @guest
                <a href="{{ url('/register') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded hover:bg-red-700">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
