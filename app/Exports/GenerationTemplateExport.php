<?php

namespace App\Exports;

use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Group;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Collection;

class GenerationTemplateExport implements
  FromCollection,
  WithHeadings,
  WithStyles,
  WithColumnWidths,
  WithColumnFormatting,
  WithTitle
{
  /**
   * @return Collection
   */
  public function collection()
  {
    // Ambil data valid dari database
    $villages = Village::with('groups')->get();
    $levels = Level::all();
    $statuses = Status::with('generations')->get()->groupBy('status');

    $examples = [];

    // Pastikan ada data di database
    if ($villages->isNotEmpty() && $levels->isNotEmpty() && $statuses->isNotEmpty()) {
      // Contoh 1
      $village1 = $villages->first();
      $group1 = $village1->groups->first();
      $examples[] = [
        'Contoh Nama 1',
        '01/01/2010',
        'L',
        $village1->village,
        $group1 ? $group1->group : '(Isi dengan kelompok yang valid)',
        $levels->first()->level,
        'Sekolah',
        'SD',
        '628123456789'
      ];

      // Contoh 2, dengan data yang berbeda jika tersedia
      $village2 = $villages->count() > 1 ? $villages[1] : $villages->first();
      $group2 = $village2->groups->first();
      $examples[] = [
        'Contoh Nama 2',
        '15/05/2008',
        'P',
        $village2->village,
        $group2 ? $group2->group : '(Isi dengan kelompok yang valid)',
        $levels->count() > 1 ? $levels[1]->level : $levels->first()->level,
        'Sekolah',
        'SMP',
        '628987654321'
      ];
    } else {
      // Jika tidak ada data, gunakan contoh generik dengan catatan
      $examples[] = [
        'Contoh Nama',
        '01/01/2000',
        'L',
        '(Isi dengan desa yang valid)',
        '(Isi dengan kelompok yang valid)',
        '(Isi dengan jenjang yang valid)',
        '(Isi dengan status yang valid)',
        '(Isi dengan keterangan status yang valid)',
        '628123456789'
      ];
    }

    return collect($examples);
  }

  /**
   * @return array
   */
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

  /**
   * @param Worksheet $sheet
   * @return void
   */
  public function styles(Worksheet $sheet)
  {
    // Style header utama
    $sheet->getStyle('A1:I1')->applyFromArray([
      'font' => [
        'bold' => true,
        'color' => ['argb' => Color::COLOR_WHITE]
      ],
      'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => '4472C4']
      ],
      'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
      ],
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN,
          'color' => ['argb' => 'DDDDDD']
        ]
      ]
    ]);

    // Style untuk data contoh
    $sheet->getStyle('A2:I5')->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN,
          'color' => ['argb' => 'DDDDDD']
        ]
      ],
      'alignment' => [
        'vertical' => Alignment::VERTICAL_CENTER
      ]
    ]);

    // Tambahkan warna berbeda untuk baris contoh agar mudah dibaca
    $sheet->getStyle('A2:I2')->applyFromArray([
      'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'E2EFDA'] // Light Green
      ]
    ]);

    $sheet->getStyle('A3:I3')->applyFromArray([
      'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FFF2CC'] // Light Yellow
      ]
    ]);

    $sheet->getStyle('A4:I4')->applyFromArray([
      'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'DEEBF7'] // Light Blue
      ]
    ]);

    $sheet->getStyle('A5:I5')->applyFromArray([
      'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'F8CBAD'] // Light Orange
      ]
    ]);

    // Tambahkan petunjuk di bawah tabel
    $sheet->setCellValue('A7', 'PETUNJUK PENGISIAN:');
    $sheet->mergeCells('A7:I7');
    $sheet->getStyle('A7')->applyFromArray([
      'font' => [
        'bold' => true,
        'size' => 12
      ]
    ]);

    $petunjuk = [
      'CARA PENGGUNAAN TEMPLATE:',
      '1. Anda bisa langsung mengedit / mengganti data contoh di atas dengan data Anda',
      '2. Atau, Anda bisa menghapus semua data contoh (baris 2-5) dan mulai mengisi dari baris 2',
      '3. JANGAN menghapus atau mengubah baris header (baris 1)',
      '4. Setelah selesai, simpan file dan import ke sistem',
      '5. PENTING: Jika Anda menyimpan sebagai CSV, pastikan format tanggal tetap DD/MM/YYYY',
      '',
      'KETENTUAN PENGISIAN:',
      'Semua kolom wajib diisi kecuali No HP',
      'Tanggal lahir format: DD/MM/YYYY (contoh: 01/01/2000) atau gunakan format tanggal Excel',
      'Jenis kelamin: L (Laki-laki) atau P (Perempuan)',
      'Desa: harus salah satu dari daftar desa yang ada di tabel referensi di bawah',
      'Kelompok: harus sesuai dengan desa yang dipilih, lihat tabel referensi',
      'Jenjang: harus salah satu dari daftar jenjang di tabel referensi',
      'Status & Keterangan Status: harus sesuai dengan daftar di tabel referensi',
      'No HP (opsional): dimulai dengan 628, contoh: 6281234567890',
      'PENTING: Data yang sudah ada (nama & tanggal lahir sama) tidak akan diimpor'
    ];

    $row = 8;
    foreach ($petunjuk as $point) {
      $sheet->setCellValue('A' . $row, '- ' . $point);
      $sheet->mergeCells('A' . $row . ':I' . $row);
      $row++;
    }

    // Tambahkan judul untuk tabel referensi
    $row += 2;
    $sheet->setCellValue('A' . $row, 'TABEL REFERENSI DESA DAN KELOMPOK:');
    $sheet->mergeCells('A' . $row . ':I' . $row);
    $sheet->getStyle('A' . $row)->applyFromArray([
      'font' => [
        'bold' => true,
        'size' => 12
      ]
    ]);

    // Ambil data desa dan kelompok dari database
    $villages = Village::with('groups')->get();

    // Header tabel referensi
    $row += 2;
    $sheet->setCellValue('A' . $row, 'Desa');
    $sheet->setCellValue('B' . $row, 'Kelompok');
    $sheet->getStyle('A' . $row . ':B' . $row)->applyFromArray([
      'font' => [
        'bold' => true
      ],
      'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'D9D9D9']
      ],
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN
        ]
      ]
    ]);

    // Isi data desa dan kelompok
    $startRow = $row + 1;
    foreach ($villages as $village) {
      $groupCount = $village->groups->count();
      if ($groupCount > 0) {
        $sheet->setCellValue('A' . $startRow, $village->village);
        $sheet->setCellValue('B' . $startRow, $village->groups->first()->group);

        if ($groupCount > 1) {
          for ($i = 1; $i < $groupCount; $i++) {
            $startRow++;
            $sheet->setCellValue('B' . $startRow, $village->groups[$i]->group);
          }
        }
      } else {
        $sheet->setCellValue('A' . $startRow, $village->village);
        $sheet->setCellValue('B' . $startRow, '(Tidak ada kelompok)');
      }
      $startRow++;
    }

    // Style untuk tabel referensi
    $sheet->getStyle('A' . ($row + 1) . ':B' . ($startRow - 1))->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN
        ]
      ]
    ]);

    // Tambahkan tabel referensi jenjang, status, dan keterangan status
    $row = $startRow + 2;
    $sheet->setCellValue('A' . $row, 'TABEL REFERENSI JENJANG, STATUS & KETERANGAN STATUS:');
    $sheet->mergeCells('A' . $row . ':I' . $row);
    $sheet->getStyle('A' . $row)->applyFromArray([
      'font' => [
        'bold' => true,
        'size' => 12
      ]
    ]);

    // Header tabel referensi status
    $row += 2;
    $sheet->setCellValue('A' . $row, 'Jenjang');
    $sheet->setCellValue('C' . $row, 'Status');
    $sheet->setCellValue('E' . $row, 'Keterangan Status');
    $sheet->getStyle('A' . $row . ':A' . $row)->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'D9D9D9']],
      'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    $sheet->getStyle('C' . $row . ':C' . $row)->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'D9D9D9']],
      'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    $sheet->getStyle('E' . $row . ':E' . $row)->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'D9D9D9']],
      'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);

    // Isi data jenjang
    $startRow = $row + 1;
    $levelRow = $startRow;
    $levels = Level::all();
    foreach ($levels as $level) {
      $sheet->setCellValue('A' . $levelRow, $level->level);
      $levelRow++;
    }

    // Style untuk tabel jenjang
    $sheet->getStyle('A' . $startRow . ':A' . ($levelRow - 1))->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN
        ]
      ]
    ]);

    // Isi data status dan keterangan status
    $statusRow = $startRow;
    $statuses = Status::select('status', 'ket_status')->distinct()->get();

    // Kelompokkan status berdasarkan kategori status
    $groupedStatuses = [];
    foreach ($statuses as $status) {
      if (!isset($groupedStatuses[$status->status])) {
        $groupedStatuses[$status->status] = [];
      }
      $groupedStatuses[$status->status][] = $status->ket_status;
    }

    // Isi data status dan keterangan status
    foreach ($groupedStatuses as $status => $ketStatuses) {
      $sheet->setCellValue('C' . $statusRow, $status);
      $sheet->setCellValue('E' . $statusRow, $ketStatuses[0]);

      if (count($ketStatuses) > 1) {
        for ($i = 1; $i < count($ketStatuses); $i++) {
          $statusRow++;
          $sheet->setCellValue('E' . $statusRow, $ketStatuses[$i]);
        }
      }
      $statusRow++;
    }

    // Style untuk tabel status
    $sheet->getStyle('C' . $startRow . ':C' . ($statusRow - 1))->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN
        ]
      ]
    ]);

    // Style untuk tabel keterangan status
    $sheet->getStyle('E' . $startRow . ':E' . ($statusRow - 1))->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => Border::BORDER_THIN
        ]
      ]
    ]);

    return $sheet;
  }

  /**
   * @return array
   */
  public function columnWidths(): array
  {
    return [
      'A' => 25,  // nama
      'B' => 15,  // tanggal_lahir
      'C' => 15,  // jenis_kelamin
      'D' => 15,  // desa
      'E' => 20,  // kelompok
      'F' => 15,  // jenjang
      'G' => 15,  // status
      'H' => 20,  // keterangan_status
      'I' => 20,  // no_hp
    ];
  }

  /**
   * @return array
   */
  public function columnFormats(): array
  {
    return [
      'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
      'I' => NumberFormat::FORMAT_TEXT
    ];
  }

  /**
   * @return string
   */
  public function title(): string
  {
    return 'Template Import Generus';
  }
}
