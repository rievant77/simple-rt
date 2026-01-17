<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Rekap Iuran Mingguan - {{ $jenisNama }} - {{ $periode }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
        .header h1 { font-size: 16px; margin-bottom: 5px; }
        .header h2 { font-size: 14px; font-weight: normal; color: #555; }
        .header p { font-size: 10px; color: #666; margin-top: 5px; }
        .info-box {
            margin-bottom: 15px;
            padding: 10px;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 5px;
        }
        .info-box p { margin: 3px 0; }
        .summary {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .summary-grid { display: table; width: 100%; }
        .summary-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 8px;
        }
        .summary-item .label { font-size: 9px; color: #666; margin-bottom: 3px; }
        .summary-item .value { font-size: 12px; font-weight: bold; }
        .summary-item .value.green { color: #22c55e; }
        .summary-item .value.blue { color: #3b82f6; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px 6px;
            text-align: center;
            font-size: 9px;
        }
        th {
            background: #4a5568;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        th.nama { text-align: left; }
        td.nama { text-align: left; }
        tr:nth-child(even) { background: #f8f9fa; }
        .paid-full {
            background: #dcfce7 !important;
            color: #166534;
            font-weight: bold;
        }
        .paid-partial {
            background: #fef9c3 !important;
            color: #854d0e;
            font-weight: bold;
        }
        .paid-over {
            background: #dbeafe !important;
            color: #1e40af;
            font-weight: bold;
        }
        .not-paid {
            color: #9ca3af;
        }
        .text-right { text-align: right; }
        .total-row {
            background: #e5e7eb !important;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #666;
        }
        .legend {
            margin-top: 15px;
            font-size: 8px;
        }
        .legend span {
            display: inline-block;
            padding: 2px 6px;
            margin-right: 10px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="header">
        @if(isset($settings['organization_name']))
            <h1>{{ $settings['organization_name'] }}</h1>
        @else
            <h1>Rekap Iuran Mingguan</h1>
        @endif
        <h2>Rekap Iuran Mingguan - {{ $jenisNama }}</h2>
        <p>Periode: {{ $periode }}</p>
    </div>

    <div class="info-box">
        <p><strong>Jenis Iuran:</strong> {{ $jenisNama }}</p>
        <p><strong>Tarif Normal:</strong> Rp {{ number_format($tarifNormal, 0, ',', '.') }} / minggu</p>
        <p><strong>Jumlah Minggu:</strong> {{ $jumlahMinggu }} minggu</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total KK</div>
                <div class="value">{{ $totalKK }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Target Pemasukan</div>
                <div class="value">Rp {{ number_format($targetPemasukan, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Terbayar</div>
                <div class="value green">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Persentase</div>
                <div class="value blue">{{ $targetPemasukan > 0 ? round(($totalTerbayar / $targetPemasukan) * 100, 1) : 0 }}%</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">No. KK</th>
                <th class="nama" style="width: 22%;">Kepala Keluarga</th>
                @for($m = 1; $m <= $jumlahMinggu; $m++)
                    <th style="width: {{ 48 / $jumlahMinggu }}%;">M{{ $m }}</th>
                @endfor
                <th style="width: 14%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row['no_kk'] }}</td>
                <td class="nama">{{ $row['nama'] }}</td>
                @for($m = 1; $m <= $jumlahMinggu; $m++)
                    @php
                        $bayar = $row['minggu'][$m] ?? 0;
                        $class = 'not-paid';
                        $display = '-';
                        if ($bayar > 0) {
                            if ($bayar >= $tarifNormal) {
                                $class = $bayar > $tarifNormal ? 'paid-over' : 'paid-full';
                            } else {
                                $class = 'paid-partial';
                            }
                            $display = number_format($bayar / 1000, 0) . 'rb';
                        }
                    @endphp
                    <td class="{{ $class }}">{{ $display }}</td>
                @endfor
                <td class="text-right" style="font-weight: bold;">
                    Rp {{ number_format($row['total'], 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL</td>
                @for($m = 1; $m <= $jumlahMinggu; $m++)
                    <td>{{ number_format(($totalPerMinggu[$m] ?? 0) / 1000, 0) }}rb</td>
                @endfor
                <td class="text-right">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="legend">
        <strong>Keterangan:</strong>
        <span class="paid-full">Lunas ({{ number_format($tarifNormal / 1000, 0) }}rb)</span>
        <span class="paid-over">Lebih</span>
        <span class="paid-partial">Kurang</span>
        <span class="not-paid">- = Belum Bayar</span>
    </div>

    <div class="footer">
        Dicetak pada: {{ $generatedAt }}
    </div>
</body>
</html>
