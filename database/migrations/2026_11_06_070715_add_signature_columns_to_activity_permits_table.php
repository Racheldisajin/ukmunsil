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
            if (! Schema::hasColumn('activity_permits', 'signatory_signature')) {
                $table->longText('signatory_signature')->nullable()->after('signatory_nip');
            }
            if (! Schema::hasColumn('activity_permits', 'approver_signature')) {
                $table->longText('approver_signature')->nullable()->after('approver_nim');
            }
            if (! Schema::hasColumn('activity_permits', 'pic_signature')) {
                $table->longText('pic_signature')->nullable()->after('person_in_charge_phone');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_permits', function (Blueprint $table) {
            $cols = ['signatory_signature', 'approver_signature', 'pic_signature'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('activity_permits', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
