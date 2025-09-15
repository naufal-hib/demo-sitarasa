<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CaiDailyAttendanceExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithColumnWidths, WithStyles
{
  protected $activity;
  protected $day;
  protected $sessions;
  protected $attendanceData;

  public function __construct($activity, $day, $sessions, $attendanceData)
  {
    $this->activity = $activity;
    $this->day = $day;
    $this->sessions = $sessions;
    $this->attendanceData = $attendanceData;
  }

  public function collection()
  {
    return collect($this->attendanceData);
  }

  public function headings(): array
  {
    $headings = ['No', 'Nama', 'Kiriman/Dapukan'];

    foreach ($this->sessions as $session) {
      $headings[] = "Sesi {$session->session_number}";
    }

    $headings[] = 'Total Kehadiran';

    return $headings;
  }

  public function map($data): array
  {
    static $no = 0;
    $no++;

    $participant = $data['participant'];
    $row = [
      $no,
      $participant->name,
      $participant->origin
    ];

    $hadirCount = 0;
    $totalSessions = count($this->sessions);

    foreach ($this->sessions as $session) {
      $attendance = $data['sessions'][$session->id] ?? null;

      if ($attendance) {
        if ($attendance->status === 'hadir') {
          $row[] = 'Hadir';
          $hadirCount++;
        } else {
          $row[] = 'Izin';
        }
      } else {
        $row[] = $session->status === 'closed' ? 'Tidak Hadir' : '-';
      }
    }

    // Total Kehadiran
    $row[] = "{$hadirCount}/{$totalSessions}";

    return $row;
  }

  public function title(): string
  {
    return "Hari {$this->day}";
  }

  public function columnWidths(): array
  {
    return [
      'A' => 5,
      'B' => 30,
      'C' => 20,
    ];
  }

  public function styles(Worksheet $sheet)
  {
    return [
      1 => ['font' => ['bold' => true]],
    ];
  }
}
