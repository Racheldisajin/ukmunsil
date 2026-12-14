<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmVirtualAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin & University Staff dashboard.
     */
    public function index(): View
    {
        $totalDisbursed = (int) FundingProposal::whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->sum('amount_approved');

        $totalVerifiedReceipts = (int) FundingReceipt::where('status', FundingReceipt::STATUS_VERIFIED)->sum('amount');
        $pendingReceiptsCount = FundingReceipt::where('status', FundingReceipt::STATUS_PENDING)->count();

        $stats = [
            'total_ukms' => Ukm::count(),
            'published_ukms' => Ukm::where('status', Ukm::STATUS_PUBLISHED)->count(),
            'inactive_ukms' => Ukm::where('status', Ukm::STATUS_INACTIVE)->count(),
            'pending_admin_validation' => Ukm::where('status', Ukm::STATUS_APPROVED_BY_LECTURER)->count(),
            'pending_lecturer_review' => Ukm::where('status', Ukm::STATUS_SUBMITTED_TO_LECTURER)->count(),
            'revision_required' => Ukm::where('status', Ukm::STATUS_REVISION_REQUIRED)->count(),
            'total_students' => User::where('role', User::ROLE_MAHASISWA)->count(),
            'total_lecturers' => User::whereIn('role', [User::ROLE_DOSEN, User::ROLE_PEMBINA])->count(),
            'total_categories' => Category::count(),
            'pending_funding' => FundingProposal::whereIn('status', [
                FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                FundingProposal::STATUS_SUBMITTED,
            ])->count(),
            'total_disbursed' => $totalDisbursed,
            'total_verified_receipts' => $totalVerifiedReceipts,
            'pending_receipts' => $pendingReceiptsCount,
            'proposals_pending_lpj' => FundingProposal::where('status', FundingProposal::STATUS_APPROVED_BY_ADMIN)
                ->where('lpj_status', FundingProposal::LPJ_STATUS_PENDING)
                ->count(),
            'pending_permits' => ActivityPermit::where('status', ActivityPermit::STATUS_PENDING)->count(),
            'total_permits' => ActivityPermit::count(),
            'approved_permits' => ActivityPermit::where('status', ActivityPermit::STATUS_APPROVED)->count(),
            'internal_permits' => ActivityPermit::where('type', ActivityPermit::TYPE_INTERNAL)->count(),
            'external_permits' => ActivityPermit::where('type', ActivityPermit::TYPE_EXTERNAL)->count(),
            'pending_wr3_proposals' => FundingProposal::where('status', FundingProposal::STATUS_APPROVED_BY_KATIM)->count(),
            'pending_katim_proposals' => FundingProposal::where('status', FundingProposal::STATUS_REVIEWED_BY_LECTURER)->count(),
            'total_activities' => Activity::count(),
            'activities_with_photos' => Activity::has('photos')->count(),
            'activities_without_photos' => Activity::doesntHave('photos')->count(),
            'absorption_rate' => $totalDisbursed > 0 ? min(100, round(($totalVerifiedReceipts / $totalDisbursed) * 100)) : 0,
            'total_achievements' => Activity::whereNotNull('achievement_title')->where('achievement_title', '!=', '')->count(),
            'ongoing_prokers' => Activity::where('status', Activity::STATUS_ONGOING)->count(),
            'unproposed_prokers' => Activity::whereDoesntHave('fundingProposals')->count(),
            'total_rector_va_paid' => (int) UkmVirtualAccount::sum('paid_amount'),
        ];

        // Submissions waiting for admin final validation
        $pendingSubmissions = Ukm::with(['category', 'leader', 'advisor'])
            ->where('status', Ukm::STATUS_APPROVED_BY_LECTURER)
            ->latest('reviewed_by_lecturer_at')
            ->take(6)
            ->get();

        // Proposals waiting for admin funding decision (or Operator)
        $pendingFundingProposals = FundingProposal::with(['ukm.category', 'user', 'activity'])
            ->whereIn('status', [
                FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                FundingProposal::STATUS_SUBMITTED,
            ])
            ->latest()
            ->take(6)
            ->get();

        // Proposals waiting for Katim Kemahasiswaan approval (Stage 2)
        $proposalsWaitingKatim = FundingProposal::with(['ukm.category', 'user', 'activity'])
            ->where('status', FundingProposal::STATUS_REVIEWED_BY_LECTURER)
            ->latest()
            ->take(6)
            ->get();

        // Proposals waiting for Wakil Rektor 3 final disposition (Stage 3)
        $proposalsWaitingWr3 = FundingProposal::with(['ukm.category', 'user', 'activity'])
            ->where('status', FundingProposal::STATUS_APPROVED_BY_KATIM)
            ->latest()
            ->take(6)
            ->get();

        // Receipts waiting for Bendahara Universitas audit
        $pendingReceiptsList = FundingReceipt::with(['fundingProposal.ukm', 'user'])
            ->where('status', FundingReceipt::STATUS_PENDING)
            ->latest()
            ->take(6)
            ->get();

        // Recent activity reports & documentation for Bendahara PIC Pelaporan monitoring
        $recentActivitiesForAudit = Activity::with(['ukm', 'photos', 'latestFundingProposal'])
            ->latest('event_date')
            ->take(6)
            ->get();

        // SIK Activity Permits waiting for Kemahasiswaan review
        $pendingPermits = ActivityPermit::with(['ukm', 'user', 'activity'])
            ->where('status', ActivityPermit::STATUS_PENDING)
            ->latest()
            ->take(6)
            ->get();

        // Recent approval logs
        $recentLogs = ApprovalLog::with(['ukm', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();

        // Item 14: UKM teraktif berdasarkan jumlah proker terbanyak
        $activeUkmsByProker = Ukm::with('category')
            ->withCount('activities')
            ->orderByDesc('activities_count')
            ->take(6)
            ->get();

        // Item 14: User WR 3 melihat proker yang belum diusulkan pendanaannya
        $unproposedProkers = Activity::with(['ukm', 'creator', 'validator'])
            ->whereDoesntHave('fundingProposals')
            ->latest('event_date')
            ->latest('id')
            ->take(10)
            ->get();

        // Item 20: Ringkasan Monitoring Detail WR 3 per UKM
        $wr3MonitoringUkms = $this->buildMonitoringUkms()->take(8);

        return view('admin.dashboard', compact(
            'stats',
            'pendingSubmissions',
            'pendingFundingProposals',
            'proposalsWaitingKatim',
            'proposalsWaitingWr3',
            'pendingReceiptsList',
            'recentActivitiesForAudit',
            'pendingPermits',
            'recentLogs',
            'activePeriod',
            'activeUkmsByProker',
            'unproposedProkers',
            'wr3MonitoringUkms'
        ));
    }

    /**
     * Full-page detailed WR3 monitoring dashboard (proker berjalan, dana cair, prestasi, LPJ, VA).
     */
    public function monitoring(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $programType = $request->query('program_type', 'all');

        $ukms = $this->buildMonitoringUkms($filter);

        $unproposedQuery = Activity::with(['ukm', 'creator', 'validator'])
            ->whereDoesntHave('fundingProposals')
            ->latest('event_date');

        if ($programType === Activity::PROGRAM_TYPE_LOMBA) {
            $unproposedQuery->where('program_type', Activity::PROGRAM_TYPE_LOMBA);
        } elseif ($programType === Activity::PROGRAM_TYPE_NON_LOMBA) {
            $unproposedQuery->where('program_type', '!=', Activity::PROGRAM_TYPE_LOMBA);
        }

        $unproposedProkers = $unproposedQuery->paginate(12)->withQueryString();
        $totalAchievements = Activity::whereNotNull('achievement_title')->where('achievement_title', '!=', '')->count();

        return view('admin.monitoring', compact('ukms', 'unproposedProkers', 'filter', 'programType', 'totalAchievements'));
    }

    /**
     * Build detailed monitoring dataset per UKM.
     *
     * @return Collection<int, Ukm>
     */
    private function buildMonitoringUkms(string $filter = 'all'): Collection
    {
        $ukms = Ukm::with([
            'category',
            'advisor',
            'virtualAccounts',
            'periodReports',
            'fundingProposals' => fn ($q) => $q->withSum(['receipts' => fn ($rq) => $rq->where('status', 'verified')], 'amount'),
        ])
            ->withCount([
                'activities',
                'activities as ongoing_activities_count' => fn ($q) => $q->where('status', Activity::STATUS_ONGOING),
                'activities as unproposed_activities_count' => fn ($q) => $q->whereDoesntHave('fundingProposals'),
                'activities as achievements_count' => fn ($q) => $q->whereNotNull('achievement_title')->where('achievement_title', '!=', ''),
            ])
            ->orderByDesc('activities_count')
            ->get()
            ->map(function (Ukm $ukm) {
                $approvedProposals = $ukm->fundingProposals->whereIn('status', [
                    FundingProposal::STATUS_APPROVED_BY_ADMIN,
                    FundingProposal::STATUS_COMPLETED,
                ]);
                $ukm->disbursed_amount = (int) $approvedProposals->sum('amount_approved');
                $ukm->lpj_realized_amount = (int) $approvedProposals->sum('receipts_sum_amount');
                $ukm->va_paid_total = (int) $ukm->virtualAccounts->sum('paid_amount');
                $ukm->latest_period_report = $ukm->periodReports->sortByDesc('id')->first();

                return $ukm;
            });

        if ($filter === 'running') {
            return $ukms->filter(fn (Ukm $u) => $u->ongoing_activities_count > 0)->values();
        }
        if ($filter === 'disbursed') {
            return $ukms->filter(fn (Ukm $u) => $u->disbursed_amount > 0)->values();
        }

        return $ukms;
    }
}
