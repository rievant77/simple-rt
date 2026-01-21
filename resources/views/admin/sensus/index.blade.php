@extends('layouts.admin')

@section('title', 'Data Sensus & Mutasi')
@section('header', 'Sensus & Mutasi Warga')
@section('subheader', 'Log peristiwa kependudukan (sakit, meninggal, pindah)')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Data Sensus</span>
@endsection

@section('content')
<div x-data="{
    selectedIds: [],
    allIds: @json($laporan->pluck('id')),
    pressTimer: null,
    isPressing: false,
    pressProgress: 0,
    pressingId: null,
    justSelected: false,
    pressStartTime: 0,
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
    startPress(id) {
        this.isPressing = true;
        this.pressingId = id;
        this.pressProgress = 0;
        this.justSelected = false;
        this.pressStartTime = Date.now();
        const animate = () => {
            if (!this.isPressing) return;
            const elapsed = Date.now() - this.pressStartTime;
            this.pressProgress = Math.min((elapsed / 400) * 100, 100);
            if (elapsed >= 400) {
                this.toggleItem(id);
                this.justSelected = true;
                this.cancelPress();
            } else {
                requestAnimationFrame(animate);
            }
        };
        requestAnimationFrame(animate);
    },
    endPress(id) {
        const elapsed = Date.now() - this.pressStartTime;
        const wasShortTap = elapsed < 400 && this.isPressing;
        this.cancelPress();
        // Short tap does nothing special in table view (use buttons)
    },
    cancelPress() {
        this.isPressing = false;
        this.pressProgress = 0;
        this.pressingId = null;
    },
    clearSelection() {
        this.selectedIds = [];
    },
    async bulkDelete() {
        if (this.selectedIds.length === 0) return;
        const result = await Swal.fire({
            title: 'Hapus ' + this.selectedIds.length + ' Data?',
            text: 'Data yang dipilih akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (result.isConfirmed) {
            const response = await fetch('{{ route('sensus.bulkDestroy') }}', {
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
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <!-- Filters -->
        <form method="GET" class="flex items-center gap-3">
            <select name="jenis" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Jenis</option>
                <option value="sakit" {{ request('jenis') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="meninggal" {{ request('jenis') == 'meninggal' ? 'selected' : '' }}>Meninggal</option>
                <option value="pindah_keluar" {{ request('jenis') == 'pindah_keluar' ? 'selected' : '' }}>Pindah Keluar</option>
                <option value="pindah_masuk" {{ request('jenis') == 'pindah_masuk' ? 'selected' : '' }}>Pindah Masuk</option>
                <option value="lainnya" {{ request('jenis') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </form>

        @if(Auth::user()->canManageWarga())
        <a href="{{ route('sensus.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Catat Peristiwa
        </a>
        @endif
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50">
                <tr>
                    @if(Auth::user()->canManageWarga())
                    <th class="px-4 py-3 w-12">
                        <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                               class="form-checkbox h-4 w-4 text-blue-600 rounded border-gray-300">
                    </th>
                    @endif
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Warga</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Laporan</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Bukti</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($laporan as $item)
                <tr class="hover:bg-gray-50 transition"
                    :class="{ 'bg-blue-50': selectedIds.includes({{ $item->id }}) }">
                    @if(Auth::user()->canManageWarga())
                    <td class="px-4 py-3">
                        <input type="checkbox" :checked="selectedIds.includes({{ $item->id }})"
                               @click="toggleItem({{ $item->id }})"
                               class="form-checkbox h-4 w-4 text-blue-600 rounded border-gray-300">
                    </td>
                    @endif
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ $item->tanggal->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            @if($item->warga)
                                @if($item->warga->foto)
                                    <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200"
                                         src="{{ asset($item->warga->foto) }}" alt=""
                                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($item->warga->nama) }}&background=random&size=32'">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3 text-gray-400">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $item->warga->nama }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->warga->nik }}</p>
                                </div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-3 text-red-400">
                                    <i class="fas fa-user-slash"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-400 italic">Warga dihapus</p>
                                    <p class="text-xs text-gray-400">-</p>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $colors = [
                                'sakit' => 'yellow',
                                'meninggal' => 'gray',
                                'pindah_keluar' => 'orange',
                                'pindah_masuk' => 'green',
                                'lainnya' => 'blue'
                            ];
                            $labels = [
                                'sakit' => 'Sakit',
                                'meninggal' => 'Meninggal Dunia',
                                'pindah_keluar' => 'Pindah Keluar',
                                'pindah_masuk' => 'Pindah Masuk',
                                'lainnya' => 'Lainnya'
                            ];
                            $color = $colors[$item->jenis] ?? 'gray';
                            $label = $labels[$item->jenis] ?? ucfirst($item->jenis);
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800">
                            {{ $label }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">
                        {{ $item->keterangan ?? '-' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($item->bukti_foto)
                            <a href="{{ asset($item->bukti_foto) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs underline">
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if(Auth::user()->canManageWarga())
                        <div class="flex items-center justify-center space-x-1">
                            <form action="{{ route('sensus.destroy', $item) }}" method="POST" class="inline"
                                  data-confirm-delete="true"
                                  data-title="Hapus Laporan?"
                                  data-text="Data ini akan dihapus permanen.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-clipboard-list text-3xl mb-3 text-gray-300"></i>
                        <p>Belum ada data sensus</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3" @click.self="clearSelection()">
        @forelse($laporan as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 relative cursor-pointer select-none"
             @mousedown.prevent="startPress({{ $item->id }})"
             @mouseup="endPress({{ $item->id }})"
             @mouseleave="cancelPress()"
             @touchstart.prevent="startPress({{ $item->id }})"
             @touchend.prevent="endPress({{ $item->id }})"
             @touchcancel="cancelPress()"
             :class="{ 'ring-2 ring-blue-500 bg-blue-50/30': selectedIds.includes({{ $item->id }}) }">

            <!-- Long Press Progress Indicator -->
            <div x-show="isPressing && pressingId === {{ $item->id }}" x-transition
                 class="absolute top-0 left-0 h-1 bg-blue-500 z-20 transition-all rounded-tl-xl"
                 :style="'width: ' + pressProgress + '%'"></div>

            <!-- Selected Indicator Badge -->
            <div x-show="selectedIds.includes({{ $item->id }})" x-transition
                 class="absolute top-0 right-0 z-10 bg-blue-600 text-white px-3 py-1 rounded-bl-xl shadow-sm">
                <i class="fas fa-check text-xs"></i>
            </div>

            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    @if($item->warga)
                        @if($item->warga->foto)
                            <img class="w-12 h-12 rounded-full object-cover border border-gray-200"
                                 src="{{ asset($item->warga->foto) }}"
                                 alt="{{ $item->warga->nama }}"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($item->warga->nama) }}&background=random&size=48'">
                        @else
                            <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-900">{{ $item->warga->nama }}</p>
                            <p class="text-sm text-gray-500">{{ $item->tanggal->format('d M Y') }}</p>
                        </div>
                    @else
                        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-red-400">
                            <i class="fas fa-user-slash"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-400 italic">Warga dihapus</p>
                            <p class="text-sm text-gray-500">{{ $item->tanggal->format('d M Y') }}</p>
                        </div>
                    @endif
                </div>
                @php
                    $colors = ['sakit' => 'yellow', 'meninggal' => 'gray', 'pindah_keluar' => 'orange', 'pindah_masuk' => 'green', 'lainnya' => 'blue'];
                    $labels = ['sakit' => 'Sakit', 'meninggal' => 'Meninggal', 'pindah_keluar' => 'Pindah Keluar', 'pindah_masuk' => 'Pindah Masuk', 'lainnya' => 'Lainnya'];
                    $color = $colors[$item->jenis] ?? 'gray';
                    $label = $labels[$item->jenis] ?? ucfirst($item->jenis);
                @endphp
                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-{{ $color }}-100 text-{{ $color }}-800">
                    {{ $label }}
                </span>
            </div>
            @if($item->keterangan)
            <p class="mt-2 text-sm text-gray-600 line-clamp-2">{{ $item->keterangan }}</p>
            @endif
            <div class="mt-3 pt-3 border-t border-gray-100 flex justify-between items-center">
                @if($item->bukti_foto)
                    <a href="{{ asset($item->bukti_foto) }}" target="_blank" class="text-blue-600 text-sm hover:underline">
                        <i class="fas fa-image mr-1"></i> Lihat Bukti
                    </a>
                @else
                    <span class="text-gray-400 text-sm">Tidak ada bukti</span>
                @endif
                @if(Auth::user()->canManageWarga())
                <form action="{{ route('sensus.destroy', $item) }}" method="POST" class="inline"
                      data-confirm-delete="true" data-title="Hapus?" data-text="Data akan dihapus permanen.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1 text-sm bg-red-50 text-red-600 rounded-lg hover:bg-red-100">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-clipboard-list text-4xl mb-2"></i>
            <p>Belum ada data sensus</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $laporan->links() }}
    </div>

    <!-- Floating Bulk Action Bar -->
    @if(Auth::user()->canManageWarga())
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
