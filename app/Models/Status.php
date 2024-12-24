<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    /** @use HasFactory<\Database\Factories\StatusFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function generations(): HasMany
    {
        return $this->hasMany(Generation::class, 'status_id');
    }

    public function pengajuanUpdates(): HasMany
    {
        return $this->hasMany(PengajuanUpdate::class, 'ket_status_baru');
    }
}
