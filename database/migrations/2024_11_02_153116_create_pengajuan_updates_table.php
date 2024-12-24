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
        Schema::create('pengajuan_updates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('generation_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->enum('jenis_pengajuan', ['Edit Data Generus', 'Naik Kelas', 'Pindah Sambung', 'Tambah Generus']);
            $table->string('nama_baru')->nullable();
            $table->string('gender_baru')->nullable();
            $table->date('tanggal_lahir_baru')->nullable();
            $table->string('whatsapp_baru')->nullable();
            $table->unsignedBigInteger('jenjang_baru')->nullable();
            $table->unsignedBigInteger('village_baru')->nullable();
            $table->unsignedBigInteger('group_baru')->nullable();
            $table->string('status_baru')->nullable();
            $table->unsignedBigInteger('ket_status_baru')->nullable();
            $table->enum('status_pengajuan', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('generation_id')->references('id')->on('generations')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_updates');
    }
};
