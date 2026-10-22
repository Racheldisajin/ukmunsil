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
        Schema::table('activities', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false)->after('status');
            $table->unsignedBigInteger('ticket_price')->default(0)->after('is_paid');
            $table->string('ticket_url')->nullable()->after('ticket_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['is_paid', 'ticket_price', 'ticket_url']);
        });
    }
};
