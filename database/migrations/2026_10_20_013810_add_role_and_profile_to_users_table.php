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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('mahasiswa')->after('email');
            $table->string('nip_nim', 50)->nullable()->after('role');
            $table->string('phone', 30)->nullable()->after('nip_nim');
            $table->string('department', 100)->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nip_nim', 'phone', 'department', 'avatar']);
        });
    }
};
