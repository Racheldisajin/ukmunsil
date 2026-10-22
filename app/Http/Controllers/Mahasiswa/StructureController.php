<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StructureController extends Controller
{
    /**
     * Display the organization structure management page.
     */
    public function index(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->first();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus UKM.');
        }

        $periods = Period::orderByDesc('start_year')->get();
        $activePeriod = Period::where('is_active', true)->first() ?? $periods->first();

        $selectedPeriodId = request()->query('period_id', $activePeriod?->id);

        $members = $ukm->members()
            ->when($selectedPeriodId, fn ($q) => $q->where('period_id', $selectedPeriodId))
            ->orderBy('level')
            ->orderBy('order')
            ->get();

        return view('mahasiswa.structure', compact('ukm', 'periods', 'selectedPeriodId', 'members'));
    }

    /**
     * Store a new organization member.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        $validated = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:100'],
            'department_division' => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'in:1,2,3,4'],
            'order' => ['nullable', 'integer'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $validated['ukm_id'] = $ukm->id;
        $validated['order'] = $validated['order'] ?? 0;

        OrganizationMember::create($validated);

        return back()->with('success', 'Anggota pengurus berhasil ditambahkan ke struktur organisasi.');
    }

    /**
     * Update an organization member.
     */
    public function update(Request $request, OrganizationMember $member): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        if ($member->ukm_id !== $ukm->id) {
            abort(403);
        }

        $validated = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:100'],
            'department_division' => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'in:1,2,3,4'],
            'order' => ['nullable', 'integer'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($validated);

        return back()->with('success', 'Data pengurus berhasil diperbarui.');
    }

    /**
     * Remove an organization member.
     */
    public function destroy(OrganizationMember $member): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        if ($member->ukm_id !== $ukm->id) {
            abort(403);
        }

        $member->delete();

        return back()->with('success', 'Anggota pengurus berhasil dihapus dari struktur.');
    }
}
