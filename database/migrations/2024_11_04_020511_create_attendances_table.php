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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('attendance_sessions')->onDelete('cascade');
            $table->foreignId('generation_id')->constrained('generations')->onDelete('cascade');
            $table->string('attendance_code')->unique(); // Format: dmYNIG
            $table->dateTime('attendance_time');
            $table->enum('status', ['hadir', 'izin', 'alfa'])->default('hadir');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Tambahan index untuk performa
            $table->index('attendance_time');
            $table->index('attendance_code');
            $table->index(['session_id', 'generation_id']); // Composite index untuk cek duplikasi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
