<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = ['activity_type_id', 'start_time', 'end_time', 'is_active', 'created_by'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean'
    ];


    public function activityType(): BelongsTo
    {
        return $this->belongsTo(ActivityType::class);
    }


    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }

    public function isCurrentlyActive()
    {
        $now = Carbon::now();
        return $this->is_active &&
            $now->greaterThanOrEqualTo($this->start_time) &&
            $now->lessThan($this->end_time);
    }
}
