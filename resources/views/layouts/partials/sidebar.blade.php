<aside :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'"
       class="fixed inset-y-0 left-0 z-50 w-64 overflow-y-auto transition duration-300 transform bg-white/95 backdrop-blur-xl border-r border-gray-200 lg:translate-x-0 lg:static lg:inset-auto lg:m-3 lg:h-[calc(100vh-1.5rem)] lg:rounded-2xl lg:shadow-sm lg:border h-full">
    <!-- Logo -->
    <div class="flex items-center gap-3 h-20 px-6 border-b border-gray-100/50">
        @if(!empty($app_settings['app_logo_sidebar']))
            <img src="{{ asset($app_settings['app_logo_sidebar']) }}" alt="Logo"
                 class="h-10 w-10 rounded-xl bg-indigo-50 p-1 object-contain"
                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center\'><i class=\'fas fa-building text-white\'></i></div>'">
            <div>
                <p class="text-sm font-bold text-gray-900 tracking-tight">{{ $app_settings['app_alias'] ?? 'SI-RT' }}</p>
                <p class="text-[10px] text-gray-500 font-medium uppercase tracking-wider">Dashboard RT</p>
            </div>
        @else
            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                <i class="fas fa-building text-white"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900 tracking-tight">{{ $app_settings['app_alias'] ?? 'SI-RT' }}</p>
                <p class="text-[10px] text-gray-500 font-medium uppercase tracking-wider">Dashboard RT</p>
            </div>
        @endif
    </div>

    <!-- Navigation -->
    <nav class="mt-4 px-3 space-y-0.5">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-home text-lg {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Dashboard</span>
        </a>

        <!-- Kependudukan Group -->
        @if(Auth::user()->canManageWarga())
        <div class="mt-4 mb-1 px-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Kependudukan</p>
        </div>

        <a href="{{ route('warga.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('warga.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-users text-lg {{ request()->routeIs('warga.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Data Warga</span>
        </a>

        <a href="{{ route('kk.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('kk.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-house-user text-lg {{ request()->routeIs('kk.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Kartu Keluarga</span>
        </a>

        <a href="{{ route('dpt.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('dpt.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-vote-yea text-lg {{ request()->routeIs('dpt.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Data Pemilih (DPT)</span>
        </a>

        <a href="{{ route('sensus.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('sensus.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-clipboard-list text-lg {{ request()->routeIs('sensus.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Sensus & Mutasi</span>
        </a>

        <a href="{{ route('kelompok-rentan.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('kelompok-rentan.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-hands-holding-child text-lg {{ request()->routeIs('kelompok-rentan.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Kelompok Rentan</span>
        </a>

        <a href="{{ route('ronda.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('ronda.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-shield-alt text-lg {{ request()->routeIs('ronda.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Jadwal Ronda</span>
        </a>

        <a href="{{ route('denda-ronda.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('denda-ronda.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-money-bill-wave text-lg {{ request()->routeIs('denda-ronda.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Denda Ronda</span>
        </a>
        @endif

        <!-- Keuangan Group -->
        @if(Auth::user()->canManageKeuangan())
        <div class="mt-4 mb-1 px-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Keuangan</p>
        </div>

        <a href="{{ route('iuran.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('iuran.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-hand-holding-usd text-lg {{ request()->routeIs('iuran.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Data Iuran</span>
        </a>

        <a href="{{ route('pengeluaran.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('pengeluaran.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-receipt text-lg {{ request()->routeIs('pengeluaran.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Pengeluaran</span>
        </a>

        <a href="{{ route('kas.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('kas.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-wallet text-lg {{ request()->routeIs('kas.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Laporan Kas</span>
        </a>

        <a href="{{ route('kas-kegiatan.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('kas-kegiatan.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-project-diagram text-lg {{ request()->routeIs('kas-kegiatan.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Kas Kegiatan</span>
        </a>
        @endif

        <!-- Administrasi Group -->
        @if(Auth::user()->canManageSurat() || Auth::user()->canManageWarga())
        <div class="mt-4 mb-1 px-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Administrasi</p>
        </div>

        @if(Auth::user()->canManageSurat())
        <a href="{{ route('surat.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('surat.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-envelope-open-text text-lg {{ request()->routeIs('surat.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Surat Menyurat</span>
        </a>

        <a href="{{ route('template-berita-acara.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('template-berita-acara.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-file-contract text-lg {{ request()->routeIs('template-berita-acara.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Template Berita Acara</span>
        </a>

        <a href="{{ route('daftar-hadir.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('daftar-hadir.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-clipboard-check text-lg {{ request()->routeIs('daftar-hadir.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Template Daftar Hadir</span>
        </a>
        @endif

        @if(Auth::user()->canManageWarga())
        <a href="{{ route('bantuan.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('bantuan.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-hand-holding-heart text-lg {{ request()->routeIs('bantuan.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Bantuan Sosial</span>
        </a>

        <a href="{{ route('laporan.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('laporan.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-file-invoice text-lg {{ request()->routeIs('laporan.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Laporan</span>
        </a>
        @endif
        @endif

        <!-- Data Master Group -->
        @if(Auth::user()->canManageKeuangan() || Auth::user()->canManageWarga())
        <div class="mt-4 mb-1 px-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Data Master</p>
        </div>

        @if(Auth::user()->canManageKeuangan())
        <a href="{{ route('jenis-iuran.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('jenis-iuran.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-tags text-lg {{ request()->routeIs('jenis-iuran.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Jenis Iuran</span>
        </a>
        @endif

        @if(Auth::user()->canManageWarga())
        <a href="{{ route('jenis-bantuan.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('jenis-bantuan.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-parachute-box text-lg {{ request()->routeIs('jenis-bantuan.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Jenis Bantuan</span>
        </a>
        @endif
        @endif

        <!-- System Group -->
        <div class="mt-4 mb-1 px-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">System</p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('settings.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-cog text-lg {{ request()->routeIs('settings.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Pengaturan</span>
        </a>

        <a href="{{ route('organigram.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('organigram.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-sitemap text-lg {{ request()->routeIs('organigram.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Struktur Organisasi</span>
        </a>

        @if(Auth::user()->canManageUsers())
        <a href="{{ route('users.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-user-shield text-lg {{ request()->routeIs('users.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Manajemen User</span>
        </a>
        <a href="{{ route('role-permissions.index') }}"
           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 group {{ request()->routeIs('role-permissions.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-user-lock text-lg {{ request()->routeIs('role-permissions.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
            <span>Hak Akses Role</span>
        </a>
        @endif

        <!-- Space for scroll -->
        <div class="h-10"></div>
    </nav>
</aside>
