@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Selamat datang kembali, ' . Auth::user()->name)

@section('content')
    <!-- Alerts Section -->
    @if(count($alerts) > 0)
        <div class="mb-6 space-y-3">
            @foreach($alerts as $alert)
                <a href="{{ $alert['link'] }}" class="block bg-{{ $alert['type'] === 'warning' ? 'amber' : 'blue' }}-50 border border-{{ $alert['type'] === 'warning' ? 'amber' : 'blue' }}-200 rounded-xl p-4 hover:shadow-md transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-{{ $alert['type'] === 'warning' ? 'amber' : 'blue' }}-100 rounded-full flex items-center justify-center">
                            <i class="{{ $alert['icon'] }} text-{{ $alert['type'] === 'warning' ? 'amber' : 'blue' }}-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900">{{ $alert['title'] }}</p>
                            <p class="text-sm text-gray-600">{{ $alert['message'] }}</p>
                        </div>
                        <i class="bi-chevron-right text-gray-400"></i>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Saldo Kas -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg rounded-xl">
            <div class="absolute right-0 top-0 h-32 w-32 bg-indigo-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-indigo-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-wallet text-2xl"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Saldo Kas RT</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($stats['saldo_kas'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Warga -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg rounded-xl">
            <div class="absolute right-0 top-0 h-32 w-32 bg-emerald-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-emerald-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Warga</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_warga'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Total KK -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg rounded-xl">
            <div class="absolute right-0 top-0 h-32 w-32 bg-violet-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-violet-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-violet-50 rounded-2xl flex items-center justify-center text-violet-600 group-hover:scale-110 transition-transform">
                         <i class="fas fa-home text-2xl"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Jumlah KK</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_kk'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Surat Pending -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg rounded-xl">
            <div class="absolute right-0 top-0 h-32 w-32 bg-orange-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-orange-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    @if($stats['surat_pending'] > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-700">Pending</span>
                    @endif
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Surat Pending</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['surat_pending'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Demographic Cards -->
    <!-- Demographic Cards -->
    <!-- Demographic Cards -->
    <div class="flex flex-col md:flex-row gap-4 mb-8 w-full">
        <div class="flex-1 min-w-0 bg-gradient-to-br from-pink-500 to-rose-500 rounded-2xl p-5 text-white shadow-lg shadow-pink-200 transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-baby text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Balita</p>
                    <p class="text-2xl font-bold">{{ $demographics['vulnerable_groups']['Balita'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-0 bg-gradient-to-br from-violet-500 to-purple-500 rounded-2xl p-5 text-white shadow-lg shadow-violet-200 transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-person-pregnant text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Ibu Hamil</p>
                    <p class="text-2xl font-bold">{{ $demographics['vulnerable_groups']['Ibu Hamil'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-0 bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-5 text-white shadow-lg shadow-orange-200 transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-person-cane text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Lansia</p>
                    <p class="text-2xl font-bold">{{ $demographics['vulnerable_groups']['Lansia'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-0 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl p-5 text-white shadow-lg shadow-cyan-200 transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                   <i class="fas fa-wheelchair text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Disabilitas</p>
                    <p class="text-2xl font-bold">{{ $demographics['vulnerable_groups']['Disabilitas'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="flex-1 min-w-0 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-2xl p-5 text-white shadow-lg shadow-purple-200 transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                   <i class="fas fa-heart-crack text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Janda/Duda</p>
                    <p class="text-2xl font-bold">{{ $demographics['vulnerable_groups']['Janda/Duda'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Monthly Trend Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-line text-indigo-500"></i>
                Tren Keuangan {{ date('Y') }}
            </h3>
            <div style="height: 280px;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Demographics Pie -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-pie-chart text-emerald-500"></i>
                Distribusi Usia
            </h3>
            <div style="height: 280px;">
                <canvas id="ageChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Activities -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-clock text-blue-500"></i>
                    Aktivitas Terbaru
                </h3>
            </div>

            @if(count($activities) > 0)
                <div class="relative pl-4 border-l-2 border-gray-100 space-y-8">
                    @foreach($activities as $item)
                        <div class="relative">
                            <div class="absolute -left-[21px] top-1 w-3.5 h-3.5 rounded-full border-2 border-white {{ $item['color'] === 'success' ? 'bg-emerald-500 shadow-emerald-200' : ($item['color'] === 'danger' ? 'bg-rose-500 shadow-rose-200' : 'bg-blue-500 shadow-blue-200') }} shadow-md"></div>
                            <div>
                                <p class="text-xs text-gray-400 font-medium mb-0.5">{{ \Carbon\Carbon::parse($item['date'])->diffForHumans() }}</p>
                                <p class="text-sm text-gray-800 font-medium leading-relaxed">{{ $item['message'] }} <span class="text-gray-500">({{ $item['detail'] }})</span></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3 opacity-30"></i>
                    <p class="text-sm">Belum ada aktivitas tercatat</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-bolt text-amber-500"></i>
                Aksi Cepat
            </h3>
            <div class="space-y-3">
                @if(Auth::user()->canManageWarga())
                <a href="{{ route('warga.create') }}" class="flex items-center gap-3 p-3 bg-blue-50 border border-blue-100 rounded-xl hover:bg-blue-100 transition-all group">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <span class="font-medium text-blue-700">Tambah Warga Baru</span>
                </a>
                @endif

                @if(Auth::user()->canManageKeuangan())
                <a href="{{ route('iuran.create') }}" class="flex items-center gap-3 p-3 bg-emerald-50 border border-emerald-100 rounded-xl hover:bg-emerald-100 transition-all group">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-file-invoice-dollar text-emerald-600"></i>
                    </div>
                    <span class="font-medium text-emerald-700">Input Iuran</span>
                </a>
                <a href="{{ route('laporan.keuangan.index') }}" class="flex items-center gap-3 p-3 bg-violet-50 border border-violet-100 rounded-xl hover:bg-violet-100 transition-all group">
                    <div class="w-10 h-10 bg-violet-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-bar text-violet-600"></i>
                    </div>
                    <span class="font-medium text-violet-700">Laporan Keuangan</span>
                </a>
                @endif

                @if(Auth::user()->canManageSurat())
                <a href="{{ route('surat.create') }}" class="flex items-center gap-3 p-3 bg-orange-50 border border-orange-100 rounded-xl hover:bg-orange-100 transition-all group">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope-open-text text-orange-600"></i>
                    </div>
                    <span class="font-medium text-orange-700">Buat Surat</span>
                </a>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const monthlyTrend = @json($monthlyTrend);
    const ageGroups = @json($demographics['age_groups']);

    // Trend Chart
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: monthlyTrend.map(d => d.bulan),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: monthlyTrend.map(d => d.pemasukan),
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Pengeluaran',
                    data: monthlyTrend.map(d => d.pengeluaran),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }
                }
            }
        }
    });

    // Age Distribution Chart
    new Chart(document.getElementById('ageChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(ageGroups),
            datasets: [{
                data: Object.values(ageGroups),
                backgroundColor: ['#ec4899', '#f97316', '#22c55e', '#6366f1']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
