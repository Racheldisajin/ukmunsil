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
        // 1. Expand role length on users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('mahasiswa')->change();
        });

        // 2. Add category to activities table (lomba, pelatihan, pelaksanaan_lomba, lainnya)
        Schema::table('activities', function (Blueprint $table) {
            $table->string('category', 50)->default('lainnya')->after('period_id');
        });

        // 3. Add activity_id, rab_file, and LPJ columns to funding_proposals table
        Schema::table('funding_proposals', function (Blueprint $table) {
            $table->foreignId('activity_id')->nullable()->after('period_id')->constrained('activities')->nullOnDelete();
            $table->string('rab_file')->nullable()->after('proposal_file');
            $table->string('lpj_file')->nullable()->after('admin_notes');
            $table->string('lpj_status', 30)->default('none')->after('lpj_file'); // none, pending, verified, revision_required
            $table->unsignedBigInteger('realized_amount')->nullable()->after('lpj_status');
            $table->timestamp('lpj_submitted_at')->nullable()->after('realized_amount');
            $table->text('lpj_notes')->nullable()->after('lpj_submitted_at');
            $table->timestamp('lpj_verified_at')->nullable()->after('lpj_notes');
            $table->foreignId('lpj_verified_by')->nullable()->after('lpj_verified_at')->constrained('users')->nullOnDelete();
            $table->text('lpj_verification_notes')->nullable()->after('lpj_verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funding_proposals', function (Blueprint $table) {
            $table->dropForeign(['activity_id']);
            $table->dropForeign(['lpj_verified_by']);
            $table->dropColumn([
                'activity_id',
                'rab_file',
                'lpj_file',
                'lpj_status',
                'realized_amount',
                'lpj_submitted_at',
                'lpj_notes',
                'lpj_verified_at',
                'lpj_verified_by',
                'lpj_verification_notes',
            ]);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('mahasiswa')->change();
        });
    }
};
