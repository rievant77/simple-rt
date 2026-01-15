@extends('layouts.admin')

@section('title', 'Laporan Tunggakan')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Laporan Tunggakan</h4>
            <p class="text-muted mb-0">{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</p>
        </div>
        <a href="{{ route('laporan.keuangan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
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

    {{-- Summary --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title opacity-75">Total KK Menunggak</h6>
                    <h2 class="mb-0">{{ $report['total_kk_tunggakan'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title opacity-75">Total Tunggakan</h6>
                    <h2 class="mb-0">Rp {{ number_format($report['total_nominal'], 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Table --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Detail Tunggakan per KK</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. KK</th>
                            <th>Kepala Keluarga</th>
                            <th>Alamat</th>
                            <th>Jenis Iuran</th>
                            <th class="text-end">Total Tunggakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report['detail'] as $item)
                            <tr>
                                <td><code>{{ $item['no_kk'] }}</code></td>
                                <td>{{ $item['kepala_keluarga'] }}</td>
                                <td>{{ $item['alamat'] }}</td>
                                <td>
                                    @foreach($item['iuran'] as $iuran)
                                        <span class="badge bg-secondary me-1">{{ $iuran['jenis'] }}</span>
                                    @endforeach
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    Rp {{ number_format($item['total_tunggakan'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-check-circle text-success fs-1"></i>
                                    <p class="text-muted mt-2 mb-0">Tidak ada tunggakan untuk periode ini</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($report['detail']) > 0)
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4">Total</th>
                                <th class="text-end">Rp {{ number_format($report['total_nominal'], 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
