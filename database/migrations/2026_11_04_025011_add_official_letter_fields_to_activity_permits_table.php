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
            if (! Schema::hasColumn('activity_permits', 'letter_number')) {
                $table->string('letter_number', 100)->nullable()->after('permit_number');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_date')) {
                $table->date('letter_date')->nullable()->after('letter_number');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_attachment')) {
                $table->string('letter_attachment', 50)->default('-')->after('letter_date');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_subject')) {
                $table->string('letter_subject', 100)->default('Izin Kegiatan')->after('letter_attachment');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_recipient')) {
                $table->string('letter_recipient', 255)->nullable()->after('letter_subject');
            }
            if (! Schema::hasColumn('activity_permits', 'reference_letter_number')) {
                $table->string('reference_letter_number', 150)->nullable()->after('letter_recipient');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_schedule_day_date')) {
                $table->string('letter_schedule_day_date', 150)->nullable()->after('reference_letter_number');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_schedule_time')) {
                $table->string('letter_schedule_time', 100)->nullable()->after('letter_schedule_day_date');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_schedule_place')) {
                $table->string('letter_schedule_place', 255)->nullable()->after('letter_schedule_time');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_conditions')) {
                $table->text('letter_conditions')->nullable()->after('letter_schedule_place');
            }
            if (! Schema::hasColumn('activity_permits', 'signatory_title')) {
                $table->string('signatory_title', 150)->default('Wakil Rektor Bidang Kemahasiswaan dan Alumni')->after('letter_conditions');
            }
            if (! Schema::hasColumn('activity_permits', 'signatory_name')) {
                $table->string('signatory_name', 150)->default('Nurul Hiron')->after('signatory_title');
            }
            if (! Schema::hasColumn('activity_permits', 'signatory_nip')) {
                $table->string('signatory_nip', 50)->default('197508192021211003')->after('signatory_name');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_status')) {
                $table->string('letter_status', 20)->default('draft')->after('signatory_nip');
            }
            if (! Schema::hasColumn('activity_permits', 'letter_sent_at')) {
                $table->timestamp('letter_sent_at')->nullable()->after('letter_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_permits', function (Blueprint $table) {
            $columns = [
                'letter_number',
                'letter_date',
                'letter_attachment',
                'letter_subject',
                'letter_recipient',
                'reference_letter_number',
                'letter_schedule_day_date',
                'letter_schedule_time',
                'letter_schedule_place',
                'letter_conditions',
                'signatory_title',
                'signatory_name',
                'signatory_nip',
                'letter_status',
                'letter_sent_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('activity_permits', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
