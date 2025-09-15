<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KurikulumTarget extends Model
{
  use HasFactory;

  protected $fillable = [
    'class_level',
    'semester',        // TAMBAH INI - BARU
    'tahun_ajaran',    // TAMBAH INI - BARU  
    'category',
    'item_name',
    'assessment_type',
    'total_pages',
    'description',
    'sort_order',
    'is_active'
  ];

  protected $casts = [
    'is_active' => 'boolean',
  ];

  /**
   * Scope untuk target aktif
   */
  public function scopeActive($query)
  {
    return $query->where('is_active', true);
  }

  /**
   * Scope untuk kelas tertentu
   */
  public function scopeForClass($query, $classLevel)
  {
    return $query->where('class_level', $classLevel);
  }

  /**
   * Scope untuk kategori tertentu
   */
  public function scopeForCategory($query, $category)
  {
    return $query->where('category', $category);
  }

  /**
   * Get targets grouped by category
   */
  public static function getTargetsGrouped($classLevel)
  {
    return static::active()
      ->forClass($classLevel)
      ->orderBy('category')
      ->orderBy('sort_order')
      ->get()
      ->groupBy('category');
  }
  /**
   * Scope untuk filter berdasarkan semester - TAMBAH INI
   */
  public function scopeBySemester($query, $semester)
  {
    if ($semester) {
      return $query->where('semester', $semester);
    }
    return $query;
  }

  /**
   * Scope untuk filter berdasarkan tahun ajaran - TAMBAH INI
   */
  public function scopeByTahunAjaran($query, $tahunAjaran)
  {
    if ($tahunAjaran) {
      return $query->where('tahun_ajaran', $tahunAjaran);
    }
    return $query;
  }

  /**
   * Get semester display name - TAMBAH INI
   */
  public function getSemesterDisplayAttribute()
  {
    return $this->semester ? "Semester {$this->semester}" : 'Belum Ditentukan';
  }

  /**
   * Get all available semesters - TAMBAH INI
   */
  public static function getAvailableSemesters()
  {
    return [
      '1' => 'Semester 1',
      '2' => 'Semester 2'
    ];
  }

  /**
   * Get current active tahun ajaran - TAMBAH INI
   */
  public static function getCurrentTahunAjaran()
  {
    return self::distinct('tahun_ajaran')
      ->orderBy('tahun_ajaran', 'desc')
      ->first()?->tahun_ajaran ?? '2024/2025';
  }

  /**
   * Get all available tahun ajaran - TAMBAH INI
   */
  public static function getAvailableTahunAjaran()
  {
    return self::distinct('tahun_ajaran')
      ->orderBy('tahun_ajaran', 'desc')
      ->pluck('tahun_ajaran', 'tahun_ajaran')
      ->toArray();
  }
}
