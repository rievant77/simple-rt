<aside :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'"
       class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-white border-r border-gray-200 lg:translate-x-0 lg:static lg:inset-auto">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 bg-blue-600 shadow-md">
        @if(!empty($app_settings['app_logo_sidebar']))
            <img src="{{ asset('uploads/' . $app_settings['app_logo_sidebar']) }}" alt="Logo" class="h-10 w-auto bg-white rounded p-1">
        @elseif(!empty($app_settings['app_alias']))
            <span class="text-2xl font-bold text-white">{{ $app_settings['app_alias'] }}</span>
        @else
            <span class="text-2xl font-bold text-white">SI-RT</span>
        @endif
    </div>

    <!-- Navigation -->
    <nav class="mt-5 px-3 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-home w-6 text-lg {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Dashboard</span>
        </a>

        <!-- Kependudukan Group -->
        <div class="pt-4 pb-1">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Kependudukan</p>
        </div>

        <a href="{{ route('warga.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('warga.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-users w-6 text-lg {{ request()->routeIs('warga.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Data Warga</span>
        </a>

        <a href="{{ route('kk.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('kk.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-house-user w-6 text-lg {{ request()->routeIs('kk.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Kartu Keluarga</span>
        </a>

        <a href="{{ route('dpt.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dpt.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-vote-yea w-6 text-lg {{ request()->routeIs('dpt.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Data Pemilih (DPT)</span>
        </a>

        <a href="{{ route('sensus.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('sensus.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-clipboard-list w-6 text-lg {{ request()->routeIs('sensus.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Sensus & Mutasi</span>
        </a>

        <!-- Keuangan Group -->
        @if(Auth::user()->canManageKeuangan())
        <div class="pt-4 pb-1">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Keuangan</p>
        </div>

        <a href="{{ route('iuran.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('iuran.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-hand-holding-usd w-6 text-lg {{ request()->routeIs('iuran.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Data Iuran</span>
        </a>

        <a href="{{ route('pengeluaran.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('pengeluaran.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-receipt w-6 text-lg {{ request()->routeIs('pengeluaran.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Pengeluaran</span>
        </a>

        <a href="{{ route('kas.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('kas.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-wallet w-6 text-lg {{ request()->routeIs('kas.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Laporan Kas</span>
        </a>

        <a href="{{ route('kas-kegiatan.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('kas-kegiatan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-project-diagram w-6 text-lg {{ request()->routeIs('kas-kegiatan.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Kas Kegiatan</span>
        </a>
        @endif

        <!-- Administrasi Group -->
        @if(Auth::user()->canManageSurat() || Auth::user()->canManageWarga())
        <div class="pt-4 pb-1">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administrasi</p>
        </div>

        @if(Auth::user()->canManageSurat())
        <a href="{{ route('surat.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('surat.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-envelope-open-text w-6 text-lg {{ request()->routeIs('surat.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Surat Menyurat</span>
        </a>
        @endif

        @if(Auth::user()->canManageWarga())
        <a href="{{ route('bantuan.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('bantuan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-hand-holding-heart w-6 text-lg {{ request()->routeIs('bantuan.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Bantuan Sosial</span>
        </a>

        <a href="{{ route('laporan.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('laporan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-file-invoice w-6 text-lg {{ request()->routeIs('laporan.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Laporan</span>
        </a>
        @endif
        @endif

        <!-- Data Master Group -->
        @if(Auth::user()->canManageKeuangan() || Auth::user()->canManageWarga())
        <div class="pt-4 pb-1">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Data Master</p>
        </div>

        @if(Auth::user()->canManageKeuangan())
        <a href="{{ route('jenis-iuran.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('jenis-iuran.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-tags w-6 text-lg {{ request()->routeIs('jenis-iuran.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Jenis Iuran</span>
        </a>
        @endif

        @if(Auth::user()->canManageWarga())
        <a href="{{ route('jenis-bantuan.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('jenis-bantuan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-parachute-box w-6 text-lg {{ request()->routeIs('jenis-bantuan.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Jenis Bantuan</span>
        </a>
        @endif
        @endif

        <!-- System Group -->
        <div class="pt-4 pb-1">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">System</p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('settings.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-cog w-6 text-lg {{ request()->routeIs('settings.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Pengaturan</span>
        </a>

        @if(Auth::user()->isSuperuser())
        <a href="{{ route('users.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-user-shield w-6 text-lg {{ request()->routeIs('users.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
            <span>Manajemen User</span>
        </a>
        @endif
    </nav>
</aside>
