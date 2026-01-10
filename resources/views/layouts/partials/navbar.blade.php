<header class="flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200">
    <!-- Sidebar Toggle (Mobile) -->
    <div class="flex items-center">
        <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
            <i class="fas fa-bars text-2xl"></i>
        </button>

        <!-- Page Title (Optional for mobile) -->
        <span class="block lg:hidden ml-4 text-lg font-semibold text-gray-700">SI-RT</span>
    </div>

    <!-- Right Side -->
    <div class="flex items-center space-x-4">
        <!-- Profile Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    class="flex items-center space-x-2 text-gray-700 focus:outline-none hover:text-blue-600 transition">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold border border-blue-200">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <span class="hidden md:block font-medium text-sm">{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down text-xs hidden md:block transition-transform duration-200" :class="{'transform rotate-180': open}"></i>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 w-48 mt-2 origin-top-right bg-white rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 focus:outline-none z-50">

                <div class="px-4 py-2 border-b border-gray-100 md:hidden">
                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                </div>

                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-user-circle w-5 mr-2 text-gray-400"></i> Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt w-5 mr-2 text-red-500"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
