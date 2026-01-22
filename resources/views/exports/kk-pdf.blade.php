<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Kartu Keluarga</title>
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
            background-color: #10b981;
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
        <h1>DATA KARTU KELUARGA RT {{ $rt }} / RW {{ $rw }}</h1>
        @if($lokasi)
        <p>{{ $lokasi }}</p>
        @endif
        <p>Diekspor pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. KK</th>
                <th>Kepala Keluarga</th>
                <th>Alamat</th>
                <th>RT/RW</th>
                <th>Kelurahan</th>
                <th>Kecamatan</th>
                <th>Anggota</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kartuKeluarga as $index => $kk)
            @php
                $kepala = $kk->anggota->where('is_kepala_keluarga', true)->first();
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $kk->no_kk }}</td>
                <td>{{ $kepala->nama_lengkap ?? '-' }}</td>
                <td>{{ $kk->alamat }}</td>
                <td class="text-center">{{ $kk->rt }}/{{ $kk->rw }}</td>
                <td>{{ $kk->kelurahan }}</td>
                <td>{{ $kk->kecamatan }}</td>
                <td class="text-center">{{ $kk->anggota->count() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total: {{ $kartuKeluarga->count() }} Kartu Keluarga
    </div>
</body>
</html>
