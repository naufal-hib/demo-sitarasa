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
        Schema::create('munaqosyah_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('semester'); // '1' atau '2'
            $table->string('tahun_ajaran'); // '2024/2025'
            $table->datetime('start_date'); // tanggal mulai munaqosyah
            $table->datetime('end_date'); // batas akhir munaqosyah
            $table->enum('status', ['draft', 'active', 'ended'])->default('draft');
            $table->unsignedBigInteger('created_by'); // user yang membuat session
            $table->text('description')->nullable(); // deskripsi session
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users');
            $table->unique(['semester', 'tahun_ajaran']); // satu semester per tahun ajaran
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('munaqosyah_sessions');
    }
};
