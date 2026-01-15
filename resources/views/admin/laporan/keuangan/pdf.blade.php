<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan {{ $summary['bulan_label'] }} {{ $summary['tahun'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: bold; background: #f0f0f0; padding: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-box { display: inline-block; width: 30%; padding: 15px; margin-right: 2%; background: #f9f9f9; border: 1px solid #ddd; text-align: center; }
        .summary-box h3 { margin: 0; font-size: 18px; }
        .summary-box p { margin: 5px 0 0; color: #666; font-size: 11px; }
        .income { border-left: 4px solid #22c55e; }
        .expense { border-left: 4px solid #ef4444; }
        .balance { border-left: 4px solid #3b82f6; }
        .footer { margin-top: 40px; text-align: right; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $settings['app_name'] ?? 'Simple RT' }}</h1>
        <p>{{ $settings['alamat_rt'] ?? '' }}</p>
        <h2 style="margin-top: 20px;">LAPORAN KEUANGAN</h2>
        <p>Periode: {{ $summary['bulan_label'] }} {{ $summary['tahun'] }}</p>
    </div>

    <div class="section">
        <div class="section-title">RINGKASAN</div>
        <div style="overflow: hidden;">
            <div class="summary-box income">
                <h3>Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</h3>
                <p>Total Pemasukan</p>
            </div>
            <div class="summary-box expense">
                <h3>Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</h3>
                <p>Total Pengeluaran</p>
            </div>
            <div class="summary-box balance">
                <h3>Rp {{ number_format($summary['saldo'], 0, ',', '.') }}</h3>
                <p>Saldo</p>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">DETAIL PEMASUKAN</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama KK</th>
                    <th>Jenis Iuran</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemasukan_detail as $i => $item)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $item->kartuKeluarga->kepalaKeluarga->nama ?? 'N/A' }}</td>
                        <td>{{ $item->jenisIuran->nama ?? 'N/A' }}</td>
                        <td class="text-right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data pemasukan</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Total Pemasukan</th>
                    <th class="text-right">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="section">
        <div class="section-title">DETAIL PENGELUARAN</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengeluaran_detail as $i => $item)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->kategori ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data pengeluaran</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Total Pengeluaran</th>
                    <th class="text-right">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    @if($tunggakan['total_kk_tunggakan'] > 0)
    <div class="section">
        <div class="section-title">TUNGGAKAN BULAN INI</div>
        <p>Terdapat {{ $tunggakan['total_kk_tunggakan'] }} KK dengan total tunggakan Rp {{ number_format($tunggakan['total_nominal'], 0, ',', '.') }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Dicetak pada: {{ $generated_at }}</p>
    </div>
</body>
</html>
