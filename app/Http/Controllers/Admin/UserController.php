<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display users list.
     */
    public function index(Request $request): View
    {
        if (! Auth::user()?->canManageUsers()) {
            abort(403, 'Akses dibatasi. Pengelolaan akun pengguna hanya dapat dilakukan oleh Super Administrator.');
        }

        $role = $request->query('role');
        $query = User::with(['ukmAsLeader', 'ukmsAsAdvisor', 'advisedUkms']);

        $validRoles = array_keys(User::availableRoles());

        if ($role) {
            if ($role === 'staff') {
                $query->whereIn('role', [
                    User::ROLE_ADMIN,
                    User::ROLE_OPERATOR,
                    User::ROLE_BENDAHARA,
                    User::ROLE_KATIM,
                    User::ROLE_WR3,
                ]);
            } elseif ($role === 'dosen') {
                $query->whereIn('role', [User::ROLE_DOSEN, User::ROLE_PEMBINA]);
            } elseif (in_array($role, $validRoles, true)) {
                $query->where('role', $role);
            }
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nip_nim', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(12)->withQueryString();
        $ukms = Ukm::orderBy('name')->get();

        $counts = [
            'total' => User::count(),
            'mahasiswa' => User::where('role', User::ROLE_MAHASISWA)->count(),
            'dosen' => User::whereIn('role', [User::ROLE_DOSEN, User::ROLE_PEMBINA])->count(),
            'staff' => User::whereIn('role', [
                User::ROLE_ADMIN,
                User::ROLE_OPERATOR,
                User::ROLE_BENDAHARA,
                User::ROLE_KATIM,
                User::ROLE_WR3,
            ])->count(),
            'admin' => User::where('role', User::ROLE_ADMIN)->count(),
            'operator' => User::where('role', User::ROLE_OPERATOR)->count(),
            'katim' => User::where('role', User::ROLE_KATIM)->count(),
            'bendahara' => User::where('role', User::ROLE_BENDAHARA)->count(),
            'wr3' => User::where('role', User::ROLE_WR3)->count(),
        ];

        return view('admin.users.index', compact('users', 'counts', 'role', 'ukms'));
    }

    /**
     * Store a new user.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::user()?->canManageUsers()) {
            abort(403, 'Akses dibatasi. Hanya Super Administrator yang berwenang menambahkan pengguna baru.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'string', 'in:'.implode(',', array_keys(User::availableRoles()))],
            'nip_nim' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'ukm_id' => ['nullable', 'exists:ukms,id'],
            'guided_ukm_ids' => ['nullable', 'array'],
            'guided_ukm_ids.*' => ['exists:ukms,id'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $ukmId = $validated['ukm_id'] ?? null;
        $guidedUkmIds = $request->input('guided_ukm_ids', []);
        unset($validated['ukm_id'], $validated['guided_ukm_ids']);

        $user = User::create($validated);

        if ($user->isStudent() && $ukmId) {
            // Enforce 1 representative per UKM: clear any UKM led by this student
            Ukm::where('leader_id', $user->id)->update(['leader_id' => null]);
            // Assign as the exclusive active leader of this UKM
            Ukm::where('id', $ukmId)->update(['leader_id' => $user->id]);

            // Sync to active period representative contact directory
            $activePeriod = Period::where('is_active', true)->first();
            if ($activePeriod) {
                UkmPeriodRepresentative::updateOrCreate(
                    [
                        'period_id' => $activePeriod->id,
                        'ukm_id' => $ukmId,
                    ],
                    [
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'nim' => $user->nip_nim,
                        'department' => $user->department,
                        'phone' => $user->phone,
                        'email' => $user->email,
                        'avatar' => $user->avatar,
                        'position' => 'Ketua / Penanggung Jawab UKM',
                    ]
                );
            }
        } elseif ($user->isLecturer() && ! empty($guidedUkmIds)) {
            $user->advisedUkms()->sync($guidedUkmIds);
            foreach ($guidedUkmIds as $gUkmId) {
                Ukm::where('id', $gUkmId)->whereNull('advisor_id')->update(['advisor_id' => $user->id]);
            }
        }

        return back()->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        if (! Auth::user()?->canManageUsers()) {
            abort(403, 'Akses dibatasi. Hanya Super Administrator yang berwenang mengubah data akun pengguna.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'string', 'in:'.implode(',', array_keys(User::availableRoles()))],
            'nip_nim' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'ukm_id' => ['nullable', 'exists:ukms,id'],
            'guided_ukm_ids' => ['nullable', 'array'],
            'guided_ukm_ids.*' => ['exists:ukms,id'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $ukmId = $validated['ukm_id'] ?? null;
        $guidedUkmIds = $request->input('guided_ukm_ids');
        unset($validated['ukm_id'], $validated['guided_ukm_ids']);

        $user->update($validated);

        if ($user->isStudent()) {
            $user->advisedUkms()->detach();
            if ($ukmId) {
                // Clear any other UKM led by this student
                Ukm::where('leader_id', $user->id)->where('id', '!=', $ukmId)->update(['leader_id' => null]);
                // Assign to this UKM as exclusive active representative
                Ukm::where('id', $ukmId)->update(['leader_id' => $user->id]);

                // Sync to active period representative contact directory
                $activePeriod = Period::where('is_active', true)->first();
                if ($activePeriod) {
                    UkmPeriodRepresentative::updateOrCreate(
                        [
                            'period_id' => $activePeriod->id,
                            'ukm_id' => $ukmId,
                        ],
                        [
                            'user_id' => $user->id,
                            'name' => $user->name,
                            'nim' => $user->nip_nim,
                            'department' => $user->department,
                            'phone' => $user->phone,
                            'email' => $user->email,
                            'avatar' => $user->avatar,
                            'position' => 'Ketua / Penanggung Jawab UKM',
                        ]
                    );
                }
            } else {
                Ukm::where('leader_id', $user->id)->update(['leader_id' => null]);
            }
        } elseif ($user->isLecturer()) {
            // Non-students cannot be UKM leaders
            Ukm::where('leader_id', $user->id)->update(['leader_id' => null]);

            if (is_array($guidedUkmIds) || $request->boolean('sync_guided_ukms')) {
                $syncIds = is_array($guidedUkmIds) ? $guidedUkmIds : [];
                $user->advisedUkms()->sync($syncIds);
                Ukm::where('advisor_id', $user->id)
                    ->whereNotIn('id', $syncIds)
                    ->update(['advisor_id' => null]);
                foreach ($syncIds as $gUkmId) {
                    Ukm::where('id', $gUkmId)->whereNull('advisor_id')->update(['advisor_id' => $user->id]);
                }
            }
        } else {
            // Non-students cannot be UKM leaders
            Ukm::where('leader_id', $user->id)->update(['leader_id' => null]);
            $user->advisedUkms()->detach();
        }

        return back()->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    /**
     * Delete an existing user.
     */
    public function destroy(User $user): RedirectResponse
    {
        if (! Auth::user()?->canManageUsers()) {
            abort(403, 'Akses dibatasi. Hanya Super Administrator yang berwenang menghapus akun pengguna.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$name} berhasil dihapus.");
    }
}
