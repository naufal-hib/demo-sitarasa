<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Village;
use App\Models\AttendanceSession;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActivityType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean'
    ];


    public function activityType(): HasMany
    {
        return $this->hasMany(AttendanceSession::class, 'activity_type_id');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function currentSession()
    {
        return $this->hasOne(AttendanceSession::class)
            ->where('is_active', true)
            ->where('start_time', '<=', Carbon::now())
            ->where('end_time', '>', Carbon::now())
            ->latest();
    }
}
