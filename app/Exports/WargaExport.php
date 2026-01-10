<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WargaExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Warga::with('kartuKeluarga')->orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            'NIK',
            'Nama',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Status Kawin',
            'Alamat KTP',
            'No HP',
            'No KK',
            'Status Tinggal',
            'Pekerjaan',
            'Status Pekerjaan',
            'Penghasilan',
            'Tanggungan',
            'Kepemilikan Rumah',
            'Disabilitas',
            'Janda/Duda',
            'Kondisi Khusus',
        ];
    }

    public function map($warga): array
    {
        return [
            $warga->nik,
            $warga->nama,
            $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            $warga->tempat_lahir,
            $warga->tanggal_lahir->format('Y-m-d'),
            ucfirst(str_replace('_', ' ', $warga->status_kawin)),
            $warga->alamat_ktp,
            $warga->no_hp,
            $warga->kartuKeluarga->no_kk ?? '-',
            ucfirst($warga->status_tinggal),
            $warga->pekerjaan,
            $warga->status_pekerjaan,
            $warga->penghasilan,
            $warga->tanggungan,
            $warga->kepemilikan_rumah,
            $warga->is_disabilitas ? 'Ya' : 'Tidak',
            $warga->is_janda_duda ? 'Ya' : 'Tidak',
            $warga->kondisi_khusus,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
