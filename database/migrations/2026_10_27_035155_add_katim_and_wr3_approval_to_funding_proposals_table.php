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
        Schema::table('funding_proposals', function (Blueprint $table) {
            $table->timestamp('katim_approved_at')->nullable()->after('reviewed_by_lecturer_at');
            $table->text('katim_notes')->nullable()->after('katim_approved_at');
            $table->timestamp('wr3_approved_at')->nullable()->after('approved_by_admin_at');
            $table->text('wr3_notes')->nullable()->after('wr3_approved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funding_proposals', function (Blueprint $table) {
            $table->dropColumn([
                'katim_approved_at',
                'katim_notes',
                'wr3_approved_at',
                'wr3_notes',
            ]);
        });
    }
};
