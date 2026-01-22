<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class WargaExport extends StringValueBinder implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnFormatting, WithCustomValueBinder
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

    public function bindValue(Cell $cell, $value)
    {
        // Force NIK (column A) and No KK (column I) to be explicit strings
        $column = $cell->getColumn();
        if (in_array($column, ['A', 'I']) && $cell->getRow() > 1) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }

    public function map($warga): array
    {
        return [
            (string) $warga->nik,
            $warga->nama,
            $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            $warga->tempat_lahir,
            $warga->tanggal_lahir->format('Y-m-d'),
            ucfirst(str_replace('_', ' ', $warga->status_kawin)),
            $warga->alamat_ktp,
            $warga->no_hp,
            (string) ($warga->kartuKeluarga->no_kk ?? '-'),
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

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT, // NIK sebagai teks
            'I' => NumberFormat::FORMAT_TEXT, // No KK sebagai teks
        ];
    }
}
