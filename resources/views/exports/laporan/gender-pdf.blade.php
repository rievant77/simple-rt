<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Gender</title>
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
            background-color: #0891b2;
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
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .total-row {
            background-color: #cffafe !important;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #6b7280;
        }
        .summary-cards {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-card {
            display: table-cell;
            width: 33%;
            padding: 10px;
            text-align: center;
        }
        .card-inner {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 15px;
        }
        .card-inner.blue {
            background-color: #dbeafe;
            border-color: #93c5fd;
        }
        .card-inner.pink {
            background-color: #fce7f3;
            border-color: #f9a8d4;
        }
        .big-number {
            font-size: 28px;
            font-weight: bold;
        }
        .big-number.blue { color: #1d4ed8; }
        .big-number.pink { color: #be185d; }
        .big-number.gray { color: #374151; }
        .label {
            font-size: 11px;
            color: #6b7280;
            margin-top: 5px;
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
        <h1>LAPORAN DATA JENIS KELAMIN</h1>
        <p>RT {{ $rt }} / RW {{ $rw }} @if($lokasi) - {{ $lokasi }} @endif</p>
        <p>Diekspor pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="card-inner blue">
                <div class="big-number blue">{{ $data[0]['jumlah'] }}</div>
                <div class="label">Laki-laki ({{ $data[0]['persentase'] }}%)</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="card-inner pink">
                <div class="big-number pink">{{ $data[1]['jumlah'] }}</div>
                <div class="label">Perempuan ({{ $data[1]['persentase'] }}%)</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="card-inner">
                <div class="big-number gray">{{ $total }}</div>
                <div class="label">Total Warga</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Jenis Kelamin</th>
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
