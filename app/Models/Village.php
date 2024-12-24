<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Village extends Model
{
    /** @use HasFactory<\Database\Factories\VillageFactory> */
    use HasFactory;

    protected $guarded = [
        'id',
    ];

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'village_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'village_id');
    }

    public function generations(): HasMany
    {
        return $this->hasMany(Generation::class, 'village_id');
    }

    public function activityTypes(): HasMany
    {
        return $this->hasMany(ActivityType::class, 'village_id');
    }

    public function pengajuans(): HasMany
    {
        return $this->hasMany(PengajuanUpdate::class, 'village_baru');
    }
}
