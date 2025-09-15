<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaiAttendanceConfig extends Model
{
  use HasFactory;

  protected $fillable = [
    'cai_activity_id',
    'sessions_per_day',
    'sessions_per_day_config', // Tambahan untuk config per hari
    'total_days',
    'activity_dates'
  ];

  protected $casts = [
    'activity_dates' => 'array',
    'sessions_per_day_config' => 'array' // Cast JSON ke array
  ];

  public function activity()
  {
    return $this->belongsTo(CaiActivity::class, 'cai_activity_id');
  }

  /**
   * Get sessions count for specific day
   * Backward compatible dengan data lama
   */
  public function getSessionsForDay($dayNumber)
  {
    // Jika ada config per hari, gunakan itu
    if ($this->sessions_per_day_config && isset($this->sessions_per_day_config[$dayNumber - 1])) {
      return $this->sessions_per_day_config[$dayNumber - 1];
    }

    // Fallback ke sessions_per_day untuk backward compatibility
    return $this->sessions_per_day;
  }
}
