<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cai_attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cai_activity_id')->constrained()->onDelete('cascade');
            $table->integer('day_number');
            $table->date('date');
            $table->integer('session_number');
            $table->enum('status', ['locked', 'open', 'closed'])->default('locked');
            $table->timestamps();

            // Gunakan nama index yang lebih pendek
            $table->index(['cai_activity_id', 'day_number', 'session_number'], 'cai_sessions_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cai_attendance_sessions');
    }
};
