<?php
// File: database/migrations/YYYY_MM_DD_HHMMSS_update_jenis_pengajuan_enum_add_hapus_generus.php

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
        // Update enum jenis_pengajuan untuk menambahkan 'Hapus Generus'
        // Menggunakan raw SQL karena Laravel tidak support alter enum secara langsung
        DB::statement("ALTER TABLE pengajuan_updates MODIFY COLUMN jenis_pengajuan ENUM('Edit Data Generus','Naik Kelas','Pindah Sambung','Tambah Generus','Hapus Generus') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback: hapus 'Hapus Generus' dari enum
        // PERHATIAN: Pastikan tidak ada data dengan jenis_pengajuan = 'Hapus Generus' sebelum rollback
        DB::statement("DELETE FROM pengajuan_updates WHERE jenis_pengajuan = 'Hapus Generus'");
        DB::statement("ALTER TABLE pengajuan_updates MODIFY COLUMN jenis_pengajuan ENUM('Edit Data Generus','Naik Kelas','Pindah Sambung','Tambah Generus') NOT NULL");
    }
};
