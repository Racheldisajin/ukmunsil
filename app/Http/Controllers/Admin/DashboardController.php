<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin system dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_ukms' => Ukm::count(),
            'published_ukms' => Ukm::where('status', Ukm::STATUS_PUBLISHED)->count(),
            'pending_admin_validation' => Ukm::where('status', Ukm::STATUS_APPROVED_BY_LECTURER)->count(),
            'pending_lecturer_review' => Ukm::where('status', Ukm::STATUS_SUBMITTED_TO_LECTURER)->count(),
            'revision_required' => Ukm::where('status', Ukm::STATUS_REVISION_REQUIRED)->count(),
            'total_students' => User::where('role', User::ROLE_MAHASISWA)->count(),
            'total_lecturers' => User::where('role', User::ROLE_DOSEN)->count(),
            'total_categories' => Category::count(),
            'pending_funding' => FundingProposal::whereIn('status', [
                FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                FundingProposal::STATUS_SUBMITTED,
            ])->count(),
            'total_disbursed' => (int) FundingProposal::whereIn('status', [
                FundingProposal::STATUS_APPROVED_BY_ADMIN,
                FundingProposal::STATUS_COMPLETED,
            ])->sum('amount_approved'),
            'pending_receipts' => FundingReceipt::where('status', FundingReceipt::STATUS_PENDING)->count(),
        ];

        // Submissions waiting for admin final validation
        $pendingSubmissions = Ukm::with(['category', 'leader', 'advisor'])
            ->where('status', Ukm::STATUS_APPROVED_BY_LECTURER)
            ->latest('reviewed_by_lecturer_at')
            ->take(5)
            ->get();

        // Proposals waiting for admin funding decision
        $pendingFundingProposals = FundingProposal::with(['ukm.category', 'user'])
            ->whereIn('status', [
                FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                FundingProposal::STATUS_SUBMITTED,
            ])
            ->latest()
            ->take(5)
            ->get();

        // Recent approval logs
        $recentLogs = ApprovalLog::with(['ukm', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();

        return view('admin.dashboard', compact('stats', 'pendingSubmissions', 'pendingFundingProposals', 'recentLogs', 'activePeriod'));
    }
}
