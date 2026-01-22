<?php

namespace App\Exports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class KartuKeluargaExport extends StringValueBinder implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnFormatting, WithCustomValueBinder
{
    public function bindValue(Cell $cell, $value)
    {
        // Force No KK (column A) to be explicit string
        $column = $cell->getColumn();
        if ($column === 'A' && $cell->getRow() > 1) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }

    public function collection()
    {
        return KartuKeluarga::with('anggota')->orderBy('no_kk')->get();
    }

    public function headings(): array
    {
        return [
            'No. KK',
            'Kepala Keluarga',
            'Alamat',
            'RT',
            'RW',
            'Kelurahan',
            'Kecamatan',
            'Kota',
            'Jumlah Anggota',
        ];
    }

    public function map($kk): array
    {
        $kepala = $kk->anggota->where('is_kepala_keluarga', true)->first();

        return [
            (string) $kk->no_kk,
            $kepala->nama ?? '-',
            $kk->alamat,
            $kk->rt,
            $kk->rw,
            $kk->kelurahan,
            $kk->kecamatan,
            $kk->kota,
            $kk->anggota->count(),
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
            'A' => NumberFormat::FORMAT_TEXT, // No KK sebagai teks
        ];
    }
}

