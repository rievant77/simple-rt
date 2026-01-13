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
        <!-- Notification Dropdown -->
        <div x-data="{
            open: false,
            notifications: [],
            unreadCount: 0,
            loading: false,
            async fetchNotifications() {
                this.loading = true;
                try {
                    const response = await fetch('{{ route('notifications.dropdown') }}');
                    const data = await response.json();
                    this.notifications = data.notifications;
                    this.unreadCount = data.unread_count;
                } catch (e) {
                    console.error('Failed to fetch notifications', e);
                }
                this.loading = false;
            },
            async markAsRead(id) {
                try {
                    await fetch('/notifications/' + id + '/read', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
                    this.fetchNotifications();
                } catch (e) {}
            },
            async markAllRead() {
                try {
                    await fetch('{{ route('notifications.read-all') }}', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
                    this.fetchNotifications();
                } catch (e) {}
            }
        }" x-init="fetchNotifications()" class="relative">
            <button @click="open = !open; if(open) fetchNotifications()"
                    class="relative p-2 text-gray-400 hover:text-indigo-600 transition-colors rounded-xl hover:bg-indigo-50">
                <i class="fas fa-bell text-xl"></i>
                <span x-show="unreadCount > 0"
                      x-text="unreadCount > 9 ? '9+' : unreadCount"
                      class="absolute top-0 right-0 min-w-[18px] h-[18px] flex items-center justify-center text-[10px] font-bold text-white bg-red-500 rounded-full">
                </span>
            </button>

            <!-- Dropdown Panel -->
            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 w-80 mt-3 origin-top-right bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">

                <!-- Header -->
                <div class="px-4 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 flex items-center justify-between">
                    <h3 class="text-white font-semibold">Notifikasi</h3>
                    <button @click="markAllRead()" x-show="unreadCount > 0" class="text-xs text-indigo-100 hover:text-white">
                        Tandai semua dibaca
                    </button>
                </div>

                <!-- Loading -->
                <div x-show="loading" class="p-6 text-center">
                    <i class="fas fa-spinner fa-spin text-indigo-500 text-xl"></i>
                </div>

                <!-- Notifications List -->
                <div x-show="!loading" class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                    <template x-for="notif in notifications" :key="notif.id">
                        <a :href="notif.link || '#'"
                           @click="markAsRead(notif.id)"
                           class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors"
                           :class="{'bg-blue-50/50': !notif.is_read}">
                            <div class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                 :class="{
                                    'bg-blue-100': notif.type === 'info',
                                    'bg-yellow-100': notif.type === 'warning',
                                    'bg-green-100': notif.type === 'success',
                                    'bg-red-100': notif.type === 'danger',
                                    'bg-gray-100': !['info','warning','success','danger'].includes(notif.type)
                                 }">
                                <i :class="{
                                    'fas fa-info-circle text-blue-500': notif.type === 'info',
                                    'fas fa-exclamation-triangle text-yellow-500': notif.type === 'warning',
                                    'fas fa-check-circle text-green-500': notif.type === 'success',
                                    'fas fa-times-circle text-red-500': notif.type === 'danger',
                                    'fas fa-bell text-gray-500': !['info','warning','success','danger'].includes(notif.type)
                                }"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900" x-text="notif.title"></p>
                                <p class="text-xs text-gray-500 truncate" x-text="notif.message"></p>
                            </div>
                            <span x-show="!notif.is_read" class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-2"></span>
                        </a>
                    </template>

                    <!-- Empty State -->
                    <div x-show="notifications.length === 0" class="p-6 text-center">
                        <i class="fas fa-bell-slash text-3xl text-gray-300 mb-2"></i>
                        <p class="text-sm text-gray-500">Tidak ada notifikasi</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 text-center">
                    <a href="{{ route('notifications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                        Lihat Semua Notifikasi
                    </a>
                </div>
            </div>
        </div>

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
