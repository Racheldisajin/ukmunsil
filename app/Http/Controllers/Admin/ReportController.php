<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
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

        $ukms = $query->get();

        // Calculate Executive Summary Metrics
        $totalUkms = $ukms->count();
        $publishedUkms = $ukms->where('status', Ukm::STATUS_PUBLISHED)->count();
        $draftUkms = $ukms->where('status', Ukm::STATUS_DRAFT)->count();
        $reviewUkms = $ukms->whereIn('status', [Ukm::STATUS_SUBMITTED_TO_LECTURER, Ukm::STATUS_APPROVED_BY_LECTURER])->count();

        $totalActivities = $ukms->sum(fn ($u) => $u->activities->count());
        $completedActivities = $ukms->sum(fn ($u) => $u->activities->where('status', 'completed')->count());

        $totalApprovedFunding = $ukms->sum(function ($u) {
            return $u->fundingProposals
                ->whereIn('status', ['approved_by_admin', 'completed'])
                ->sum('amount_approved');
        });

        $totalVerifiedReceipts = $ukms->sum(function ($u) {
            return $u->fundingProposals->sum(function ($p) {
                return $p->receipts->where('status', 'verified')->sum('amount');
            });
        });

        $overallAbsorption = $totalApprovedFunding > 0
            ? round(($totalVerifiedReceipts / $totalApprovedFunding) * 100)
            : 0;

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
}
