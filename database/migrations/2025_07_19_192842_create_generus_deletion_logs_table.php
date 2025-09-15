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
        Schema::create('generus_deletion_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generation_id')->constrained('generations')->onDelete('cascade');
            $table->foreignId('pengajuan_id')->nullable()->constrained('pengajuan_updates')->onDelete('set null');
            $table->enum('action', ['deleted', 'restored', 'force_deleted']);
            $table->string('reason')->nullable();
            $table->text('reason_detail')->nullable();
            $table->foreignId('performed_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('performed_at');
            $table->text('additional_notes')->nullable();
            $table->timestamps();

            // Indexes for better performance
            $table->index(['generation_id', 'action']);
            $table->index('performed_by');
            $table->index('performed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generus_deletion_logs');
    }
};