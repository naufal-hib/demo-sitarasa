<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Level extends Model
{
    /** @use HasFactory<\Database\Factories\LevelFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function generations(): HasMany
    {
        return $this->hasMany(Generation::class, 'level_id');
    }
    public function pengajuans(): HasMany
    {
        return $this->hasMany(PengajuanUpdate::class, 'jenjang_baru');
    }
}
