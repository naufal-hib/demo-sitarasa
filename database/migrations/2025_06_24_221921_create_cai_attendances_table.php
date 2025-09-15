<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cai_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cai_participant_id')->constrained()->onDelete('cascade');
            $table->foreignId('cai_attendance_session_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['hadir', 'izin']);
            $table->timestamp('attendance_time');
            $table->timestamps();

            // Gunakan nama yang lebih pendek untuk unique constraint
            $table->unique(['cai_participant_id', 'cai_attendance_session_id'], 'cai_participant_session_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cai_attendances');
    }
};
