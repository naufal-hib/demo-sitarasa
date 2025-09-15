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
        Schema::table('pengajuan_updates', function (Blueprint $table) {
            // Kolom untuk alasan hapus
            $table->enum('alasan_hapus', ['menikah', 'pindah_daerah_lain', 'lainnya'])->nullable()->after('ket_status_baru');
            $table->text('alasan_hapus_detail')->nullable()->after('alasan_hapus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_updates', function (Blueprint $table) {
            $table->dropColumn(['alasan_hapus', 'alasan_hapus_detail']);
        });
    }
};
