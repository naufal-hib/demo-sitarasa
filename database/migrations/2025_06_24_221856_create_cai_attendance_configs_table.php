<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cai_attendance_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cai_activity_id')->constrained()->onDelete('cascade');
            $table->integer('sessions_per_day'); // 1-7
            $table->integer('total_days'); // 3-10
            $table->json('activity_dates'); // Array tanggal kegiatan
            $table->timestamps();

            $table->unique('cai_activity_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cai_attendance_configs');
    }
};
