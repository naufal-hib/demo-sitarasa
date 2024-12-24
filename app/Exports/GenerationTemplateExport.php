<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class GenerationTemplateExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithColumnFormatting
{
    public function collection()
    {
        // Contoh data dummy
        return collect([
            [
                'Contoh Pengisian',
                '01/01/2000',
                'L',
                'Utara 2',
                'Badongan',
                'Usman',
                'Kerja',
                'Freelance',
                '628123456789'
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'nama',
            'tanggal_lahir',
            'jenis_kelamin',
            'desa',
            'kelompok',
            'jenjang',
            'status',
            'keterangan_status',
            'no_hp'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Styling header untuk semua kolom
        $sheet->getStyle('1:1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => Color::COLOR_WHITE]
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => '4472C4']
            ]
        ]);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 15,
            'C' => 15,
            'D' => 20,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 35,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_DATE_DDMMYYYY, // Format tanggal
            'I' => NumberFormat::FORMAT_TEXT // Memastikan No HP tetap sebagai teks
        ];
    }
}
