<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class WargaTemplateExport extends StringValueBinder implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithColumnFormatting, WithCustomValueBinder
{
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
    public function array(): array
    {
        return [
            [
                '3201010101000001',
                'Budi Santoso',
                'L',
                'Jakarta',
                '1990-01-15',
                'kawin',
                'Jl. Contoh No. 123',
                '08123456789',
                '3201010101000001',
                'tetap',
                'Karyawan Swasta',
                'tetap',
                '1000000-2500000',
                2,
                'milik_sendiri',
                'Tidak',
                'Tidak',
                'sehat',
            ],
            [
                '3201010101000002',
                'Siti Aminah',
                'P',
                'Bandung',
                '1995-06-20',
                'belum_kawin',
                'Jl. Contoh No. 123',
                '08234567890',
                '3201010101000001',
                'tetap',
                'Pelajar/Mahasiswa',
                'pelajar',
                '<500000',
                0,
                'milik_orang_tua',
                'Tidak',
                'Tidak',
                'sehat',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'NIK (16 digit)',
            'Nama Lengkap',
            'Jenis Kelamin (L/P)',
            'Tempat Lahir',
            'Tanggal Lahir (YYYY-MM-DD)',
            'Status Kawin (belum_kawin/kawin/cerai_hidup/cerai_mati)',
            'Alamat KTP',
            'No HP',
            'No KK (16 digit)',
            'Status Tinggal (tetap/kontrak)',
            'Pekerjaan',
            'Status Pekerjaan (tetap/tidak_tetap/pengangguran/pelajar)',
            'Penghasilan (<500000/500000-1000000/1000000-2500000/>2500000)',
            'Jumlah Tanggungan',
            'Status Rumah (milik_sendiri/milik_orang_tua/sewa/dinas/menumpang)',
            'Disabilitas (Ya/Tidak)',
            'Janda/Duda (Ya/Tidak)',
            'Kondisi Khusus (sehat/hamil/menyusui/sakit_kronis)',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,  // NIK
            'B' => 25,  // Nama
            'C' => 20,  // Jenis Kelamin
            'D' => 15,  // Tempat Lahir
            'E' => 28,  // Tanggal Lahir
            'F' => 50,  // Status Kawin
            'G' => 30,  // Alamat KTP
            'H' => 15,  // No HP
            'I' => 20,  // No KK
            'J' => 28,  // Status Tinggal
            'K' => 25,  // Pekerjaan
            'L' => 50,  // Status Pekerjaan
            'M' => 55,  // Penghasilan
            'N' => 18,  // Tanggungan
            'O' => 55,  // Status Rumah
            'P' => 18,  // Disabilitas
            'Q' => 20,  // Janda/Duda
            'R' => 45,  // Kondisi Khusus
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2563EB'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Data rows style
        $sheet->getStyle('A2:R3')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F3F4F6'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D1D5DB'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Set row height for header
        $sheet->getRowDimension(1)->setRowHeight(40);

        return [];
    }

    public function title(): string
    {
        return 'Template Import Warga';
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT, // NIK sebagai teks
            'I' => NumberFormat::FORMAT_TEXT, // No KK sebagai teks
        ];
    }
}
