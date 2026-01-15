@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@push('styles')
<style>
    .stat-card {
        background: linear-gradient(135deg, var(--card-start) 0%, var(--card-end) 100%);
        border-radius: 12px;
        padding: 1.5rem;
        color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .stat-card.income { --card-start: #22c55e; --card-end: #16a34a; }
    .stat-card.expense { --card-start: #ef4444; --card-end: #dc2626; }
    .stat-card.balance { --card-start: #3b82f6; --card-end: #2563eb; }
    .chart-container { position: relative; height: 300px; }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="bi bi-graph-up me-2"></i>Laporan Keuangan</h4>
            <p class="text-muted mb-0">Dashboard keuangan RT</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.keuangan.tunggakan', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-outline-warning">
                <i class="bi bi-exclamation-triangle me-1"></i>Tunggakan
            </a>
            <a href="{{ route('laporan.keuangan.export-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-outline-danger">
                <i class="bi bi-file-pdf me-1"></i>Export PDF
            </a>
        </div>
    </div>

    {{-- Period Selector --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card income">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Pemasukan</p>
                        <h3 class="mb-0">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</h3>
                    </div>
                    <i class="bi bi-arrow-up-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card expense">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Pengeluaran</p>
                        <h3 class="mb-0">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</h3>
                    </div>
                    <i class="bi bi-arrow-down-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card balance">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Saldo Bulan Ini</p>
                        <h3 class="mb-0">Rp {{ number_format($summary['saldo'], 0, ',', '.') }}</h3>
                    </div>
                    <i class="bi bi-wallet2 fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Tren Keuangan {{ $tahun }}</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Pemasukan per Jenis</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="incomeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Pengeluaran per Kategori</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="expenseChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const yearlyTrend = @json($yearlyTrend);
    const incomeByType = @json($incomeByType);
    const expenseByCategory = @json($expenseByCategory);

    // Trend Chart
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: yearlyTrend.map(d => d.bulan),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: yearlyTrend.map(d => d.pemasukan),
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Pengeluaran',
                    data: yearlyTrend.map(d => d.pengeluaran),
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
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });

    // Income Pie Chart
    new Chart(document.getElementById('incomeChart'), {
        type: 'doughnut',
        data: {
            labels: incomeByType.map(d => d.label),
            datasets: [{
                data: incomeByType.map(d => d.value),
                backgroundColor: ['#22c55e', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899']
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

    // Expense Pie Chart
    new Chart(document.getElementById('expenseChart'), {
        type: 'doughnut',
        data: {
            labels: expenseByCategory.map(d => d.label),
            datasets: [{
                data: expenseByCategory.map(d => d.value),
                backgroundColor: ['#ef4444', '#f97316', '#eab308', '#14b8a6', '#6366f1']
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
@endpush
