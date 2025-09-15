<?php

namespace App\Exports;

use App\Models\CaiActivity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CaiParticipantsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
  private $activity;

  public function __construct(CaiActivity $activity)
  {
    $this->activity = $activity;
  }

  public function collection()
  {
    return $this->activity->participants()
      ->orderBy('participant_id', 'asc')
      ->get();
  }

  public function headings(): array
  {
    return [
      'ID Peserta',
      'Nama Lengkap',
      'Kiriman/Dapukan',
      'Lainnya',
      'Tanggal Daftar'
    ];
  }

  public function map($participant): array
  {
    return [
      $participant->participant_id,
      $participant->name,
      $participant->origin,
      $participant->other_info ?? '',  // Update dari shirt_size ke other_info
      $participant->created_at->format('d/m/Y H:i')
    ];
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
      // Style untuk kolom ID (monospace)
      'A:A' => [
        'font' => [
          'name' => 'Courier New'
        ],
        'alignment' => [
          'horizontal' => Alignment::HORIZONTAL_CENTER,
          'vertical' => Alignment::VERTICAL_CENTER
        ]
      ],
      // Style untuk data lainnya
      'B:E' => [
        'alignment' => [
          'vertical' => Alignment::VERTICAL_CENTER
        ]
      ]
    ];
  }
}