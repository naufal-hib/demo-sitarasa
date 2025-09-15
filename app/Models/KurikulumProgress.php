<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KurikulumProgress extends Model
{
  use HasFactory;

  protected $table = 'kurikulum_progress';

  protected $fillable = [
    'generation_id',
    'class_level',
    'category',
    'item_name',
    'assessment_type',
    'rating',
    'percentage',
    'completed_pages',
    'total_pages',
    'page_percentage',
    'notes',
    'updated_by'
  ];

  protected $casts = [
    'page_percentage' => 'decimal:2',
  ];

  /**
   * Relasi ke Generation
   */
  public function generation()
  {
    return $this->belongsTo(Generation::class);
  }

  /**
   * Relasi ke User (yang update)
   */
  public function updatedBy()
  {
    return $this->belongsTo(User::class, 'updated_by');
  }

  /**
   * Relasi ke target kurikulum
   */
  public function target()
  {
    return $this->belongsTo(KurikulumTarget::class, 'item_name', 'item_name')
      ->where('class_level', $this->class_level)
      ->where('category', $this->category);
  }

  /**
   * Mutator untuk auto-calculate percentage dari rating
   */
  public function setRatingAttribute($value)
  {
    $this->attributes['rating'] = $value;

    if ($value) {
      $percentageMap = [
        'A' => 100,
        'B' => 75,
        'C' => 50,
        'D' => 25
      ];

      $this->attributes['percentage'] = $percentageMap[$value] ?? 0;
    }
  }

  /**
   * Mutator untuk auto-calculate page_percentage
   */
  public function setCompletedPagesAttribute($value)
  {
    $this->attributes['completed_pages'] = $value;

    if ($value && $this->total_pages) {
      $this->attributes['page_percentage'] = ($value / $this->total_pages) * 100;
    }
  }

  /**
   * Get progress percentage (unified untuk rating dan pages)
   */
  public function getProgressPercentageAttribute()
  {
    if ($this->assessment_type === 'rating') {
      return $this->percentage ?? 0;
    } elseif ($this->assessment_type === 'pages') {
      return $this->page_percentage ?? 0;
    }

    return 0;
  }

  /**
   * Get display value untuk progress
   */
  public function getDisplayValueAttribute()
  {
    if ($this->assessment_type === 'rating') {
      return $this->rating ? "{$this->rating} ({$this->percentage}%)" : 'Belum';
    } elseif ($this->assessment_type === 'pages') {
      return $this->completed_pages ? "{$this->completed_pages}/{$this->total_pages}" : 'Belum';
    }

    return 'Belum';
  }
}