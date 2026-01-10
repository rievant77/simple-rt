@extends('layouts.admin')

@section('title', 'Detail Bantuan')
@section('header', 'Detail Penerimaan Bantuan')
@section('subheader', 'Informasi detail distribusi bantuan sosial')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('bantuan.index') }}" class="hover:text-blue-600">Bantuan</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Detail</span>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Card Utama -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-box-open text-blue-600 mr-2"></i>
                    {{ $bantuan->jenis_label }}
                </h3>
                <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    Mulai: {{ \Carbon\Carbon::create()->month($bantuan->bulan_mulai)->isoFormat('MMMM') }} {{ $bantuan->tahun_mulai }}
                </span>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Info Penerima -->
                <div>
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b pb-2">Penerima Manfaat</h4>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Nama Lengkap</p>
                            <p class="font-medium text-lg text-gray-900">{{ $bantuan->warga->nama }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">NIK</p>
                                <p class="font-medium text-gray-900">{{ $bantuan->warga->nik }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">No. KK</p>
                                <p class="font-medium text-gray-900">{{ $bantuan->warga->kartuKelurga->no_kk ?? '-' }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Alamat</p>
                            <p class="font-medium text-gray-900">{{ $bantuan->warga->alamat }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Status Kelayakan (Sistem)</p>
                            @php $status = $bantuan->warga->status_kelayakan; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium mt-1
                                {{ $status === 'layak' ? 'bg-green-100 text-green-800' :
                                   ($status === 'verifikasi' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst(str_replace('_', ' ', $status)) }} (Skor: {{ $bantuan->warga->skor_kelayakan }})
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Info Bantuan -->
                <div>
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b pb-2">Detail Bantuan</h4>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Nominal / Nilai</p>
                            <p class="font-medium text-2xl text-blue-600">Rp {{ number_format($bantuan->nominal, 0, ',', '.') }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Periode</p>
                            <p class="font-medium text-gray-900">
                                {{ \Carbon\Carbon::create()->month($bantuan->bulan_mulai)->isoFormat('MMMM') }} {{ $bantuan->tahun_mulai }}
                                @if($bantuan->bulan_selesai && $bantuan->tahun_selesai)
                                    s/d {{ \Carbon\Carbon::create()->month($bantuan->bulan_selesai)->isoFormat('MMMM') }} {{ $bantuan->tahun_selesai }}
                                @else
                                    - Seterusnya (Aktif)
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Status Keaktifan</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium {{ $bantuan->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($bantuan->status) }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Catatan</p>
                            <p class="font-medium text-gray-900">{{ $bantuan->catatan ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('bantuan.index') }}" class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            @if(Auth::user()->canManageWarga())
            <a href="{{ route('bantuan.edit', $bantuan->id) }}" class="px-5 py-2.5 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition shadow-sm">
                <i class="fas fa-edit mr-2"></i> Edit Data
            </a>
            @endif
        </div>
    </div>
@endsection
