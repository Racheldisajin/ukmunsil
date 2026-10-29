<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\FundingProposal;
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
     * Dosen Dashboard: overview of supervised UKMs, pending submissions, and pending RAB proposals.
     */
    public function dashboard(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $baseQuery = Ukm::with(['category', 'leader', 'advisors'])
            ->withCount(['members', 'activities'])
            ->where(function ($q) use ($user) {
                $q->whereHas('advisors', fn ($advisorQuery) => $advisorQuery->where('users.id', $user->id))
                    ->orWhere('advisor_id', $user->id);
            });

        $allGuided = (clone $baseQuery)->get();
        $supervisedUkmIds = $allGuided->pluck('id');

        $pendingReviews = (clone $baseQuery)
            ->where('status', Ukm::STATUS_SUBMITTED_TO_LECTURER)
            ->get();

        // Pending RAB proposals awaiting Pembina approval
        $pendingProposals = FundingProposal::with(['ukm', 'activity', 'user'])
            ->whereIn('ukm_id', $supervisedUkmIds)
            ->where('status', FundingProposal::STATUS_SUBMITTED)
            ->latest()
            ->get();

        $allProposals = FundingProposal::with(['ukm', 'activity'])
            ->whereIn('ukm_id', $supervisedUkmIds)
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'total_guided' => $allGuided->count(),
            'pending_review' => $pendingReviews->count(),
            'pending_proposals' => $pendingProposals->count(),
            'approved_published' => $allGuided->whereIn('status', [Ukm::STATUS_APPROVED_BY_LECTURER, Ukm::STATUS_PUBLISHED])->count(),
            'revision_required' => $allGuided->where('status', Ukm::STATUS_REVISION_REQUIRED)->count(),
        ];

        // Filter and Paginate UKMs into 6 cards per page (2 rows x 3 columns)
        $ukmQuery = clone $baseQuery;
        $status = $request->query('status', 'all');
        if ($status && $status !== 'all') {
            $ukmQuery->where('status', $status);
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $ukmQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slogan', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $ukms = $ukmQuery->latest('updated_at')->paginate(6)->withQueryString();

        return view('dosen.dashboard', compact(
            'ukms',
            'pendingReviews',
            'pendingProposals',
            'allProposals',
            'stats',
            'status'
        ));
    }

    /**
     * Dedicated paginated directory of all UKMs supervised by the lecturer.
     */
    public function ukmIndex(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $baseQuery = Ukm::with(['category', 'leader', 'advisors'])
            ->withCount(['members', 'activities'])
            ->where(function ($q) use ($user) {
                $q->whereHas('advisors', fn ($advisorQuery) => $advisorQuery->where('users.id', $user->id))
                    ->orWhere('advisor_id', $user->id);
            });

        $allGuided = (clone $baseQuery)->get();
        $categories = Category::all();

        $status = $request->query('status', 'all');
        $categoryId = $request->query('category_id');
        $search = $request->query('q');

        $query = clone $baseQuery;

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slogan', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $ukms = $query->latest('updated_at')->paginate(9)->withQueryString();

        $counts = [
            'all' => $allGuided->count(),
            'pending_review' => $allGuided->where('status', Ukm::STATUS_SUBMITTED_TO_LECTURER)->count(),
            'pending_admin' => $allGuided->where('status', Ukm::STATUS_APPROVED_BY_LECTURER)->count(),
            'published' => $allGuided->where('status', Ukm::STATUS_PUBLISHED)->count(),
            'revision' => $allGuided->where('status', Ukm::STATUS_REVISION_REQUIRED)->count(),
        ];

        return view('dosen.ukms.index', compact('ukms', 'categories', 'counts', 'status'));
    }

    /**
     * Dedicated paginated page of all funding proposals (RAB) for supervised UKMs.
     */
    public function proposalIndex(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $supervisedUkmIds = Ukm::where(function ($q) use ($user) {
            $q->whereHas('advisors', fn ($advisorQuery) => $advisorQuery->where('users.id', $user->id))
                ->orWhere('advisor_id', $user->id);
        })->pluck('id');

        $query = FundingProposal::with(['ukm.category', 'activity', 'user'])
            ->whereIn('ukm_id', $supervisedUkmIds)
            ->latest();

        $status = $request->query('status', 'all');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('ukm', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $proposals = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => FundingProposal::whereIn('ukm_id', $supervisedUkmIds)->count(),
            'pending' => FundingProposal::whereIn('ukm_id', $supervisedUkmIds)->where('status', FundingProposal::STATUS_SUBMITTED)->count(),
            'approved' => FundingProposal::whereIn('ukm_id', $supervisedUkmIds)->whereIn('status', [
                FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                FundingProposal::STATUS_APPROVED_BY_ADMIN,
                FundingProposal::STATUS_COMPLETED,
            ])->count(),
            'revision' => FundingProposal::whereIn('ukm_id', $supervisedUkmIds)->where('status', FundingProposal::STATUS_REVISION_REQUIRED)->count(),
        ];

        return view('dosen.funding.index', compact('proposals', 'counts', 'status'));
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

    /**
     * Tinjau detail proposal bantuan dana / RAB dari UKM binaan.
     */
    public function showProposal(FundingProposal $proposal): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $proposal->ukm->hasAdvisor($user)) {
            return redirect()->route('dosen.dashboard')->with('error', 'Anda bukan dosen pembimbing dari UKM ini.');
        }

        $proposal->load(['ukm', 'activity', 'user', 'receipts']);

        return view('dosen.funding.show', compact('proposal'));
    }

    /**
     * Pembina menyetujui proposal RAB dan meneruskannya ke Operator Kemahasiswaan.
     */
    public function approveProposal(Request $request, FundingProposal $proposal): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $proposal->ukm->hasAdvisor($user)) {
            abort(403, 'Akses tidak sah.');
        }

        if ($proposal->status !== FundingProposal::STATUS_SUBMITTED) {
            return back()->with('error', 'Status pengajuan saat ini bukan antrean telaah Pembina.');
        }

        $notes = $request->input('notes') ?? 'Rincian anggaran (RAB) dan proposal kegiatan telah diperiksa dan disetujui oleh Pembina UKM. Diteruskan ke Ketua Kemahasiswaan.';

        DB::transaction(function () use ($proposal, $user, $notes) {
            $proposal->update([
                'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                'reviewed_by_lecturer_at' => now(),
                'lecturer_notes' => $notes,
            ]);

            // Notifikasi ke mahasiswa pengaju
            if ($proposal->user_id) {
                AppNotification::send(
                    $proposal->user_id,
                    'RAB Disetujui Pembina UKM',
                    "Pembina ({$user->name}) telah menyetujui usulan RAB '{$proposal->title}'. Pengajuan diteruskan ke Ketua Kemahasiswaan.",
                    'approval',
                    route('mahasiswa.funding.show', $proposal->id)
                );
            }

            // Notifikasi ke Katim, Operator & Admin Kemahasiswaan
            $staffUsers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR, User::ROLE_KATIM])->get();
            foreach ($staffUsers as $staff) {
                AppNotification::send(
                    $staff->id,
                    'Usulan RAB Menunggu Evaluasi Ketua Kemahasiswaan',
                    "UKM {$proposal->ukm->name} mengajukan usulan RAB sebesar Rp ".number_format($proposal->amount_requested, 0, ',', '.').' yang telah disetujui Pembina.',
                    'submission',
                    route('admin.funding.show', $proposal->id)
                );
            }
        });

        return redirect()->route('dosen.dashboard')
            ->with('success', "Usulan RAB '{$proposal->title}' berhasil disetujui Pembina dan diteruskan ke Ketua Kemahasiswaan.");
    }

    /**
     * Pembina menolak atau meminta perbaikan usulan RAB.
     */
    public function rejectProposal(Request $request, FundingProposal $proposal): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $proposal->ukm->hasAdvisor($user)) {
            abort(403, 'Akses tidak sah.');
        }

        $request->validate([
            'notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'notes.required' => 'Catatan penolakan/revisi RAB wajib diisi agar mahasiswa memahami evaluasi Pembina.',
        ]);

        $notes = $request->input('notes');

        DB::transaction(function () use ($proposal, $user, $notes) {
            $proposal->update([
                'status' => FundingProposal::STATUS_REJECTED_BY_PEMBINA,
                'reviewed_by_lecturer_at' => now(),
                'lecturer_notes' => $notes,
            ]);

            if ($proposal->user_id) {
                AppNotification::send(
                    $proposal->user_id,
                    'Usulan RAB Ditolak Pembina UKM',
                    "Pembina ({$user->name}) menolak usulan RAB '{$proposal->title}': {$notes}",
                    'revision',
                    route('mahasiswa.funding.show', $proposal->id)
                );
            }
        });

        return redirect()->route('dosen.dashboard')
            ->with('warning', "Usulan RAB '{$proposal->title}' telah ditolak dan dikembalikan ke mahasiswa.");
    }
}
