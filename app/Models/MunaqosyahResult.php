<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MunaqosyahResult extends Model
{
  use HasFactory;

  protected $fillable = [
    'munaqosyah_session_id',
    'generation_id',
    'class_level_tested',
    'is_class_adjusted',
    'adjustment_reason',
    'average_score',
    'score_details',
    'status',
    'assessed_by',
    'notes'
  ];

  protected $casts = [
    'score_details' => 'array',
    'is_class_adjusted' => 'boolean',
    'average_score' => 'decimal:2',
  ];

  /**
   * Relasi ke MunaqosyahSession
   */
  public function session(): BelongsTo
  {
    return $this->belongsTo(MunaqosyahSession::class, 'munaqosyah_session_id');
  }

  /**
   * Relasi ke Generation
   */
  public function generation(): BelongsTo
  {
    return $this->belongsTo(Generation::class);
  }

  /**
   * Relasi ke User yang menilai
   */
  public function assessor(): BelongsTo
  {
    return $this->belongsTo(User::class, 'assessed_by');
  }

  // ========================================
  // SCOPES - TAMBAHAN BARU
  // ========================================

  /**
   * Scope untuk session tertentu
   */
  public function scopeBySession($query, $sessionId)
  {
    return $query->where('munaqosyah_session_id', $sessionId);
  }

  /**
   * Scope untuk village tertentu
   */
  public function scopeByVillage($query, $villageId)
  {
    return $query->whereHas('generation', function ($q) use ($villageId) {
      $q->where('village_id', $villageId);
    });
  }

  /**
   * Scope untuk group tertentu
   */
  public function scopeByGroup($query, $groupId)
  {
    return $query->whereHas('generation', function ($q) use ($groupId) {
      $q->where('group_id', $groupId);
    });
  }

  /**
   * Scope untuk level tertentu
   */
  public function scopeByLevel($query, $levelId)
  {
    return $query->whereHas('generation', function ($q) use ($levelId) {
      $q->where('level_id', $levelId);
    });
  }

  /**
   * Scope untuk pencarian nama/NIG
   */
  public function scopeSearch($query, $search)
  {
    return $query->whereHas('generation', function ($q) use ($search) {
      $q->where('name', 'like', "%{$search}%")
        ->orWhere('NIG', 'like', "%{$search}%");
    });
  }

  /**
   * Scope untuk status tertentu
   */
  public function scopeByStatus($query, $status)
  {
    return $query->where('status', $status);
  }

  /**
   * Scope untuk hasil yang sudah complete
   */
  public function scopeCompleted($query)
  {
    return $query->where('status', 'completed');
  }

  /**
   * Scope untuk hasil yang class adjusted
   */
  public function scopeAdjusted($query)
  {
    return $query->where('is_class_adjusted', true);
  }

  // ========================================
  // METHODS & ATTRIBUTES - TAMBAHAN BARU
  // ========================================

  /**
   * Get class level display name
   */
  public function getClassLevelDisplayAttribute(): string
  {
    $classLevels = [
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

    return $classLevels[$this->class_level_tested] ?? $this->class_level_tested;
  }

  /**
   * Get grade/rating berdasarkan average score
   */
  public function getGradeAttribute(): string
  {
    $score = $this->average_score;

    if ($score >= 90) return 'A';
    if ($score >= 75) return 'B';
    if ($score >= 60) return 'C';
    if ($score >= 50) return 'D';

    return 'E';
  }

  /**
   * Get status badge color untuk UI
   */
  public function getStatusColorAttribute(): string
  {
    switch ($this->status) {
      case 'completed':
        return 'green';
      case 'partial':
        return 'yellow';
      default:
        return 'gray';
    }
  }

  /**
   * Check apakah hasil ini lulus (minimal grade C)
   */
  public function isPassedAttribute(): bool
  {
    return $this->average_score >= 60;
  }

  /**
   * Get total items yang dinilai
   */
  public function getTotalItemsAttribute(): int
  {
    if (!$this->score_details) return 0;

    $total = 0;
    foreach ($this->score_details as $category => $items) {
      $total += count($items);
    }

    return $total;
  }

  /**
   * Get total items yang completed (memiliki nilai)
   */
  public function getCompletedItemsAttribute(): int
  {
    if (!$this->score_details) return 0;

    $completed = 0;
    foreach ($this->score_details as $category => $items) {
      foreach ($items as $item) {
        if ($item['percentage'] > 0) {
          $completed++;
        }
      }
    }

    return $completed;
  }

  /**
   * Get completion percentage untuk progress bar
   */
  public function getCompletionPercentageAttribute(): float
  {
    $total = $this->total_items;
    return $total > 0 ? ($this->completed_items / $total) * 100 : 0;
  }

  /**
   * Get kategori dengan nilai tertinggi
   */
  public function getBestCategoryAttribute(): ?string
  {
    if (!$this->score_details) return null;

    $bestCategory = null;
    $bestScore = 0;

    foreach ($this->score_details as $category => $items) {
      $categoryScore = 0;
      $itemCount = 0;

      foreach ($items as $item) {
        $categoryScore += $item['percentage'];
        $itemCount++;
      }

      $averageScore = $itemCount > 0 ? $categoryScore / $itemCount : 0;

      if ($averageScore > $bestScore) {
        $bestScore = $averageScore;
        $bestCategory = $category;
      }
    }

    return $bestCategory;
  }

  /**
   * Get kategori dengan nilai terendah
   */
  public function getWeakestCategoryAttribute(): ?string
  {
    if (!$this->score_details) return null;

    $weakestCategory = null;
    $weakestScore = 100;

    foreach ($this->score_details as $category => $items) {
      $categoryScore = 0;
      $itemCount = 0;

      foreach ($items as $item) {
        $categoryScore += $item['percentage'];
        $itemCount++;
      }

      $averageScore = $itemCount > 0 ? $categoryScore / $itemCount : 0;

      if ($averageScore < $weakestScore) {
        $weakestScore = $averageScore;
        $weakestCategory = $category;
      }
    }

    return $weakestCategory;
  }

  /**
   * Format assessment date untuk display
   */
  public function getAssessmentDateAttribute(): string
  {
    return $this->created_at->format('d M Y H:i');
  }

  /**
   * Get summary text untuk hasil munaqosyah
   */
  public function getSummaryTextAttribute(): string
  {
    $grade = $this->grade;
    $passed = $this->is_passed ? 'LULUS' : 'BELUM LULUS';
    $adjustment = $this->is_class_adjusted ? ' (MATERI DISESUAIKAN)' : '';

    return "Grade {$grade} - {$passed}{$adjustment}";
  }

  // ========================================
  // STATIC METHODS
  // ========================================

  /**
   * Get statistics untuk session tertentu
   */
  public static function getSessionStatistics($sessionId): array
  {
    $results = self::where('munaqosyah_session_id', $sessionId)->get();

    if ($results->isEmpty()) {
      return [
        'total_participants' => 0,
        'average_score' => 0,
        'highest_score' => 0,
        'lowest_score' => 0,
        'total_passed' => 0,
        'total_adjusted' => 0,
        'grade_distribution' => ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0]
      ];
    }

    $gradeDistribution = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];

    foreach ($results as $result) {
      $gradeDistribution[$result->grade]++;
    }

    return [
      'total_participants' => $results->count(),
      'average_score' => $results->avg('average_score'),
      'highest_score' => $results->max('average_score'),
      'lowest_score' => $results->min('average_score'),
      'total_passed' => $results->where('average_score', '>=', 60)->count(),
      'total_adjusted' => $results->where('is_class_adjusted', true)->count(),
      'grade_distribution' => $gradeDistribution
    ];
  }

  /**
   * Generate laporan untuk session
   */
  public static function generateSessionReport($sessionId): array
  {
    $results = self::with(['generation.village', 'generation.group', 'generation.level'])
      ->where('munaqosyah_session_id', $sessionId)
      ->orderBy('average_score', 'desc')
      ->get();

    $statistics = self::getSessionStatistics($sessionId);

    return [
      'results' => $results,
      'statistics' => $statistics,
      'summary' => $statistics // alias for backward compatibility
    ];
  }

  /**
   * Get status penyesuaian (Sesuai/Ditingkatkan/Diturunkan)
   */
  public function getAdjustmentStatusAttribute(): string
  {
    try {
      // Ambil kelas yang seharusnya dari generation
      $expectedClass = $this->generation->getExpectedClass();
      $testedClass = $this->class_level_tested;

      // Debug log untuk troubleshooting
      \Log::info("Adjustment Status Debug", [
        'generation_name' => $this->generation->name,
        'expected_class' => $expectedClass,
        'tested_class' => $testedClass,
        'is_class_adjusted' => $this->is_class_adjusted
      ]);

      if (!$expectedClass || !$testedClass) {
        return 'Sesuai'; // Default jika tidak bisa tentukan
      }

      // Jika sama persis, pasti sesuai
      if ($expectedClass === $testedClass) {
        return 'Sesuai';
      }

      // Mapping urutan kelas (sama seperti di MunaqosyahController)
      $classOrder = [
        'CABERAWIT_A' => 1,
        'CABERAWIT_B' => 2,
        'CABERAWIT_C' => 3,
        'CABERAWIT_D' => 4,
        'PRAREMAJA_1' => 5,
        'PRAREMAJA_2' => 6,
        'PRAREMAJA_3' => 7,
        'REMAJA_1' => 8,
        'REMAJA_2' => 9,
        'REMAJA_3' => 10,
        'PRANIKAH1' => 11,
        'PRANIKAH2' => 12,
        'PRANIKAH3' => 13,
        'PRANIKAH4' => 14
      ];

      $expectedOrder = $classOrder[$expectedClass] ?? 0;
      $testedOrder = $classOrder[$testedClass] ?? 0;

      // Debug log level order
      \Log::info("Class Order Debug", [
        'expected_order' => $expectedOrder,
        'tested_order' => $testedOrder
      ]);

      if ($testedOrder < $expectedOrder) {
        return 'Diturunkan';
      } elseif ($testedOrder > $expectedOrder) {
        return 'Ditingkatkan';
      } else {
        return 'Sesuai';
      }
    } catch (\Exception $e) {
      \Log::error("Error calculating adjustment status: " . $e->getMessage());
      return 'Sesuai'; // Safe fallback
    }
  }


  /**
   * Get badge color untuk status penyesuaian
   */
  public function getAdjustmentBadgeColorAttribute(): string
  {
    switch ($this->adjustment_status) {
      case 'Sesuai':
        return 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100';
      case 'Ditingkatkan':
        return 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100';
      case 'Diturunkan':
        return 'bg-orange-100 text-orange-800 dark:bg-orange-800 dark:text-orange-100';
      default:
        return 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-100';
    }
  }
}
