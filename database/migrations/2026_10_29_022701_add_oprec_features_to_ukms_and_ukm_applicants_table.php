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
        Schema::table('ukms', function (Blueprint $table) {
            $table->boolean('is_recruitment_open')->default(false)->after('website');
            $table->string('recruitment_title')->nullable()->after('is_recruitment_open');
            $table->dateTime('recruitment_start_date')->nullable()->after('recruitment_title');
            $table->dateTime('recruitment_end_date')->nullable()->after('recruitment_start_date');
            $table->text('recruitment_requirements')->nullable()->after('recruitment_end_date');
            $table->string('recruitment_contact')->nullable()->after('recruitment_requirements');
            $table->string('recruitment_banner')->nullable()->after('recruitment_contact');
        });

        Schema::table('ukm_applicants', function (Blueprint $table) {
            $table->string('ktm_path')->nullable()->after('reason');
            $table->string('cv_path')->nullable()->after('ktm_path');
            $table->string('interview_stage', 50)->nullable()->after('status');
            $table->dateTime('interview_schedule')->nullable()->after('interview_stage');
            $table->string('interview_location')->nullable()->after('interview_schedule');
            $table->text('interview_notes')->nullable()->after('interview_location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ukm_applicants', function (Blueprint $table) {
            $table->dropColumn([
                'ktm_path',
                'cv_path',
                'interview_stage',
                'interview_schedule',
                'interview_location',
                'interview_notes',
            ]);
        });

        Schema::table('ukms', function (Blueprint $table) {
            $table->dropColumn([
                'is_recruitment_open',
                'recruitment_title',
                'recruitment_start_date',
                'recruitment_end_date',
                'recruitment_requirements',
                'recruitment_contact',
                'recruitment_banner',
            ]);
        });
    }
};
