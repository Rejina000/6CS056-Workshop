
<nav class="bg-gray-900 text-white px-4 py-3">
    <div class="max-w-6xl mx-auto">

        <!-- Navbar top section -->
        <div class="flex items-center justify-between">

            <a href="{{ url('/') }}" class="text-xl font-bold">
                Training Institute
            </a>

            <!-- Mobile hamburger button -->
            <button
                type="button"
                onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                class="md:hidden p-2 rounded hover:bg-gray-700 focus:outline-none"
                aria-label="Toggle navigation menu"
                aria-controls="mobile-menu"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>

            <!-- Desktop navigation -->
            <div class="hidden md:flex items-center gap-3">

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

        <!-- Mobile navigation -->
        <div id="mobile-menu" class="hidden md:hidden mt-3 border-t border-gray-700 pt-3">

            <div class="flex flex-col gap-2">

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
                                class="w-full text-left px-3 py-2 rounded hover:bg-red-700">
                            Log Out
                        </button>
                    </form>
                @endauth

            </div>
        </div>

    </div>
</nav>
