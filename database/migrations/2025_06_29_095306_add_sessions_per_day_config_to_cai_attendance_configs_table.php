<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cai_attendance_configs', function (Blueprint $table) {
            // Tambah kolom untuk menyimpan konfigurasi sesi per hari
            $table->json('sessions_per_day_config')->nullable()->after('sessions_per_day');

            // sessions_per_day column tetap ada untuk backward compatibility
            // tapi akan di-deprecate nantinya
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cai_attendance_configs', function (Blueprint $table) {
            $table->dropColumn('sessions_per_day_config');
        });
    }
};
