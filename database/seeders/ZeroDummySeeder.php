<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\ActivityPhoto;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\LandingSlide;
use App\Models\News;
use App\Models\OrganizationMember;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use App\Models\UkmBudget;
use App\Models\UkmDocument;
use App\Models\UkmFinancialTransaction;
use App\Models\UkmMemberDue;
use App\Models\UkmPartner;
use App\Models\UkmPeriodReport;
use App\Models\UkmPeriodRepresentative;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ZeroDummySeeder extends Seeder
{
    /**
     * Keep core accounts, categories, active periods, and 33 UKM master assignments
     * so all role dashboards remain accessible, while resetting all transactional/dummy data to 0.
     */
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        // Clear all transactional and dummy activity tables
        ActivityPhoto::query()->delete();
        ActivityPermit::query()->delete();
        Activity::query()->delete();
        FundingReceipt::query()->delete();
        FundingProposal::query()->delete();
        UkmBudget::query()->delete();
        OrganizationMember::query()->delete();
        UkmDocument::query()->delete();
        UkmApplicant::query()->delete();
        UkmFinancialTransaction::query()->delete();
        UkmMemberDue::query()->delete();
        UkmPartner::query()->delete();
        if (Schema::hasTable('ukm_virtual_accounts')) {
            DB::table('ukm_virtual_accounts')->delete();
        }
        UkmPeriodReport::query()->delete();
        News::query()->delete();
        LandingSlide::query()->delete();
        UkmPeriodRepresentative::query()->delete();
        ApprovalLog::query()->delete();
        AppNotification::query()->delete();

        // Reset UKM recruitment & pending review queues so all dashboard queues start from 0
        Ukm::query()->update([
            'status' => Ukm::STATUS_PUBLISHED,
            'is_recruitment_open' => false,
            'recruitment_title' => null,
            'recruitment_start_date' => null,
            'recruitment_end_date' => null,
            'recruitment_requirements' => null,
            'recruitment_contact' => null,
            'submission_notes' => null,
            'lecturer_notes' => null,
            'admin_notes' => null,
            'submitted_at' => null,
            'reviewed_by_lecturer_at' => null,
        ]);
    }
}
