<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class DptExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        $minDate = Carbon::now()->subYears(17)->format('Y-m-d');

        return Warga::where(function ($q) use ($minDate) {
            $q->whereDate('tanggal_lahir', '<=', $minDate)
                ->orWhereIn('status_kawin', ['menikah', 'janda', 'duda']);
        })->where('status_tinggal', 'tetap')
            ->orderBy('nama')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama Lengkap',
            'L/P',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Usia',
            'Status Kawin',
            'Alamat',
            'Status',
        ];
    }

    public function map($warga): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $warga->nik,
            $warga->nama,
            $warga->jenis_kelamin,
            $warga->tempat_lahir,
            $warga->tanggal_lahir->format('Y-m-d'),
            $warga->usia,
            ucfirst(str_replace('_', ' ', $warga->status_kawin)),
            $warga->alamat_ktp,
            'Memenuhi Syarat',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
