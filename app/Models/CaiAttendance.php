<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaiAttendance extends Model
{
  use HasFactory;

  protected $fillable = [
    'cai_participant_id',
    'cai_attendance_session_id',
    'status',
    'attendance_time'
  ];

  protected $casts = [
    'attendance_time' => 'datetime'
  ];

  public function participant()
  {
    return $this->belongsTo(CaiParticipant::class, 'cai_participant_id');
  }

  public function session()
  {
    return $this->belongsTo(CaiAttendanceSession::class, 'cai_attendance_session_id');
  }
}
