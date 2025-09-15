<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class MunaqosyahSession extends Model
{
  use HasFactory;

  protected $fillable = [
    'semester',
    'tahun_ajaran',
    'start_date',
    'end_date',
    'status',
    'created_by',
    'description'
  ];

  protected $casts = [
    'start_date' => 'datetime',
    'end_date' => 'datetime',
  ];

  /**
   * Relasi ke User yang membuat session
   */
  public function creator(): BelongsTo
  {
    return $this->belongsTo(User::class, 'created_by');
  }

  /**
   * Relasi ke hasil munaqosyah
   */
  public function results(): HasMany
  {
    return $this->hasMany(MunaqosyahResult::class);
  }

  // ========================================
  // SCOPES - YANG SUDAH ADA + TAMBAHAN
  // ========================================

  /**
   * Scope untuk session aktif
   */
  public function scopeActive($query)
  {
    return $query->where('status', 'active')
      ->where('start_date', '<=', now())
      ->where('end_date', '>=', now());
  }

  /**
   * Scope untuk session berdasarkan semester
   */
  public function scopeBySemester($query, $semester)
  {
    return $query->where('semester', $semester);
  }

  /**
   * Scope untuk session berdasarkan tahun ajaran
   */
  public function scopeByTahunAjaran($query, $tahunAjaran)
  {
    return $query->where('tahun_ajaran', $tahunAjaran);
  }

  /**
   * Scope untuk session yang sudah berakhir
   */
  public function scopeEnded($query)
  {
    return $query->where('status', 'ended')
      ->orWhere('end_date', '<', now());
  }

  /**
   * Scope untuk session draft
   */
  public function scopeDraft($query)
  {
    return $query->where('status', 'draft');
  }

  // ========================================
  // STATUS CHECK METHODS
  // ========================================

  /**
   * Check apakah session masih aktif
   */
  public function isActive(): bool
  {
    return $this->status === 'active'
      && $this->start_date <= now()
      && $this->end_date >= now();
  }

  /**
   * Check apakah session sudah berakhir
   */
  public function isEnded(): bool
  {
    return $this->status === 'ended' || $this->end_date < now();
  }

  /**
   * Check apakah session masih dalam status draft
   */
  public function isDraft(): bool
  {
    return $this->status === 'draft';
  }

  /**
   * Check apakah session akan berakhir dalam waktu tertentu
   */
  public function isExpiringSoon($hours = 24): bool
  {
    if (!$this->isActive()) return false;

    return $this->end_date->diffInHours(now()) <= $hours;
  }

  // ========================================
  // DISPLAY ATTRIBUTES
  // ========================================

  /**
   * Get display name untuk semester
   */
  public function getSemesterDisplayAttribute(): string
  {
    return "Semester {$this->semester}";
  }

  /**
   * Get status dengan warna untuk UI
   */
  public function getStatusColorAttribute(): string
  {
    switch ($this->status) {
      case 'active':
        return 'green';
      case 'ended':
        return 'gray';
      case 'draft':
        return 'yellow';
      default:
        return 'gray';
    }
  }

  /**
   * Get remaining time untuk session aktif
   */
  public function getRemainingTimeAttribute(): ?string
  {
    if (!$this->isActive()) return null;

    $diff = $this->end_date->diffForHumans(now(), true);
    return "Sisa {$diff}";
  }

  /**
   * Get duration session dalam hari
   */
  public function getDurationAttribute(): int
  {
    return $this->start_date->diffInDays($this->end_date);
  }

  /**
   * Get formatted date range
   */
  public function getDateRangeAttribute(): string
  {
    return $this->start_date->format('d M Y') . ' - ' . $this->end_date->format('d M Y');
  }

  // ========================================
  // STATISTICS & REPORTING
  // ========================================

  /**
   * Get total participants untuk session ini
   */
  public function getTotalParticipantsAttribute(): int
  {
    return $this->results()->count();
  }

  /**
   * Get average score untuk session ini
   */
  public function getAverageScoreAttribute(): float
  {
    return $this->results()->avg('average_score') ?? 0;
  }

  /**
   * Get completion rate (berapa % generus yang sudah munaqosyah)
   */
  public function getCompletionRateAttribute(): float
  {
    // Asumsi: hitung berdasarkan total generations yang ada
    $totalGenerations = \App\Models\Generation::count();
    $totalParticipants = $this->total_participants;

    return $totalGenerations > 0 ? ($totalParticipants / $totalGenerations) * 100 : 0;
  }

  /**
   * Get session statistics
   */
  public function getStatistics(): array
  {
    return MunaqosyahResult::getSessionStatistics($this->id);
  }

  /**
   * Get top performers (5 teratas)
   */
  public function getTopPerformers($limit = 5)
  {
    return $this->results()
      ->with(['generation'])
      ->orderBy('average_score', 'desc')
      ->limit($limit)
      ->get();
  }

  /**
   * Get results by grade
   */
  public function getResultsByGrade(): array
  {
    $results = $this->results()->get();
    $distribution = ['A' => [], 'B' => [], 'C' => [], 'D' => [], 'E' => []];

    foreach ($results as $result) {
      $distribution[$result->grade][] = $result;
    }

    return $distribution;
  }

  // ========================================
  // STATIC METHODS
  // ========================================

  /**
   * Get current active session untuk semester dan tahun ajaran
   */
  public static function getActiveSession($semester, $tahunAjaran = null)
  {
    $tahunAjaran = $tahunAjaran ?? self::getCurrentTahunAjaran();

    return self::active()
      ->bySemester($semester)
      ->byTahunAjaran($tahunAjaran)
      ->first();
  }

  /**
   * Get current tahun ajaran (improved logic)
   */
  public static function getCurrentTahunAjaran(): string
  {
    // Check dari database terlebih dahulu
    $latest = self::distinct('tahun_ajaran')
      ->orderBy('created_at', 'desc')
      ->first();

    if ($latest) {
      return $latest->tahun_ajaran;
    }

    // Generate otomatis berdasarkan tanggal sekarang
    $now = Carbon::now();
    $currentYear = $now->year;

    // Jika bulan Juli ke atas, berarti tahun ajaran baru
    if ($now->month >= 7) {
      return $currentYear . '/' . ($currentYear + 1);
    } else {
      return ($currentYear - 1) . '/' . $currentYear;
    }
  }

  /**
   * Create new session dengan validasi
   */
  public static function createSession(array $data): self
  {
    // Validasi tidak ada session aktif untuk semester dan tahun ajaran yang sama
    $existing = self::where('semester', $data['semester'])
      ->where('tahun_ajaran', $data['tahun_ajaran'])
      ->whereIn('status', ['active', 'draft'])
      ->first();

    if ($existing) {
      throw new \Exception("Session untuk semester {$data['semester']} tahun ajaran {$data['tahun_ajaran']} sudah ada");
    }

    // Validasi end_date harus di masa depan
    if (Carbon::parse($data['end_date']) <= now()) {
      throw new \Exception("Batas akhir harus di masa depan");
    }

    return self::create(array_merge($data, [
      'start_date' => now(),
      'status' => 'active'
    ]));
  }

  /**
   * Get all available tahun ajaran
   */
  public static function getAvailableTahunAjaran(): array
  {
    $years = self::distinct('tahun_ajaran')
      ->orderBy('tahun_ajaran', 'desc')
      ->pluck('tahun_ajaran')
      ->toArray();

    // Tambahkan tahun ajaran current jika belum ada
    $currentTahunAjaran = self::getCurrentTahunAjaran();
    if (!in_array($currentTahunAjaran, $years)) {
      array_unshift($years, $currentTahunAjaran);
    }

    return $years;
  }

  /**
   * Check status untuk unlock modal di kurikulum index
   */
  public static function getMunaqosyahStatus($tahunAjaran = null): array
  {
    $tahunAjaran = $tahunAjaran ?? self::getCurrentTahunAjaran();

    return [
      'semester_1' => [
        'active' => (bool) self::getActiveSession('1', $tahunAjaran),
        'session' => self::getActiveSession('1', $tahunAjaran)
      ],
      'semester_2' => [
        'active' => (bool) self::getActiveSession('2', $tahunAjaran),
        'session' => self::getActiveSession('2', $tahunAjaran)
      ]
    ];
  }

  // ========================================
  // HELPER METHODS
  // ========================================

  /**
   * Extend session duration
   */
  public function extendDuration($days): bool
  {
    if (!$this->isActive()) return false;

    $this->update([
      'end_date' => $this->end_date->addDays($days)
    ]);

    return true;
  }

  /**
   * End session secara manual
   */
  public function endSession(): bool
  {
    if ($this->isEnded()) return false;

    $this->update(['status' => 'ended']);

    return true;
  }

  /**
   * Reactivate session (hanya jika belum melewati end_date)
   */
  public function reactivate(): bool
  {
    if ($this->end_date < now()) return false;

    $this->update(['status' => 'active']);

    return true;
  }

  /**
   * Get session summary untuk reporting
   */
  public function getSummary(): array
  {
    return [
      'session_info' => [
        'id' => $this->id,
        'semester' => $this->semester_display,
        'tahun_ajaran' => $this->tahun_ajaran,
        'status' => $this->status,
        'date_range' => $this->date_range,
        'duration_days' => $this->duration,
        'remaining_time' => $this->remaining_time
      ],
      'participation' => [
        'total_participants' => $this->total_participants,
        'completion_rate' => $this->completion_rate,
        'average_score' => $this->average_score
      ],
      'statistics' => $this->getStatistics()
    ];
  }
}
