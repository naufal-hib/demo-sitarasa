<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKurikulumTargetsTable extends Migration
{
  public function up()
  {
    Schema::create('kurikulum_targets', function (Blueprint $table) {
      $table->id();
      $table->string('class_level', 20); // PAUD, TK, SD1, SD2, dst
      $table->string('category', 50); // bacaan_quran, hafalan_surat, hafalan_doa, makna_quran, makna_hadist
      $table->string('item_name'); // nama target
      $table->string('assessment_type', 20); // rating atau pages
      $table->integer('total_pages')->nullable(); // untuk assessment_type = pages
      $table->text('description')->nullable();
      $table->integer('sort_order')->default(0);
      $table->boolean('is_active')->default(true);
      $table->timestamps();

      $table->index(['class_level', 'category']);
      $table->index(['assessment_type', 'is_active']);
    });
  }

  public function down()
  {
    Schema::dropIfExists('kurikulum_targets');
  }
}