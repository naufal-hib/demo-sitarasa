<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cai_activities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // CAI 2025, CAI 2026
            $table->year('year');
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cai_activities');
    }
};
