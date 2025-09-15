<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom prefix_code ke tabel cai_activities
        Schema::table('cai_activities', function (Blueprint $table) {
            $table->string('prefix_code', 3)->nullable()->after('year');
        });

        // 2. Set prefix_code untuk data yang sudah ada menjadi 'CAI'
        DB::table('cai_activities')
            ->whereNull('prefix_code')
            ->update(['prefix_code' => 'CAI']);

        // 3. Ubah kolom shirt_size menjadi other_info di tabel cai_participants
        Schema::table('cai_participants', function (Blueprint $table) {
            $table->renameColumn('shirt_size', 'other_info');
        });

        // 4. Setelah rename, buat prefix_code menjadi required
        Schema::table('cai_activities', function (Blueprint $table) {
            $table->string('prefix_code', 3)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback perubahan
        Schema::table('cai_activities', function (Blueprint $table) {
            $table->dropColumn('prefix_code');
        });

        Schema::table('cai_participants', function (Blueprint $table) {
            $table->renameColumn('other_info', 'shirt_size');
        });
    }
};