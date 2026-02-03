<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Buku Kas {{ $periode }}</title>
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
        .breakdown {
            margin-bottom: 15px;
            padding: 8px 10px;
            background: #e8f5e9;
            border-radius: 3px;
            font-size: 9px;
        }
        .breakdown-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .breakdown-item {
            display: inline-block;
            margin-right: 15px;
        }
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
        .saldo-awal {
            background: #e3f2fd !important;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-green {
            color: #22c55e;
        }
        .text-red {
            color: #ef4444;
        }
        .text-blue {
            color: #3b82f6;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-green {
            background: #dcfce7;
            color: #166534;
        }
        .badge-purple {
            background: #f3e8ff;
            color: #7c3aed;
        }
        .badge-red {
            background: #fee2e2;
            color: #991b1b;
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
        .total-row {
            background: #e8f5e9 !important;
            font-weight: bold;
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
            <h1>Laporan Kas RT</h1>
        @endif
        <h2>Buku Kas Umum</h2>
        <p>Periode: {{ $periode }}</p>
        @if($sumberLabel !== 'Semua Sumber')
            <p>Filter: {{ $sumberLabel }}</p>
        @endif
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Saldo Awal</div>
                <div class="value">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Pemasukan</div>
                <div class="value green">+ Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Pengeluaran</div>
                <div class="value red">- Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Saldo Akhir</div>
                <div class="value blue">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    @if($sumberLabel === 'Semua Sumber' && count($breakdownPemasukan) > 0)
    <div class="breakdown">
        <div class="breakdown-title">Rincian Pemasukan:</div>
        @foreach($breakdownPemasukan as $item)
            <span class="breakdown-item">{{ $item['label'] }}: Rp {{ number_format($item['nominal'], 0, ',', '.') }}</span>
        @endforeach
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 13%;">Sumber</th>
                <th style="width: 35%;">Keterangan</th>
                <th style="width: 12%;">Masuk</th>
                <th style="width: 12%;">Keluar</th>
                <th style="width: 11%;">Saldo</th>
            </tr>
        </thead>
        <tbody>
            <tr class="saldo-awal">
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>Saldo Awal</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right text-blue">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
            </tr>
            @foreach($transaksiData as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['tanggal'] ? \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') : '-' }}</td>
                <td>
                    @php
                        $badgeClass = match($item['sumber'] ?? 'unknown') {
                            'iuran' => 'badge-green',
                            'denda_ronda' => 'badge-purple',
                            'pengeluaran' => 'badge-red',
                            default => '',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $item['sumber_label'] ?? '-' }}</span>
                </td>
                <td>{{ $item['keterangan'] }}</td>
                <td class="text-right text-green">
                    {{ $item['masuk'] > 0 ? 'Rp ' . number_format($item['masuk'], 0, ',', '.') : '-' }}
                </td>
                <td class="text-right text-red">
                    {{ $item['keluar'] > 0 ? 'Rp ' . number_format($item['keluar'], 0, ',', '.') : '-' }}
                </td>
                <td class="text-right text-blue">Rp {{ number_format($item['saldo'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Total</td>
                <td class="text-right text-green">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                <td class="text-right text-red">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                <td class="text-right text-blue">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-grid">
            <div class="footer-left">
                Dicetak pada: {{ $generatedAt }}
            </div>
            <div class="footer-right">
                {{ $settings['organization_name'] ?? 'RT' }}
            </div>
        </div>
    </div>
</body>
</html>
