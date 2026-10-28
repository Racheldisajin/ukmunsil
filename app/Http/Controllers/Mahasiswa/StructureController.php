<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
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
        $ukm = $user->activeRepresentedUkm() ?? $user->ukmAsLeader()->first();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus UKM.');
        }

        $periods = Period::orderByDesc('start_year')->get();
        $activePeriod = Period::where('is_active', true)->first() ?? $periods->first();

        $selectedPeriodId = request()->query('period_id', $activePeriod?->id);

        $members = $ukm->members()
            ->with('user')
            ->when($selectedPeriodId, fn ($q) => $q->where('period_id', $selectedPeriodId))
            ->orderBy('level')
            ->orderBy('order')
            ->get();

        // Registered student accounts to link optionally
        $students = User::where('role', User::ROLE_MAHASISWA)
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'nip_nim']);

        return view('mahasiswa.structure', compact('ukm', 'periods', 'selectedPeriodId', 'members', 'students'));
    }

    /**
     * Store a new organization member.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm() ?? $user->ukmAsLeader()->firstOrFail();

        $validated = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:100'],
            'department_division' => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'in:1,2,3,4'],
            'order' => ['nullable', 'integer'],
            'can_upload' => ['nullable', 'boolean'],
            'can_upload_activity' => ['nullable', 'boolean'],
            'can_upload_document' => ['nullable', 'boolean'],
            'upload_role_notes' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $canUpload = $request->boolean('can_upload');
        $canAct = $request->boolean('can_upload_activity');
        $canDoc = $request->boolean('can_upload_document');

        if ($canUpload && ! $canAct && ! $canDoc) {
            $canAct = true;
            $canDoc = true;
        }

        $validated['can_upload'] = $canUpload || ($canAct && $canDoc);
        $validated['can_upload_activity'] = $canAct;
        $validated['can_upload_document'] = $canDoc;
        $validated['order'] = $validated['order'] ?? 0;

        // Auto-match user account by email or nim if not explicitly chosen
        if (empty($validated['user_id'])) {
            $matchedUser = null;
            if (! empty($validated['email'])) {
                $matchedUser = User::where('email', $validated['email'])->first();
            }
            if (! $matchedUser && ! empty($validated['nim'])) {
                $matchedUser = User::where('nip_nim', $validated['nim'])->first();
            }
            if ($matchedUser) {
                $validated['user_id'] = $matchedUser->id;
            }
        }

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $validated['ukm_id'] = $ukm->id;

        $member = OrganizationMember::create($validated);

        // Send in-app notification if granted upload access
        if ($member->hasUploadAccess() && $member->user_id && $member->user_id !== $user->id) {
            AppNotification::send(
                $member->user_id,
                'Mandat Akses Upload Diberikan',
                "Perwakilan {$ukm->name} telah memberikan Anda hak akses untuk upload dokumen/kegiatan UKM.",
                'role_assignment',
                route('mahasiswa.dashboard')
            );
        }

        return back()->with('success', 'Anggota pengurus berhasil ditambahkan ke struktur organisasi.');
    }

    /**
     * Update an organization member.
     */
    public function update(Request $request, OrganizationMember $member): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm() ?? $user->ukmAsLeader()->firstOrFail();

        if ($member->ukm_id !== $ukm->id) {
            abort(403);
        }

        $validated = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:100'],
            'department_division' => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'in:1,2,3,4'],
            'order' => ['nullable', 'integer'],
            'can_upload' => ['nullable', 'boolean'],
            'can_upload_activity' => ['nullable', 'boolean'],
            'can_upload_document' => ['nullable', 'boolean'],
            'upload_role_notes' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $canUpload = $request->boolean('can_upload');
        $canAct = $request->boolean('can_upload_activity');
        $canDoc = $request->boolean('can_upload_document');

        if ($canUpload && ! $canAct && ! $canDoc) {
            $canAct = true;
            $canDoc = true;
        }

        $validated['can_upload'] = $canUpload || ($canAct && $canDoc);
        $validated['can_upload_activity'] = $canAct;
        $validated['can_upload_document'] = $canDoc;

        // Auto-match user account by email or nim if not explicitly chosen
        if (empty($validated['user_id'])) {
            $matchedUser = null;
            if (! empty($validated['email'])) {
                $matchedUser = User::where('email', $validated['email'])->first();
            }
            if (! $matchedUser && ! empty($validated['nim'])) {
                $matchedUser = User::where('nip_nim', $validated['nim'])->first();
            }
            if ($matchedUser) {
                $validated['user_id'] = $matchedUser->id;
            }
        }

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $wasUploadAccess = $member->hasUploadAccess();
        $member->update($validated);

        if (! $wasUploadAccess && $member->hasUploadAccess() && $member->user_id && $member->user_id !== $user->id) {
            AppNotification::send(
                $member->user_id,
                'Mandat Akses Upload Diberikan',
                "Perwakilan {$ukm->name} telah memberikan Anda hak akses untuk upload dokumen/kegiatan UKM.",
                'role_assignment',
                route('mahasiswa.dashboard')
            );
        }

        return back()->with('success', 'Data pengurus berhasil diperbarui.');
    }

    /**
     * Quick toggle upload access for an organization member.
     */
    public function toggleUploadAccess(Request $request, OrganizationMember $member): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm() ?? $user->ukmAsLeader()->firstOrFail();

        if ($member->ukm_id !== $ukm->id) {
            abort(403);
        }

        $permission = $request->input('permission', 'all');

        if ($permission === 'activity') {
            $member->can_upload_activity = ! $member->can_upload_activity;
            $member->can_upload = $member->can_upload_activity && $member->can_upload_document;
            $statusText = $member->can_upload_activity ? 'diberikan' : 'dicabut';
            $permLabel = 'Akses upload kegiatan';
        } elseif ($permission === 'document') {
            $member->can_upload_document = ! $member->can_upload_document;
            $member->can_upload = $member->can_upload_activity && $member->can_upload_document;
            $statusText = $member->can_upload_document ? 'diberikan' : 'dicabut';
            $permLabel = 'Akses upload dokumen';
        } else {
            $newStatus = ! $member->hasUploadAccess();
            $member->can_upload = $newStatus;
            $member->can_upload_activity = $newStatus;
            $member->can_upload_document = $newStatus;
            $statusText = $newStatus ? 'diberikan' : 'dicabut';
            $permLabel = 'Hak akses upload';
        }

        // Auto-link user account if missing
        if (! $member->user_id) {
            $matchedUser = null;
            if ($member->email) {
                $matchedUser = User::where('email', $member->email)->first();
            }
            if (! $matchedUser && $member->nim) {
                $matchedUser = User::where('nip_nim', $member->nim)->first();
            }
            if ($matchedUser) {
                $member->user_id = $matchedUser->id;
            }
        }

        $member->save();

        if ($member->hasUploadAccess() && $member->user_id && $member->user_id !== $user->id) {
            AppNotification::send(
                $member->user_id,
                'Mandat Akses Upload Diberikan',
                "Perwakilan {$ukm->name} telah memberikan Anda hak akses untuk upload dokumen dan kegiatan UKM.",
                'role_assignment',
                route('mahasiswa.dashboard')
            );
        }

        return back()->with('success', "{$permLabel} untuk {$member->name} berhasil {$statusText}.");
    }

    /**
     * Remove an organization member.
     */
    public function destroy(OrganizationMember $member): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm() ?? $user->ukmAsLeader()->firstOrFail();

        if ($member->ukm_id !== $ukm->id) {
            abort(403);
        }

        $member->delete();

        return back()->with('success', 'Anggota pengurus berhasil dihapus dari struktur.');
    }
}
