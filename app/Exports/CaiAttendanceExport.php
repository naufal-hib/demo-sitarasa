<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Events\AfterSheet;

class CaiAttendanceExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles, WithEvents
{
  protected $activity;
  protected $sessionsByDay;
  protected $attendanceMatrix;
  protected $headings = [];
  protected $dayHeadings = [];
  protected $sessionHeadings = [];

  public function __construct($activity, $sessionsByDay, $attendanceMatrix)
  {
    $this->activity = $activity;
    $this->sessionsByDay = $sessionsByDay;
    $this->attendanceMatrix = $attendanceMatrix;
    $this->buildHeadings();
  }

  protected function buildHeadings()
  {
    // Baris pertama
    $this->dayHeadings = ['No', 'Nama', 'Kiriman/Dapukan'];

    // Baris kedua
    $this->sessionHeadings = ['', '', ''];

    foreach ($this->sessionsByDay as $dayNumber => $daySessions) {
      // Tambahkan hari di baris pertama
      $this->dayHeadings[] = "Hari $dayNumber";

      // Tambahkan sesi di baris kedua
      foreach ($daySessions as $session) {
        $this->sessionHeadings[] = "Sesi {$session->session_number}";
      }
    }

    // Tambahkan kolom statistik di baris pertama
    $this->dayHeadings[] = 'Total Hadir';
    $this->dayHeadings[] = 'Persentase (%)';

    // Tambahkan placeholder di baris kedua
    $this->sessionHeadings[] = '';
    $this->sessionHeadings[] = '';

    // Gabungkan menjadi headings 2 baris
    $this->headings = [
      $this->dayHeadings,
      $this->sessionHeadings
    ];
  }

  // TAMBAHKAN METHOD collection() YANG HILANG
  public function collection()
  {
    return collect($this->attendanceMatrix);
  }

  public function headings(): array
  {
    return $this->headings;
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

    $totalHadir = 0;
    $totalSessions = 0;

    foreach ($this->sessionsByDay as $dayNumber => $daySessions) {
      foreach ($daySessions as $session) {
        $totalSessions++;
        $attendance = $data['attendance'][$session->id] ?? null;

        if ($attendance) {
          if ($attendance->status === 'hadir') {
            $row[] = 'Hadir';
            $totalHadir++;
          } else {
            $row[] = 'Izin';
          }
        } else {
          $row[] = $session->status === 'closed' ? 'Tidak Hadir' : '-';
        }
      }
    }

    $row[] = $totalHadir;
    $row[] = $totalSessions > 0 ? round(($totalHadir / $totalSessions) * 100, 1) : 0;

    return $row;
  }

  public function title(): string
  {
    return 'Absensi Keseluruhan';
  }

  public function styles(Worksheet $sheet)
  {
    return [
      1 => ['font' => ['bold' => true]],
      2 => ['font' => ['bold' => true]],
    ];
  }

  public function registerEvents(): array
  {
    return [
      AfterSheet::class => function (AfterSheet $event) {
        $sheet = $event->sheet;
        $highestColumn = $sheet->getHighestColumn();

        // Merge cell untuk header hari
        $colIndex = 4; // Mulai dari kolom D
        foreach ($this->sessionsByDay as $dayNumber => $daySessions) {
          $sessionCount = count($daySessions);

          if ($sessionCount > 1) {
            $startColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $endColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + $sessionCount - 1);
            $sheet->mergeCells($startColumn . '1:' . $endColumn . '1');
          }

          // Set alignment tengah untuk header hari
          $cellRange = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex) . '1';
          $sheet->getStyle($cellRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

          $colIndex += $sessionCount;
        }

        // Merge cell vertikal untuk Total Hadir dan Persentase
        $totalCol = count($this->dayHeadings);
        $totalHadirCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCol - 1);
        $persentaseCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCol);

        $sheet->mergeCells($totalHadirCol . '1:' . $totalHadirCol . '2');
        $sheet->mergeCells($persentaseCol . '1:' . $persentaseCol . '2');

        // Set alignment tengah vertikal & horizontal
        $sheet->getStyle($totalHadirCol . '1')->getAlignment()
          ->setVertical(Alignment::VERTICAL_CENTER)
          ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle($persentaseCol . '1')->getAlignment()
          ->setVertical(Alignment::VERTICAL_CENTER)
          ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Set alignment tengah untuk semua header sesi
        $sheet->getStyle('D2:' . $highestColumn . '2')->getAlignment()
          ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Atur lebar kolom
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(20);

        // Auto size untuk kolom sesi
        $startColumnIndex = 4; // Kolom D
        $endColumnIndex = $totalCol - 3; // Sampai sebelum kolom Total Hadir

        for ($col = $startColumnIndex; $col <= $endColumnIndex; $col++) {
          $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
          $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }
      },
    ];
  }
}
