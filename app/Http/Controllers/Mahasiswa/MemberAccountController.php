<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ActivityPermit;
use App\Models\AppNotification;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberAccountController extends Controller
{
    /**
     * Display UKM member & officer login account management page.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $ukm = $authUser->activeRepresentedUkm() ?? $authUser->ukmAsLeader()->first();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akses ditolak. Hanya perwakilan resmi UKM pada periode aktif yang dapat mengelola akun anggota.');
        }

        $activePeriod = $this->resolveActivePeriod();
        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = $ukm->members()
            ->with('user')
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id));

        $allMembers = (clone $baseQuery)->get();

        $counts = [
            'total' => $allMembers->count(),
            'with_account' => $allMembers->filter(fn (OrganizationMember $m) => $m->user_id !== null)->count(),
            'without_account' => $allMembers->filter(fn (OrganizationMember $m) => $m->user_id === null)->count(),
            'uploader' => $allMembers->filter(fn (OrganizationMember $m) => $m->hasUploadAccess())->count(),
            'member' => $allMembers->filter(fn (OrganizationMember $m) => ! $m->hasUploadAccess())->count(),
        ];

        $query = clone $baseQuery;

        if ($filter === 'with_account') {
            $query->whereNotNull('user_id');
        } elseif ($filter === 'without_account') {
            $query->whereNull('user_id');
        } elseif ($filter === 'uploader') {
            $query->where(function ($q) {
                $q->where('can_upload', true)
                    ->orWhere('can_upload_activity', true)
                    ->orWhere('can_upload_document', true);
            });
        } elseif ($filter === 'member') {
            $query->where('can_upload', false)
                ->where('can_upload_activity', false)
                ->where('can_upload_document', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhere('department_division', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('nip_nim', 'like', "%{$search}%");
                    });
            });
        }

        $members = $query->orderBy('level')->orderBy('order')->orderBy('name')->paginate(12)->withQueryString();
        $positionOptions = $this->positionPresets();

        return view('mahasiswa.accounts.index', compact(
            'ukm',
            'activePeriod',
            'members',
            'counts',
            'filter',
            'search',
            'positionOptions'
        ));
    }

    /**
     * Create a new login account for a UKM member/officer (or attach one to an existing structure member).
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $ukm = $this->resolveManagedUkm($authUser);
        $activePeriod = $this->resolveActivePeriod();

        if (! $activePeriod) {
            return back()->with('error', 'Tidak ditemukan periode kepengurusan aktif.');
        }

        $validated = $this->validateAccountRequest($request, isCreate: true);
        $permissions = $this->extractUploadPermissions($request);

        $existingMember = null;
        if (! empty($validated['member_id'])) {
            $existingMember = OrganizationMember::where('id', $validated['member_id'])
                ->where('ukm_id', $ukm->id)
                ->firstOrFail();

            if ($existingMember->user_id !== null) {
                return back()->with('error', 'Anggota tersebut sudah memiliki akun login aktif.');
            }
        }

        $createdUser = DB::transaction(function () use ($validated, $permissions, $ukm, $activePeriod, $existingMember): User {
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_MAHASISWA,
                'nip_nim' => $validated['nip_nim'] ?? null,
                'department' => $validated['department'] ?? null,
                'phone' => $validated['phone'] ?? null,
            ]);

            $memberData = [
                'ukm_id' => $ukm->id,
                'period_id' => $existingMember?->period_id ?? $activePeriod->id,
                'user_id' => $newUser->id,
                'name' => $validated['name'],
                'nim' => $validated['nip_nim'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'],
                'position' => $validated['position'],
                'department_division' => $validated['department_division'],
                'level' => $validated['level'],
                'can_upload' => $permissions['can_upload'],
                'can_upload_activity' => $permissions['can_upload_activity'],
                'can_upload_document' => $permissions['can_upload_document'],
                'upload_role_notes' => $validated['upload_role_notes'] ?? null,
            ];

            if ($existingMember) {
                $existingMember->update($memberData);
            } else {
                $memberData['order'] = ((int) OrganizationMember::where('ukm_id', $ukm->id)->max('order')) + 1;
                OrganizationMember::create($memberData);
            }

            return $newUser;
        });

        $this->notifyIfUploadMandateGranted($createdUser->id, $authUser->id, $ukm, $permissions);

        return back()->with('success', "Akun {$createdUser->name} ({$createdUser->email}) berhasil dibuat untuk {$ukm->name}.");
    }

    /**
     * Update member/officer account details, password, position, or dashboard access.
     */
    public function update(Request $request, OrganizationMember $member): RedirectResponse
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $ukm = $this->resolveManagedUkm($authUser);

        if ($member->ukm_id !== $ukm->id) {
            abort(403, 'Anda tidak berwenang mengubah data anggota UKM lain.');
        }

        $linkedUser = $member->user;
        $canManageLinkedUser = $this->canMutateLinkedUser($linkedUser, $authUser, $ukm);

        $validated = $this->validateAccountRequest(
            $request,
            isCreate: $linkedUser === null,
            ignoreUserId: $linkedUser?->id
        );
        $permissions = $this->extractUploadPermissions($request);
        $hadUploadAccess = $member->hasUploadAccess();

        $targetUserId = $member->user_id;

        DB::transaction(function () use ($validated, $permissions, $member, $linkedUser, $canManageLinkedUser, &$targetUserId): void {
            if ($linkedUser && $canManageLinkedUser) {
                $userUpdates = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'nip_nim' => $validated['nip_nim'] ?? null,
                    'department' => $validated['department'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                ];

                if (! empty($validated['password'])) {
                    $userUpdates['password'] = Hash::make($validated['password']);
                }

                $linkedUser->update($userUpdates);
            } elseif (! $linkedUser) {
                $newUser = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => User::ROLE_MAHASISWA,
                    'nip_nim' => $validated['nip_nim'] ?? null,
                    'department' => $validated['department'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                ]);
                $targetUserId = $newUser->id;
            }

            $member->update([
                'user_id' => $targetUserId,
                'name' => $validated['name'],
                'nim' => $validated['nip_nim'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'],
                'position' => $validated['position'],
                'department_division' => $validated['department_division'],
                'level' => $validated['level'],
                'can_upload' => $permissions['can_upload'],
                'can_upload_activity' => $permissions['can_upload_activity'],
                'can_upload_document' => $permissions['can_upload_document'],
                'upload_role_notes' => $validated['upload_role_notes'] ?? null,
            ]);
        });

        if (! $hadUploadAccess && $targetUserId) {
            $this->notifyIfUploadMandateGranted($targetUserId, $authUser->id, $ukm, $permissions);
        }

        return back()->with('success', "Data dan akses akun {$validated['name']} berhasil diperbarui.");
    }

    /**
     * Remove member access from the UKM and delete standalone student login account if unused elsewhere.
     */
    public function destroy(OrganizationMember $member): RedirectResponse
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $ukm = $this->resolveManagedUkm($authUser);

        if ($member->ukm_id !== $ukm->id) {
            abort(403, 'Anda tidak berwenang menghapus anggota UKM lain.');
        }

        if ($member->user_id !== null && ($member->user_id === $authUser->id || $member->user_id === $ukm->leader_id)) {
            return back()->with('error', 'Akun ketua/perwakilan utama UKM tidak dapat dihapus dari menu ini.');
        }

        $memberName = $member->name;
        $linkedUser = $member->user;
        $accountDeleted = false;

        DB::transaction(function () use ($member, $linkedUser, $ukm, &$accountDeleted): void {
            $member->delete();

            if ($linkedUser && $this->canSafelyDeleteUser($linkedUser, $ukm)) {
                $linkedUser->delete();
                $accountDeleted = true;
            }
        });

        $message = $accountDeleted
            ? "Akun dan keanggotaan {$memberName} berhasil dihapus dari {$ukm->name}."
            : "Keanggotaan {$memberName} berhasil dihapus dari {$ukm->name}.";

        return back()->with('success', $message);
    }

    /**
     * Resolve the UKM actively represented by the authenticated leader.
     */
    private function resolveManagedUkm(User $authUser): Ukm
    {
        return $authUser->activeRepresentedUkm() ?? $authUser->ukmAsLeader()->firstOrFail();
    }

    /**
     * Resolve the currently active management period.
     */
    private function resolveActivePeriod(): ?Period
    {
        return Period::where('is_active', true)->first() ?? Period::orderByDesc('start_year')->first();
    }

    /**
     * Validate store and update payloads consistently.
     *
     * @return array<string, mixed>
     */
    private function validateAccountRequest(Request $request, bool $isCreate, ?int $ignoreUserId = null): array
    {
        $emailUniqueRule = Rule::unique('users', 'email');
        if ($ignoreUserId !== null) {
            $emailUniqueRule->ignore($ignoreUserId);
        }

        return $request->validate([
            'member_id' => ['nullable', 'integer', 'exists:organization_members,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', $emailUniqueRule],
            'password' => [$isCreate ? 'required' : 'nullable', 'string', 'min:6'],
            'nip_nim' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'position' => ['required', 'string', 'max:100'],
            'department_division' => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'in:1,2,3,4'],
            'can_upload_activity' => ['nullable', 'boolean'],
            'can_upload_document' => ['nullable', 'boolean'],
            'upload_role_notes' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * Normalize modular upload flags into database column values.
     *
     * @return array{can_upload: bool, can_upload_activity: bool, can_upload_document: bool}
     */
    private function extractUploadPermissions(Request $request): array
    {
        $canAct = $request->boolean('can_upload_activity');
        $canDoc = $request->boolean('can_upload_document');

        return [
            'can_upload' => $canAct && $canDoc,
            'can_upload_activity' => $canAct,
            'can_upload_document' => $canDoc,
        ];
    }

    /**
     * Check whether the UKM leader can edit credentials of the linked user account.
     */
    private function canMutateLinkedUser(?User $linkedUser, User $authUser, Ukm $ukm): bool
    {
        if (! $linkedUser || ! $linkedUser->isStudent()) {
            return false;
        }

        return $linkedUser->id !== $authUser->id && $linkedUser->id !== $ukm->leader_id;
    }

    /**
     * Ensure deleting a member's user row does not touch other UKMs or cascade-delete authored UKM records.
     */
    private function canSafelyDeleteUser(User $user, Ukm $ukm): bool
    {
        if (! $user->isStudent()) {
            return false;
        }

        if (Ukm::where('leader_id', $user->id)->exists()) {
            return false;
        }

        if (UkmPeriodRepresentative::where('user_id', $user->id)->exists()) {
            return false;
        }

        if (OrganizationMember::where('user_id', $user->id)->where('ukm_id', '!=', $ukm->id)->exists()) {
            return false;
        }

        $hasAuthoredRecords = UkmDocument::where('user_id', $user->id)->exists()
            || ActivityPermit::where('user_id', $user->id)->exists()
            || FundingProposal::where('user_id', $user->id)->exists()
            || FundingReceipt::where('user_id', $user->id)->exists();

        return ! $hasAuthoredRecords;
    }

    /**
     * Notify newly mandated members when upload access is granted.
     *
     * @param  array{can_upload: bool, can_upload_activity: bool, can_upload_document: bool}  $permissions
     */
    private function notifyIfUploadMandateGranted(int $targetUserId, int $actorUserId, Ukm $ukm, array $permissions): void
    {
        if ($targetUserId === $actorUserId) {
            return;
        }

        if ($permissions['can_upload_activity'] || $permissions['can_upload_document']) {
            AppNotification::send(
                $targetUserId,
                'Akun & Mandat Akses UKM Aktif',
                "Perwakilan {$ukm->name} telah mengaktifkan akun login dan mandat pengelolaan Anda di sistem.",
                'role_assignment',
                route('mahasiswa.dashboard')
            );
        }
    }

    /**
     * Standard UKM position presets for quick selection in modals.
     *
     * @return array<int, string>
     */
    private function positionPresets(): array
    {
        return [
            'Wakil Ketua Umum',
            'Sekretaris Umum',
            'Bendahara Umum',
            'Kepala Divisi Acara',
            'Kepala Divisi Humas & Publikasi',
            'Kepala Divisi Logistik & Perlengkapan',
            'Kepala Divisi Kaderisasi',
            'Staff Divisi / Pengurus',
            'Anggota Biasa',
        ];
    }
}
