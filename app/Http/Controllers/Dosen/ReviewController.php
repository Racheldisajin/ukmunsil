<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Dosen Dashboard: overview of supervised UKMs and pending submissions.
     */
    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $ukms = Ukm::with(['category', 'leader', 'advisors'])
            ->withCount(['members', 'activities'])
            ->where(function ($q) use ($user) {
                $q->whereHas('advisors', fn ($advisorQuery) => $advisorQuery->where('users.id', $user->id))
                    ->orWhere('advisor_id', $user->id);
            })
            ->get();

        $pendingReviews = $ukms->where('status', Ukm::STATUS_SUBMITTED_TO_LECTURER);

        $stats = [
            'total_guided' => $ukms->count(),
            'pending_review' => $pendingReviews->count(),
            'approved_published' => $ukms->whereIn('status', [Ukm::STATUS_APPROVED_BY_LECTURER, Ukm::STATUS_PUBLISHED])->count(),
            'revision_required' => $ukms->where('status', Ukm::STATUS_REVISION_REQUIRED)->count(),
        ];

        return view('dosen.dashboard', compact('ukms', 'pendingReviews', 'stats'));
    }

    /**
     * Review detail of a supervised UKM.
     */
    public function show(Ukm $ukm): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $ukm->hasAdvisor($user)) {
            return redirect()->route('dosen.dashboard')->with('error', 'Anda bukan dosen pembimbing dari UKM ini.');
        }

        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();

        $members = $ukm->members()
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->orderBy('level')
            ->orderBy('order')
            ->get();

        $activities = $ukm->activities()->latest('event_date')->take(6)->get();
        $logs = $ukm->approvalLogs()->with('user')->get();

        return view('dosen.review-detail', compact('ukm', 'activePeriod', 'members', 'activities', 'logs'));
    }

    /**
     * Approve UKM submission and forward to Admin.
     */
    public function approve(Request $request, Ukm $ukm): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $ukm->hasAdvisor($user)) {
            abort(403, 'Akses tidak sah.');
        }

        if ($ukm->status !== Ukm::STATUS_SUBMITTED_TO_LECTURER) {
            return back()->with('error', 'Status UKM saat ini bukan dalam antrean review pembimbing.');
        }

        $notes = $request->input('notes') ?? 'Pengajuan telah diperiksa dan disetujui oleh Dosen Pembimbing. Diteruskan ke Admin Kemahasiswaan.';

        DB::transaction(function () use ($ukm, $user, $notes) {
            $fromStatus = $ukm->status;

            $ukm->update([
                'status' => Ukm::STATUS_APPROVED_BY_LECTURER,
                'lecturer_notes' => $notes,
                'reviewed_by_lecturer_at' => now(),
            ]);

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => Ukm::STATUS_APPROVED_BY_LECTURER,
                'action' => 'lecturer_approve',
                'notes' => $notes,
            ]);

            if ($ukm->leader_id) {
                AppNotification::send(
                    $ukm->leader_id,
                    'Pengajuan Disetujui Dosen Pembimbing',
                    "Dosen Pembimbing ({$user->name}) telah menyetujui data UKM {$ukm->name}. Pengajuan diteruskan ke Admin Kemahasiswaan.",
                    'approval',
                    route('mahasiswa.dashboard')
                );
            }

            $admins = User::where('role', User::ROLE_ADMIN)->get();
            foreach ($admins as $adminUser) {
                AppNotification::send(
                    $adminUser->id,
                    'Pengajuan UKM Siap Dipublikasikan',
                    "UKM {$ukm->name} telah disetujui Dosen Pembimbing dan kini menunggu validasi & publikasi Admin.",
                    'submission',
                    route('admin.submissions.show', $ukm->id)
                );
            }
        });

        return redirect()->route('dosen.dashboard')
            ->with('success', "Pengajuan untuk {$ukm->name} berhasil disetujui dan diteruskan ke Admin untuk validasi akhir.");
    }

    /**
     * Request revision from student.
     */
    public function requestRevision(Request $request, Ukm $ukm): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $ukm->hasAdvisor($user)) {
            abort(403, 'Akses tidak sah.');
        }

        $request->validate([
            'notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'notes.required' => 'Catatan revisi wajib diisi agar mahasiswa mengetahui bagian mana yang perlu diperbaiki.',
        ]);

        $notes = $request->input('notes');

        DB::transaction(function () use ($ukm, $user, $notes) {
            $fromStatus = $ukm->status;

            $ukm->update([
                'status' => Ukm::STATUS_REVISION_REQUIRED,
                'lecturer_notes' => $notes,
                'reviewed_by_lecturer_at' => now(),
            ]);

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => Ukm::STATUS_REVISION_REQUIRED,
                'action' => 'lecturer_reject',
                'notes' => $notes,
            ]);

            if ($ukm->leader_id) {
                AppNotification::send(
                    $ukm->leader_id,
                    'Catatan Revisi dari Dosen Pembimbing',
                    "Dosen Pembimbing ({$user->name}) meminta revisi data {$ukm->name}: {$notes}",
                    'revision',
                    route('mahasiswa.dashboard')
                );
            }
        });

        return redirect()->route('dosen.dashboard')
            ->with('warning', "Catatan revisi telah dikirimkan ke mahasiswa pemegang {$ukm->name}.");
    }
}
