<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Ronda - {{ $ronda->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }
        .container {
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .header h2 {
            font-size: 12pt;
            font-weight: normal;
        }
        .schedule-row {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .schedule-col {
            display: table-cell;
            width: 25%;
            padding: 3px;
            vertical-align: top;
        }
        .schedule-col-3 {
            display: table-cell;
            width: 33.33%;
            padding: 3px;
            vertical-align: top;
        }
        .day-box {
            border: 1px solid #000;
            min-height: 150px;
        }
        .day-header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 6px;
            font-weight: bold;
            font-size: 10pt;
        }
        .day-content {
            padding: 8px;
        }
        .member-row {
            padding: 2px 0;
            font-size: 10pt;
        }
        .member-num {
            color: #c00;
            font-weight: bold;
            display: inline-block;
            width: 18px;
        }
        .footer {
            margin-top: 25px;
            text-align: right;
        }
        .footer .date {
            margin-bottom: 40px;
            font-size: 10pt;
        }
        .footer .sign {
            display: inline-block;
            text-align: center;
        }
        .footer .sign-line {
            border-top: 1px solid #000;
            width: 150px;
            margin-top: 45px;
            margin-bottom: 5px;
        }
        .footer .sign-name {
            font-size: 10pt;
        }
    </style>
</head>
<body>
    @php
        $namaRt = $settings['nama_rt'] ?? 'RT 03';
        $namaRw = $settings['nama_rw'] ?? 'RW 03';
        $kelurahan = $settings['nama_kelurahan'] ?? 'Kelurahan';
        $namaPenandatangan = $settings['nama_penandatangan'] ?? '';
    @endphp

    <div class="container">
        <div class="header">
            <h1>JADWAL RONDA {{ strtoupper($namaRt) }} {{ strtoupper($namaRw) }}</h1>
            <h2>{{ strtoupper($kelurahan) }}</h2>
        </div>

        <div class="schedule-row">
            @foreach(['senin', 'selasa', 'rabu', 'kamis'] as $hari)
                <div class="schedule-col">
                    <div class="day-box">
                        <div class="day-header">{{ \App\Models\JadwalRonda::labelHariMalam($hari) }}</div>
                        <div class="day-content">
                            @foreach($jadwalPerHari[$hari] as $anggota)
                                <div class="member-row">
                                    <span class="member-num">{{ $anggota->urutan }}</span>
                                    {{ $anggota->nama_display }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="schedule-row">
            @foreach(['jumat', 'sabtu', 'minggu'] as $hari)
                <div class="schedule-col-3">
                    <div class="day-box">
                        <div class="day-header">{{ \App\Models\JadwalRonda::labelHariMalam($hari) }}</div>
                        <div class="day-content">
                            @foreach($jadwalPerHari[$hari] as $anggota)
                                <div class="member-row">
                                    <span class="member-num">{{ $anggota->urutan }}</span>
                                    {{ $anggota->nama_display }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="footer">
            <div class="date">{{ $kelurahan }}, {{ now()->isoFormat('D MMMM Y') }}</div>
            <div class="sign">
                <div>Ketua {{ $namaRt }}</div>
                <div class="sign-line"></div>
                <div class="sign-name">{{ $namaPenandatangan ?: '.........................' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
