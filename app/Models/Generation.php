<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Generation extends Model
{
    /** @use HasFactory<\Database\Factories\GenerationFactory> */
    use HasFactory;
    use SoftDeletes;


    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $dates = ['born_date'];
    protected $casts = [
        'born_date' => 'date',
    ];
    protected $with = ['group', 'village', 'level', 'status'];


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->NIG) {
                $model->NIG = $model->generateNIG();
            }

            $model->age = $model->calculateAge();

            if (!$model->uuid) {
                $model->uuid = (string) \Ramsey\Uuid\Uuid::uuid4();
            }
        });
    }

    public function generateNIG(): string
    {
        $villageCode = $this->village ? $this->village->village_code : 'XX';
        $groupCode = $this->group ? $this->group->group_code : 'XX';
        $year = Carbon::now()->format('y');

        // Mengambil NIG terakhir termasuk yang soft deleted
        $lastNIG = self::withTrashed()
            ->whereYear('created_at', Carbon::now()->year)
            ->max('NIG');

        $sequence = $lastNIG ? intval(substr($lastNIG, -4)) + 1 : 1;

        $nig = sprintf("%s%s%s%04d", $villageCode, $groupCode, $year, $sequence);

        // Memastikan NIG unik (termasuk yang soft deleted)
        while (self::withTrashed()->where('NIG', $nig)->exists()) {
            $sequence++;
            $nig = sprintf("%s%s%s%04d", $villageCode, $groupCode, $year, $sequence);
        }

        return $nig;
    }

    private function calculateAge(): int
    {
        if (!$this->born_date) {
            return 0;
        }

        $born_date = $this->born_date instanceof Carbon
            ? $this->born_date
            : Carbon::parse($this->born_date);

        return $born_date->age;
    }




    //-----------------------
    // RELASI ANTAR TABEL
    //-----------------------

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'generation_id');
    }
}
