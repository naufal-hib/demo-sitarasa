<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaiParticipant extends Model
{
  use HasFactory;

  // Update fillable: shirt_size diganti other_info
  protected $fillable = [
    'cai_activity_id',
    'participant_id',
    'name',
    'origin',
    'other_info'  // Ganti dari shirt_size
  ];

  public function activity()
  {
    return $this->belongsTo(CaiActivity::class, 'cai_activity_id');
  }

  public function attendances()
  {
    return $this->hasMany(CaiAttendance::class, 'cai_participant_id');
  }
}