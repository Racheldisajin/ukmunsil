<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\UkmPartner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    /**
     * Display UKM partners (Mitra UKM) management page.
     */
    public function index(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Anda belum terdaftar sebagai pengurus UKM.');
        }

        $canManagePartners = $user->isCurrentPeriodRepresentative() || $user->hasUploadAccess($ukm);
        $partners = $ukm->partners()->paginate(12);

        return view('mahasiswa.partners.index', compact('ukm', 'partners', 'canManagePartners'));
    }

    /**
     * Store a new UKM partner.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || ! ($user->isCurrentPeriodRepresentative() || $user->hasUploadAccess($ukm))) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'partner_type' => ['required', 'string', 'max:80'],
            'cooperation_field' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $validated['ukm_id'] = $ukm->id;
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('ukm_partners/'.$ukm->slug, 'public');
        }

        UkmPartner::create($validated);

        return back()->with('success', 'Mitra UKM berhasil ditambahkan.');
    }

    /**
     * Update an existing UKM partner.
     */
    public function update(Request $request, UkmPartner $partner): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $partner->ukm_id !== $ukm->id || ! ($user->isCurrentPeriodRepresentative() || $user->hasUploadAccess($ukm))) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'partner_type' => ['required', 'string', 'max:80'],
            'cooperation_field' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('ukm_partners/'.$ukm->slug, 'public');
        }

        $partner->update($validated);

        return back()->with('success', 'Data mitra UKM berhasil diperbarui.');
    }

    /**
     * Delete a UKM partner.
     */
    public function destroy(UkmPartner $partner): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $partner->ukm_id !== $ukm->id || ! $user->isCurrentPeriodRepresentative()) {
            abort(403, 'Hanya perwakilan resmi UKM yang dapat menghapus data mitra.');
        }

        if ($partner->logo && ! str_starts_with($partner->logo, 'http')) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return back()->with('success', 'Data mitra UKM berhasil dihapus.');
    }
}
