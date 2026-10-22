<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ukm_advisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unique(['ukm_id', 'user_id']);
            $table->timestamps();
        });

        // Migrate any existing advisor_id into the pivot table
        if (Schema::hasTable('ukms')) {
            $existing = DB::table('ukms')
                ->whereNotNull('advisor_id')
                ->select('id as ukm_id', 'advisor_id as user_id')
                ->get();

            foreach ($existing as $item) {
                DB::table('ukm_advisors')->insertOrIgnore([
                    'ukm_id' => $item->ukm_id,
                    'user_id' => $item->user_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ukm_advisors');
    }
};
