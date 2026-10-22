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
        Schema::create('organization_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('period_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('nim', 30)->nullable();
            $table->string('position'); // contoh: 'Ketua Umum', 'Wakil Ketua', 'Sekretaris', 'Kepala Divisi Robotika'
            $table->string('department_division')->default('BPH'); // contoh: 'Badan Pengurus Harian', 'Divisi Humas'
            $table->unsignedTinyInteger('level')->default(2); // 1: Pimpinan (Ketua/Wakil), 2: BPH (Sekretaris/Bendahara), 3: Kadiv, 4: Anggota
            $table->integer('order')->default(0);
            $table->string('photo')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_members');
    }
};
