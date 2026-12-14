<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmVirtualAccount;
use App\Models\User;
use App\Services\VirtualAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VirtualAccountController extends Controller
{
    /**
     * Display Rectorate Virtual Account management managed by Pembina UKM.
     */
    public function index(): View|RedirectResponse
    {
        if (! config('services.rectorate_va.enabled')) {
            return redirect()->route('dosen.dashboard');
        }

        /** @var User $user */
        $user = Auth::user();
        $guidedUkms = $this->supervisedUkms($user);
        $guidedIds = $guidedUkms->pluck('id');
        $periods = Period::orderByDesc('start_year')->get();
        $activePeriod = Period::where('is_active', true)->first();

        $virtualAccounts = UkmVirtualAccount::with(['ukm', 'period', 'creator'])
            ->whereIn('ukm_id', $guidedIds)
            ->latest()
            ->paginate(12);

        $stats = [
            'total_va' => UkmVirtualAccount::whereIn('ukm_id', $guidedIds)->count(),
            'active_va' => UkmVirtualAccount::whereIn('ukm_id', $guidedIds)->where('status', UkmVirtualAccount::STATUS_ACTIVE)->count(),
            'paid_va' => UkmVirtualAccount::whereIn('ukm_id', $guidedIds)->where('status', UkmVirtualAccount::STATUS_PAID)->count(),
            'total_collected' => (int) UkmVirtualAccount::whereIn('ukm_id', $guidedIds)->sum('paid_amount'),
        ];

        return view('dosen.virtual-accounts.index', compact(
            'guidedUkms',
            'periods',
            'activePeriod',
            'virtualAccounts',
            'stats'
        ));
    }

    /**
     * Create a new Rectorate Virtual Account for a supervised UKM.
     */
    public function store(Request $request, VirtualAccountService $virtualAccountService): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $guidedUkms = $this->supervisedUkms($user);
        $guidedIds = $guidedUkms->pluck('id');

        $validated = $request->validate([
            'ukm_id' => ['required', 'integer', 'in:'.$guidedIds->implode(',')],
            'period_id' => ['nullable', 'exists:periods,id'],
            'bank_name' => ['required', 'string', 'max:80'],
            'account_name' => ['required', 'string', 'max:150'],
            'purpose' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric', 'min:1000', 'max:1000000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $ukm = Ukm::findOrFail((int) $validated['ukm_id']);

        $va = $virtualAccountService->issue($ukm, [
            'period_id' => $validated['period_id'] ?? null,
            'bank_name' => $validated['bank_name'],
            'account_name' => $validated['account_name'],
            'purpose' => $validated['purpose'],
            'target_amount' => (int) $validated['target_amount'],
            'notes' => $validated['notes'] ?? null,
        ], $user);

        return back()
            ->with('success', "Virtual Account Rektorat {$va->va_number} ({$va->bank_name}) berhasil diterbitkan untuk {$ukm->name} dan langsung tersinkron ke portal UKM.")
            ->with('created_va_id', $va->id);
    }

    /**
     * Mark a Virtual Account payment as settled/received into Rectorate account.
     */
    public function markPaid(Request $request, UkmVirtualAccount $virtualAccount, VirtualAccountService $virtualAccountService): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $this->authorizeVa($user, $virtualAccount);

        $validated = $request->validate([
            'paid_amount' => ['required', 'numeric', 'min:1', 'max:1000000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $virtualAccountService->settle(
            $virtualAccount,
            (int) $validated['paid_amount'],
            $validated['notes'] ?? null,
            $user,
            'pembina'
        );

        return back()->with('success', "Setoran Virtual Account {$virtualAccount->va_number} senilai Rp ".number_format((int) $validated['paid_amount'], 0, ',', '.').' dikonfirmasi masuk ke Rektorat serta otomatis tersinkron ke Bendahara Khusus, IGU, dan Monitoring WR 3.');
    }

    /**
     * Delete/cancel a Virtual Account.
     */
    public function destroy(UkmVirtualAccount $virtualAccount): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $this->authorizeVa($user, $virtualAccount);

        $virtualAccount->delete();

        return back()->with('success', 'Virtual Account berhasil dihapus.');
    }

    /**
     * Resolve supervised UKMs for current Pembina.
     *
     * @return Collection<int, Ukm>
     */
    private function supervisedUkms(User $user): Collection
    {
        return Ukm::where(function ($q) use ($user) {
            $q->whereHas('advisors', fn ($aq) => $aq->where('users.id', $user->id))
                ->orWhere('advisor_id', $user->id);
        })->orderBy('name')->get();
    }

    private function authorizeVa(User $user, UkmVirtualAccount $virtualAccount): void
    {
        if (! $this->supervisedUkms($user)->contains('id', $virtualAccount->ukm_id)) {
            abort(403, 'Akses ditolak. Virtual Account bukan milik UKM binaan Anda.');
        }
    }
}
