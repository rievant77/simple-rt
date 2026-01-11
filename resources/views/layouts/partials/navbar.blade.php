<header class="flex items-center justify-between h-20 px-8 glass-card m-3 rounded-2xl sticky top-3 z-20">
    <!-- Sidebar Toggle (Mobile) -->
    <div class="flex items-center gap-4">
        <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden p-2 hover:bg-gray-100/50 rounded-lg transition-colors">
            <i class="fas fa-bars text-2xl"></i>
        </button>

        <!-- Page Title -->
        <div class="flex flex-col">
            <h1 class="text-lg font-bold text-gray-900 leading-tight">@yield('title', 'Dashboard')</h1>
            <p class="text-xs text-gray-500 hidden md:block">Selamat datang, {{ Auth::user()->name }}</p>
        </div>
    </div>

    <!-- Right Side -->
    <div class="flex items-center gap-4">
        <!-- Notification (Placeholder) -->
        <button class="relative p-2 text-gray-400 hover:text-indigo-600 transition-colors rounded-xl hover:bg-indigo-50">
            <i class="fas fa-bell text-2xl"></i>
            <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
        </button>

        <!-- Profile Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    class="flex items-center gap-3 pl-2 pr-1 py-1 rounded-full hover:bg-gray-50/50 transition-all border border-transparent hover:border-gray-100">
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-violet-500 p-[2px]">
                    <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                        <span class="text-indigo-600 font-bold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                </div>
                <div class="hidden md:flex flex-col items-start mr-1">
                    <span class="text-sm font-semibold text-gray-800 leading-none">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-gray-500 font-medium uppercase tracking-wider mt-0.5">{{ Auth::user()->role_label ?? 'User' }}</span>
                </div>
                <i class="fas fa-angle-down text-gray-400 text-lg transition-transform duration-200 hidden md:block" :class="{'transform rotate-180': open}"></i>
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
                 class="absolute right-0 w-56 mt-3 origin-top-right bg-white/90 backdrop-blur-xl rounded-2xl shadow-xl border border-gray-100/50 py-2 focus:outline-none z-50">

                <div class="px-5 py-3 border-b border-gray-100/50 md:hidden">
                    <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                </div>

                <div class="px-2 py-1">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-gray-600 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition-colors group">
                        <i class="fas fa-user-circle text-xl text-gray-400 group-hover:text-indigo-600"></i>
                        Profile Saya
                    </a>
                </div>

                <div class="border-t border-gray-100/50 my-1"></div>

                <div class="px-2 py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 transition-colors group">
                            <i class="fas fa-sign-out-alt text-xl text-red-500 group-hover:text-red-700"></i>
                            Keluar Aplikasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
