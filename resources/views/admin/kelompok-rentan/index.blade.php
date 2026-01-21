@extends('layouts.admin')

@section('title', 'Kelompok Rentan')
@section('header', 'Kelompok Rentan')
@section('subheader', 'Data balita, ibu hamil, lansia, disabilitas, dan janda/duda')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Kelompok Rentan</span>
@endsection

@section('content')
<div x-data="{ activeTab: '{{ $tab }}' }">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <button @click="activeTab = 'balita'"
                :class="activeTab === 'balita' ? 'ring-2 ring-blue-500' : ''"
                class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 text-left hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-blue-600">{{ $counts['balita'] }}</p>
                    <p class="text-sm text-gray-600">Balita</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-baby text-blue-600 text-xl"></i>
                </div>
            </div>
        </button>

        <button @click="activeTab = 'ibu_hamil'"
                :class="activeTab === 'ibu_hamil' ? 'ring-2 ring-pink-500' : ''"
                class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 text-left hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-pink-600">{{ $counts['ibu_hamil'] }}</p>
                    <p class="text-sm text-gray-600">Ibu Hamil</p>
                </div>
                <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-person-pregnant text-pink-600 text-xl"></i>
                </div>
            </div>
        </button>

        <button @click="activeTab = 'lansia'"
                :class="activeTab === 'lansia' ? 'ring-2 ring-amber-500' : ''"
                class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 text-left hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-amber-600">{{ $counts['lansia'] }}</p>
                    <p class="text-sm text-gray-600">Lansia</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-person-cane text-amber-600 text-xl"></i>
                </div>
            </div>
        </button>

        <button @click="activeTab = 'disabilitas'"
                :class="activeTab === 'disabilitas' ? 'ring-2 ring-purple-500' : ''"
                class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 text-left hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-purple-600">{{ $counts['disabilitas'] }}</p>
                    <p class="text-sm text-gray-600">Disabilitas</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-wheelchair text-purple-600 text-xl"></i>
                </div>
            </div>
        </button>

        <button @click="activeTab = 'janda_duda'"
                :class="activeTab === 'janda_duda' ? 'ring-2 ring-gray-500' : ''"
                class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 text-left hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-gray-600">{{ $counts['janda_duda'] ?? 0 }}</p>
                    <p class="text-sm text-gray-600">Janda/Duda</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-heart-crack text-gray-600 text-xl"></i>
                </div>
            </div>
        </button>
    </div>

    <!-- Tab: Balita -->
    <div x-show="activeTab === 'balita'" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-baby text-blue-600 mr-2"></i>Data Balita & Bayi Baru Lahir
            </h2>
            @if(Auth::user()->canManageWarga())
            <a href="{{ route('kelompok-rentan.create', ['jenis' => 'balita_baru_lahir']) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Bayi Baru
            </a>
            @endif
        </div>

        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            {{-- Data Manual / Bayi Baru --}}
            @foreach($balitaBaru as $item)
            <div class="border border-blue-200 bg-blue-50 rounded-lg p-3 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-bold text-gray-900">{{ $item->nama_lengkap }}</h3>
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase rounded-full tracking-wider">Baru / Luar KK</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            @if($item->tanggal_lahir)
                                <i class="fas fa-calendar-alt w-4 text-gray-400"></i> {{ $item->tanggal_lahir->format('d M Y') }}
                                <span class="font-semibold">({{ $item->usia_balita_bulan }} bulan)</span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-user w-4 text-gray-400"></i> Ibu: {{ $item->nama_ibu ?? '-' }}
                        </p>
                    </div>
                    @if(Auth::user()->canManageWarga())
                    <div class="flex space-x-1">
                        <a href="{{ route('kelompok-rentan.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700 bg-white rounded-lg shadow-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kelompok-rentan.destroy', $item) }}" method="POST" class="inline"
                              data-confirm-delete="true" data-title="Hapus Data?" data-text="Data ini akan dihapus.">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-red-500 hover:text-red-700 bg-white rounded-lg shadow-sm" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

            {{-- Data Warga Existing --}}
            @foreach($balitaWarga as $w)
            <div class="border border-gray-200 bg-white rounded-lg p-3 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-gray-900">{{ $w->nama }}</h3>
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-bold uppercase rounded-full tracking-wider">Terdaftar</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-calendar-alt w-4 text-gray-400"></i> {{ $w->tanggal_lahir->format('d M Y') }}
                            <span class="font-semibold">({{ $w->usia }} th)</span>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-venus-mars w-4 text-gray-400"></i> {{ $w->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </p>
                    </div>
                    <div class="flex space-x-1">
                        <a href="{{ route('warga.show', $w) }}" class="p-2 text-blue-600 hover:text-blue-700 bg-gray-50 rounded-lg" title="Detail Warga">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($balitaBaru->isEmpty() && $balitaWarga->isEmpty())
        <div class="text-center py-10 bg-white rounded-lg border border-gray-200 border-dashed">
            <i class="fas fa-baby text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-500">Belum ada data balita.</p>
        </div>
        @endif
    </div>

    <!-- Tab: Ibu Hamil -->
    <div x-show="activeTab === 'ibu_hamil'" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-person-pregnant text-pink-600 mr-2"></i>Data Ibu Hamil
            </h2>
            @if(Auth::user()->canManageWarga())
            <a href="{{ route('kelompok-rentan.create', ['jenis' => 'ibu_hamil']) }}"
               class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition text-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Ibu Hamil
            </a>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            @if($ibuHamil->count() > 0)
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($ibuHamil as $item)
                <div class="border border-pink-200 bg-pink-50 rounded-lg p-4">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $item->nama_lengkap }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $item->status_kehamilan === 'hamil' ? 'bg-green-100 text-green-800' :
                                   ($item->status_kehamilan === 'melahirkan' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($item->status_kehamilan ?? 'Hamil') }}
                            </span>
                        </div>
                        @if(Auth::user()->canManageWarga())
                        <div class="flex space-x-1">
                            <a href="{{ route('kelompok-rentan.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('kelompok-rentan.destroy', $item) }}" method="POST" class="inline"
                                  data-confirm-delete="true" data-title="Hapus Data?" data-text="Data ini akan dihapus.">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    <div class="space-y-1 text-sm">
                        @if($item->usia_kehamilan_minggu)
                        <p class="text-gray-700">
                            <i class="fas fa-calendar-week text-pink-500 mr-2 w-4"></i>
                            Usia Kehamilan: <strong>{{ $item->usia_kehamilan_minggu }} minggu</strong>
                        </p>
                        @endif
                        @if($item->perkiraan_lahir)
                        <p class="text-gray-700">
                            <i class="fas fa-calendar-check text-pink-500 mr-2 w-4"></i>
                            Perkiraan Lahir: <strong>{{ $item->perkiraan_lahir->format('d M Y') }}</strong>
                        </p>
                        @endif
                        @if($item->no_hp_keluarga)
                        <p class="text-gray-600">
                            <i class="fas fa-phone text-gray-400 mr-2 w-4"></i>{{ $item->no_hp_keluarga }}
                        </p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-8">
                <i class="fas fa-person-pregnant text-4xl text-gray-300 mb-2"></i><br>
                Belum ada data ibu hamil.
            </p>
            @endif
        </div>
    </div>

    <!-- Tab: Lansia -->
    <div x-show="activeTab === 'lansia'" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-person-cane text-amber-600 mr-2"></i>Data Lansia (≥60 Tahun)
            </h2>
        </div>

        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            @foreach($lansiaWarga as $w)
            <div class="border border-gray-200 bg-white rounded-lg p-3 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-gray-900">{{ $w->nama }}</h3>
                            <span class="px-2 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold uppercase rounded-full tracking-wider">Lansia</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-calendar-alt w-4 text-gray-400"></i> {{ $w->tanggal_lahir->format('d M Y') }}
                            <span class="font-semibold">({{ $w->usia }} th)</span>
                        </p>
                        <p class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="{{ $w->alamat }}">
                            <i class="fas fa-map-marker-alt w-4 text-gray-400"></i> {{ $w->alamat ?? '-' }}
                        </p>
                    </div>
                    <div class="flex space-x-1">
                        <a href="{{ route('warga.show', $w) }}" class="p-2 text-blue-600 hover:text-blue-700 bg-gray-50 rounded-lg" title="Detail Warga">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($lansiaWarga->isEmpty())
        <div class="text-center py-10 bg-white rounded-lg border border-gray-200 border-dashed">
            <i class="fas fa-person-cane text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-500">Belum ada data lansia.</p>
        </div>
        @endif
    </div>

    <!-- Tab: Disabilitas -->
    <div x-show="activeTab === 'disabilitas'" x-cloak>
        <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-4">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-wheelchair text-purple-600 mr-2"></i>Data Disabilitas
            </h2>
            @if(Auth::user()->canManageWarga())
            <a href="{{ route('kelompok-rentan.create', ['jenis' => 'disabilitas']) }}"
               class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm w-full md:w-auto text-center">
                <i class="fas fa-plus mr-2"></i>Tambah Disabilitas
            </a>
            @endif
        </div>

        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            {{-- Data Manual / Baru --}}
            @foreach($disabilitasBaru as $item)
            <div class="border border-purple-200 bg-purple-50 rounded-lg p-3 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-bold text-gray-900">{{ $item->nama_lengkap }}</h3>
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase rounded-full tracking-wider">Baru / Manual</span>
                        </div>
                        <p class="text-sm text-purple-700 font-medium">{{ $item->jenis_disabilitas }}</p>
                        @if($item->keterangan_disabilitas)
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($item->keterangan_disabilitas, 50) }}</p>
                        @endif
                    </div>
                    @if(Auth::user()->canManageWarga())
                    <div class="flex space-x-1">
                        <a href="{{ route('kelompok-rentan.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700 bg-white rounded-lg shadow-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kelompok-rentan.destroy', $item) }}" method="POST" class="inline"
                              data-confirm-delete="true" data-title="Hapus Data?" data-text="Data ini akan dihapus.">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-red-500 hover:text-red-700 bg-white rounded-lg shadow-sm" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

            {{-- Data Warga Existing --}}
            @foreach($disabilitasWarga as $w)
            <div class="border border-gray-200 bg-white rounded-lg p-3 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-gray-900">{{ $w->nama }}</h3>
                            <span class="px-2 py-0.5 bg-purple-100 text-purple-800 text-[10px] font-bold uppercase rounded-full tracking-wider">Terdaftar</span>
                        </div>
                        <p class="text-sm text-purple-700 font-medium">{{ $w->jenis_disabilitas ?? 'Disabilitas' }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-calendar-alt w-4 text-gray-400"></i> {{ $w->tanggal_lahir->format('d M Y') }} ({{ $w->usia }} th)
                        </p>
                    </div>
                    <div class="flex space-x-1">
                        <a href="{{ route('warga.show', $w) }}" class="p-2 text-blue-600 hover:text-blue-700 bg-gray-50 rounded-lg" title="Detail Warga">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($disabilitasBaru->isEmpty() && $disabilitasWarga->isEmpty())
        <div class="text-center py-10 bg-white rounded-lg border border-gray-200 border-dashed">
            <i class="fas fa-wheelchair text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-500">Belum ada data disabilitas.</p>
        </div>
        @endif
    </div>

    <!-- Tab: Janda/Duda -->
    <div x-show="activeTab === 'janda_duda'" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-heart-crack text-gray-600 mr-2"></i>Data Janda/Duda
            </h2>
        </div>

        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            @foreach($jandaDudaWarga ?? [] as $w)
            <div class="border border-gray-200 bg-white rounded-lg p-3 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-gray-900">{{ $w->nama }}</h3>
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-800 text-[10px] font-bold uppercase rounded-full tracking-wider">Janda/Duda</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-venus-mars w-4 text-gray-400"></i> {{ $w->jenis_kelamin === 'L' ? 'Duda' : 'Janda' }}
                            <span class="font-semibold">({{ $w->usia }} th)</span>
                        </p>
                        <p class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="{{ $w->alamat }}">
                            <i class="fas fa-map-marker-alt w-4 text-gray-400"></i> {{ $w->alamat ?? '-' }}
                        </p>
                    </div>
                    <div class="flex space-x-1">
                        <a href="{{ route('warga.show', $w) }}" class="p-2 text-blue-600 hover:text-blue-700 bg-gray-50 rounded-lg" title="Detail Warga">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if(empty($jandaDudaWarga) || $jandaDudaWarga->isEmpty())
        <div class="text-center py-10 bg-white rounded-lg border border-gray-200 border-dashed">
            <i class="fas fa-heart-crack text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-500">Belum ada data janda/duda.</p>
        </div>
        @endif
    </div>
</div>
@endsection
