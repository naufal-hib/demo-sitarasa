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
    Schema::create('achievement_chapters', function (Blueprint $table) {
      $table->id();
      $table->enum('type', ['quran', 'hadith']);
      $table->string('name');
      $table->integer('total_pages');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('achievement_chapters');
  }
};
