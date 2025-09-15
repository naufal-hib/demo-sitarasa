<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKurikulumProgressTable extends Migration
{
  public function up()
  {
    Schema::create('kurikulum_progress', function (Blueprint $table) {
      $table->id();
      $table->foreignId('generation_id')->constrained('generations')->onDelete('cascade');
      $table->string('class_level', 20); // PAUD, TK, SD1, SD2, ..., SMP1, SMA1, etc
      $table->string('category', 50); // bacaan_quran, hafalan_surat, hafalan_doa, makna_quran, makna_hadist
      $table->string('item_name'); // nama surat, nama doa, nama kitab, juz, dll
      $table->string('assessment_type', 20); // rating (A/B/C/D) atau pages (input halaman)

      // Untuk rating A/B/C/D
      $table->enum('rating', ['A', 'B', 'C', 'D'])->nullable();
      $table->tinyInteger('percentage')->nullable(); // 0, 25, 50, 75, 100

      // Untuk input halaman
      $table->integer('completed_pages')->nullable();
      $table->integer('total_pages')->nullable();
      $table->decimal('page_percentage', 5, 2)->nullable();

      $table->text('notes')->nullable();
      $table->foreignId('updated_by')->nullable()->constrained('users');
      $table->timestamps();

      // Index untuk performa
      $table->index(['generation_id', 'class_level']);
      $table->index(['category', 'assessment_type']);

      // Unique constraint untuk mencegah duplikasi
      $table->unique(['generation_id', 'class_level', 'category', 'item_name'], 'unique_progress');
    });
  }

  public function down()
  {
    Schema::dropIfExists('kurikulum_progress');
  }
}