<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Generation extends Model
{
  /** @use HasFactory<\Database\Factories\GenerationFactory> */
  use HasFactory;
  use SoftDeletes;

  protected $guarded = [
    'id',
    'uuid',
  ];

  protected $dates = ['born_date'];

  protected $casts = [
    'born_date' => 'date',
  ];

  protected $with = ['group', 'village', 'level', 'status'];

  protected static function boot()
  {
    parent::boot();

    static::creating(function ($model) {
      if (!$model->NIG) {
        $model->NIG = $model->generateNIG();
      }

      $model->age = $model->calculateAge();

      if (!$model->uuid) {
        $model->uuid = (string) \Ramsey\Uuid\Uuid::uuid4();
      }
    });
  }

  public function generateNIG(): string
  {
    $villageCode = $this->village ? $this->village->village_code : 'XX';
    $groupCode = $this->group ? $this->group->group_code : 'XX';
    $year = Carbon::now()->format('y');

    // Mengambil NIG terakhir termasuk yang soft deleted
    $lastNIG = self::withTrashed()
      ->whereYear('created_at', Carbon::now()->year)
      ->max('NIG');

    $sequence = $lastNIG ? intval(substr($lastNIG, -4)) + 1 : 1;

    $nig = sprintf("%s%s%s%04d", $villageCode, $groupCode, $year, $sequence);

    // Memastikan NIG unik (termasuk yang soft deleted)
    while (self::withTrashed()->where('NIG', $nig)->exists()) {
      $sequence++;
      $nig = sprintf("%s%s%s%04d", $villageCode, $groupCode, $year, $sequence);
    }

    return $nig;
  }

  private function calculateAge(): int
  {
    if (!$this->born_date) {
      return 0;
    }

    $born_date = $this->born_date instanceof Carbon
      ? $this->born_date
      : Carbon::parse($this->born_date);

    return $born_date->age;
  }

  //-----------------------
  // RELASI ANTAR TABEL
  //-----------------------

  public function getRouteKeyName()
  {
    return 'uuid';
  }

  public function group(): BelongsTo
  {
    return $this->belongsTo(Group::class);
  }

  public function village(): BelongsTo
  {
    return $this->belongsTo(Village::class);
  }

  public function level(): BelongsTo
  {
    return $this->belongsTo(Level::class);
  }

  public function status(): BelongsTo
  {
    return $this->belongsTo(Status::class);
  }

  public function attendances(): HasMany
  {
    return $this->hasMany(Attendance::class, 'generation_id');
  }

  public function achievements(): HasMany
  {
    return $this->hasMany(Achievement::class);
  }


  /**
   * Relasi ke progress kurikulum
   */
  public function kurikulumProgress()
  {
    return $this->hasMany(KurikulumProgress::class);
  }

  /**
   * Update method getCurrentClass yang sudah ada (jika belum ada)
   */
  public function getCurrentClass()
  {
    // Jika sudah ada current_class langsung, return itu
    if ($this->current_class) {
      return $this->current_class;
    }

    // Jika tidak ada, coba tentukan dari expected class
    return $this->getExpectedClass();
  }

  /**
   * Determine class dari status dan jenjang
   */
  private function determineClassFromStatus()
  {
    $levelName = $this->level->level ?? '';
    $statusName = $this->status->status ?? '';
    $ketStatusName = $this->status->ket_status ?? '';

    switch ($levelName) {
      case 'Caberawit':
        if (stripos($ketStatusName, 'PAUD') !== false || stripos($ketStatusName, 'TK') !== false) {
          return 'CABERAWIT_A';
        } elseif (stripos($ketStatusName, 'SD') !== false || stripos($statusName, 'SD') !== false) {
          // Extract kelas dari ket_status
          if (preg_match('/(\d+)/', $ketStatusName, $matches)) {
            $kelas = $matches[1];
            if ($kelas == 1 || $kelas == 2) {
              return 'CABERAWIT_B';
            } elseif ($kelas == 3 || $kelas == 4) {
              return 'CABERAWIT_C';
            } elseif ($kelas == 5 || $kelas == 6) {
              return 'CABERAWIT_D';
            }
          }
          // Default jika tidak bisa extract kelas
          return 'CABERAWIT_B'; // Default ke B untuk SD
        }
        break;

      case 'Pra Remaja':
        if (stripos($ketStatusName, 'SMP') !== false || stripos($statusName, 'SMP') !== false) {
          if (preg_match('/(\d+)/', $ketStatusName, $matches)) {
            $kelas = $matches[1];
            if ($kelas >= 1 && $kelas <= 3) {
              return 'PRAREMAJA_' . $kelas;
            }
          }
          return 'PRAREMAJA_1'; // Default
        }
        break;

      case 'Remaja':
        if (stripos($ketStatusName, 'SMA') !== false || stripos($statusName, 'SMA') !== false) {
          if (preg_match('/(\d+)/', $ketStatusName, $matches)) {
            $kelas = $matches[1];
            if ($kelas >= 1 && $kelas <= 3) {
              return 'REMAJA_' . $kelas;
            }
          }
          return 'REMAJA_1'; // Default
        }
        break;

      case 'Usman':
        return $this->determineUsmanClass();
        break;
    }

    return null; // Tidak bisa tentukan
  }

  /**
   * Tentukan kelas Usman berdasarkan umur
   */
  private function determineUsmanClass()
  {
    $age = $this->age;

    if ($age >= 19 && $age <= 20) {
      return 'PRANIKAH1';
    } elseif ($age >= 21 && $age <= 24) {
      return 'PRANIKAH2';
    } elseif ($age >= 25 && $age <= 27) {
      return 'PRANIKAH3';
    } elseif ($age >= 27 && $age <= 30) {
      return 'PRANIKAH4';
    }

    return 'PRANIKAH1'; // Default
  }

  /**
   * Check apakah ada mismatch antara jenjang dan status
   */
  public function hasLevelStatusMismatch()
  {
    $levelName = $this->level->level ?? '';
    $ketStatusName = $this->status->ket_status ?? '';

    // Contoh: Pra Remaja tapi statusnya SMA
    if ($levelName === 'Pra Remaja' && stripos($ketStatusName, 'SMA') !== false) {
      return true;
    }

    // Contoh: Remaja tapi statusnya SMP
    if ($levelName === 'Remaja' && stripos($ketStatusName, 'SMP') !== false) {
      return true;
    }

    return false;
  }

  /**
   * Get expected class berdasarkan status dan ket_status generus
   * untuk menentukan materi yang seharusnya
   */
  public function getExpectedClass()
  {
    if (!$this->status || !$this->status->ket_status) {
      return null;
    }

    $ketStatus = $this->status->ket_status;
    $currentClass = $this->current_class;

    // Untuk jenjang yang butuh current_class (termasuk SMA/SMK)
    if (in_array($ketStatus, ['SD', 'SMP', 'SMA/SMK'])) {
      if (!$currentClass) {
        return null; // Belum ada current_class
      }

      switch ($ketStatus) {
        case 'SD':
          if (in_array($currentClass, ['1', '2'])) {
            return 'CABERAWIT_B';
          } elseif (in_array($currentClass, ['3', '4'])) {
            return 'CABERAWIT_C';
          } elseif (in_array($currentClass, ['5', '6'])) {
            return 'CABERAWIT_D';
          }
          break;

        case 'SMP':
          if ($currentClass == '1') {
            return 'PRAREMAJA_1';
          } elseif ($currentClass == '2') {
            return 'PRAREMAJA_2';
          } elseif ($currentClass == '3') {
            return 'PRAREMAJA_3';
          }
          break;

        case 'SMA/SMK':
          if ($currentClass == '1') {
            return 'REMAJA_1';
          } elseif ($currentClass == '2') {
            return 'REMAJA_2';
          } elseif ($currentClass == '3') {
            return 'REMAJA_3';
          }
          break;
      }
    } else {
      // Untuk jenjang yang tidak butuh current_class
      switch ($ketStatus) {
        case 'TK':
        case 'PAUD':
          return 'CABERAWIT_A';

        case 'Kuliah':
        case 'Karyawan Swasta':
        case 'Kerja':
        case 'Lainnya':
          // PERBAIKAN: Return format tanpa underscore (sesuai database)
          if ($this->age) {
            if ($this->age >= 19 && $this->age <= 20) {
              return 'PRANIKAH1';  // Bukan PRANIKAH_1
            } elseif ($this->age >= 21 && $this->age <= 24) {
              return 'PRANIKAH2';  // Bukan PRANIKAH_2
            } elseif ($this->age >= 25 && $this->age <= 27) {
              return 'PRANIKAH3';  // Bukan PRANIKAH_3
            } elseif ($this->age >= 28 && $this->age <= 30) {
              return 'PRANIKAH4';  // Bukan PRANIKAH_4
            } elseif ($this->age > 30) {
              return 'PRANIKAH4';  // Default untuk usia di atas 30
            }
          }

          // Fallback jika umur tidak ada atau di bawah 19
          return 'PRANIKAH1';
          // Status "Belum Kerja" - BISA MUNAQOSYAH (berdasarkan umur seperti Kerja lainnya)
        case 'Belum Kerja':
          if ($this->age) {
            if ($this->age >= 19 && $this->age <= 20) {
              return 'PRANIKAH1';
            } elseif ($this->age >= 21 && $this->age <= 24) {
              return 'PRANIKAH2';
            } elseif ($this->age >= 25 && $this->age <= 27) {
              return 'PRANIKAH3';
            } elseif ($this->age >= 28 && $this->age <= 30) {
              return 'PRANIKAH4';
            } elseif ($this->age > 30) {
              return 'PRANIKAH4';
            }
          }
          return 'PRANIKAH1';

          // Status "Kerja" - semua ket_status yang missing - BISA MUNAQOSYAH (berdasarkan umur)
        case 'PNS':
        case 'Freelance':
        case 'Wiraswasta':
        case 'Jepang':
        case 'Guru':
          if ($this->age) {
            if ($this->age >= 19 && $this->age <= 20) {
              return 'PRANIKAH1';
            } elseif ($this->age >= 21 && $this->age <= 24) {
              return 'PRANIKAH2';
            } elseif ($this->age >= 25 && $this->age <= 27) {
              return 'PRANIKAH3';
            } elseif ($this->age >= 28 && $this->age <= 30) {
              return 'PRANIKAH4';
            } elseif ($this->age > 30) {
              return 'PRANIKAH4';
            }
          }
          return 'PRANIKAH1';

          // ========================================
          // STATUS YANG TIDAK BISA MUNAQOSYAH - RETURN NULL
          // (Akan di-handle di validasi startMunaqosyah)
          // ========================================

          // Status "Mondok" - TIDAK BISA MUNAQOSYAH
        case 'Boarding School SD':
        case 'Boarding School SMP':
        case 'Boarding School SMA':
        case 'PPM':
        case 'Mondok Murni':
        case 'Hadist Besar':
        case 'Tugas':
          return null; // Akan di-handle dengan notif di startMunaqosyah

          // Status "Pendidikan" - TIDAK BISA MUNAQOSYAH  
        case 'Akmil':
        case 'Akpol':
          // Note: 'Lainnya' dari Pendidikan sudah di-handle di case 'Lainnya' di atas
          return null; // Akan di-handle dengan notif di startMunaqosyah

          // Status "Sekolah" - SLB - TIDAK BISA MUNAQOSYAH
        case 'SLB':
          return null; // Akan di-handle dengan notif di startMunaqosyah
      }
    }

    return null;
  }

  /**
   * TAMBAHAN: Get class display name
   */
  public function getExpectedClassDisplayName()
  {
    $expectedClass = $this->getExpectedClass();

    if (!$expectedClass) {
      return 'Belum dapat ditentukan';
    }

    $classNames = [
      'CABERAWIT_A' => 'Caberawit A (TK-PAUD)',
      'CABERAWIT_B' => 'Caberawit B (SD 1-2)',
      'CABERAWIT_C' => 'Caberawit C (SD 3-4)',
      'CABERAWIT_D' => 'Caberawit D (SD 5-6)',
      'PRAREMAJA_1' => 'Pra Remaja 1 (SMP 1)',
      'PRAREMAJA_2' => 'Pra Remaja 2 (SMP 2)',
      'PRAREMAJA_3' => 'Pra Remaja 3 (SMP 3)',
      'REMAJA_1' => 'Remaja 1 (SMA 1)',
      'REMAJA_2' => 'Remaja 2 (SMA 2)',
      'REMAJA_3' => 'Remaja 3 (SMA 3)',
      'PRANIKAH1' => 'Pranikah 1 (Usia 19-20)',
      'PRANIKAH2' => 'Pranikah 2 (Usia 21-24)',
      'PRANIKAH3' => 'Pranikah 3 (Usia 25-27)',
      'PRANIKAH4' => 'Pranikah 4 (Usia 27-30)'
    ];

    return $classNames[$expectedClass] ?? $expectedClass;
  }

  /**
   * Get deskripsi mismatch untuk notifikasi
   */
  public function getMismatchDescription()
  {
    if (!$this->hasLevelStatusMismatch()) {
      return null;
    }

    $levelName = $this->level->level ?? '';
    $ketStatusName = $this->status->ket_status ?? '';

    return "Jenjang {$levelName} tetapi status {$ketStatusName}. Pencapaian akan mengikuti status aktual.";
  }

  /**
   * Get class display name untuk current_class
   */
  public function getCurrentClassDisplay()
  {
    $currentClass = $this->getCurrentClass();

    if (!$currentClass) {
      return 'Belum Ditentukan';
    }

    $classNames = [
      'CABERAWIT_A' => 'Caberawit A (TK-PAUD)',
      'CABERAWIT_B' => 'Caberawit B (SD 1-2)',
      'CABERAWIT_C' => 'Caberawit C (SD 3-4)',
      'CABERAWIT_D' => 'Caberawit D (SD 5-6)',
      'PRAREMAJA_1' => 'Pra Remaja 1 (SMP 1)',
      'PRAREMAJA_2' => 'Pra Remaja 2 (SMP 2)',
      'PRAREMAJA_3' => 'Pra Remaja 3 (SMP 3)',
      'REMAJA_1' => 'Remaja 1 (SMA 1)',
      'REMAJA_2' => 'Remaja 2 (SMA 2)',
      'REMAJA_3' => 'Remaja 3 (SMA 3)',
      'PRANIKAH1' => 'Pranikah 1 (Usia 19-20)',
      'PRANIKAH2' => 'Pranikah 2 (Usia 21-24)',
      'PRANIKAH3' => 'Pranikah 3 (Usia 25-27)',
      'PRANIKAH4' => 'Pranikah 4 (Usia 28-30)'
    ];

    return $classNames[$currentClass] ?? $currentClass;
  }

  public function getActualClassDisplay()
  {
    // Jika tidak ada current_class, gunakan expected class
    if (!$this->current_class) {
      return $this->getExpectedClassDisplayName();
    }

    $ketStatus = $this->status->ket_status ?? '';
    $currentClass = $this->current_class;

    // Konversi berdasarkan status + current_class
    switch ($ketStatus) {
      case 'SD':
        if (in_array($currentClass, ['1', '2'])) {
          return 'Caberawit B (SD 1-2)';
        } elseif (in_array($currentClass, ['3', '4'])) {
          return 'Caberawit C (SD 3-4)';
        } elseif (in_array($currentClass, ['5', '6'])) {
          return 'Caberawit D (SD 5-6)';
        }
        break;

      case 'SMP':
        if ($currentClass == '1') {
          return 'Pra Remaja 1 (SMP 1)';
        } elseif ($currentClass == '2') {
          return 'Pra Remaja 2 (SMP 2)';
        } elseif ($currentClass == '3') {
          return 'Pra Remaja 3 (SMP 3)';
        }
        break;

      case 'SMA/SMK':
        if ($currentClass == '1') {
          return 'Remaja 1 (SMA 1)';
        } elseif ($currentClass == '2') {
          return 'Remaja 2 (SMA 2)';
        } elseif ($currentClass == '3') {
          return 'Remaja 3 (SMA 3)';
        }
        break;

      case 'TK':
      case 'PAUD':
        return 'Caberawit A (TK-PAUD)';

      case 'Kuliah':
      case 'Karyawan Swasta':
      case 'Kerja':
      case 'Lainnya':
        // Untuk status dewasa, gunakan umur untuk menentukan pranikah
        if ($this->age) {
          if ($this->age >= 19 && $this->age <= 20) {
            return 'Pranikah 1 (Usia 19-20)';
          } elseif ($this->age >= 21 && $this->age <= 24) {
            return 'Pranikah 2 (Usia 21-24)';
          } elseif ($this->age >= 25 && $this->age <= 27) {
            return 'Pranikah 3 (Usia 25-27)';
          } elseif ($this->age >= 28) {
            return 'Pranikah 4 (Usia 28-30)';
          }
        }
        return 'Pranikah 1 (Usia 19-20)'; // Default
    }

    // Fallback: return expected class display name
    return $this->getExpectedClassDisplayName() ?: 'Belum Ditentukan';
  }

  /**
   * Check apakah generus membutuhkan current_class
   */
  public function needsCurrentClass()
  {
    $ketStatus = $this->status->ket_status ?? '';
    return in_array($ketStatus, ['SD', 'SMP', 'SMA/SMK']); // TAMBAHKAN SMA/SMK
  }

  /**
   * Get status lengkap untuk display
   */
  public function getFullStatusAttribute()
  {
    if (!$this->status) {
      return 'Belum Ditentukan';
    }

    $statusText = $this->status->status;

    if ($this->status->ket_status) {
      $statusText .= ' - ' . $this->status->ket_status;

      if ($this->needsCurrentClass() && $this->current_class) {
        $statusText .= ' Kelas ' . $this->current_class;
      }
    }

    return $statusText;
  }

  /**
   * Scope untuk filter berdasarkan status munaqosyah
   */
  public function scopeReadyForMunaqosyah($query)
  {
    return $query->whereHas('status', function ($q) {
      $q->whereNotNull('ket_status');
    })->where(function ($q) {
      // Either tidak butuh current_class, atau sudah ada current_class
      $q->whereNotIn('status.ket_status', ['SD', 'SMP', 'SMA'])
        ->orWhereNotNull('current_class');
    });
  }

  /**
   * Check apakah sudah siap untuk munaqosyah
   */
  public function isReadyForMunaqosyah()
  {
    if (!$this->status || !$this->status->ket_status) {
      return false;
    }

    // Jika butuh current_class tapi belum ada
    if ($this->needsCurrentClass() && !$this->current_class) {
      return false;
    }

    return true;
  }


  /**
   * Get missing requirements untuk munaqosyah
   */
  public function getMunaqosyahRequirements()
  {
    $missing = [];

    if (!$this->status_id) {
      $missing[] = 'Status belum dipilih';
    } elseif (!$this->status->ket_status) {
      $missing[] = 'Ket Status belum lengkap';
    } elseif ($this->needsCurrentClass() && !$this->current_class) {
      $missing[] = 'Current Class belum diisi';
    }

    return $missing;
  }
}
