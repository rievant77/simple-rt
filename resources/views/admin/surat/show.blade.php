@extends('layouts.admin')

@section('title', 'Detail Surat')
@section('header', 'Detail Surat')
@section('subheader', $surat->nomor_surat)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('surat.index') }}" class="hover:text-blue-600">Surat</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Detail</span>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Info Card -->
        <div class="md:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Status Surat</h3>
                    @if($surat->status == 'approved')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Disetujui
                        </span>
                    @elseif($surat->status == 'rejected')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Menunggu Persetujuan
                        </span>
                    @endif
                </div>

                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-gray-500">Nomor Surat</p>
                        <p class="font-mono font-medium">{{ $surat->nomor_surat }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tanggal Dibuat</p>
                        <p class="font-medium">{{ $surat->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Dibuat Oleh</p>
                        <p class="font-medium">{{ $surat->user->name ?? 'System' }}</p>
                    </div>
                </div>

                @if($surat->status == 'menunggu_approval' && Auth::user()->canManageSurat())
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <form action="{{ route('surat.approve', $surat) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition">
                            <i class="fas fa-check mr-2"></i> Setujui Surat
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">
                    @if($surat->warga)
                        Pemohon
                    @else
                        Info Surat
                    @endif
                </h3>

                @if($surat->warga)
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">{{ $surat->warga->nama }}</p>
                            <p class="text-xs text-gray-500">NIK: {{ $surat->warga->nik }}</p>
                        </div>
                    </div>
                    <div class="text-sm space-y-2">
                        <p><span class="text-gray-500">TTL:</span> {{ $surat->warga->tempat_lahir }}, {{ $surat->warga->tanggal_lahir->format('d-m-Y') }}</p>
                        <p><span class="text-gray-500">Pekerjaan:</span> {{ $surat->warga->pekerjaan }}</p>
                        <p><span class="text-gray-500">Alamat:</span> {{ $surat->warga->alamat_ktp }}</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('warga.show', $surat->warga) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Lihat Data Warga &rarr;
                        </a>
                    </div>
                @else
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Surat Publik</p>
                            <p class="text-xs text-gray-500">Ditujukan untuk seluruh warga</p>
                        </div>
                    </div>
                    <div class="text-sm space-y-2">
                        <p><span class="text-gray-500">Subjek:</span> {{ $surat->subjek }}</p>
                        <p><span class="text-gray-500">Jenis:</span> {{ ucfirst($surat->jenis) }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Preview & Print -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-full flex flex-col">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                    <h3 class="font-bold text-gray-900">Preview Surat</h3>
                    <button onclick="window.print()" class="text-gray-600 hover:text-gray-900 text-sm border border-gray-300 bg-white px-3 py-1 rounded shadow-sm">
                        <i class="fas fa-print mr-1"></i> Cetak PDF
                    </button>
                </div>

                <div class="p-8 bg-gray-50 flex-1 overflow-auto">
                    <!-- Letter Preview Simulator -->
                    @php
                        $paperSize = $settings['paper_size'] ?? 'A4';
                        $dimensions = [
                            'A4' => ['w' => '210mm', 'h' => '297mm'],
                            'F4' => ['w' => '215mm', 'h' => '330mm'],
                            'Letter' => ['w' => '215.9mm', 'h' => '279.4mm'],
                            'Legal' => ['w' => '215.9mm', 'h' => '355.6mm'],
                        ];
                        $dim = $dimensions[$paperSize] ?? $dimensions['A4'];
                    @endphp
                    <div class="letter-preview bg-white shadow-lg mx-auto p-12 text-gray-900 relative"
                         style="font-family: '{{ $settings['font_type'] ?? 'Times New Roman' }}', serif; width: {{ $dim['w'] }}; min-height: {{ $dim['h'] }};">
                        <!-- Kop Surat -->
                        <div class="border-b-4 border-double border-black pb-4 mb-6">
                            <div class="flex items-center justify-center">
                                @php
                                    $logo = !empty($settings['logo_surat']) ? $settings['logo_surat'] : ($settings['app_logo_sidebar'] ?? null);
                                    $logoUrl = null;
                                    if ($logo) {
                                        if (str_contains($logo, 'settings/')) {
                                            $logoUrl = Storage::url($logo);
                                        } else {
                                            $logoUrl = asset('uploads/' . $logo);
                                        }
                                    }
                                @endphp
                                @if($logoUrl)
                                <div class="flex-shrink-0 mr-4">
                                    <img src="{{ $logoUrl }}" alt="Logo"
                                         style="height: {{ $settings['logo_size'] ?? '80' }}px; width: {{ $settings['logo_size'] ?? '80' }}px; object-fit: contain;">
                                </div>
                                @endif
                                <div class="text-center flex-1">
                                    <h2 class="text-xl font-bold uppercase tracking-wide">RUKUN TETANGGA {{ str_replace('RT ', '', $settings['nama_rt'] ?? 'RT 05') }} RUKUN WARGA {{ str_replace('RW ', '', $settings['nama_rw'] ?? 'RW 02') }}</h2>
                                    <h3 class="text-lg font-bold uppercase">{{ strtoupper($settings['nama_kelurahan'] ?? 'KELURAHAN CONTOH') }} {{ strtoupper($settings['nama_kecamatan'] ?? 'KECAMATAN SAMPEL') }}</h3>
                                    <p class="text-sm">Sekretariat: {{ $settings['alamat_sekretariat'] ?? 'Jl. Mawar No. 12, Kota Contoh' }}</p>
                                </div>
                                @if(!empty($settings['logo_surat']))
                                <div class="flex-shrink-0 ml-4">
                                    <!-- Spacer with same width as logo for symmetry -->
                                    <div style="width: {{ $settings['logo_size'] ?? '80' }}px;"></div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Header Surat -->
                        <div class="text-center mb-8">
                            <h2 class="text-lg font-bold underline uppercase mb-1">
                                @if($surat->tipe == 'publik')
                                    {{ $surat->jenis == 'undangan' ? 'SURAT UNDANGAN' : 'PEMBERITAHUAN' }}
                                @else
                                    SURAT PENGANTAR
                                @endif
                            </h2>
                            <p>Nomor: {{ $surat->nomor_surat }}</p>
                        </div>

                        <!-- Isi Surat -->
                        <div class="text-justify leading-relaxed space-y-4" style="font-size: {{ $settings['font_size'] ?? '12' }}pt;">
                            @if($surat->tipe == 'publik')
                                <!-- Public Letter Content -->
                                @if($surat->subjek)
                                <div class="mb-4 font-bold">
                                    <p>Perihal: {{ $surat->subjek }}</p>
                                </div>
                                @endif

                                <p>Kepada Yth,</p>
                                <p class="font-bold">Bapak/Ibu Warga {{ $settings['nama_rt'] ?? 'RT 05' }} {{ $settings['nama_rw'] ?? 'RW 02' }}</p>
                                <p>Di Tempat</p>

                                <div class="my-4">
                                    <p>{{ $surat->keperluan }}</p>
                                </div>

                                @if($surat->jenis == 'undangan' && $surat->waktu_acara)
                                <div class="ml-4 my-4">
                                    <p>Adapun acara tersebut akan dilaksanakan pada:</p>
                                    <table class="w-full mt-2">
                                        <tr>
                                            <td class="w-32 py-1">Hari/Tanggal</td>
                                            <td>: {{ $surat->waktu_acara->isoFormat('dddd, D MMMM Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="py-1">Waktu</td>
                                            <td>: {{ $surat->waktu_acara->format('H:i') }} WIB - Selesai</td>
                                        </tr>
                                        <tr>
                                            <td class="py-1">Tempat</td>
                                            <td>: {{ $surat->tempat_acara ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                @endif

                                <p>Demikian surat ini kami sampaikan, atas perhatian dan kehadirannya kami ucapkan terima kasih.</p>

                            @else
                                <!-- Personal Letter Content (Existing) -->
                                <p>Yang bertanda tangan di bawah ini {{ $settings['jabatan_penandatangan'] ?? 'Ketua RT 05 RW 02' }} {{ $settings['nama_kelurahan'] ?? 'Kelurahan Contoh' }}, {{ $settings['nama_kecamatan'] ?? 'Kecamatan Sampel' }}, dengan ini menerangkan bahwa:</p>

                                <table class="w-full ml-4">
                                    <tr>
                                        <td class="w-40 py-1">Nama Lengkap</td>
                                        <td>: <strong>{{ strtoupper($surat->warga?->nama ?? 'WARGA DIHAPUS') }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">NIK</td>
                                        <td>: {{ $surat->warga?->nik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Tempat/Tgl Lahir</td>
                                        <td>: {{ $surat->warga?->tempat_lahir ?? '-' }}, {{ $surat->warga?->tanggal_lahir ? $surat->warga->tanggal_lahir->isoFormat('D MMMM Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Jenis Kelamin</td>
                                        <td>: {{ ($surat->warga?->jenis_kelamin ?? '-') == 'L' ? 'Laki-laki' : (($surat->warga?->jenis_kelamin ?? '-') == 'P' ? 'Perempuan' : '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Pekerjaan</td>
                                        <td>: {{ $surat->warga?->pekerjaan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="align-top py-1">Alamat</td>
                                        <td class="align-top">: {{ $surat->warga?->alamat_ktp ?? '-' }}</td>
                                    </tr>
                                </table>

                                <p>Orang tersebut diatas, adalah benar-benar warga kami dan berdomisili di lingkungan {{ $settings['nama_rt'] ?? 'RT 05' }} {{ $settings['nama_rw'] ?? 'RW 02' }} {{ $settings['nama_kelurahan'] ?? 'Kelurahan Contoh' }}. Surat pengantar ini diberikan untuk keperluan:</p>

                                <div class="bg-gray-50 border border-gray-200 p-4 font-medium italic">
                                    "{{ $surat->keperluan }}"
                                </div>

                                <p>Demikian surat pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
                            @endif
                        </div>

                        <!-- Tanda Tangan -->
                        <div class="mt-16 flex justify-end text-center">
                            <div>
                                <p class="mb-20">{{ $settings['nama_kota'] ?? 'Kota Contoh' }}, {{ $surat->tanggal_surat->isoFormat('D MMMM Y') }}<br>{{ $settings['jabatan_penandatangan'] ?? 'Ketua RT 05 RW 02' }}</p>
                                <p class="font-bold underline">{{ strtoupper($settings['nama_penandatangan'] ?? 'KETUA RT') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            /* Hide everything except the letter */
            body * {
                visibility: hidden;
            }

            /* Show the letter container and ALL its children */
            .letter-preview,
            .letter-preview * {
                visibility: visible !important;
            }

            .letter-preview {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 2cm;
                box-shadow: none !important;
                background: white !important;
            }

            /* Ensure images print */
            .letter-preview img {
                max-width: 100%;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            /* Hide navigation, sidebar */
            aside, nav, header, .no-print {
                display: none !important;
            }
        }

        /* Add letter-preview class identifier */
        .max-w-\[210mm\] {
            /* Just for reference */
        }
    </style>
@endsection
