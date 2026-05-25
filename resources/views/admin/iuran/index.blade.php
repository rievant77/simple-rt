@extends('layouts.admin')

@section('title', 'Data Iuran')
@section('header', 'Data Iuran')
@section('subheader', 'Kelola pembayaran iuran warga')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Iuran</span>
@endsection

@section('content')
    <div x-data="iuranTable()">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Periode</p>
                <p class="text-lg font-bold text-gray-900 mt-1">
                    {{ \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') }} {{ $tahun }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Total KK</p>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $totalKK }} KK</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Sudah Bayar</p>
                <p class="text-lg font-bold text-green-600 mt-1">{{ $lunas }} KK</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Total Pemasukan</p>
                <p class="text-lg font-bold text-blue-600 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Summary Per Jenis Iuran -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            @foreach ($summaryPerJenis as $jenis)
                <a href="{{ route('iuran.index', array_merge(request()->except('jenis_iuran'), ['jenis_iuran' => $jenis->id, 'bulan' => $bulan, 'tahun' => $tahun])) }}"
                    class="block bg-white rounded-xl shadow-sm border-2 transition-all hover:shadow-md {{ ($jenisIuranId ?? null) == $jenis->id ? 'border-blue-500 ring-2 ring-blue-200' : 'border-gray-200 hover:border-blue-300' }} p-4">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-semibold text-gray-700">{{ $jenis->nama }}</p>
                        @if (($jenisIuranId ?? null) == $jenis->id)
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-filter mr-1"></i> Aktif
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <div>
                            <span class="text-green-600 font-medium">{{ $jenis->lunas_count }}</span>
                            <span class="text-gray-400">lunas</span>
                        </div>
                        <div>
                            <span class="text-red-600 font-medium">{{ $jenis->belum_bayar_count }}</span>
                            <span class="text-gray-400">belum</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Rp {{ number_format($jenis->total_lunas ?? 0, 0, ',', '.') }}
                    </p>
                </a>
            @endforeach
        </div>

        <!-- Clear Filter Button -->
        @if ($jenisIuranId ?? null)
            <div class="mb-4">
                <a href="{{ route('iuran.index', array_merge(request()->except('jenis_iuran'), ['bulan' => $bulan, 'tahun' => $tahun])) }}"
                    class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-2"></i>
                    Hapus Filter Jenis: {{ $jenisIuran->firstWhere('id', $jenisIuranId)?->nama ?? 'Unknown' }}
                </a>
            </div>
        @endif

        <!-- Filters & Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
            <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1 flex-wrap">
                <!-- Search -->
                <div class="relative min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama Warga..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>

                <!-- Filter Bulan -->
                <select name="bulan" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>

                <!-- Filter Tahun -->
                <select name="tahun" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @foreach (range(date('Y'), date('Y') - 2) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}
                        </option>
                    @endforeach
                </select>

                <!-- Filter Status -->
                <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar
                    </option>
                </select>

                <!-- Data per Halaman -->
                <select data-no-select2 name="per_page" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="15" {{ (int) request('per_page', 15) === 15 ? 'selected' : '' }}>15 data</option>
                    <option value="25" {{ (int) request('per_page') === 25 ? 'selected' : '' }}>25 data</option>
                    <option value="50" {{ (int) request('per_page') === 50 ? 'selected' : '' }}>50 data</option>
                    <option value="100" {{ (int) request('per_page') === 100 ? 'selected' : '' }}>100 data</option>
                </select>

                <!-- Filter Jenis Iuran -->
                <select name="jenis_iuran" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Jenis Iuran</option>
                    @foreach ($jenisIuran as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_iuran') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }} ({{ ucfirst($jenis->periode) }})
                        </option>
                    @endforeach
                </select>

                @if($selectedJenis?->periode === 'hari')
                    <!-- Filter Tanggal -->
                    <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @elseif($selectedJenis?->periode === 'minggu')
                    <!-- Filter Minggu -->
                    <select name="minggu" onchange="this.form.submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="0">Semua Minggu</option>
                        @foreach(range(1, 5) as $w)
                            <option value="{{ $w }}" {{ $minggu == $w ? 'selected' : '' }}>Minggu {{ $w }}</option>
                        @endforeach
                    </select>
                @endif

                @if (request('kk'))
                    <input type="hidden" name="kk" value="{{ request('kk') }}">
                    <div class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm">
                        Filter KK: {{ \App\Models\KartuKeluarga::find(request('kk'))->kepalaKeluarga->nama ?? '' }}
                        <a href="{{ route('iuran.index', request()->except('kk')) }}" class="ml-2 hover:text-red-500"><i
                                class="fas fa-times"></i></a>
                    </div>
                @endif
            </form>

            @if (Auth::user()->canManageKeuangan())
                <div class="flex items-center gap-3 flex-wrap">
                    @if ($jenisIuranId ?? null)
                        @php
                            $selectedJenis = $jenisIuran->firstWhere('id', $jenisIuranId);
                            $isMingguan = $selectedJenis && $selectedJenis->periode === 'minggu';
                        @endphp
                        @if ($isMingguan)
                            <a href="{{ route('iuran.rekapMingguan', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis_iuran' => $jenisIuranId]) }}"
                                class="inline-flex items-center px-4 py-2 bg-purple-50 text-purple-700 rounded-xl hover:bg-purple-100 hover:scale-105 transition-all duration-200 border border-purple-100 shadow-sm font-medium">
                                <i class="fas fa-calendar-week mr-2 text-purple-600"></i>
                                Rekap Mingguan
                            </a>
                        @endif

                        <form id="massGenerateForm" action="{{ route('iuran.massGenerate') }}" method="POST"
                            class="hidden">
                            @csrf
                            <input type="hidden" name="bulan" value="{{ $bulan }}">
                            <input type="hidden" name="tahun" value="{{ $tahun }}">
                            <input type="hidden" name="minggu" value="{{ $minggu }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                            <input type="hidden" name="jenis_iuran" value="{{ $jenisIuranId }}">
                        </form>
                        <button type="button"
                            onclick="Swal.fire({
                            title: 'Generate Data Iuran?',
                            text: 'Sistem akan membuat tagihan untuk semua KK yang belum memiliki data iuran pada periode ini.',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Generate!',
                            cancelButtonText: 'Batal',
                            confirmButtonColor: '#d97706',
                            cancelButtonColor: '#6b7280',
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'rounded-xl font-semibold',
                                cancelButton: 'rounded-xl font-semibold'
                            }
                        }).then((result) => { if (result.isConfirmed) document.getElementById('massGenerateForm').submit(); })"
                            class="inline-flex items-center px-4 py-2 bg-amber-100 text-amber-700 rounded-xl hover:bg-amber-100 hover:scale-105 transition-all duration-200 border border-amber-100 shadow-sm font-medium">
                            <i class="fas fa-magic mr-2 text-amber-600"></i>
                            Generate Data
                        </button>
                    @endif

                    <div class="flex items-center gap-2">
                        <a href="{{ route('iuran.exportPdf', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis_iuran' => $jenisIuranId ?? null]) }}"
                            class="inline-flex items-center px-3 py-2 bg-white text-rose-600 rounded-xl hover:bg-rose-50 hover:text-rose-700 transition-all duration-200 border border-rose-100 shadow-sm font-medium"
                            title="Export PDF">
                            <i class="fas fa-file-pdf"></i>
                            <span class="ml-2 hidden sm:inline">PDF</span>
                        </a>
                        <a href="{{ route('iuran.export', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis_iuran' => $jenisIuranId ?? null]) }}"
                            class="inline-flex items-center px-3 py-2 bg-white text-emerald-600 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200 border border-emerald-100 shadow-sm font-medium"
                            title="Export Excel">
                            <i class="fas fa-file-excel"></i>
                            <span class="ml-2 hidden sm:inline">Excel</span>
                        </a>
                    </div>

                    <a href="{{ route('iuran.create') }}"
                        class="inline-flex items-center px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-200 shadow-md font-semibold">
                        <i class="fas fa-plus mr-2"></i>
                        Input Iuran
                    </a>
                </div>
            @endif
        </div>

        <!-- Data List (Mobile) -->
        <div class="md:hidden space-y-3">
            @forelse($iuran as $item)
                @php
                    $terbayar = $hasTerbayarColumn
                        ? (float) ($item->terbayar ?? 0)
                        : ($item->status === 'lunas' ? (float) $item->nominal : 0);
                    $nominal = (float) $item->nominal;
                    $sisa = max(0, $nominal - $terbayar);
                @endphp
                <article class="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
                    :class="{ 'ring-2 ring-blue-300 bg-blue-50': selectedIds.includes({{ $item->id }}) }">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $item->kartuKeluarga?->kepalaKeluarga?->nama ?? 'Warga/KK Terhapus' }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                KK: <span class="font-mono">{{ $item->kartuKeluarga?->no_kk ?? '-' }}</span>
                            </p>
                        </div>
                        @if (Auth::user()->canManageKeuangan())
                            <input type="checkbox" :checked="selectedIds.includes({{ $item->id }})"
                                @click="toggleItem({{ $item->id }})"
                                class="w-5 h-5 mt-0.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        @endif
                    </div>

                    <div class="mt-3 space-y-1 text-xs text-gray-600">
                        <p>
                            @if($item->jenisIuran->periode === 'hari')
                                <span class="text-indigo-600"><i class="far fa-calendar-alt mr-1"></i>{{ $item->tanggal ? $item->tanggal->format('d/m/Y') : '-' }}</span>
                            @elseif($item->jenisIuran->periode === 'minggu')
                                <span class="text-blue-600"><i class="far fa-calendar-check mr-1"></i>Minggu {{ $item->minggu }}, {{ \Carbon\Carbon::create()->month($item->bulan)->isoFormat('MMM') }} {{ $item->tahun }}</span>
                            @else
                                <span><i class="far fa-calendar-minus mr-1 text-gray-400"></i>{{ \Carbon\Carbon::create()->month($item->bulan)->isoFormat('MMMM') }} {{ $item->tahun }}</span>
                            @endif
                        </p>
                        <p>Jenis: <span class="font-medium text-gray-800">{{ $item->jenisIuran->nama }}</span></p>
                        <p>Dibayar: {{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d/m/Y') : 'Belum' }}</p>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-2 text-xs">
                        <div class="bg-gray-50 rounded-lg px-2.5 py-2">
                            <p class="text-gray-500">Tagihan</p>
                            <p class="font-semibold text-gray-800">Rp{{ number_format($nominal, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg px-2.5 py-2">
                            <p class="text-gray-500">Terbayar</p>
                            <p class="font-semibold text-green-600">Rp{{ number_format($terbayar, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg px-2.5 py-2">
                            <p class="text-gray-500">Sisa</p>
                            <p class="font-semibold {{ $sisa > 0 ? 'text-amber-600' : 'text-green-600' }}">Rp{{ number_format($sisa, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="mt-3">
                        @if ($item->status == 'lunas')
                            <button type="button" @click="toggleStatus({{ $item->id }})"
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition"
                                title="Klik untuk ubah ke Belum Bayar">
                                <i class="fas fa-check-circle mr-1"></i> Lunas
                            </button>
                        @else
                            @if($terbayar > 0)
                                <button type="button" @click="toggleStatus({{ $item->id }})"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 hover:bg-amber-200 transition"
                                    title="Klik untuk paksa ubah status">
                                    <i class="fas fa-hourglass-half mr-1"></i> Cicilan
                                </button>
                            @else
                                <button type="button" @click="toggleStatus({{ $item->id }})"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 hover:bg-red-200 transition"
                                    title="Klik untuk ubah ke Lunas">
                                    <i class="fas fa-clock mr-1"></i> Belum Bayar
                                </button>
                            @endif
                        @endif
                    </div>

                    @if (Auth::user()->canManageKeuangan())
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button"
                                @click="payIuran({{ $item->id }}, {{ $sisa > 0 ? (int) $sisa : (int) $nominal }})"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-green-50 text-green-700 hover:bg-green-100"
                                title="Bayar Iuran (bisa cicilan/lebih bayar)">
                                <i class="fas fa-money-bill-wave mr-1.5"></i>Bayar
                            </button>
                            <a href="{{ route('iuran.edit', $item) }}"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100"
                                title="Edit">
                                <i class="fas fa-edit mr-1.5"></i>Ubah
                            </a>
                            <form action="{{ route('iuran.destroy', $item) }}" method="POST"
                                class="inline" data-confirm-delete="true" data-title="Hapus Iuran?"
                                data-text="Data iuran ini akan dihapus permanen.">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-red-50 text-red-700 hover:bg-red-100"
                                    title="Hapus">
                                    <i class="fas fa-trash mr-1.5"></i>Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-4 py-8 text-center text-gray-500">
                    <i class="fas fa-money-bill-wave text-3xl mb-3 text-gray-300"></i>
                    <p>Belum ada data iuran pada periode ini</p>
                </div>
            @endforelse
            <div class="px-2">
                {{ $iuran->links() }}
            </div>
        </div>

        <!-- Data Table (Desktop) -->
        <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            @if (Auth::user()->canManageKeuangan())
                                <th class="px-4 py-3 w-10 no-sort">
                                    <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                </th>
                            @endif
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Warga / KK</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Iuran</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tagihan / Progress</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center no-sort">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($iuran as $item)
                            @php
                                $terbayar = $hasTerbayarColumn
                                    ? (float) ($item->terbayar ?? 0)
                                    : ($item->status === 'lunas' ? (float) $item->nominal : 0);
                                $nominal = (float) $item->nominal;
                                $sisa = max(0, $nominal - $terbayar);
                            @endphp
                            <tr class="hover:bg-gray-50 transition"
                                :class="{ 'bg-blue-50': selectedIds.includes({{ $item->id }}) }">
                                @if (Auth::user()->canManageKeuangan())
                                    <td class="px-4 py-3">
                                        <input type="checkbox" :checked="selectedIds.includes({{ $item->id }})"
                                            @click="toggleItem({{ $item->id }})"
                                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                    </td>
                                @endif
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    <div class="font-medium text-gray-900">
                                        @if($item->jenisIuran->periode === 'hari')
                                            <span class="text-indigo-600"><i class="far fa-calendar-alt mr-1"></i>{{ $item->tanggal ? $item->tanggal->format('d/m/Y') : '-' }}</span>
                                        @elseif($item->jenisIuran->periode === 'minggu')
                                            <span class="text-blue-600"><i class="far fa-calendar-check mr-1"></i>Mg {{ $item->minggu }}, {{ \Carbon\Carbon::create()->month($item->bulan)->isoFormat('MMM') }} {{ $item->tahun }}</span>
                                        @else
                                            <i class="far fa-calendar-minus mr-1 text-gray-400"></i>{{ \Carbon\Carbon::create()->month($item->bulan)->isoFormat('MMMM') }} {{ $item->tahun }}
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-gray-400 mt-1">
                                        Dibayar: {{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d/m/Y') : 'Belum' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-col">
                                        <div class="font-bold text-gray-900 text-sm">
                                            <i class="fas fa-user-tie mr-1 text-gray-400"></i>
                                            {{ $item->kartuKeluarga?->kepalaKeluarga?->nama ?? 'Warga/KK Terhapus' }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            KK: <span class="font-mono">{{ $item->kartuKeluarga?->no_kk ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $item->jenisIuran->nama }}
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    <div>{{ 'Rp' . number_format($nominal, 0, ',', '.') }}</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Terbayar: <span class="font-semibold text-green-600">Rp{{ number_format($terbayar, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Sisa: <span class="font-semibold {{ $sisa > 0 ? 'text-amber-600' : 'text-green-600' }}">Rp{{ number_format($sisa, 0, ',', '.') }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($item->status == 'lunas')
                                        <button type="button" @click="toggleStatus({{ $item->id }})"
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition"
                                            title="Klik untuk ubah ke Belum Bayar">
                                            <i class="fas fa-check-circle mr-1"></i> Lunas
                                        </button>
                                    @else
                                        @if($terbayar > 0)
                                            <button type="button" @click="toggleStatus({{ $item->id }})"
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 hover:bg-amber-200 transition"
                                                title="Klik untuk paksa ubah status">
                                                <i class="fas fa-hourglass-half mr-1"></i> Cicilan
                                            </button>
                                        @else
                                            <button type="button" @click="toggleStatus({{ $item->id }})"
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 hover:bg-red-200 transition"
                                                title="Klik untuk ubah ke Lunas">
                                                <i class="fas fa-clock mr-1"></i> Belum Bayar
                                            </button>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex items-center justify-center space-x-1">
                                        @if (Auth::user()->canManageKeuangan())
                                            <button type="button"
                                                @click="payIuran({{ $item->id }}, {{ $sisa > 0 ? (int) $sisa : (int) $nominal }})"
                                                class="p-2 text-green-600 hover:text-green-700"
                                                title="Bayar Iuran (bisa cicilan/lebih bayar)">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </button>
                                            <a href="{{ route('iuran.edit', $item) }}"
                                                class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('iuran.destroy', $item) }}" method="POST"
                                                class="inline" data-confirm-delete="true" data-title="Hapus Iuran?"
                                                data-text="Data iuran ini akan dihapus permanen.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-red-500 hover:text-red-700"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-money-bill-wave text-3xl mb-3 text-gray-300"></i>
                                    <p>Belum ada data iuran pada periode ini</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $iuran->links() }}
            </div>
        </div>

        <!-- Floating Bulk Action Bar -->
        @if (Auth::user()->canManageKeuangan())
            <div x-show="selectedIds.length > 0" x-transition
                class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
                <div class="bg-gray-900 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center space-x-4">
                    <span class="text-sm">
                        <span x-text="selectedIds.length" class="font-bold"></span> item dipilih
                    </span>
                    <button @click="bulkPay()"
                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-check-double mr-2"></i> Tandai Lunas
                    </button>
                    <button @click="bulkDelete()"
                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-trash mr-2"></i> Hapus
                    </button>
                    <button @click="selectedIds = []" class="p-2 text-gray-400 hover:text-white transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('iuranTable', () => ({
                selectedIds: [],
                allIds: @json($iuran->pluck('id')),
                payUrlBase: @json(url('iuran')),

                get allSelected() {
                    return this.allIds.length > 0 && this.selectedIds.length === this.allIds.length;
                },

                toggleAll() {
                    if (this.allSelected) {
                        this.selectedIds = [];
                    } else {
                        this.selectedIds = [...this.allIds];
                    }
                },

                toggleItem(id) {
                    if (this.selectedIds.includes(id)) {
                        this.selectedIds = this.selectedIds.filter(i => i !== id);
                    } else {
                        this.selectedIds.push(id);
                    }
                },

                async bulkDelete() {
                    if (this.selectedIds.length === 0) return;
                    const result = await Swal.fire({
                        title: 'Hapus ' + this.selectedIds.length + ' Data Iuran?',
                        text: 'Data yang dipilih akan dihapus permanen.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    });

                    if (!result.isConfirmed) return;

                    const response = await fetch(@json(route('iuran.bulkDestroy')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token())
                        },
                        body: JSON.stringify({ ids: this.selectedIds })
                    });
                    const data = await response.json();
                    if (data.success) {
                        Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                    }
                },

                async bulkPay() {
                    if (this.selectedIds.length === 0) return;
                    const result = await Swal.fire({
                        title: 'Bayar ' + this.selectedIds.length + ' Data Iuran?',
                        text: 'Data yang dipilih akan ditandai sebagai Lunas.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Bayar!',
                        cancelButtonText: 'Batal'
                    });

                    if (!result.isConfirmed) return;

                    const response = await fetch(@json(route('iuran.bulkPay')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token())
                        },
                        body: JSON.stringify({ ids: this.selectedIds })
                    });
                    const data = await response.json();
                    if (data.success) {
                        Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                },

                async toggleStatus(id) {
                    try {
                        const response = await fetch(`/iuran/${id}/toggle-status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            }
                        });
                        const data = await response.json();
                        if (data.success) {
                            window.location.reload();
                        } else {
                            Swal.fire('Gagal!', data.message, 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Gagal!', 'Terjadi kesalahan koneksi.', 'error');
                    }
                },

                async payIuran(id, defaultNominal = null) {
                    const result = await Swal.fire({
                        title: 'Input Pembayaran Iuran',
                        input: 'text',
                        inputLabel: 'Nominal Bayar (Rp)',
                        inputValue: defaultNominal ? String(defaultNominal) : '',
                        inputPlaceholder: 'Contoh: 50000',
                        showCancelButton: true,
                        confirmButtonText: 'Proses Bayar',
                        cancelButtonText: 'Batal',
                        preConfirm: (value) => {
                            const nominal = parseInt(String(value || '').replace(/[^\d]/g, ''), 10);
                            if (!nominal || nominal < 1) {
                                Swal.showValidationMessage('Nominal harus lebih besar dari 0');
                                return false;
                            }
                            return nominal;
                        }
                    });

                    if (!result.isConfirmed) return;

                    try {
                        const response = await fetch(`${this.payUrlBase}/${id}/pay`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            },
                            body: JSON.stringify({ nominal: result.value })
                        });
                        const data = await response.json();

                        if (data.success) {
                            Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Gagal!', data.message || 'Pembayaran gagal diproses.', 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Gagal!', 'Terjadi kesalahan koneksi.', 'error');
                    }
                }
            }));
        });
    </script>
@endsection
