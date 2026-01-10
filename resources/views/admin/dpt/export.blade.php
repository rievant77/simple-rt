<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data DPT</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 5px 0; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>DAFTAR PEMILIH TETAP (DPT)</h2>
        <h3>RT 05 RW 02 KELURAHAN CONTOH</h3>
        <p>Tanggal Export: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 20%">NIK</th>
                <th style="width: 25%">Nama Lengkap</th>
                <th style="width: 5%">L/P</th>
                <th style="width: 15%">Tempat/Tgl Lahir</th>
                <th style="width: 5%">Usia</th>
                <th style="width: 10%">Status Kawin</th>
                <th style="width: 15%">Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dpt as $index => $w)
            <tr>
                <td style="text-align: center">{{ $index + 1 }}</td>
                <td>{{ $w->nik }}</td>
                <td>{{ $w->nama }}</td>
                <td style="text-align: center">{{ $w->jenis_kelamin }}</td>
                <td>{{ $w->tempat_lahir }}, {{ $w->tanggal_lahir->format('d/m/Y') }}</td>
                <td style="text-align: center">{{ $w->usia }}</td>
                <td>{{ ucwords($w->status_kawin) }}</td>
                <td>{{ $w->alamat_ktp }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
