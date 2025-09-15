<?php

namespace App\Imports;

use App\Models\CaiParticipant;
use App\Models\CaiActivity;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Support\Facades\Log;

class CaiParticipantsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
  use SkipsFailures;

  private $activity;
  private $errors = [];
  private $duplicates = [];
  private $importedCount = 0;

  public function __construct(CaiActivity $activity)
  {
    $this->activity = $activity;
  }

  public function model(array $row)
  {
    // Skip jika row kosong
    if (empty(array_filter($row))) {
      return null;
    }

    // Ambil data dari row
    $name = trim($row['nama'] ?? '');
    $origin = trim($row['kiriman_dapukan'] ?? '');
    $otherInfo = trim($row['lainnya'] ?? '');

    // Skip jika nama kosong
    if (empty($name)) {
      return null;
    }

    // Cek duplikasi nama dalam kegiatan yang sama
    $exists = CaiParticipant::where('cai_activity_id', $this->activity->id)
      ->where('name', $name)
      ->exists();

    if ($exists) {
      $this->duplicates[] = "Peserta dengan nama '{$name}' sudah terdaftar";
      return null;
    }

    try {
      // Generate participant ID
      $participantId = $this->activity->generateParticipantId();

      $this->importedCount++;

      return new CaiParticipant([
        'cai_activity_id' => $this->activity->id,
        'participant_id' => $participantId,
        'name' => $name,
        'origin' => $origin,
        'other_info' => $otherInfo
      ]);
    } catch (\Exception $e) {
      $this->errors[] = "Error membuat ID untuk peserta '{$name}': " . $e->getMessage();
      return null;
    }
  }

  public function rules(): array
  {
    return [
      'nama' => ['required', 'string', 'max:255'],
      'kiriman_dapukan' => ['required', 'string', 'max:255'],
      'lainnya' => ['nullable', 'string', 'max:255']
    ];
  }

  public function customValidationMessages()
  {
    return [
      'nama.required' => 'Kolom nama wajib diisi',
      'nama.string' => 'Kolom nama harus berupa teks',
      'nama.max' => 'Kolom nama maksimal 255 karakter',
      'kiriman_dapukan.required' => 'Kolom kiriman/dapukan wajib diisi',
      'kiriman_dapukan.string' => 'Kolom kiriman/dapukan harus berupa teks',
      'kiriman_dapukan.max' => 'Kolom kiriman/dapukan maksimal 255 karakter',
      'lainnya.string' => 'Kolom lainnya harus berupa teks',
      'lainnya.max' => 'Kolom lainnya maksimal 255 karakter'
    ];
  }

  public function hasIssues()
  {
    return !empty($this->errors) || !empty($this->duplicates);
  }

  public function getErrors()
  {
    return $this->errors;
  }

  public function getDuplicates()
  {
    return $this->duplicates;
  }

  public function getImportedCount()
  {
    return $this->importedCount;
  }

  public function onFailure(\Maatwebsite\Excel\Validators\Failure ...$failures)
  {
    foreach ($failures as $failure) {
      $rowNumber = $failure->row();
      $errors = implode(', ', $failure->errors());
      $this->errors[] = "Baris {$rowNumber}: {$errors}";
    }
  }
}