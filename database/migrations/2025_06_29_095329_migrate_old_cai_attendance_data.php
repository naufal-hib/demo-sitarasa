<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\CaiAttendanceConfig;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate existing data to new format
        $configs = CaiAttendanceConfig::all();

        foreach ($configs as $config) {
            if (!$config->sessions_per_day_config && $config->sessions_per_day) {
                // Create sessions_per_day_config from old sessions_per_day
                $sessionsPerDayArray = [];
                for ($i = 0; $i < $config->total_days; $i++) {
                    $sessionsPerDayArray[] = $config->sessions_per_day;
                }

                $config->update([
                    'sessions_per_day_config' => $sessionsPerDayArray
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nothing to do here as we're not removing the old column
    }
};
