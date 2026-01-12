<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} - Daftar Hadir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            padding: 20mm;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 11pt;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 4px 8px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 11pt;
        }

        td {
            height: {{ $tinggi_baris }}px;
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-box {
            text-align: center;
            width: 200px;
        }

        .ttd-box .tanggal {
            font-size: 10pt;
            margin-bottom: 60px;
        }

        .ttd-box .nama {
            font-size: 10pt;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        @media print {
            body {
                padding: 15mm;
            }

            @page {
                size: A4;
                margin: 0;
            }
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .print-btn:hover {
            background: #4f46e5;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $judul }}</h1>
        @if($tanggal || $tempat)
        <p>
            @if($tanggal)Tanggal: {{ $tanggal }}@endif
            @if($tanggal && $tempat) | @endif
            @if($tempat)Tempat: {{ $tempat }}@endif
        </p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                @foreach($kolom as $kol)
                <th style="width: {{ $kol['lebar'] }}%">{{ $kol['nama'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @for($i = 1; $i <= $jumlah_baris; $i++)
            <tr>
                @foreach($kolom as $index => $kol)
                <td>
                    @if($index === 0 && str_contains(strtolower($kol['nama']), 'no'))
                        {{ $i }}
                    @endif
                </td>
                @endforeach
            </tr>
            @endfor
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        }
        window.addEventListener('afterprint', function() {
            window.close();
        });
    </script>
</body>
</html>
