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
        Schema::create('activity_permits', function (Blueprint $table) {
            $table->id();
            $table->string('permit_number')->nullable()->unique();
            $table->foreignId('ukm_id')->nullable()->constrained('ukms')->nullOnDelete();
            $table->string('organizer_name')->nullable();
            $table->string('organizer_type', 50)->default('ukm'); // ukm, non_ukm, kepanitiaan, ormawa_lain
            $table->foreignId('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->string('type', 20)->default('internal'); // 'internal' or 'external'
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('start_time', 10)->nullable();
            $table->string('end_time', 10)->nullable();
            $table->unsignedInteger('participant_count')->default(0);
            $table->string('target_audience')->nullable();
            $table->string('person_in_charge_name');
            $table->string('person_in_charge_nim')->nullable();
            $table->string('person_in_charge_phone');
            $table->string('proposal_file')->nullable();
            $table->string('cover_letter_file')->nullable();
            $table->string('external_invitation_file')->nullable();
            $table->string('status', 20)->default('pending'); // pending, approved, rejected, completed, cancelled
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_permits');
    }
};
