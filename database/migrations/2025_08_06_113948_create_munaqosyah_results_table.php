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
        Schema::create('munaqosyah_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('munaqosyah_session_id');
            $table->unsignedBigInteger('generation_id');
            $table->string('class_level_tested'); // kelas yang diujikan (bisa beda dengan current_class)
            $table->boolean('is_class_adjusted')->default(false); // true jika materi diturunkan
            $table->text('adjustment_reason')->nullable(); // alasan penyesuaian kelas
            $table->decimal('average_score', 5, 2)->default(0); // rata-rata nilai
            $table->json('score_details'); // detail nilai per kategori/item
            $table->enum('status', ['completed', 'partial'])->default('completed');
            $table->unsignedBigInteger('assessed_by'); // user yang menilai
            $table->text('notes')->nullable(); // catatan tambahan
            $table->timestamps();

            $table->foreign('munaqosyah_session_id')->references('id')->on('munaqosyah_sessions')->onDelete('cascade');
            $table->foreign('generation_id')->references('id')->on('generations')->onDelete('cascade');
            $table->foreign('assessed_by')->references('id')->on('users');

            // Satu generus hanya bisa dinilai sekali per session
            $table->unique(['munaqosyah_session_id', 'generation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('munaqosyah_results');
    }
};
