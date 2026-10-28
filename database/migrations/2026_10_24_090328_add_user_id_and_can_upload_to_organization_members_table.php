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
        Schema::table('organization_members', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('period_id')->constrained('users')->nullOnDelete();
            $table->boolean('can_upload')->default(false)->after('order');
            $table->string('upload_role_notes')->nullable()->after('can_upload');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_members', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'can_upload', 'upload_role_notes']);
        });
    }
};
