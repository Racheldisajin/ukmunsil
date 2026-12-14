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
        Schema::create('landing_slides', function (Blueprint $table) {
            $table->id();
            $table->string('badge', 100)->nullable();
            $table->string('title', 200);
            $table->text('subtitle')->nullable();
            $table->string('image_path');
            $table->string('cta_label', 80)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug')->unique();
            $table->string('category', 80)->default('Berita UKM');
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('image')->nullable();
            $table->foreignId('ukm_id')->nullable()->constrained('ukms')->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ukm_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->string('name', 180);
            $table->string('partner_type', 80)->default('Instansi / Industri');
            $table->string('cooperation_field', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('website')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ukm_virtual_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('va_number', 50)->unique();
            $table->string('bank_name', 100)->default('VA Rekening Rektorat UNSIL');
            $table->string('account_name', 150);
            $table->string('purpose', 200);
            $table->unsignedBigInteger('target_amount')->default(0);
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->string('status', 30)->default('active');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ukm_period_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukm_id')->constrained('ukms')->cascadeOnDelete();
            $table->foreignId('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('report_title', 200)->default('Laporan Tahunan UKM');
            $table->string('report_file')->nullable();
            $table->unsignedBigInteger('igu_amount')->default(0);
            $table->unsignedTinyInteger('presentation_percent')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['ukm_id', 'period_id']);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->string('program_type', 20)->default('non_lomba')->after('category');
            $table->json('impact_categories')->nullable()->after('description');
            $table->text('impact_description')->nullable()->after('impact_categories');
            $table->string('validation_status', 30)->default('pending_pembina')->after('status');
            $table->foreignId('validated_by')->nullable()->after('validation_status')->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable()->after('validated_by');
            $table->text('validation_notes')->nullable()->after('validated_at');
            $table->foreignId('created_by')->nullable()->after('validation_notes')->constrained('users')->nullOnDelete();
            $table->boolean('is_trending_event')->default(false)->after('is_paid');
            $table->unsignedInteger('hits_count')->default(0)->after('is_trending_event');
            $table->string('achievement_title')->nullable()->after('hits_count');
            $table->string('achievement_level', 60)->nullable()->after('achievement_title');
            $table->string('evidence_file')->nullable()->after('image');
        });

        Schema::table('activity_photos', function (Blueprint $table) {
            $table->unsignedInteger('version')->default(1)->after('caption');
            $table->string('version_note', 180)->nullable()->after('version');
            $table->foreignId('uploaded_by')->nullable()->after('version_note')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_photos', function (Blueprint $table) {
            $table->dropForeign(['uploaded_by']);
            $table->dropColumn(['version', 'version_note', 'uploaded_by']);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropForeign(['validated_by']);
            $table->dropForeign(['created_by']);
            $table->dropColumn([
                'program_type',
                'impact_categories',
                'impact_description',
                'validation_status',
                'validated_by',
                'validated_at',
                'validation_notes',
                'created_by',
                'is_trending_event',
                'hits_count',
                'achievement_title',
                'achievement_level',
                'evidence_file',
            ]);
        });

        Schema::dropIfExists('ukm_period_reports');
        Schema::dropIfExists('ukm_virtual_accounts');
        Schema::dropIfExists('ukm_partners');
        Schema::dropIfExists('news');
        Schema::dropIfExists('landing_slides');
    }
};
