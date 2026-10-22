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
        Schema::create('ukm_applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->string('name');
            $table->string('nim', 50);
            $table->string('email', 150);
            $table->string('phone', 30);
            $table->string('faculty', 100)->nullable();
            $table->string('department', 100)->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->string('division_preference', 100)->nullable();
            $table->text('reason')->nullable();
            $table->string('status', 20)->default('pending'); // pending, accepted, rejected
            $table->text('notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['ukm_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ukm_applicants');
    }
};
