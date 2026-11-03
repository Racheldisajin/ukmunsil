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
            $table->foreignId('ukm_id')->nullable()->change();

            if (! Schema::hasColumn('activity_permits', 'organizer_name')) {
                $table->string('organizer_name')->nullable()->after('ukm_id');
            }

            if (! Schema::hasColumn('activity_permits', 'organizer_type')) {
                $table->string('organizer_type', 50)->default('ukm')->after('organizer_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_permits', function (Blueprint $table) {
            $table->dropColumn(['organizer_name', 'organizer_type']);
            $table->foreignId('ukm_id')->nullable(false)->change();
        });
    }
};
