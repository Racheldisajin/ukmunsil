<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the Executive Summary & UKM Performance Report for University Administration.
     */
    public function index(Request $request): View
    {
        $periods = Period::orderByDesc('start_year')->get();
        $categories = Category::orderBy('name')->get();

        $selectedPeriodId = $request->query('period_id');
        $selectedCategoryId = $request->query('category_id');
        $selectedStatus = $request->query('status');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? $periods->first());

        $query = Ukm::with([
            'category',
            'leader',
            'advisor',
            'activities' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
            },
            'fundingProposals' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
                $q->with('receipts');
            },
            'periodRepresentatives' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
                $q->with('user');
            },
        ])->orderBy('name');

        if ($selectedCategoryId) {
            $query->where('category_id', $selectedCategoryId);
        }

        if ($selectedStatus && $selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }

        $allUkms = $query->get();

        // Calculate Executive Summary Metrics
        $totalUkms = $allUkms->count();
        $publishedUkms = $allUkms->where('status', Ukm::STATUS_PUBLISHED)->count();
        $draftUkms = $allUkms->where('status', Ukm::STATUS_DRAFT)->count();
        $reviewUkms = $allUkms->whereIn('status', [Ukm::STATUS_SUBMITTED_TO_LECTURER, Ukm::STATUS_APPROVED_BY_LECTURER])->count();

        $totalActivities = $allUkms->sum(fn ($u) => $u->activities->count());
        $completedActivities = $allUkms->sum(fn ($u) => $u->activities->where('status', 'completed')->count());

        $totalApprovedFunding = $allUkms->sum(function ($u) {
            return $u->fundingProposals
                ->whereIn('status', ['approved_by_admin', 'completed'])
                ->sum('amount_approved');
        });

        $totalVerifiedReceipts = $allUkms->sum(function ($u) {
            return $u->fundingProposals->sum(function ($p) {
                return $p->receipts->where('status', 'verified')->sum('amount');
            });
        });

        $overallAbsorption = $totalApprovedFunding > 0
            ? round(($totalVerifiedReceipts / $totalApprovedFunding) * 100)
            : 0;

        $ukms = (clone $query)->paginate(4)->withQueryString();

        return view('admin.reports.index', compact(
            'ukms',
            'periods',
            'categories',
            'activePeriod',
            'selectedPeriodId',
            'selectedCategoryId',
            'selectedStatus',
            'totalUkms',
            'publishedUkms',
            'draftUkms',
            'reviewUkms',
            'totalActivities',
            'completedActivities',
            'totalApprovedFunding',
            'totalVerifiedReceipts',
            'overallAbsorption'
        ));
    }

    /**
     * Printable formal University Executive Report.
     */
    public function print(Request $request): View
    {
        $selectedPeriodId = $request->query('period_id');
        $selectedCategoryId = $request->query('category_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? Period::latest()->first());

        $query = Ukm::with([
            'category',
            'leader',
            'advisor',
            'activities' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id) : null,
            'fundingProposals' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id)->with('receipts') : null,
            'periodRepresentatives' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id) : null,
        ])->orderBy('category_id')->orderBy('name');

        if ($selectedCategoryId) {
            $query->where('category_id', $selectedCategoryId);
        }

        $ukms = $query->get();

        $totalApprovedFunding = $ukms->sum(fn ($u) => $u->fundingProposals->whereIn('status', ['approved_by_admin', 'completed'])->sum('amount_approved'));
        $totalVerifiedReceipts = $ukms->sum(fn ($u) => $u->fundingProposals->sum(fn ($p) => $p->receipts->where('status', 'verified')->sum('amount')));

        return view('admin.reports.print', compact('ukms', 'activePeriod', 'totalApprovedFunding', 'totalVerifiedReceipts'));
    }

    /**
     * Rekapitulasi Realisasi Anggaran & LPJ Akhir Tahun (Annual Financial Realization Recap).
     * Digunakan oleh Operator, Bendahara Univ, Katim Kemahasiswaan, dan WR 3.
     */
    public function realizationRecap(Request $request): View
    {
        $periods = Period::orderByDesc('start_year')->get();
        $selectedPeriodId = $request->query('period_id');
        $selectedCategory = $request->query('category');
        $selectedUkmId = $request->query('ukm_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? $periods->first());

        // Base query for funding proposals
        $proposalsQuery = FundingProposal::with(['ukm', 'activity', 'user', 'receipts', 'lpjVerifier'])
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->when($selectedUkmId, fn ($q) => $q->where('ukm_id', $selectedUkmId));

        if ($selectedCategory) {
            $proposalsQuery->whereHas('activity', fn ($q) => $q->where('category', $selectedCategory));
        }

        $proposals = $proposalsQuery->latest()->get();

        // Calculate Global Totals
        $totalRequested = (int) $proposals->sum('amount_requested');
        $totalApproved = (int) $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->sum('amount_approved');

        $totalRealized = (int) $proposals->sum(fn ($p) => $p->effective_realized_amount);
        $totalRemaining = max(0, $totalApproved - $totalRealized);
        $absorptionRate = $totalApproved > 0 ? round(($totalRealized / $totalApproved) * 100, 1) : 0;

        // LPJ Compliance Counts
        $lpjVerifiedCount = $proposals->where('lpj_status', FundingProposal::LPJ_STATUS_VERIFIED)->count();
        $lpjPendingCount = $proposals->where('lpj_status', FundingProposal::LPJ_STATUS_PENDING)->count();
        $lpjUnsubmittedCount = $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->where('lpj_status', FundingProposal::LPJ_STATUS_NONE)->count();

        // Breakdown by Proker Category
        $prokerCategories = [
            Activity::CATEGORY_LOMBA => [
                'label' => 'Lomba & Kompetisi',
                'badge' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            ],
            Activity::CATEGORY_PELATIHAN => [
                'label' => 'Pelatihan & Workshop',
                'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            ],
            Activity::CATEGORY_PELAKSANAAN_LOMBA => [
                'label' => 'Penyelenggaraan Lomba',
                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
            ],
            Activity::CATEGORY_LAINNYA => [
                'label' => 'Program Kerja Lainnya',
                'badge' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
        ];

        $categoryStats = [];
        foreach ($prokerCategories as $catKey => $catMeta) {
            $catProps = $proposals->filter(fn ($p) => $p->activity?->category === $catKey || (! $p->activity && $catKey === Activity::CATEGORY_LAINNYA));
            $catApproved = $catProps->whereIn('status', [FundingProposal::STATUS_APPROVED_BY_ADMIN, FundingProposal::STATUS_COMPLETED])->sum('amount_approved');
            $catRealized = $catProps->sum(fn ($p) => $p->effective_realized_amount);

            $categoryStats[$catKey] = [
                'label' => $catMeta['label'],
                'badge' => $catMeta['badge'],
                'count' => $catProps->count(),
                'requested' => $catProps->sum('amount_requested'),
                'approved' => $catApproved,
                'realized' => $catRealized,
                'remaining' => max(0, $catApproved - $catRealized),
                'absorption' => $catApproved > 0 ? round(($catRealized / $catApproved) * 100, 1) : 0,
            ];
        }

        $ukms = Ukm::orderBy('name')->get(['id', 'name']);

        return view('admin.reports.realization', compact(
            'periods',
            'activePeriod',
            'selectedPeriodId',
            'selectedCategory',
            'selectedUkmId',
            'proposals',
            'totalRequested',
            'totalApproved',
            'totalRealized',
            'totalRemaining',
            'absorptionRate',
            'lpjVerifiedCount',
            'lpjPendingCount',
            'lpjUnsubmittedCount',
            'categoryStats',
            'ukms'
        ));
    }

    /**
     * Cetak Berita Acara Rekapitulasi Realisasi Anggaran Akhir Tahun
     * Dilengkapi 4 kolom tanda tangan resmi: Operator, Bendahara Univ, Katim Kemahasiswaan, WR 3.
     */
    public function printRealizationRecap(Request $request): View
    {
        $selectedPeriodId = $request->query('period_id');
        $selectedCategory = $request->query('category');
        $selectedUkmId = $request->query('ukm_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? Period::latest()->first());

        $proposalsQuery = FundingProposal::with(['ukm', 'activity', 'user', 'receipts', 'lpjVerifier'])
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->when($selectedUkmId, fn ($q) => $q->where('ukm_id', $selectedUkmId));

        if ($selectedCategory) {
            $proposalsQuery->whereHas('activity', fn ($q) => $q->where('category', $selectedCategory));
        }

        $proposals = $proposalsQuery->orderBy('ukm_id')->get();

        $totalRequested = (int) $proposals->sum('amount_requested');
        $totalApproved = (int) $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->sum('amount_approved');

        $totalRealized = (int) $proposals->sum(fn ($p) => $p->effective_realized_amount);
        $totalRemaining = max(0, $totalApproved - $totalRealized);
        $absorptionRate = $totalApproved > 0 ? round(($totalRealized / $totalApproved) * 100, 1) : 0;

        return view('admin.reports.realization-print', compact(
            'activePeriod',
            'proposals',
            'totalRequested',
            'totalApproved',
            'totalRealized',
            'totalRemaining',
            'absorptionRate'
        ));
    }
}
