<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Demografi Usia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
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
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 10px 12px;
        }
        th {
            background-color: #6366f1;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        td {
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .total-row {
            background-color: #e0e7ff !important;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #6b7280;
        }
        .summary-box {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .summary-box .big-number {
            font-size: 32px;
            font-weight: bold;
            color: #4f46e5;
        }
        .summary-box .label {
            font-size: 12px;
            color: #6b7280;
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
        <h1>LAPORAN DEMOGRAFI USIA</h1>
        <p>RT {{ $rt }} / RW {{ $rw }} @if($lokasi) - {{ $lokasi }} @endif</p>
        <p>Diekspor pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <div class="big-number">{{ $total }}</div>
        <div class="label">Total Warga Terdaftar</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Kategori Usia</th>
                <th style="width: 120px;">Jumlah</th>
                <th style="width: 120px;">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['kategori'] }}</td>
                <td class="text-center">{{ $item['jumlah'] }} orang</td>
                <td class="text-center">{{ $item['persentase'] }}%</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2" class="text-center">TOTAL</td>
                <td class="text-center">{{ $total }} orang</td>
                <td class="text-center">100%</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini digenerate secara otomatis oleh Sistem Informasi RT
    </div>
</body>
</html>
