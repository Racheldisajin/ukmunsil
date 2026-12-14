<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmBudget;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetManagementController extends Controller
{
    /**
     * Tampilkan halaman pengelolaan plafon pagu anggaran tahunan per UKM.
     */
    public function index(Request $request): View
    {
        $periods = Period::orderByDesc('start_year')->get();
        $selectedPeriodId = $request->query('period_id');
        $selectedCategoryId = $request->query('category_id');
        $search = $request->query('search');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? $periods->first());

        $categories = Category::orderBy('name')->get();

        $ukmsQuery = Ukm::with([
            'category',
            'budgets' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id) : null,
        ])
            ->when($selectedCategoryId, fn ($q) => $q->where('category_id', $selectedCategoryId))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('category_id')
            ->orderBy('name');

        $ukms = $ukmsQuery->get();

        // Hitung metrik anggaran kumulatif untuk periode yang dipilih
        $periodId = $activePeriod?->id;
        $totalAllocatedCampus = $periodId
            ? (int) UkmBudget::where('period_id', $periodId)->sum('allocated_amount')
            : 0;

        $totalApprovedProposals = $periodId
            ? (int) FundingProposal::where('period_id', $periodId)
                ->whereIn('status', [
                    FundingProposal::STATUS_APPROVED_BY_ADMIN,
                    FundingProposal::STATUS_COMPLETED,
                ])
                ->sum('amount_approved')
            : 0;

        $totalRemainingCampus = max(0, $totalAllocatedCampus - $totalApprovedProposals);
        $campusAbsorptionRate = $totalAllocatedCampus > 0
            ? round(($totalApprovedProposals / $totalAllocatedCampus) * 100, 1)
            : 0;

        $overbudgetCnt = 0;
        $exhaustedCnt = 0;
        $healthyCnt = 0;

        foreach ($ukms as $u) {
            $uAlloc = $u->getAllocatedBudget($activePeriod);
            $uUsed = $u->getUsedBudget($activePeriod);

            if ($uAlloc > 0 && $uUsed > $uAlloc) {
                $overbudgetCnt++;
            } elseif ($uAlloc > 0 && $uUsed >= $uAlloc) {
                $exhaustedCnt++;
            } elseif ($uAlloc > 0) {
                $healthyCnt++;
            }
        }

        return view('admin.budgets.index', compact(
            'periods',
            'activePeriod',
            'categories',
            'selectedCategoryId',
            'search',
            'ukms',
            'totalAllocatedCampus',
            'totalApprovedProposals',
            'totalRemainingCampus',
            'campusAbsorptionRate',
            'overbudgetCnt',
            'exhaustedCnt',
            'healthyCnt'
        ));
    }

    /**
     * Tetapkan atau perbarui plafon pagu anggaran untuk UKM tertentu.
     */
    public function update(Request $request, Ukm $ukm): RedirectResponse
    {
        $validated = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'allocated_amount' => ['required', 'numeric', 'min:0', 'max:1000000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        UkmBudget::updateOrCreate(
            [
                'ukm_id' => $ukm->id,
                'period_id' => $validated['period_id'],
            ],
            [
                'allocated_amount' => (int) $validated['allocated_amount'],
                'notes' => $validated['notes'] ?? null,
                'set_by' => auth()->id(),
            ]
        );

        return redirect()->back()->with('success', "Plafon pagu anggaran untuk {$ukm->name} berhasil diperbarui (Rp ".number_format($validated['allocated_amount'], 0, ',', '.').').');
    }

    /**
     * Alokasikan plafon pagu standar secara serentak ke semua UKM yang belum memiliki pagu.
     */
    public function batchUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'default_amount' => ['required', 'numeric', 'min:100000', 'max:500000000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'apply_to' => ['required', 'in:unallocated_only,all'],
        ]);

        $ukms = Ukm::active()->get();
        $count = 0;

        foreach ($ukms as $ukm) {
            $existing = UkmBudget::where('ukm_id', $ukm->id)
                ->where('period_id', $validated['period_id'])
                ->first();

            if ($validated['apply_to'] === 'unallocated_only' && $existing && $existing->allocated_amount > 0) {
                continue;
            }

            UkmBudget::updateOrCreate(
                [
                    'ukm_id' => $ukm->id,
                    'period_id' => $validated['period_id'],
                ],
                [
                    'allocated_amount' => (int) $validated['default_amount'],
                    'notes' => $validated['notes'] ?? 'Alokasi Pagu Standar Kemahasiswaan',
                    'set_by' => auth()->id(),
                ]
            );

            $count++;
        }

        return redirect()->back()->with('success', "Plafon pagu standar berhasil diterapkan untuk {$count} lembaga UKM.");
    }
}
