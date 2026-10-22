<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeriodController extends Controller
{
    /**
     * Display periods listing.
     */
    public function index(): View
    {
        $periods = Period::withCount(['organizationMembers', 'activities', 'representatives'])
            ->orderByDesc('start_year')
            ->get();

        return view('admin.periods.index', compact('periods'));
    }

    /**
     * Store new period.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'start_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'end_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'is_active' => ['boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($validated, $isActive) {
            if ($isActive) {
                Period::where('is_active', true)->update(['is_active' => false]);
            }

            Period::create([
                'name' => $validated['name'],
                'start_year' => $validated['start_year'],
                'end_year' => $validated['end_year'],
                'is_active' => $isActive,
            ]);
        });

        return back()->with('success', 'Periode kepengurusan baru berhasil ditambahkan.');
    }

    /**
     * Update period information.
     */
    public function update(Request $request, Period $period): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'start_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'end_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'is_active' => ['boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($period, $validated, $isActive) {
            if ($isActive && ! $period->is_active) {
                Period::where('is_active', true)->update(['is_active' => false]);
            }

            $period->update([
                'name' => $validated['name'],
                'start_year' => $validated['start_year'],
                'end_year' => $validated['end_year'],
                'is_active' => $isActive ? true : $period->is_active,
            ]);
        });

        return back()->with('success', "Data periode {$period->name} berhasil diperbarui.");
    }

    /**
     * Set a period as active.
     */
    public function setActive(Period $period): RedirectResponse
    {
        DB::transaction(function () use ($period) {
            Period::where('is_active', true)->update(['is_active' => false]);
            $period->update(['is_active' => true]);

            // Sync representatives of this newly activated period into ukms.leader_id
            $repsInNewPeriod = UkmPeriodRepresentative::where('period_id', $period->id)->get();
            $repUserMap = [];
            foreach ($repsInNewPeriod as $rep) {
                $userId = $rep->user_id;
                if (! $userId && $rep->email) {
                    $userId = User::where('email', $rep->email)->value('id');
                }
                if (! $userId && $rep->nim) {
                    $userId = User::where('nip_nim', $rep->nim)->value('id');
                }
                if ($userId) {
                    $repUserMap[$rep->ukm_id] = $userId;
                    if ($rep->user_id !== $userId) {
                        $rep->update(['user_id' => $userId]);
                    }
                }
            }

            // Assign the representative of THIS period as leader_id,
            // or set to null if this UKM has no representative for this period yet.
            // This immediately revokes management access from representatives of past periods.
            $allUkms = Ukm::all();
            foreach ($allUkms as $ukm) {
                $newLeaderId = $repUserMap[$ukm->id] ?? null;
                $ukm->update(['leader_id' => $newLeaderId]);
            }
        });

        return back()->with('success', "Periode {$period->name} berhasil dijadikan periode aktif. Hak akses pengelolaan otomatis disinkronkan ke perwakilan periode ini.");
    }

    /**
     * Delete a period.
     */
    public function destroy(Period $period): RedirectResponse
    {
        if ($period->is_active) {
            return back()->with('error', 'Tidak dapat menghapus periode yang sedang aktif.');
        }

        if ($period->organizationMembers()->count() > 0 || $period->representatives()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus periode yang memiliki data riwayat kepengurusan atau perwakilan.');
        }

        $period->delete();

        return back()->with('success', 'Periode kepengurusan berhasil dihapus.');
    }

    /**
     * Display student representative contacts for a specific period (current or past).
     */
    public function representatives(Period $period, Request $request): View
    {
        $query = $period->representatives()->with(['ukm.category', 'user']);

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('ukm', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('ukm', fn ($uq) => $uq->where('category_id', $request->query('category_id')));
        }

        $representatives = $query->join('ukms', 'ukm_period_representatives.ukm_id', '=', 'ukms.id')
            ->orderBy('ukms.name')
            ->select('ukm_period_representatives.*')
            ->paginate(12)
            ->withQueryString();

        $allPeriods = Period::orderByDesc('start_year')->get();
        $categories = Category::orderBy('name')->get();

        // UKMs that do not have a representative in this period yet
        $registeredUkmIds = $period->representatives()->pluck('ukm_id')->toArray();
        $availableUkms = Ukm::whereNotIn('id', $registeredUkmIds)->orderBy('name')->get();

        $stats = [
            'total_ukms' => Ukm::count(),
            'recorded_reps' => $period->representatives()->count(),
            'has_phone' => $period->representatives()->whereNotNull('phone')->where('phone', '!=', '')->count(),
            'has_email' => $period->representatives()->whereNotNull('email')->where('email', '!=', '')->count(),
        ];

        return view('admin.periods.representatives', compact(
            'period',
            'representatives',
            'allPeriods',
            'categories',
            'availableUkms',
            'stats'
        ));
    }

    /**
     * Store or register a representative contact for this period.
     */
    public function storeRepresentative(Request $request, Period $period): RedirectResponse
    {
        $validated = $request->validate([
            'ukm_id' => ['required', 'exists:ukms,id'],
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['period_id'] = $period->id;
        $validated['position'] = $validated['position'] ?? 'Ketua / Penanggung Jawab UKM';

        $representative = UkmPeriodRepresentative::updateOrCreate(
            ['period_id' => $period->id, 'ukm_id' => $validated['ukm_id']],
            $validated
        );

        // Auto-link to registered User if matched by email or NIM
        $userId = $representative->user_id;
        if (! $userId && $representative->email) {
            $userId = User::where('email', $representative->email)->value('id');
        }
        if (! $userId && $representative->nim) {
            $userId = User::where('nip_nim', $representative->nim)->value('id');
        }
        if ($userId && $representative->user_id !== $userId) {
            $representative->update(['user_id' => $userId]);
        }

        // If this period is currently active, sync UKM leader_id immediately
        if ($period->is_active) {
            $ukm = Ukm::find($validated['ukm_id']);
            if ($ukm) {
                $ukm->update(['leader_id' => $userId]);
            }
        }

        return back()->with('success', 'Data kontak perwakilan mahasiswa berhasil disimpan dan disinkronkan.');
    }

    /**
     * Update an existing period representative contact.
     */
    public function updateRepresentative(Request $request, Period $period, UkmPeriodRepresentative $representative): RedirectResponse
    {
        if ($representative->period_id !== $period->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $representative->update($validated);

        // Auto-link to registered User if matched by email or NIM
        $userId = $representative->user_id;
        if (! $userId && $representative->email) {
            $userId = User::where('email', $representative->email)->value('id');
        }
        if (! $userId && $representative->nim) {
            $userId = User::where('nip_nim', $representative->nim)->value('id');
        }
        if ($userId && $representative->user_id !== $userId) {
            $representative->update(['user_id' => $userId]);
        }

        // If this period is active, ensure UKM leader_id matches
        if ($period->is_active && $representative->ukm) {
            $representative->ukm->update(['leader_id' => $userId]);
        }

        return back()->with('success', "Kontak perwakilan {$representative->name} ({$representative->ukm->name}) berhasil diperbarui.");
    }

    /**
     * Remove representative record from this period.
     */
    public function destroyRepresentative(Period $period, UkmPeriodRepresentative $representative): RedirectResponse
    {
        if ($representative->period_id !== $period->id) {
            abort(404);
        }

        $name = $representative->name;
        $ukm = $representative->ukm;
        $ukmName = $ukm?->name ?? 'UKM';

        if ($period->is_active && $ukm && $representative->user_id && $ukm->leader_id === $representative->user_id) {
            $ukm->update(['leader_id' => null]);
        }

        $representative->delete();

        return back()->with('success', "Data kontak perwakilan {$name} dari {$ukmName} berhasil dihapus dari periode ini.");
    }
}
