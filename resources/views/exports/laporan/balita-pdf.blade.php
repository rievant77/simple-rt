<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Balita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #1f2937;
        }
        .header p {
            margin: 5px 0 0;
            color: #6b7280;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
        }
        th {
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
            font-size: 9px;
            text-align: center;
        }
        td {
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #6b7280;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-male { background-color: #dbeafe; color: #1d4ed8; }
        .badge-female { background-color: #fce7f3; color: #be185d; }
        .summary-box {
            background-color: #dbeafe;
            border: 1px solid #93c5fd;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 15px;
            text-align: center;
        }
        .summary-box .big-number {
            font-size: 24px;
            font-weight: bold;
            color: #1d4ed8;
        }
        .summary-box .label {
            font-size: 11px;
            color: #1e40af;
        }
        .info-text {
            background-color: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 10px;
            color: #92400e;
        }
    </style>
</head>
<body>
    @php
        $rt = $settings['nama_rt'] ?? '05';
        $rw = $settings['nama_rw'] ?? '02';
        $kelurahan = $settings['nama_kelurahan'] ?? '';
        $kecamatan = $settings['nama_kecamatan'] ?? '';
        $kota = $settings['nama_kota'] ?? '';

        $lokasi = collect([$kelurahan, $kecamatan, $kota])->filter()->implode(', ');
    @endphp

    <div class="header">
        <h1>DATA BALITA (USIA 0-5 TAHUN)</h1>
        <p>RT {{ $rt }} / RW {{ $rw }} @if($lokasi) - {{ $lokasi }} @endif</p>
        <p>Diekspor pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <div class="big-number">{{ $warga->count() }}</div>
        <div class="label">Total Balita Terdaftar</div>
    </div>

    <div class="info-text">
        Data ini dapat digunakan untuk keperluan Posyandu dan program kesehatan balita.
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Tgl Lahir</th>
                <th>Usia</th>
                <th>No. KK</th>
                <th>Nama Orang Tua/Wali</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($warga as $index => $w)
            @php
                $kepala = $w->kartuKeluarga?->anggota?->where('is_kepala_keluarga', true)->first();
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $w->nik }}</td>
                <td>{{ $w->nama_lengkap }}</td>
                <td class="text-center">
                    <span class="badge {{ $w->jenis_kelamin == 'L' ? 'badge-male' : 'badge-female' }}">
                        {{ $w->jenis_kelamin }}
                    </span>
                </td>
                <td>{{ $w->tanggal_lahir->format('d/m/Y') }}</td>
                <td class="text-center">{{ $w->usia }} th</td>
                <td>{{ $w->kartuKeluarga->no_kk ?? '-' }}</td>
                <td>{{ $kepala?->nama_lengkap ?? '-' }}</td>
                <td>{{ $w->kartuKeluarga->alamat ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total: {{ $warga->count() }} balita | Dokumen ini digenerate secara otomatis
    </div>
</body>
</html>
