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
        Schema::create('generations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->date('born_date');
            $table->integer('age');
            $table->enum('gender', ['L', 'P']);
            $table->string('whatsapp')->nullable();
            $table->foreignId('group_id')->constrained(table: 'groups', indexName: 'generations_group_id')->onDelete('cascade');
            $table->foreignId('village_id')->constrained(table: 'villages', indexName: 'generations_village_id')->onDelete('cascade');
            $table->foreignId('level_id')->constrained(table: 'levels', indexName: 'generations_level_id')->onDelete('cascade');
            $table->foreignId('status_id')->constrained(table: 'statuses', indexName: 'generations_status_id')->onDelete('cascade');
            $table->string('NIG')->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generations');
    }
};
