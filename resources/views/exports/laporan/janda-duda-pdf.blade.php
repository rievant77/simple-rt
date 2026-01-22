<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Janda/Duda</title>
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
            background-color: #7c3aed;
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
        .badge-cerai-hidup { background-color: #fef3c7; color: #92400e; }
        .badge-cerai-mati { background-color: #fee2e2; color: #991b1b; }
        .summary-box {
            background-color: #ede9fe;
            border: 1px solid #c4b5fd;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 15px;
            text-align: center;
        }
        .summary-box .big-number {
            font-size: 24px;
            font-weight: bold;
            color: #6d28d9;
        }
        .summary-box .label {
            font-size: 11px;
            color: #5b21b6;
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
        <h1>DATA JANDA / DUDA</h1>
        <p>RT {{ $rt }} / RW {{ $rw }} @if($lokasi) - {{ $lokasi }} @endif</p>
        <p>Diekspor pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <div class="big-number">{{ $warga->count() }}</div>
        <div class="label">Total Janda/Duda Terdaftar</div>
    </div>

    <div class="info-text">
        Data ini mencakup warga dengan status Cerai Hidup dan Cerai Mati.
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Usia</th>
                <th>Status</th>
                <th>No. KK</th>
                <th>Alamat</th>
                <th>No. HP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($warga as $index => $w)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $w->nik }}</td>
                <td>{{ $w->nama_lengkap }}</td>
                <td class="text-center">
                    <span class="badge {{ $w->jenis_kelamin == 'L' ? 'badge-male' : 'badge-female' }}">
                        {{ $w->jenis_kelamin }}
                    </span>
                </td>
                <td class="text-center">{{ $w->usia }} th</td>
                <td class="text-center">
                    @php
                        $statusClass = $w->status_kawin == 'cerai_hidup' ? 'badge-cerai-hidup' : 'badge-cerai-mati';
                    @endphp
                    <span class="badge {{ $statusClass }}">
                        {{ ucwords(str_replace('_', ' ', $w->status_kawin)) }}
                    </span>
                </td>
                <td>{{ $w->kartuKeluarga->no_kk ?? '-' }}</td>
                <td>{{ $w->kartuKeluarga->alamat ?? '-' }}</td>
                <td>{{ $w->no_hp ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total: {{ $warga->count() }} orang | Dokumen ini digenerate secara otomatis
    </div>
</body>
</html>
