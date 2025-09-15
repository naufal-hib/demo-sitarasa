<?php

namespace App\Exports;

use App\Models\Level;
use App\Models\Generation;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyledCells;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class GenerusExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
  protected $villageId;
  protected $groupId;
  protected $user;
  protected $rowsWithHeaders = [];

  public function __construct($villageId = null, $groupId = null, $user = null)
  {
    $this->villageId = $villageId;
    $this->groupId = $groupId;
    $this->user = $user ?: Auth::user();
  }

  /**
   * @return \Illuminate\Support\Collection
   */
  public function collection()
  {
    $query = Generation::with(['group', 'village', 'level', 'status']);

    // Filter untuk admin desa - hanya bisa export data desanya
    if ($this->user && $this->user->roles->pluck('name')->contains('admindesa') && $this->user->village_id) {
      $query->where('village_id', $this->user->village_id);
    }
    // Filter berdasarkan village_id jika ada
    elseif ($this->villageId) {
      $query->where('village_id', $this->villageId);
    }

    // Filter berdasarkan group_id jika ada
    if ($this->groupId) {
      $query->where('group_id', $this->groupId);
    }

    // Get all data
    $generations = $query->get();

    // Get levels in order
    $levels = Level::orderBy('id')->get();

    // Group by level
    $groupedByLevel = collect();
    $currentRow = 1; // Start at row 1 (headings will be at row 1)

    foreach ($levels as $level) {
      $generationsForLevel = $generations->where('level_id', $level->id);

      // Skip levels with no data
      if ($generationsForLevel->isEmpty()) {
        continue;
      }

      // Add level header row
      $currentRow++;
      $this->rowsWithHeaders[$currentRow] = $level->level;

      $levelHeader = collect(['', '', '', '', '', '', $level->level, '', '', '', '']);
      $groupedByLevel->push($levelHeader);

      // Add generations for this level, sorted by group then by name
      foreach ($generationsForLevel->sortBy('group.group')->sortBy('name') as $generation) {
        $currentRow++;
        $groupedByLevel->push($generation);
      }

      // Add empty row after each level
      $currentRow++;
      $groupedByLevel->push(collect(['', '', '', '', '', '', '', '', '', '', '']));
    }

    return $groupedByLevel;
  }

  /**
   * @return array
   */
  public function headings(): array
  {
    return [
      'NIG',
      'Nama',
      'Tanggal Lahir',
      'Umur',
      'Jenis Kelamin',
      'Desa',
      'Kelompok',
      'Jenjang',
      'Status',
      'Keterangan Status',
      'Nomor WhatsApp'
    ];
  }

  /**
   * @param mixed $row
   * @return array
   */
  public function map($row): array
  {
    // If this is a level header row or empty row
    if ($row instanceof \Illuminate\Support\Collection) {
      return $row->toArray();
    }

    // For regular data rows
    return [
      $row->NIG,
      $row->name,
      $row->born_date->format('d/m/Y'),
      $row->age,
      $row->gender,
      $row->village->village,
      $row->group->group,
      $row->level->level,
      $row->status->status,
      $row->status->ket_status ?: '-',
      $row->whatsapp ? "'" . $row->whatsapp : '-'
    ];
  }

  /**
   * @return array
   */
  public function columnFormats(): array
  {
    return [
      'K' => NumberFormat::FORMAT_TEXT, // Kolom WhatsApp (kolom ke-11)
    ];
  }

  /**
   * @param \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet
   * @return array
   */
  public function styles(Worksheet $sheet)
  {
    $styles = [
      // Style untuk header utama
      1 => [
        'font' => ['bold' => true],
        'fill' => [
          'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
          'startColor' => ['rgb' => 'C9DAF8'] // Light blue
        ]
      ],
    ];

    // Styling for level headers
    foreach ($this->rowsWithHeaders as $row => $levelName) {
      $styles[$row] = [
        'font' => ['bold' => true, 'size' => 12],
        'fill' => [
          'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
          'startColor' => ['rgb' => $this->getLevelColor($levelName)]
        ]
      ];

      // Merge cells for the level header
      $sheet->mergeCells("A{$row}:K{$row}");
      $sheet->setCellValue("A{$row}", $levelName);
      $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    }

    return $styles;
  }

  /**
   * Get color based on level
   * 
   * @param string $levelName
   * @return string
   */
  private function getLevelColor(string $levelName): string
  {
    switch ($levelName) {
      case 'Caberawit':
        return 'FFC7CE'; // Light red
      case 'Pra Remaja':
        return 'FFEB9C'; // Light yellow
      case 'Remaja':
        return 'C6EFCE'; // Light green
      case 'Usman':
        return 'B4C6E7'; // Light blue
      case 'MT':
        return 'E2EFDA'; // Light mint
      default:
        return 'D9D9D9'; // Light grey
    }
  }
}
