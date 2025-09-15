<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaiActivity extends Model
{
  use HasFactory;

  // Update fillable dengan prefix_code
  protected $fillable = ['name', 'year', 'status', 'prefix_code'];

  public function participants()
  {
    return $this->hasMany(CaiParticipant::class);
  }

  public function attendanceConfig()
  {
    return $this->hasOne(CaiAttendanceConfig::class);
  }

  public function attendanceSessions()
  {
    return $this->hasMany(CaiAttendanceSession::class);
  }

  // Helper untuk check apakah semua sesi sudah closed
  public function checkIfCompleted()
  {
    $allSessionsClosed = $this->attendanceSessions()
      ->where('status', '!=', 'closed')
      ->count() === 0;

    if ($allSessionsClosed && $this->attendanceSessions()->count() > 0) {
      $this->update(['status' => 'selesai']);
    }
  }

  // Update generate participant ID untuk menggunakan prefix_code
  public function generateParticipantId()
  {
    // Pastikan prefix_code sudah diset
    if (!$this->prefix_code) {
      throw new \Exception('Prefix code belum diset untuk kegiatan ini. Silakan set prefix code terlebih dahulu.');
    }

    $year = substr($this->year, -2); // Ambil 2 digit terakhir
    $prefix = strtoupper($this->prefix_code); // Pastikan uppercase

    // Cari nomor urut terakhir berdasarkan prefix dan tahun yang sama
    $lastParticipant = $this->participants()
      ->where('participant_id', 'LIKE', $prefix . $year . '%')
      ->orderBy('participant_id', 'desc')
      ->first();

    if ($lastParticipant) {
      // Ambil 3 digit terakhir dari participant_id
      $lastNumber = intval(substr($lastParticipant->participant_id, -3));
      $nextNumber = $lastNumber + 1;
    } else {
      $nextNumber = 1;
    }

    return sprintf("%s%s%03d", $prefix, $year, $nextNumber);
  }

  // Method untuk cek apakah prefix sudah diset
  public function hasPrefixCode()
  {
    return !empty($this->prefix_code);
  }

  // Method untuk set prefix code (untuk kegiatan yang sudah ada)
  public function setPrefixCode($prefix)
  {
    if (strlen($prefix) !== 3) {
      throw new \Exception('Prefix code harus tepat 3 karakter');
    }

    $this->update(['prefix_code' => strtoupper($prefix)]);
    return $this;
  }
}