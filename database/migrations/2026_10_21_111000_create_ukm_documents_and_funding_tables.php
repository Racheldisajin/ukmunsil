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
        // 1. UKM Shared Documents (Mahasiswa, Dosen, and Admin)
        Schema::create('ukm_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('category')->default('lainnya'); // sk_kepengurusan, ad_art, proposal, lembar_pengesahan, surat_pengantar, lainnya
            $table->string('file_path');
            $table->string('file_name');
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('file_type', 50)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Funding Proposals (Pengajuan Dana UKM)
        Schema::create('funding_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('amount_requested'); // Nominal diajukan (Rupiah)
            $table->unsignedBigInteger('amount_approved')->nullable(); // Nominal disetujui (Rupiah)
            $table->string('proposal_file')->nullable();
            $table->string('status')->default('submitted'); // submitted, reviewed_by_lecturer, approved_by_admin, revision_required, rejected, completed
            $table->text('lecturer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_by_lecturer_at')->nullable();
            $table->timestamp('approved_by_admin_at')->nullable();
            $table->timestamp('disbursed_at')->nullable();
            $table->timestamps();
        });

        // 3. Funding Receipts / Kuitansi & Bukti Pembayaran
        Schema::create('funding_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funding_proposal_id')->constrained('funding_proposals')->cascadeOnDelete();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->unsignedBigInteger('amount'); // Nominal bukti kuitansi (Rupiah)
            $table->date('receipt_date');
            $table->string('receipt_file');
            $table->string('status')->default('pending'); // pending, verified, revision_required
            $table->text('notes')->nullable();
            $table->text('verification_notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funding_receipts');
        Schema::dropIfExists('funding_proposals');
        Schema::dropIfExists('ukm_documents');
    }
};
