<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $surat->nomor_surat }} - Cetak</title>
    <!-- Tailwind for utility classes if needed, or just raw CSS -->
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: '{{ $settings['font_type'] ?? 'Times New Roman' }}', serif;
            font-size: {{ $settings['font_size'] ?? '12' }}pt;
            line-height: 1.5;
            color: #000;
            background: #fff;
        }

        /* Page Setup */
        @page {
            size: {{ $settings['paper_size'] ?? 'A4' }};
            margin: 0; /* Control margin via body padding to ensure consistency */
        }

        .page-container {
            width: 100%;
            max-width: 210mm; /* A4 Width */
            margin: 0 auto;
            padding: 2cm 2.5cm 2.5cm 2.5cm; /* Top 2cm, Others 2.5cm */
        }

        /* Helpers */
        .text-center { text-align: center; }
        .text-justify { text-align: justify; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .underline { text-decoration: underline; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-center { justify-content: center; }
        .justify-between { justify-content: space-between; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
        .ml-4 { margin-left: 1rem; }
        .w-full { width: 100%; }

        /* Kop Surat */
        .kop-wrapper {
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        .kop-logo img {
            height: {{ $settings['logo_size'] ?? '80' }}px;
            width: {{ $settings['logo_size'] ?? '80' }}px;
            object-fit: contain;
        }
        .kop-text h2 {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 2px;
            white-space: nowrap; /* Prevent wrapping */
        }
        .kop-text h3 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 2px;
            white-space: nowrap; /* Prevent wrapping */
        }
        .kop-text p {
            font-size: 10pt;
        }

        /* Content */
        .surat-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .surat-header h2 {
            font-size: 13pt;
            text-decoration: underline;
            margin-bottom: 5px;
        }

        /* Tables */
        table.data-table {
            width: 100%;
            margin-left: 1rem;
        }
        table.data-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .col-label { width: 160px; }
        .col-separator { width: 20px; text-align: center; }

        /* Keperluan Box */
        .keperluan-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 1rem;
            margin: 1rem 0;
            font-style: italic;
            font-weight: 500;
            text-align: center;
        }
        @media print {
            .keperluan-box {
                background-color: #f0f0f0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* Tanda Tangan */
        .ttd-wrapper {
            margin-top: 3rem;
            display: flex;
            justify-content: flex-end;
            text-align: center;
        }
        .ttd-box {
            width: 250px;
        }
        .ttd-space {
            height: 80px;
        }

        /* Print Utilities */
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <!-- Kop Surat -->
        <div class="kop-wrapper">
            @php
                $logo = $settings['logo_surat'] ?? ($settings['app_logo_sidebar'] ?? null);
                $logoUrl = $logo ? asset('uploads/' . $logo) : null;
            @endphp

            @if($logoUrl)
            <div class="kop-logo">
                <img src="{{ $logoUrl }}" alt="Logo">
            </div>
            @endif

            <div class="kop-text text-center">
                <h2 class="uppercase">RUKUN TETANGGA {{ str_replace('RT ', '', $settings['nama_rt'] ?? 'RT 05') }} RUKUN WARGA {{ str_replace('RW ', '', $settings['nama_rw'] ?? 'RW 02') }}</h2>
                <h3 class="uppercase">{{ strtoupper($settings['nama_kelurahan'] ?? 'KELURAHAN CONTOH') }} {{ strtoupper($settings['nama_kecamatan'] ?? 'KECAMATAN SAMPEL') }}</h3>
                <p>Sekretariat: {{ $settings['alamat_sekretariat'] ?? 'Jl. Mawar No. 12, Kota Contoh' }}</p>
            </div>

            @if($logoUrl)
            <!-- Spacer for symmetry -->
            <div style="width: {{ $settings['logo_size'] ?? '80' }}px;"></div>
            @endif
        </div>

        <!-- Header Surat -->
        <div class="surat-header">
            <h2 class="uppercase font-bold">
                @if($surat->tipe == 'publik')
                    {{ $surat->jenis == 'undangan' ? 'SURAT UNDANGAN' : 'PEMBERITAHUAN' }}
                @else
                    SURAT PENGANTAR
                @endif
            </h2>
            <p>Nomor: {{ $surat->nomor_surat }}</p>
        </div>

        <!-- Isi Surat -->
        <div class="text-justify">
            @if($surat->tipe == 'publik')
                <!-- Public Letter Content -->
                @if($surat->subjek)
                <div class="mb-4 font-bold">
                    <p>Perihal: {{ $surat->subjek }}</p>
                </div>
                @endif

                <p>Kepada Yth,</p>
                <p class="font-bold">Bapak/Ibu Warga {{ $settings['nama_rt'] ?? 'RT 05' }} {{ $settings['nama_rw'] ?? 'RW 02' }}</p>
                <p class="mb-4">Di Tempat</p>

                <p class="mb-4">{{ $surat->keperluan }}</p>

                @if($surat->jenis == 'undangan' && $surat->waktu_acara)
                <div class="ml-4 mb-4">
                    <p>Adapun acara tersebut akan dilaksanakan pada:</p>
                    <table class="data-table mt-2">
                        <tr>
                            <td class="col-label">Hari/Tanggal</td>
                            <td class="col-separator">:</td>
                            <td>{{ $surat->waktu_acara->isoFormat('dddd, D MMMM Y') }}</td>
                        </tr>
                        <tr>
                            <td class="col-label">Waktu</td>
                            <td class="col-separator">:</td>
                            <td>{{ $surat->waktu_acara->format('H:i') }} WIB - Selesai</td>
                        </tr>
                        <tr>
                            <td class="col-label">Tempat</td>
                            <td class="col-separator">:</td>
                            <td>{{ $surat->tempat_acara ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                @endif

                <p>Demikian surat ini kami sampaikan, atas perhatian dan kehadirannya kami ucapkan terima kasih.</p>

            @else
                <!-- Personal Letter Content -->
                <p class="mb-4">Yang bertanda tangan di bawah ini {{ $settings['jabatan_penandatangan'] ?? 'Ketua RT 05 RW 02' }} {{ $settings['nama_kelurahan'] ?? 'Kelurahan Contoh' }}, {{ $settings['nama_kecamatan'] ?? 'Kecamatan Sampel' }}, dengan ini menerangkan bahwa:</p>

                <table class="data-table mb-4">
                    <tr>
                        <td class="col-label">Nama Lengkap</td>
                        <td class="col-separator">:</td>
                        <td><strong>{{ strtoupper($surat->warga?->nama ?? 'WARGA DIHAPUS') }}</strong></td>
                    </tr>
                    <tr>
                        <td class="col-label">NIK</td>
                        <td class="col-separator">:</td>
                        <td>{{ $surat->warga?->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="col-label">Tempat/Tgl Lahir</td>
                        <td class="col-separator">:</td>
                        <td>{{ $surat->warga?->tempat_lahir ?? '-' }}, {{ $surat->warga?->tanggal_lahir ? $surat->warga->tanggal_lahir->isoFormat('D MMMM Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="col-label">Jenis Kelamin</td>
                        <td class="col-separator">:</td>
                        <td>{{ ($surat->warga?->jenis_kelamin ?? '-') == 'L' ? 'Laki-laki' : (($surat->warga?->jenis_kelamin ?? '-') == 'P' ? 'Perempuan' : '-') }}</td>
                    </tr>
                    <tr>
                        <td class="col-label">Pekerjaan</td>
                        <td class="col-separator">:</td>
                        <td>{{ $surat->warga?->pekerjaan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="col-label">Alamat</td>
                        <td class="col-separator">:</td>
                        <td>{{ $surat->warga?->alamat_ktp ?? '-' }}</td>
                    </tr>
                </table>

                <p>Orang tersebut diatas, adalah benar-benar warga kami dan berdomisili di lingkungan {{ $settings['nama_rt'] ?? 'RT 05' }} {{ $settings['nama_rw'] ?? 'RW 02' }} {{ $settings['nama_kelurahan'] ?? 'Kelurahan Contoh' }}. Surat pengantar ini diberikan untuk keperluan:</p>

                <div class="keperluan-box">
                    "{{ $surat->keperluan }}"
                </div>

                <p>Demikian surat pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
            @endif
        </div>

        <!-- Tanda Tangan -->
        @php
            $penandatangan = $surat->penandatangan ?? 'ketua';
        @endphp

        @if($penandatangan == 'keduanya')
        <!-- Dua Tanda Tangan (Ketua RT & Wakil RT) -->
        <div style="margin-top: 3rem; display: flex; justify-content: space-between;">
            <div style="width: 45%; text-align: center;">
                <p>Mengetahui,</p>
                <p>{{ $settings['jabatan_wakil_rt'] ?? 'Wakil Ketua RT' }}</p>
                <div class="ttd-space"></div>
                <p class="font-bold underline">{{ strtoupper($settings['nama_wakil_rt'] ?? 'WAKIL RT') }}</p>
            </div>
            <div style="width: 45%; text-align: center;">
                <p>{{ $settings['nama_kota'] ?? 'Kota Contoh' }}, {{ $surat->tanggal_surat ? $surat->tanggal_surat->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y') }}</p>
                <p>{{ $settings['jabatan_penandatangan'] ?? 'Ketua RT' }}</p>
                <div class="ttd-space"></div>
                <p class="font-bold underline">{{ strtoupper($settings['nama_penandatangan'] ?? 'KETUA RT') }}</p>
            </div>
        </div>
        @elseif($penandatangan == 'wakil')
        <!-- Tanda Tangan Wakil RT -->
        <div class="ttd-wrapper">
            <div class="ttd-box">
                <p>{{ $settings['nama_kota'] ?? 'Kota Contoh' }}, {{ $surat->tanggal_surat ? $surat->tanggal_surat->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y') }}</p>
                <p>{{ $settings['jabatan_wakil_rt'] ?? 'Wakil Ketua RT' }}</p>
                <div class="ttd-space"></div>
                <p class="font-bold underline">{{ strtoupper($settings['nama_wakil_rt'] ?? 'WAKIL RT') }}</p>
            </div>
        </div>
        @else
        <!-- Tanda Tangan Ketua RT (Default) -->
        <div class="ttd-wrapper">
            <div class="ttd-box">
                <p>{{ $settings['nama_kota'] ?? 'Kota Contoh' }}, {{ $surat->tanggal_surat ? $surat->tanggal_surat->isoFormat('D MMMM Y') : now()->isoFormat('D MMMM Y') }}</p>
                <p>{{ $settings['jabatan_penandatangan'] ?? 'Ketua RT' }}</p>
                <div class="ttd-space"></div>
                <p class="font-bold underline">{{ strtoupper($settings['nama_penandatangan'] ?? 'KETUA RT') }}</p>
            </div>
        </div>
        @endif
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
        window.addEventListener('afterprint', function() {
            window.close();
        });
    </script>
</body>
</html>
