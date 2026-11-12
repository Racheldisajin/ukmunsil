<?php

namespace App\Http\Controllers;

use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountProfileController extends Controller
{
    /**
     * Show personal biodata & password settings for the authenticated user.
     */
    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $roleDetails = $user->getStudentRoleDetails();
        $theme = $user->getRoleVisualTheme($roleDetails);

        $identityLabel = $user->isStudent()
            ? 'NIM (Nomor Induk Mahasiswa)'
            : 'NIP / NIDN / NPP';

        $departmentLabel = $user->isStudent()
            ? 'Program Studi / Fakultas'
            : ($user->isLecturer()
                ? 'Program Studi / Fakultas / Homebase'
                : 'Unit Kerja / Bagian');

        $hasCustomAvatar = ! empty($user->avatar);

        return view('account.edit', compact(
            'user',
            'roleDetails',
            'theme',
            'identityLabel',
            'departmentLabel',
            'hasCustomAvatar'
        ));
    }

    /**
     * Update personal biodata and optional avatar photo of the authenticated user.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'nip_nim' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'avatar.image' => 'Berkas foto profil harus berupa gambar.',
            'avatar.mimes' => 'Foto profil harus berformat JPG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip_nim' => $validated['nip_nim'] ?? null,
            'department' => $validated['department'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ];

        $previousAvatar = $user->avatar;

        if ($request->hasFile('avatar')) {
            $payload['avatar'] = $request->file('avatar')->store('avatars', 'public');
            $this->deleteLocalAvatarIfExists($previousAvatar);
        } elseif ($request->boolean('remove_avatar')) {
            $payload['avatar'] = null;
            $this->deleteLocalAvatarIfExists($previousAvatar);
        }

        DB::transaction(function () use ($user, $payload): void {
            $user->update($payload);
            $this->syncActiveAssociations($user);
        });

        return redirect()
            ->route('account.edit')
            ->with('success', 'Biodata pribadi akun Anda berhasil diperbarui.');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('account.edit')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    /**
     * Remove the authenticated user's uploaded avatar and revert to circular initials.
     */
    public function destroyAvatar(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! empty($user->avatar)) {
            $this->deleteLocalAvatarIfExists($user->avatar);

            DB::transaction(function () use ($user): void {
                $user->update(['avatar' => null]);
                $this->syncActiveAssociations($user);
            });
        }

        return redirect()
            ->route('account.edit')
            ->with('success', 'Foto profil berhasil dihapus dan dikembalikan ke inisial akun.');
    }

    /**
     * Delete a locally stored avatar file when present.
     */
    private function deleteLocalAvatarIfExists(?string $avatarPath): void
    {
        if (empty($avatarPath)) {
            return;
        }

        if (str_starts_with($avatarPath, 'http://') || str_starts_with($avatarPath, 'https://') || str_starts_with($avatarPath, '/')) {
            return;
        }

        if (Storage::disk('public')->exists($avatarPath)) {
            Storage::disk('public')->delete($avatarPath);
        }
    }

    /**
     * Keep active-period UKM representative and member contact details aligned with owner biodata.
     */
    private function syncActiveAssociations(User $user): void
    {
        $activePeriod = Period::where('is_active', true)->first();

        if (! $activePeriod) {
            return;
        }

        UkmPeriodRepresentative::where('period_id', $activePeriod->id)
            ->where('user_id', $user->id)
            ->update([
                'name' => $user->name,
                'nim' => $user->nip_nim,
                'department' => $user->department,
                'phone' => $user->phone,
                'email' => $user->email,
                'avatar' => $user->avatar,
            ]);

        OrganizationMember::where('period_id', $activePeriod->id)
            ->where('user_id', $user->id)
            ->update([
                'name' => $user->name,
                'nim' => $user->nip_nim,
                'phone' => $user->phone,
                'email' => $user->email,
            ]);
    }
}
