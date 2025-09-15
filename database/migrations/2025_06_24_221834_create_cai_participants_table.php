<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cai_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cai_activity_id')->constrained()->onDelete('cascade');
            $table->string('participant_id')->unique();
            $table->string('name');
            $table->string('origin');
            $table->string('shirt_size')->nullable();
            $table->timestamps();

            // Gunakan nama index yang lebih pendek
            $table->index(['cai_activity_id', 'name'], 'cai_participants_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cai_participants');
    }
};
