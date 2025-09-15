<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCurrentClassToGenerationsTable extends Migration
{
  public function up()
  {
    Schema::table('generations', function (Blueprint $table) {
      $table->string('current_class', 10)->nullable()->after('level_id')
        ->comment('Kelas saat ini: PAUD, TK, 1-6 (SD), 1-3 (SMP/SMA), atau AUTO (Usman)');
    });
  }

  public function down()
  {
    Schema::table('generations', function (Blueprint $table) {
      $table->dropColumn('current_class');
    });
  }
}