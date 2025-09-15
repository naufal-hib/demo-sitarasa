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
    Schema::table('cai_attendance_sessions', function (Blueprint $table) {
      $table->string('session_name')->nullable()->after('session_number');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('cai_attendance_sessions', function (Blueprint $table) {
      $table->dropColumn('session_name');
    });
  }
};
