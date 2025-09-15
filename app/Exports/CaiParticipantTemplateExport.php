<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CaiParticipantTemplateExport implements FromArray, WithHeadings, WithStyles
{
  private $headers;
  private $data;

  public function __construct($headers, $data)
  {
    $this->headers = $headers;
    $this->data = $data;
  }

  public function array(): array
  {
    return $this->data;
  }

  public function headings(): array
  {
    return $this->headers;
  }

  public function styles(Worksheet $sheet)
  {
    return [
      // Style untuk header
      1 => [
        'font' => [
          'bold' => true,
          'color' => ['rgb' => 'FFFFFF']
        ],
        'fill' => [
          'fillType' => Fill::FILL_SOLID,
          'color' => ['rgb' => '4F46E5']
        ],
        'alignment' => [
          'horizontal' => Alignment::HORIZONTAL_CENTER,
          'vertical' => Alignment::VERTICAL_CENTER
        ]
      ],
      // Style untuk data
      'A:C' => [
        'alignment' => [
          'vertical' => Alignment::VERTICAL_CENTER
        ]
      ]
    ];
  }
}