@extends('layouts.admin')

@section('title', 'Detail Warga')
@section('header', $warga->nama_lengkap)
@section('subheader', 'Detail data warga')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('warga.index') }}" class="hover:text-blue-600">Data Warga</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">{{ $warga->nama_lengkap }}</span>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Data Pribadi -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-user text-blue-500 mr-2"></i>
                        Data Pribadi
                    </h3>
                    @if(Auth::user()->canManageWarga())
                    <a href="{{ route('warga.edit', $warga) }}" class="text-sm text-blue-600 hover:underline">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    @endif
                </div>

                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Foto Profil -->
                    <!-- Foto Profil -->
                    <div class="flex-shrink-0 flex justify-center md:justify-start">
                        <div class="relative w-32 h-32 md:w-40 md:h-40">
                            @if($warga->foto)
                                <img src="{{ asset('uploads/' . $warga->foto) }}"
                                     alt="{{ $warga->nama_lengkap }}"
                                     class="w-full h-full object-cover rounded-xl border-4 border-gray-100 shadow-sm"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($warga->nama_lengkap) }}&background=random&size=256&bold=true'">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($warga->nama_lengkap) }}&background=random&size=256&bold=true"
                                     alt="{{ $warga->nama_lengkap }}"
                                     class="w-full h-full object-cover rounded-xl border-4 border-gray-100 shadow-sm">
                            @endif
                        </div>
                    </div>

                    <div class="flex-1 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">NIK</p>
                            <p class="font-mono font-medium text-lg">{{ $warga->nik }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nama Lengkap</p>
                            <p class="font-medium text-lg">{{ $warga->nama_lengkap }}</p>
                            @if($warga->nama_alias)
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-quote-left text-xs text-gray-400 mr-1"></i>
                                <span class="italic">{{ $warga->nama_alias }}</span>
                                <i class="fas fa-quote-right text-xs text-gray-400 ml-1"></i>
                            </p>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jenis Kelamin</p>
                            <p class="font-medium">{{ $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tempat, Tanggal Lahir</p>
                            <p class="font-medium">{{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Usia</p>
                            <p class="font-medium">{{ $warga->usia }} tahun</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">No. HP</p>
                            <p class="font-medium">{{ $warga->no_hp ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status Tinggal</p>
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $warga->status_tinggal == 'tetap' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($warga->status_tinggal) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status Kawin</p>
                            <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $warga->status_kawin)) }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-500">No. KK</p>
                            <p class="font-mono font-medium">{{ $warga->kartuKeluarga->no_kk ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Ekonomi -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-briefcase text-green-500 mr-2"></i>
                    Data Ekonomi
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Pekerjaan</p>
                        <p class="font-medium">{{ $warga->pekerjaan ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status Pekerjaan</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $warga->status_pekerjaan ?? '-')) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Penghasilan</p>
                        <p class="font-medium">
                            @if($warga->penghasilan)
                                Rp {{ str_replace(['<', '>'], ['< ', '> '], $warga->penghasilan) }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status Rumah</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $warga->status_rumah ?? '-')) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kendaraan</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $warga->kendaraan ?? '-')) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Jumlah Tanggungan</p>
                        <p class="font-medium">{{ $warga->jumlah_tanggungan }} orang</p>
                    </div>
                </div>
            </div>

            <!-- Riwayat Bantuan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-hand-holding-heart text-purple-500 mr-2"></i>
                    Riwayat Bantuan
                </h3>

                @if($warga->bantuan->count() > 0)
                <div class="space-y-3">
                    @foreach($warga->bantuan as $b)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium">{{ $b->jenis_label }}</p>
                            <p class="text-sm text-gray-500">{{ $b->tahun_mulai }} - {{ $b->tahun_selesai ?? 'Sekarang' }}</p>
                        </div>
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $b->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($b->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-4">Belum pernah menerima bantuan</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Kelayakan Bantuan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-pie text-orange-500 mr-2"></i>
                    Kelayakan Bantuan
                </h3>

                <div class="text-center mb-4">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full
                        {{ $warga->status_kelayakan == 'layak' ? 'bg-green-100' : ($warga->status_kelayakan == 'verifikasi' ? 'bg-yellow-100' : 'bg-red-100') }}">
                        <span class="text-3xl font-bold {{ $warga->status_kelayakan == 'layak' ? 'text-green-600' : ($warga->status_kelayakan == 'verifikasi' ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $warga->skor_kelayakan }}
                        </span>
                    </div>
                    <p class="mt-2 font-medium
                        {{ $warga->status_kelayakan == 'layak' ? 'text-green-600' : ($warga->status_kelayakan == 'verifikasi' ? 'text-yellow-600' : 'text-red-600') }}">
                        @if($warga->status_kelayakan == 'layak')
                            🟢 LAYAK
                        @elseif($warga->status_kelayakan == 'verifikasi')
                            🟡 PERLU VERIFIKASI
                        @else
                            🔴 TIDAK LAYAK
                        @endif
                    </p>
                </div>

                <div class="text-xs text-gray-500 space-y-1">
                    <p>• Skor ≥60 = Layak</p>
                    <p>• Skor 40-59 = Perlu Verifikasi</p>
                    <p>• Skor <40 = Tidak Layak</p>
                </div>
            </div>

            <!-- Kondisi Khusus -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-heart text-red-500 mr-2"></i>
                    Kondisi Khusus
                </h3>

                <div class="space-y-2">
                    @if($warga->isLansia())
                    <span class="inline-flex items-center px-3 py-1 text-sm bg-orange-100 text-orange-800 rounded-full">
                        <i class="fas fa-person-cane mr-1"></i> Lansia
                    </span>
                    @endif
                    @if($warga->isBalita())
                    <span class="inline-flex items-center px-3 py-1 text-sm bg-pink-100 text-pink-800 rounded-full">
                        <i class="fas fa-baby mr-1"></i> Balita
                    </span>
                    @endif
                    @if($warga->kondisi_khusus == 'hamil')
                    <span class="inline-flex items-center px-3 py-1 text-sm bg-purple-100 text-purple-800 rounded-full">
                        <i class="fas fa-person-pregnant mr-1"></i> Ibu Hamil
                    </span>
                    @endif
                    @if($warga->is_disabilitas)
                    <span class="inline-flex items-center px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded-full">
                        <i class="fas fa-wheelchair mr-1"></i> Disabilitas
                    </span>
                    @endif
                    @if($warga->is_janda_duda)
                    <span class="inline-flex items-center px-3 py-1 text-sm bg-gray-100 text-gray-800 rounded-full">
                        <i class="fas fa-heart-broken mr-1"></i> Janda/Duda
                    </span>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-2">
                    @if(Auth::user()->canManageSurat())
                    <a href="{{ route('surat.create', ['warga_id' => $warga->id]) }}"
                       class="flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                        <i class="fas fa-file-alt mr-2"></i>
                        Buat Surat Pengantar
                    </a>
                    @endif
                    @if(Auth::user()->canManageWarga())
                    <a href="{{ route('bantuan.create', ['warga_id' => $warga->id]) }}"
                       class="flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                        <i class="fas fa-hand-holding-heart mr-2"></i>
                        Tambah Bantuan
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
