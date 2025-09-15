<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class GenerationsImport extends DefaultValueBinder implements
  ToCollection,
  WithHeadingRow,
  WithCustomValueBinder
{
  private $errors = [];
  private $duplicates = [];
  private $data = [];

  /**
   * Menangani tipe data khusus untuk cell
   */
  public function bindValue(Cell $cell, $value)
  {
    // Untuk mengatasi error dengan cell kosong
    if (is_null($value) || $value === '') {
      $cell->setValueExplicit(null, DataType::TYPE_NULL);
      return true;
    }

    return parent::bindValue($cell, $value);
  }

  /**
   * @param Collection $rows
   */
  public function collection(Collection $rows)
  {
    $firstContentRow = true;
    $lastValidRowIndex = 0;

    // Identifikasi baris terakhir dengan data valid (sebelum petunjuk)
    foreach ($rows as $index => $row) {
      if (
        !empty($row['nama']) && !empty($row['jenis_kelamin']) &&
        !empty($row['desa']) && !empty($row['kelompok'])
      ) {
        $lastValidRowIndex = $index;
      }
    }

    // Verifikasi semua data terlebih dahulu sebelum mencoba untuk mengimpor
    foreach ($rows as $index => $row) {
      // Hanya memproses hingga baris terakhir yang valid (sebelum petunjuk)
      if ($index > $lastValidRowIndex) {
        break;
      }

      $rowNumber = $index + 2; // +2 karena baris pertama adalah header dan index dimulai dari 0

      // Skip jika semua kolom penting kosong (untuk mengatasi baris kosong)
      if (
        empty($row['nama']) && empty($row['tanggal_lahir']) && empty($row['jenis_kelamin']) &&
        empty($row['desa']) && empty($row['kelompok']) && empty($row['jenjang'])
      ) {
        continue;
      }

      // Tanda untuk mendeteksi baris petunjuk
      if (is_string($row['nama']) && (
        strpos(strtolower($row['nama']), 'petunjuk') !== false ||
        strpos(strtolower($row['nama']), 'cara') !== false ||
        strpos(strtolower($row['nama']), 'ketentuan') !== false)) {
        break; // Keluar dari loop karena sudah mencapai petunjuk
      }

      // Cek data yang wajib diisi
      $missingFields = [];
      foreach (['nama', 'tanggal_lahir', 'jenis_kelamin', 'desa', 'kelompok', 'jenjang', 'status', 'keterangan_status'] as $field) {
        if (empty($row[$field])) {
          $missingFields[] = $field;
        }
      }

      if (!empty($missingFields)) {
        $this->errors[] = "Baris {$rowNumber}: Kolom wajib yang kosong: " . implode(', ', $missingFields);
        continue;
      }

      // Cek gender
      if (!in_array($row['jenis_kelamin'], ['L', 'P'])) {
        $this->errors[] = "Baris {$rowNumber}: Jenis kelamin harus 'L' atau 'P', nilai yang diberikan: '{$row['jenis_kelamin']}'";
        continue;
      }

      // Cek format nomor WhatsApp jika ada
      if (!empty($row['no_hp'])) {
        $whatsapp = $row['no_hp'];

        // Jika nomor HP dalam format angka excel (notasi ilmiah), konversi ke string
        if (is_numeric($whatsapp) && strpos((string)$whatsapp, 'E+') !== false) {
          $whatsapp = sprintf('%.0f', $whatsapp);
        }

        if (!preg_match('/^62[8][0-9]{9,11}$/', $whatsapp)) {
          $this->errors[] = "Baris {$rowNumber}: Format nomor WhatsApp tidak valid, harus dimulai dengan '628' dan panjang 11-13 digit";
          continue;
        }
      }

      // Proses tanggal lahir - menangani berbagai format termasuk angka serial Excel
      try {
        $born_date = null;
        $tanggal_lahir = $row['tanggal_lahir'];

        // Jika tanggal lahir adalah angka (kemungkinan besar format Excel)
        if (is_numeric($tanggal_lahir)) {
          // Konversi dari angka serial Excel ke tanggal
          $born_date = Date::excelToDateTimeObject($tanggal_lahir)->format('Y-m-d');
        }
        // Jika dalam format string
        else if (is_string($tanggal_lahir)) {
          if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $tanggal_lahir)) {
            $born_date = Carbon::createFromFormat('d/m/Y', $tanggal_lahir)->format('Y-m-d');
          } elseif (preg_match('/^\d{2}-\d{2}-\d{4}$/', $tanggal_lahir)) {
            $born_date = Carbon::createFromFormat('d-m-Y', $tanggal_lahir)->format('Y-m-d');
          } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_lahir)) {
            $born_date = $tanggal_lahir; // Sudah dalam format Y-m-d
          } else {
            throw new \Exception('Format tanggal tidak dikenali');
          }
        } else {
          throw new \Exception('Format tanggal tidak valid');
        }
      } catch (\Exception $e) {
        $this->errors[] = "Baris {$rowNumber}: Format tanggal lahir salah: '{$tanggal_lahir}'. Gunakan format DD/MM/YYYY atau pastikan format Excel benar";
        continue;
      }

      // Cari Desa berdasarkan nama
      $village = Village::where('village', $row['desa'])->first();
      if (!$village) {
        $this->errors[] = "Baris {$rowNumber}: Desa '{$row['desa']}' tidak ditemukan dalam database. Periksa penulisan atau gunakan desa yang tersedia";
        continue;
      }

      // Cari Kelompok berdasarkan nama dan desa
      $group = Group::where('group', $row['kelompok'])
        ->where('village_id', $village->id)
        ->first();
      if (!$group) {
        $this->errors[] = "Baris {$rowNumber}: Kelompok '{$row['kelompok']}' tidak ditemukan untuk desa '{$row['desa']}'. Pastikan kelompok tersebut valid untuk desa yang dipilih";
        continue;
      }

      // Cari Level berdasarkan nama
      $level = Level::where('level', $row['jenjang'])->first();
      if (!$level) {
        $this->errors[] = "Baris {$rowNumber}: Jenjang '{$row['jenjang']}' tidak ditemukan dalam database. Gunakan jenjang yang tersedia";
        continue;
      }

      // Cari Status berdasarkan status dan keterangan
      $status = Status::where('status', $row['status'])
        ->where('ket_status', $row['keterangan_status'])
        ->first();
      if (!$status) {
        $this->errors[] = "Baris {$rowNumber}: Kombinasi Status '{$row['status']}' dan Keterangan '{$row['keterangan_status']}' tidak ditemukan. Pastikan keduanya valid dan sesuai";
        continue;
      }

      // Cek apakah data sudah ada dalam database (duplikasi)
      $existingGenerus = Generation::where('name', $row['nama'])
        ->where('born_date', $born_date)
        ->first();

      if ($existingGenerus) {
        // Konversi tanggal lahir untuk tampilan pesan error
        $readableBornDate = '';

        // Jika angka Excel, konversi ke format tanggal yang mudah dibaca
        if (is_numeric($row['tanggal_lahir'])) {
          try {
            $readableBornDate = Date::excelToDateTimeObject($row['tanggal_lahir'])->format('d/m/Y');
          } catch (\Exception $e) {
            $readableBornDate = $row['tanggal_lahir']; // Fallback ke nilai asli jika gagal
          }
        } else {
          $readableBornDate = $row['tanggal_lahir']; // Gunakan nilai asli jika sudah string
        }

        $this->duplicates[] = "Baris {$rowNumber}: Data generus dengan nama '{$row['nama']}' dan tanggal lahir '{$readableBornDate}' sudah ada dalam database (NIG: {$existingGenerus->NIG})";
        continue;
      }

      // Jika sampai ke sini, data valid dan ditambahkan ke array untuk diimpor
      $this->data[] = [
        'rowNumber' => $rowNumber,
        'name' => $row['nama'],
        'born_date' => $born_date,
        'gender' => $row['jenis_kelamin'],
        'village_id' => $village->id,
        'group_id' => $group->id,
        'level_id' => $level->id,
        'status_id' => $status->id,
        'whatsapp' => is_numeric($row['no_hp']) ? sprintf('%.0f', $row['no_hp']) : $row['no_hp'],
        'age' => Carbon::parse($born_date)->age
      ];
    }
  }

  /**
   * @return array
   */
  public function getErrors(): array
  {
    return $this->errors;
  }

  /**
   * @return array
   */
  public function getDuplicates(): array
  {
    return $this->duplicates;
  }

  /**
   * @return array
   */
  public function getData(): array
  {
    return $this->data;
  }

  /**
   * @return bool
   */
  public function hasIssues(): bool
  {
    return !empty($this->errors) || !empty($this->duplicates);
  }
}
