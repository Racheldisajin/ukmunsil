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
        Schema::table('activity_permits', function (Blueprint $table) {
            if (! Schema::hasColumn('activity_permits', 'letter_signed_at')) {
                $table->timestamp('letter_signed_at')->nullable()->after('letter_sent_at');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_signed_by')) {
                $table->foreignId('letter_signed_by')->nullable()->after('letter_signed_at')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('activity_permits', 'letter_wr3_notes')) {
                $table->text('letter_wr3_notes')->nullable()->after('letter_signed_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_permits', function (Blueprint $table) {
            if (Schema::hasColumn('activity_permits', 'letter_signed_by')) {
                $table->dropForeign(['letter_signed_by']);
                $table->dropColumn('letter_signed_by');
            }
            if (Schema::hasColumn('activity_permits', 'letter_signed_at')) {
                $table->dropColumn('letter_signed_at');
            }
            if (Schema::hasColumn('activity_permits', 'letter_wr3_notes')) {
                $table->dropColumn('letter_wr3_notes');
            }
        });
    }
};
