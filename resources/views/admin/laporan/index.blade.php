@extends('layouts.admin')

@section('title', 'Laporan & Statistik')
@section('header', 'Laporan & Statistik')
@section('subheader', 'Analisis data kependudukan dan keuangan RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Laporan</span>
@endsection

@section('content')
    <!-- Total Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium uppercase">Total Warga</p>
                    <p class="text-4xl font-bold mt-1">{{ $totalWarga }}</p>
                    <p class="text-indigo-200 text-sm mt-2">Terdaftar di RT</p>
                </div>
                <i class="fas fa-users text-indigo-300 text-5xl opacity-50"></i>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium uppercase">Laki-laki</p>
                    <p class="text-4xl font-bold mt-1">{{ $totalL }}</p>
                    <p class="text-blue-200 text-sm mt-2">{{ $totalWarga > 0 ? round(($totalL / $totalWarga) * 100) : 0 }}% dari total</p>
                </div>
                <i class="fas fa-mars text-blue-300 text-5xl opacity-50"></i>
            </div>
        </div>

        <div class="bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm font-medium uppercase">Perempuan</p>
                    <p class="text-4xl font-bold mt-1">{{ $totalP }}</p>
                    <p class="text-pink-200 text-sm mt-2">{{ $totalWarga > 0 ? round(($totalP / $totalWarga) * 100) : 0 }}% dari total</p>
                </div>
                <i class="fas fa-venus text-pink-300 text-5xl opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Total KK</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalKK }}</p>
                </div>
                <i class="fas fa-home text-emerald-500 text-2xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Pemilih (DPT)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalDpt }}</p>
                </div>
                <i class="fas fa-vote-yea text-green-500 text-2xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Janda/Duda</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $jandaDuda }}</p>
                </div>
                <i class="fas fa-user text-purple-500 text-2xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Lansia (60+)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $lansia }}</p>
                </div>
                <i class="fas fa-user-clock text-orange-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Demographic Cards -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-chart-pie mr-2 text-indigo-500"></i>Data Demografi Usia</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-600 text-xs font-bold uppercase">Balita (0-5)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $balita }}</p>
                </div>
                <i class="fas fa-baby text-blue-200 text-3xl"></i>
            </div>
            <p class="text-xs text-blue-600 mt-2">Butuh Posyandu</p>
        </div>

        <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-600 text-xs font-bold uppercase">Remaja (12-17)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $remaja }}</p>
                </div>
                <i class="fas fa-user-graduate text-purple-200 text-3xl"></i>
            </div>
            <p class="text-xs text-purple-600 mt-2">Karang Taruna</p>
        </div>

        <div class="bg-green-50 rounded-xl p-4 border border-green-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 text-xs font-bold uppercase">Dewasa (18-59)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $dewasa }}</p>
                </div>
                <i class="fas fa-user-tie text-green-200 text-3xl"></i>
            </div>
            <p class="text-xs text-green-600 mt-2">Usia Produktif</p>
        </div>

        <div class="bg-orange-50 rounded-xl p-4 border border-orange-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-600 text-xs font-bold uppercase">Lansia (60+)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $lansia }}</p>
                </div>
                <i class="fas fa-user-clock text-orange-200 text-3xl"></i>
            </div>
            <p class="text-xs text-orange-600 mt-2">Prioritas Kesehatan</p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Keuangan Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Arus Kas Bulanan</h3>
                <form method="GET" action="{{ route('laporan.index') }}" class="flex items-center space-x-2">
                    <select name="tahun" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="relative h-64">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        <!-- Pemasukan per Jenis -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Breakdown Pemasukan Iuran ({{ $selectedYear }})</h3>
            <div class="space-y-4 max-h-64 overflow-y-auto pr-2">
                @forelse($pemasukanPerJenis as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mr-3">
                                <i class="fas fa-hand-holding-usd text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $item->jenisIuran->nama }}</p>
                                <p class="text-[10px] text-gray-500 uppercase">{{ $item->jenisIuran->periode }} | {{ $item->count }} Transaksi</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">Rp {{ number_format($item->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500 italic">
                        Belum ada data pemasukan untuk tahun ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Gender / Status Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 lg:col-span-1">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Status Pernikahan</h3>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Download Section -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-download mr-2 text-indigo-500"></i>Unduh Laporan</h3>
    
    <!-- Export Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        
        <!-- Data Warga -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Data Warga</p>
                    <p class="text-xs text-gray-500">Lengkap dengan biodata</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'warga', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'warga', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Data KK -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 mr-3">
                    <i class="fas fa-home"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Data Kartu Keluarga</p>
                    <p class="text-xs text-gray-500">{{ $totalKK }} KK terdaftar</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'kk', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'kk', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Data Pemilih -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3">
                    <i class="fas fa-vote-yea"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Data Pemilih (DPT)</p>
                    <p class="text-xs text-gray-500">{{ $totalDpt }} pemilih</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'dpt', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'dpt', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Demografi Usia -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 mr-3">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Demografi Usia</p>
                    <p class="text-xs text-gray-500">Statistik kategori usia</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'demografi', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'demografi', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Janda/Duda -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mr-3">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Data Janda/Duda</p>
                    <p class="text-xs text-gray-500">{{ $jandaDuda }} orang</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'janda-duda', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'janda-duda', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Lansia -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 mr-3">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Data Lansia (60+)</p>
                    <p class="text-xs text-gray-500">{{ $lansia }} orang</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'lansia', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'lansia', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Balita -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-3">
                    <i class="fas fa-baby"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Data Balita (0-5)</p>
                    <p class="text-xs text-gray-500">{{ $balita }} anak</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'balita', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'balita', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Gender/Laki-laki Perempuan -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-cyan-100 rounded-full flex items-center justify-center text-cyan-600 mr-3">
                    <i class="fas fa-venus-mars"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Laki-laki / Perempuan</p>
                    <p class="text-xs text-gray-500">Statistik jenis kelamin</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'gender', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'gender', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

        <!-- Status Pernikahan -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center text-pink-600 mr-3">
                    <i class="fas fa-ring"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Status Pernikahan</p>
                    <p class="text-xs text-gray-500">Statistik status kawin</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('laporan.export', ['type' => 'pernikahan', 'format' => 'excel']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('laporan.export', ['type' => 'pernikahan', 'format' => 'pdf']) }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

    </div>

    <!-- Laporan Keuangan Section -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-money-bill-wave mr-2 text-green-500"></i>Laporan Keuangan</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        
        <!-- Iuran -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Laporan Iuran</p>
                    <p class="text-xs text-gray-500">Data pembayaran warga</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('iuran.export') }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition text-sm font-medium">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{ route('iuran.exportPdf') }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>

    </div>

    <!-- ChartJS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Finance Chart
        const ctxFinance = document.getElementById('financeChart').getContext('2d');
        new Chart(ctxFinance, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: {!! json_encode($incomeData) !!},
                        borderColor: '#10B981', // green-500
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Pengeluaran',
                        data: {!! json_encode($expenseData) !!},
                        borderColor: '#EF4444', // red-500
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Status Chart
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Menikah', 'Belum Menikah', 'Cerai Hidup', 'Cerai Mati'],
                datasets: [{
                    data: [{{ $menikah }}, {{ $belumMenikah }}, {{ $ceraiHidup }}, {{ $ceraiMati }}],
                    backgroundColor: [
                        '#3B82F6', // blue-500
                        '#10B981', // green-500
                        '#8B5CF6', // purple-500
                        '#F59E0B'  // yellow-500
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
@endsection
