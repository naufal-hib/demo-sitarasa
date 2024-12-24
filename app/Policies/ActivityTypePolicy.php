<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ActivityType;

class ActivityTypePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function delete(User $user, ActivityType $activityType)
    {
        // Pastikan hanya user dari desa yang sama yang bisa menghapus
        return $user->village_id === $activityType->village_id;
    }
}
