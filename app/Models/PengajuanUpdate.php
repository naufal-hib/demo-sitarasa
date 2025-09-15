<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanUpdate extends Model
{
  use HasFactory;

  protected $fillable = [
    'generation_id',
    'user_id',
    'jenis_pengajuan',
    'nama_baru',
    'gender_baru',
    'tanggal_lahir_baru',
    'whatsapp_baru',
    'jenjang_baru',
    'village_baru',
    'group_baru',
    'status_baru',
    'ket_status_baru',
    'status_pengajuan',
    'catatan',
    // BARU: Field untuk hapus generus
    'alasan_hapus',
    'alasan_hapus_detail'
  ];

  public function generation()
  {
    return $this->belongsTo(Generation::class, 'generation_id');
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function jenjang()
  {
    return $this->belongsTo(Level::class, 'jenjang_baru');
  }

  public function village()
  {
    return $this->belongsTo(Village::class, 'village_baru');
  }

  public function group()
  {
    return $this->belongsTo(Group::class, 'group_baru');
  }

  public function ketstatus()
  {
    return $this->belongsTo(Status::class, 'ket_status_baru');
  }

  // BARU: Helper method untuk mendapatkan label alasan hapus
  public function getAlasanHapusLabelAttribute()
  {
    $labels = [
      'menikah' => 'Generus Sudah Menikah',
      'pindah_daerah_lain' => 'Generus Pindah Sambung Ke Daerah Lain',
      'lainnya' => 'Alasan Lainnya'
    ];

    return $labels[$this->alasan_hapus] ?? $this->alasan_hapus;
  }

  // BARU: Helper method untuk mendapatkan full reason deletion
  public function getFullDeletionReasonAttribute()
  {
    if (!$this->alasan_hapus) {
      return null;
    }

    $reason = $this->alasan_hapus_label;

    if ($this->alasan_hapus === 'lainnya' && $this->alasan_hapus_detail) {
      $reason .= ': ' . $this->alasan_hapus_detail;
    }

    return $reason;
  }
}
