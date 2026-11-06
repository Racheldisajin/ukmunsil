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
            $table->string('approver_title')->nullable()->after('person_in_charge_phone');
            $table->string('approver_name')->nullable()->after('approver_title');
            $table->string('approver_nim', 50)->nullable()->after('approver_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_permits', function (Blueprint $table) {
            $table->dropColumn(['approver_title', 'approver_name', 'approver_nim']);
        });
    }
};
