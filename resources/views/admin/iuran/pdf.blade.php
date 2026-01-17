<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Iuran {{ $periode }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 14px;
            font-weight: normal;
            color: #555;
        }
        .header p {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
        .summary {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 8px;
        }
        .summary-item .label {
            font-size: 9px;
            color: #666;
            margin-bottom: 3px;
        }
        .summary-item .value {
            font-size: 12px;
            font-weight: bold;
        }
        .summary-item .value.green { color: #22c55e; }
        .summary-item .value.red { color: #ef4444; }
        .summary-item .value.blue { color: #3b82f6; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #4a5568;
            color: white;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        .status-lunas {
            color: #22c55e;
            font-weight: bold;
        }
        .status-belum {
            color: #ef4444;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #666;
        }
        .footer-grid {
            display: table;
            width: 100%;
        }
        .footer-left, .footer-right {
            display: table-cell;
            width: 50%;
        }
        .footer-right {
            text-align: right;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        @if(isset($settings['organization_name']))
            <h1>{{ $settings['organization_name'] }}</h1>
        @else
            <h1>Laporan Iuran RT</h1>
        @endif
        <h2>Laporan Iuran {{ $jenisNama ? '- ' . $jenisNama : '' }}</h2>
        <p>Periode: {{ $periode }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total Data</div>
                <div class="value">{{ $totalData }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Sudah Lunas</div>
                <div class="value green">{{ $totalLunas }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Belum Bayar</div>
                <div class="value red">{{ $totalBelum }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Pemasukan</div>
                <div class="value blue">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">No. KK</th>
                <th style="width: 20%;">Kepala Keluarga</th>
                <th style="width: 15%;">Jenis Iuran</th>
                <th style="width: 12%;">Nominal</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 12%;">Tgl Bayar</th>
                <th style="width: 11%;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kartuKeluarga->no_kk ?? '-' }}</td>
                <td>{{ $item->kartuKeluarga->kepalaKeluarga->nama ?? '-' }}</td>
                <td>{{ $item->jenisIuran->nama ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                <td class="{{ $item->status === 'lunas' ? 'status-lunas' : 'status-belum' }}">
                    {{ $item->status === 'lunas' ? 'Lunas' : 'Belum Bayar' }}
                </td>
                <td>{{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                <td>{{ $item->catatan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-grid">
            <div class="footer-left">
                Dicetak pada: {{ $generatedAt }}
            </div>
            <div class="footer-right">
                Halaman 1
            </div>
        </div>
    </div>
</body>
</html>
