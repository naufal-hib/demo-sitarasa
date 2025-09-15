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
    Schema::create('achievements', function (Blueprint $table) {
      $table->id();
      $table->foreignId('generation_id')->constrained('generations')->onDelete('cascade');
      $table->enum('type', ['quran', 'hadith']);
      $table->string('chapter');
      $table->integer('total_pages');
      $table->integer('completed_pages')->default(0);
      $table->decimal('percentage', 5, 2)->default(0);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('achievements');
  }
};
