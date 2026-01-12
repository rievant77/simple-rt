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
<div x-data="{
    selectedIds: [],
    allIds: @json($iuran->pluck('id')),
    get allSelected() { return this.allIds.length > 0 && this.selectedIds.length === this.allIds.length },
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
        if (result.isConfirmed) {
            const response = await fetch('{{ route('iuran.bulkDestroy') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: this.selectedIds })
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
            }
        }
    }
}">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm font-medium text-gray-500">Periode</p>
            <p class="text-lg font-bold text-gray-900 mt-1">{{ \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') }} {{ $tahun }}</p>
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

    <!-- Filters & Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1 flex-wrap">
            <!-- Search -->
            <div class="relative min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari Nama Warga..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Filter Bulan -->
            <select name="bulan" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Tahun -->
            <select name="tahun" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <!-- Filter Status -->
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
            </select>

            @if(request('kk'))
                <input type="hidden" name="kk" value="{{ request('kk') }}">
                <div class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm">
                    Filter KK: {{ \App\Models\KartuKeluarga::find(request('kk'))->kepalaKeluarga->nama ?? '' }}
                    <a href="{{ route('iuran.index', request()->except('kk')) }}" class="ml-2 hover:text-red-500"><i class="fas fa-times"></i></a>
                </div>
            @endif
        </form>

        @if(Auth::user()->canManageKeuangan())
        <div class="flex items-center space-x-2">
            <a href="{{ route('iuran.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-file-excel mr-2"></i>
                Export Excel
            </a>
            <a href="{{ route('iuran.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>
                Input Iuran
            </a>
        </div>
        @endif
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        @if(Auth::user()->canManageKeuangan())
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </th>
                        @endif
                        <x-th-sort sort="tanggal_bayar" label="Tanggal" />
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Warga / KK</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Iuran</th>
                        <x-th-sort sort="nominal" label="Nominal" />
                        <x-th-sort sort="status" label="Status" />
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($iuran as $item)
                    <tr class="hover:bg-gray-50 transition" :class="{ 'bg-blue-50': selectedIds.includes({{ $item->id }}) }">
                        @if(Auth::user()->canManageKeuangan())
                        <td class="px-4 py-3">
                            <input type="checkbox" :checked="selectedIds.includes({{ $item->id }})"
                                   @click="toggleItem({{ $item->id }})"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </td>
                        @endif
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d/m/Y') : '-' }}
                            @if($item->minggu > 0)
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                        Minggu Ke-{{ $item->minggu }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-col">
                                <div class="font-bold text-gray-900 text-sm">
                                    <i class="fas fa-user-tie mr-1 text-gray-400"></i>
                                    {{ $item->kartuKeluarga?->kepalaKeluarga?->nama ?? 'Warga/KK Terhapus' }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    No. KK: <span class="font-mono">{{ $item->kartuKeluarga?->no_kk ?? '-' }}</span>
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    RT {{ $item->kartuKeluarga?->rt ?? '-' }} / RW {{ $item->kartuKeluarga?->rw ?? '-' }}
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $item->jenisIuran->nama }}
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            @if($item->status == 'lunas')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-clock mr-1"></i> Belum Bayar
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center justify-center space-x-1">
                                @if(Auth::user()->canManageKeuangan())
                                <a href="{{ route('iuran.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('iuran.destroy', $item) }}" method="POST" class="inline"
                                      data-confirm-delete="true"
                                      data-title="Hapus Iuran?"
                                      data-text="Data iuran ini akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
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
    @if(Auth::user()->canManageKeuangan())
    <div x-show="selectedIds.length > 0" x-transition
         class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
        <div class="bg-gray-900 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center space-x-4">
            <span class="text-sm">
                <span x-text="selectedIds.length" class="font-bold"></span> item dipilih
            </span>
            <button @click="bulkDelete()" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-trash mr-2"></i> Hapus
            </button>
            <button @click="selectedIds = []" class="p-2 text-gray-400 hover:text-white transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    @endif
</div>
@endsection
