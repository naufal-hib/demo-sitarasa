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
        Schema::create('activity_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('level', ['daerah', 'desa', 'kelompok']);
            $table->unsignedBigInteger('village_id')->constrained(table: 'villages', indexName: 'activity_types_village_id')->nullable()->onDelete('cascade');
            $table->unsignedBigInteger('group_id')->constrained(table: 'groups', indexName: 'activity_types_group_id')->nullable()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            // Tambahan index untuk performa
            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_types');
    }
};
