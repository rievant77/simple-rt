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
                <i class="fas fa-cane text-orange-200 text-3xl"></i>
            </div>
            <p class="text-xs text-orange-600 mt-2">Prioritas Kesehatan</p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Keuangan Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Arus Kas Bulanan ({{ date('Y') }})</h3>
                <span class="text-xs text-gray-500">Pemasukan vs Pengeluaran</span>
            </div>
            <div class="relative h-64">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        <!-- Gender / Status Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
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
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('dpt.export') }}" target="_blank" class="flex items-center p-4 bg-white border border-gray-200 rounded-xl hover:shadow-md transition group">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3 group-hover:bg-green-600 group-hover:text-white transition">
                <i class="fas fa-file-excel"></i>
            </div>
            <div>
                <p class="font-bold text-gray-900">Data Pemilih (DPT)</p>
                <p class="text-xs text-gray-500">Excel format</p>
            </div>
        </a>

        <a href="{{ route('warga.export') }}" target="_blank" class="flex items-center p-4 bg-white border border-gray-200 rounded-xl hover:shadow-md transition group">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-3 group-hover:bg-blue-600 group-hover:text-white transition">
                <i class="fas fa-file-excel"></i>
            </div>
            <div>
                <p class="font-bold text-gray-900">Data Warga</p>
                <p class="text-xs text-gray-500">Lengkap dengan biodata</p>
            </div>
        </a>

        <a href="{{ route('iuran.export') }}" target="_blank" class="flex items-center p-4 bg-white border border-gray-200 rounded-xl hover:shadow-md transition group">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mr-3 group-hover:bg-purple-600 group-hover:text-white transition">
                <i class="fas fa-file-excel"></i>
            </div>
            <div>
                <p class="font-bold text-gray-900">Laporan Iuran</p>
                <p class="text-xs text-gray-500">Data pembayaran warga</p>
            </div>
        </a>

        <a href="{{ route('iuran.exportPdf') }}" target="_blank" class="flex items-center p-4 bg-white border border-gray-200 rounded-xl hover:shadow-md transition group">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-red-600 mr-3 group-hover:bg-red-600 group-hover:text-white transition">
                <i class="fas fa-file-pdf"></i>
            </div>
            <div>
                <p class="font-bold text-gray-900">Laporan Iuran (PDF)</p>
                <p class="text-xs text-gray-500">Siap cetak</p>
            </div>
        </a>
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
