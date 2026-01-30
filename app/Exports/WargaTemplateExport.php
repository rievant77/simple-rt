<?php

namespace App\Exports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class WargaTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new WargaTemplateMainSheet(),
            new WargaTemplateKkSheet(),
        ];
    }
}

/**
 * Main sheet for Warga template
 */
class WargaTemplateMainSheet extends StringValueBinder implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithColumnFormatting, WithCustomValueBinder, WithEvents
{
    public function bindValue(Cell $cell, $value)
    {
        // Force NIK (column A) and No KK (column J) to be explicit strings
        $column = $cell->getColumn();
        if (in_array($column, ['A', 'J']) && $cell->getRow() > 1) {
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
                'Islam',
                'Jl. Contoh No. 123',
                '08123456789',
                '3201010101000001',
                'kepala',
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
                'Islam',
                'Jl. Contoh No. 123',
                '08234567890',
                '3201010101000001',
                'istri',
                'tetap',
                'Pelajar/Mahasiswa',
                'tidak_tetap',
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
            'NIK',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Status Kawin',
            'Agama',
            'Alamat KTP',
            'No HP',
            'No KK',
            'Hubungan Keluarga',
            'Status Tinggal',
            'Pekerjaan',
            'Status Pekerjaan',
            'Penghasilan',
            'Jumlah Tanggungan',
            'Status Rumah',
            'Disabilitas',
            'Janda/Duda',
            'Kondisi Khusus',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,  // NIK
            'B' => 25,  // Nama
            'C' => 15,  // Jenis Kelamin
            'D' => 15,  // Tempat Lahir
            'E' => 15,  // Tanggal Lahir
            'F' => 15,  // Status Kawin
            'G' => 12,  // Agama
            'H' => 30,  // Alamat KTP
            'I' => 15,  // No HP
            'J' => 20,  // No KK
            'K' => 18,  // Hubungan Keluarga
            'L' => 15,  // Status Tinggal
            'M' => 25,  // Pekerjaan
            'N' => 18,  // Status Pekerjaan
            'O' => 22,  // Penghasilan
            'P' => 18,  // Tanggungan
            'Q' => 18,  // Status Rumah
            'R' => 12,  // Disabilitas
            'S' => 12,  // Janda/Duda
            'T' => 15,  // Kondisi Khusus
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:T1')->applyFromArray([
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
        $sheet->getStyle('A2:T3')->applyFromArray([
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
        $sheet->getRowDimension(1)->setRowHeight(30);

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
            'J' => NumberFormat::FORMAT_TEXT, // No KK sebagai teks
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $maxRow = 1000; // Apply validation for up to 1000 rows

                // Dropdown for Jenis Kelamin (Column C)
                $this->setDropdownValidation($sheet, 'C', 2, $maxRow, '"L,P"', 'Jenis Kelamin', 'Pilih L (Laki-laki) atau P (Perempuan)');

                // Dropdown for Status Kawin (Column F)
                $this->setDropdownValidation($sheet, 'F', 2, $maxRow, '"belum_kawin,kawin,cerai_hidup,cerai_mati"', 'Status Kawin', 'Pilih status perkawinan');

                // Dropdown for Agama (Column G)
                $this->setDropdownValidation($sheet, 'G', 2, $maxRow, '"Islam,Kristen,Katolik,Hindu,Buddha,Konghucu"', 'Agama', 'Pilih agama');

                // Dropdown for Hubungan Keluarga (Column K)
                $this->setDropdownValidation($sheet, 'K', 2, $maxRow, '"kepala,istri,anak,menantu,cucu,orang_tua,lainnya"', 'Hubungan Keluarga', 'Pilih hubungan dalam KK');

                // Dropdown for Status Tinggal (Column L)
                $this->setDropdownValidation($sheet, 'L', 2, $maxRow, '"tetap,kontrak"', 'Status Tinggal', 'Pilih status tinggal');

                // Dropdown for Status Pekerjaan (Column N)
                $this->setDropdownValidation($sheet, 'N', 2, $maxRow, '"tetap,tidak_tetap,pengangguran"', 'Status Pekerjaan', 'Pilih status pekerjaan');

                // Dropdown for Penghasilan (Column O)
                $this->setDropdownValidation($sheet, 'O', 2, $maxRow, '"<500000,500000-1000000,1000000-2500000,>2500000"', 'Penghasilan', 'Pilih rentang penghasilan');

                // Dropdown for Status Rumah (Column Q)
                $this->setDropdownValidation($sheet, 'Q', 2, $maxRow, '"milik_sendiri,milik_orang_tua,sewa,dinas,menumpang"', 'Status Rumah', 'Pilih status kepemilikan rumah');

                // Dropdown for Disabilitas (Column R)
                $this->setDropdownValidation($sheet, 'R', 2, $maxRow, '"Ya,Tidak"', 'Disabilitas', 'Pilih Ya atau Tidak');

                // Dropdown for Janda/Duda (Column S)
                $this->setDropdownValidation($sheet, 'S', 2, $maxRow, '"Ya,Tidak"', 'Janda/Duda', 'Pilih Ya atau Tidak');

                // Dropdown for Kondisi Khusus (Column T)
                $this->setDropdownValidation($sheet, 'T', 2, $maxRow, '"sehat,hamil,menyusui,sakit_kronis"', 'Kondisi Khusus', 'Pilih kondisi kesehatan');

                // Dropdown for No KK from Data KK sheet (Column J)
                $kkCount = KartuKeluarga::count();
                if ($kkCount > 0) {
                    $this->setDropdownValidation($sheet, 'J', 2, $maxRow, "'Data KK'!\$A\$2:\$A\$" . ($kkCount + 1), 'No KK', 'Pilih No KK atau ketik manual', false);
                }
            },
        ];
    }

    /**
     * Set dropdown validation for a column range
     */
    private function setDropdownValidation(Worksheet $sheet, string $column, int $startRow, int $endRow, string $formula, string $title, string $prompt, bool $isInline = true): void
    {
        $validation = $sheet->getCell($column . $startRow)->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Error');
        $validation->setError('Nilai tidak ada dalam daftar.');
        $validation->setPromptTitle($title);
        $validation->setPrompt($prompt);
        $validation->setFormula1($formula);
        $validation->setSqref($column . $startRow . ':' . $column . $endRow);
    }
}

/**
 * Sheet for KK Data reference
 */
class WargaTemplateKkSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithColumnFormatting
{
    public function array(): array
    {
        $kkList = KartuKeluarga::select('no_kk', 'alamat')
            ->orderBy('no_kk')
            ->get()
            ->map(function ($kk) {
                return [$kk->no_kk, $kk->alamat];
            })
            ->toArray();

        return $kkList;
    }

    public function headings(): array
    {
        return ['No KK', 'Alamat'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 50,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10B981'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        return [];
    }

    public function title(): string
    {
        return 'Data KK';
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
        ];
    }
}
