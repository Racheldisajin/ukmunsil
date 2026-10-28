<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UkmController extends Controller
{
    /**
     * Mahasiswa UKM Dashboard.
     */
    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();

        $ukm = $user->accessibleUkm();
        if ($ukm) {
            $ukm->load(['category', 'advisor', 'members', 'activities']);
        }

        $isCurrentActiveRep = $user->isCurrentPeriodRepresentative();
        $hasUploadAccess = $user->hasUploadAccess();
        $activeMember = $user->activeOrganizationMember();
        $pastRep = $user->pastPeriodRepresentative();

        $logs = $ukm ? $ukm->approvalLogs()->with('user')->take(5)->get() : collect();

        return view('mahasiswa.dashboard', compact('ukm', 'activePeriod', 'logs', 'isCurrentActiveRep', 'hasUploadAccess', 'activeMember', 'pastRep'));
    }

    /**
     * Edit UKM Profile form.
     */
    public function editProfile(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akses ditolak. Masa kepengurusan Anda tidak aktif atau Anda belum ditugaskan sebagai perwakilan resmi UKM periode ini.');
        }

        $categories = Category::all();

        return view('mahasiswa.profile-edit', compact('ukm', 'categories'));
    }

    /**
     * Update UKM Profile data.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akses ditolak. Masa kepengurusan Anda tidak aktif.');
        }

        $validated = $request->validate([
            'slogan' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'room_location' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'youtube' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('ukm_logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('ukm_covers', 'public');
        }

        // If currently published or revision required, mark that changes return status to draft
        // so the new modifications must be submitted and approved!
        $previousStatus = $ukm->status;
        if (in_array($ukm->status, [Ukm::STATUS_PUBLISHED, Ukm::STATUS_REVISION_REQUIRED], true)) {
            $validated['status'] = Ukm::STATUS_DRAFT;
        }

        $ukm->update($validated);

        if ($previousStatus !== $ukm->status) {
            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => $user->id,
                'from_status' => $previousStatus,
                'to_status' => $ukm->status,
                'action' => 'update_draft',
                'notes' => 'Pengurus memperbarui profil UKM. Status kembali ke Draft untuk diajukan ulang.',
            ]);
        }

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Profil UKM berhasil diperbarui!');
    }

    /**
     * Submit UKM data to Lecturer/Advisor for review.
     */
    public function submitForReview(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akses ditolak. Masa kepengurusan Anda tidak aktif.');
        }

        $request->validate([
            'submission_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $advisors = $ukm->advisors()->get();
        if ($advisors->isEmpty() && ! $ukm->advisor_id) {
            return back()->with('error', 'UKM ini belum memiliki Dosen Pembimbing yang ditetapkan oleh Admin. Harap hubungi Admin Kemahasiswaan terlebih dahulu.');
        }

        if (empty($ukm->vision) || empty($ukm->mission)) {
            return back()->with('error', 'Visi dan Misi UKM wajib diisi sebelum mengajukan ke Dosen Pembimbing.');
        }

        DB::transaction(function () use ($ukm, $user, $request, $advisors) {
            $fromStatus = $ukm->status;

            $ukm->update([
                'status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
                'submission_notes' => $request->input('submission_notes') ?? 'Pengajuan tinjauan data UKM oleh ketua pengurus.',
                'submitted_at' => now(),
            ]);

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
                'action' => 'submit',
                'notes' => $request->input('submission_notes') ?? 'Mengajukan dokumen profil & struktur UKM ke Dosen Pembimbing.',
            ]);

            // Notify all assigned advisors
            $advisorUsers = $advisors;
            if ($advisorUsers->isEmpty() && $ukm->advisor) {
                $advisorUsers = collect([$ukm->advisor]);
            }

            foreach ($advisorUsers as $advisorUser) {
                AppNotification::send(
                    $advisorUser->id,
                    'Pengajuan Tinjauan UKM Baru',
                    "Pengurus {$ukm->name} telah mengajukan data profil & struktur untuk diperiksa.",
                    'submission',
                    route('dosen.ukm.show', $ukm->id)
                );
            }
        });

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Berhasil! Data UKM telah diajukan ke Dosen Pembimbing untuk ditinjau.');
    }
}
