<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaiAttendanceSession extends Model
{
  use HasFactory;

  protected $fillable = [
    'cai_activity_id',
    'day_number',
    'date',
    'session_number',
    'session_name',  // Tambahan field baru
    'status'
  ];

  protected $casts = [
    'date' => 'date'
  ];

  public function activity()
  {
    return $this->belongsTo(CaiActivity::class, 'cai_activity_id');
  }

  public function attendances()
  {
    return $this->hasMany(CaiAttendance::class, 'cai_attendance_session_id');
  }

  // Auto update status berdasarkan tanggal
  public function updateStatusByDate()
  {
    $today = Carbon::today();

    if ($this->date->lt($today)) {
      // Jika tanggal sudah lewat tapi masih locked, ubah ke open
      if ($this->status === 'locked') {
        $this->update(['status' => 'open']);
      }
    } elseif ($this->date->eq($today)) {
      // Jika hari ini dan masih locked, ubah ke open
      if ($this->status === 'locked') {
        $this->update(['status' => 'open']);
      }
    }
  }

  // Helper untuk mendapatkan nama sesi yang akan ditampilkan
  public function getDisplayName()
  {
    return $this->session_name ?: 'Sesi ' . $this->session_number;
  }
}
