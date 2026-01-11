@extends('layouts.admin')

@section('title', 'Data Pengeluaran')
@section('header', 'Data Pengeluaran')
@section('subheader', 'Catat dan kelola pengeluaran RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Pengeluaran</span>
@endsection

@section('content')
<div x-data="{
    selectedIds: [],
    allIds: @json($pengeluaran->pluck('id')),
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
            title: 'Hapus ' + this.selectedIds.length + ' Data Pengeluaran?',
            text: 'Data yang dipilih akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (result.isConfirmed) {
            const response = await fetch('{{ route('pengeluaran.bulkDestroy') }}', {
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
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Pengeluaran ({{ \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') }} {{ $tahun }})</p>
                <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-receipt text-red-500 text-xl"></i>
            </div>
        </div>

        <div class="bg-blue-50 rounded-xl border border-blue-100 p-4">
            <h4 class="font-semibold text-blue-800 mb-2">Tips</h4>
            <p class="text-sm text-blue-700">Pastikan untuk selalu mengunggah foto bukti nota/kuitansi untuk transparansi laporan keuangan.</p>
        </div>
    </div>

    <!-- Filters & Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1">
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

            <!-- Filter Kategori -->
            <select name="kategori" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                <option value="Infrastruktur" {{ request('kategori') == 'Infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                <option value="Kebersihan" {{ request('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                <option value="Keamanan" {{ request('kategori') == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                <option value="Sosial" {{ request('kategori') == 'Sosial' ? 'selected' : '' }}>Sosial/Acara</option>
                <option value="Operasional" {{ request('kategori') == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </form>

        @if(Auth::user()->canManageKeuangan())
        <div class="flex items-center space-x-2">
            <a href="{{ route('pengeluaran.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-file-excel mr-2"></i>
                Export Excel
            </a>
            <a href="{{ route('pengeluaran.create') }}"
               class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-plus mr-2"></i>
                Catat Pengeluaran
            </a>
        </div>
        @endif
    </div>

    <!-- Bulk Select Toggle -->
    @if(Auth::user()->canManageKeuangan())
    <div class="mb-4 flex items-center">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" @click="toggleAll()" :checked="allSelected" class="form-checkbox h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
            <span class="ml-2 text-gray-700 font-medium">Pilih Semua Data</span>
        </label>
    </div>
    @endif

    <!-- Data List -->
    <div class="space-y-4">
        @forelse($pengeluaran as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 transition hover:shadow-md relative" :class="{ 'ring-2 ring-blue-500': selectedIds.includes({{ $item->id }}) }">
            @if(Auth::user()->canManageKeuangan())
            <div class="absolute top-4 right-4 z-10">
                <input type="checkbox" :checked="selectedIds.includes({{ $item->id }})"
                       @click.stop="toggleItem({{ $item->id }})"
                       class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 bg-white">
            </div>
            @endif
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Left: Info -->
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        @if($item->bukti_foto)
                            <img src="{{ Storage::url($item->bukti_foto) }}" alt="Bukti" class="w-16 h-16 object-cover rounded-lg border border-gray-200 cursor-pointer" onclick="window.open(this.src)">
                        @else
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200 text-gray-400">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="text-base font-semibold text-gray-900">{{ $item->judul }}</h4>
                        <div class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                            <span><i class="far fa-calendar-alt mr-1"></i> {{ $item->tanggal->format('d M Y') }}</span>
                            <span>&bull;</span>
                            <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs">{{ $item->kategori }}</span>
                        </div>
                        @if($item->keterangan)
                            <p class="text-sm text-gray-600 mt-2 line-clamp-1">{{ $item->keterangan }}</p>
                        @endif
                    </div>
                </div>

                <!-- Right: Nominal & Actions -->
                <div class="flex flex-col md:items-end gap-2">
                    <span class="text-lg font-bold text-red-600">Rp {{ number_format($item->nominal, 0, ',', '.') }}</span>

                    @if(Auth::user()->canManageKeuangan())
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('pengeluaran.edit', $item) }}" class="px-3 py-1 bg-yellow-50 text-yellow-600 rounded-lg text-sm hover:bg-yellow-100">
                            Edit
                        </a>
                        <form action="{{ route('pengeluaran.destroy', $item) }}" method="POST"
                              data-confirm-delete="true"
                              data-title="Hapus Pengeluaran?"
                              data-text="Pengeluaran sebesar Rp {{ number_format($item->nominal, 0, ',', '.') }} akan dihapus.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-50 text-red-600 rounded-lg text-sm hover:bg-red-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                    @endif
                    <p class="text-xs text-gray-400">Oleh: {{ $item->user->name ?? 'System' }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-receipt text-4xl mb-3 text-gray-300"></i>
            <p>Belum ada data pengeluaran pada periode ini</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $pengeluaran->links() }}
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
