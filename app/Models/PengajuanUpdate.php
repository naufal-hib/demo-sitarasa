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
        'catatan'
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
}
