<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FundingController extends Controller
{
    /**
     * Display list of funding proposals for the student's UKM.
     */
    public function index(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai perwakilan resmi UKM.');
        }

        $proposals = $ukm->fundingProposals()
            ->with(['period', 'receipts'])
            ->paginate(10);

        $activePeriod = Period::where('is_active', true)->first();

        $stats = [
            'total_proposals' => $ukm->fundingProposals()->count(),
            'total_requested' => (int) $ukm->fundingProposals()->sum('amount_requested'),
            'total_approved' => (int) $ukm->fundingProposals()->whereIn('status', [
                FundingProposal::STATUS_APPROVED_BY_ADMIN,
                FundingProposal::STATUS_COMPLETED,
            ])->sum('amount_approved'),
            'total_verified_receipts' => (int) FundingReceipt::where('ukm_id', $ukm->id)
                ->where('status', FundingReceipt::STATUS_VERIFIED)
                ->sum('amount'),
        ];

        return view('mahasiswa.funding.index', compact('ukm', 'proposals', 'activePeriod', 'stats'));
    }

    /**
     * Show form to submit a new funding proposal.
     */
    public function create(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Pengajuan proposal dana hanya dapat dilakukan oleh Perwakilan Resmi UKM.');
        }

        $activePeriod = Period::where('is_active', true)->first();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada periode kepengurusan aktif saat ini.');
        }

        $activities = $ukm->activities()
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->latest('event_date')
            ->get();

        $allocatedBudget = $ukm->getAllocatedBudget($activePeriod);
        $usedBudget = $ukm->getUsedBudget($activePeriod);
        $remainingBudget = $ukm->getRemainingBudget($activePeriod);
        $budgetUsagePct = $ukm->getBudgetUsagePercentage($activePeriod);
        $budget = $ukm->budgetForPeriod($activePeriod);

        return view('mahasiswa.funding.create', compact(
            'ukm',
            'activePeriod',
            'activities',
            'allocatedBudget',
            'usedBudget',
            'remainingBudget',
            'budgetUsagePct',
            'budget'
        ));
    }

    /**
     * Store newly submitted funding proposal (RAB).
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Akses ditolak.');
        }

        $activePeriod = Period::where('is_active', true)->first();

        $validated = $request->validate([
            'activity_id' => ['nullable', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'amount_requested' => ['required', 'numeric', 'min:100000', 'max:100000000'],
            'description' => ['required', 'string'],
            'proposal_file' => ['nullable', 'file', 'mimes:pdf,xls,xlsx,doc,docx', 'max:15360'],
            'rab_file' => ['nullable', 'file', 'mimes:pdf,xls,xlsx,doc,docx', 'max:15360'],
        ]);

        $proposalFilePath = null;
        if ($request->hasFile('proposal_file')) {
            $proposalFilePath = $request->file('proposal_file')->store('funding_proposals/'.$ukm->slug, 'public');
        }

        $rabFilePath = null;
        if ($request->hasFile('rab_file')) {
            $rabFilePath = $request->file('rab_file')->store('funding_proposals/'.$ukm->slug, 'public');
        }

        $proposal = FundingProposal::create([
            'ukm_id' => $ukm->id,
            'user_id' => $user->id,
            'period_id' => $activePeriod?->id,
            'activity_id' => $validated['activity_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'amount_requested' => (int) $validated['amount_requested'],
            'proposal_file' => $proposalFilePath ?? $rabFilePath,
            'rab_file' => $rabFilePath ?? $proposalFilePath,
            'status' => FundingProposal::STATUS_SUBMITTED, // Wajib disetujui Pembina terlebih dahulu
        ]);

        // Kirim notifikasi ke Pembina UKM (Dosen Pembimbing)
        $advisors = $ukm->advisors()->get();
        if ($ukm->advisor && ! $advisors->contains('id', $ukm->advisor_id)) {
            $advisors->push($ukm->advisor);
        }

        foreach ($advisors as $advisor) {
            AppNotification::send(
                $advisor->id,
                'Pengajuan RAB Proker Menunggu Persetujuan',
                "{$ukm->name} mengajukan Rencana Anggaran Biaya (RAB) '{$proposal->title}' sebesar Rp ".number_format($proposal->amount_requested, 0, ',', '.').' yang memerlukan persetujuan Pembina.',
                'funding',
                route('dosen.dashboard')
            );
        }

        return redirect()->route('mahasiswa.funding.show', $proposal)->with('success', 'Rencana Anggaran Biaya (RAB) berhasil diajukan dan saat ini menunggu persetujuan Pembina UKM.');
    }

    /**
     * Display proposal details and LPJ receipt upload section.
     */
    public function show(FundingProposal $proposal): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $proposal->ukm_id !== $ukm->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengajuan ini.');
        }

        $proposal->load([
            'period',
            'activity',
            'receipts' => fn ($q) => $q->latest(),
            'lpjVerifier',
        ]);

        return view('mahasiswa.funding.show', compact('ukm', 'proposal'));
    }

    /**
     * Submit Laporan Pertanggungjawaban (LPJ) & actual spending for an approved activity.
     */
    public function submitLpj(Request $request, FundingProposal $proposal): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $proposal->ukm_id !== $ukm->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! ($user->isCurrentPeriodRepresentative() || $user->hasUploadAccess($ukm))) {
            abort(403, 'Akses ditolak. Pengunggahan LPJ hanya dapat dilakukan oleh Perwakilan Resmi UKM atau Pengurus berwenang.');
        }

        if (! in_array($proposal->status, [FundingProposal::STATUS_APPROVED_BY_ADMIN, FundingProposal::STATUS_COMPLETED], true)) {
            return back()->with('error', 'LPJ hanya dapat diunggah setelah anggaran disetujui oleh Operator Kemahasiswaan.');
        }

        $validated = $request->validate([
            'lpj_file' => ['required', 'file', 'mimes:pdf', 'max:15360'],
            'realized_amount' => ['required', 'numeric', 'min:1000', 'max:200000000'],
            'lpj_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lpjPath = $request->file('lpj_file')->store('lpj/'.$ukm->slug, 'public');

        $proposal->update([
            'lpj_file' => $lpjPath,
            'realized_amount' => (int) $validated['realized_amount'],
            'lpj_notes' => $validated['lpj_notes'] ?? null,
            'lpj_status' => FundingProposal::LPJ_STATUS_PENDING,
            'lpj_submitted_at' => now(),
        ]);

        // Notifikasi ke Operator Kemahasiswaan & Bendahara Universitas
        $notifRecipients = User::whereIn('role', [
            User::ROLE_OPERATOR,
            User::ROLE_ADMIN,
            User::ROLE_BENDAHARA,
        ])->get();

        foreach ($notifRecipients as $staff) {
            AppNotification::send(
                $staff->id,
                'Berkas LPJ UKM Masuk',
                "{$ukm->name} telah mengunggah berkas Laporan Pertanggungjawaban (LPJ) untuk kegiatan '{$proposal->title}' dengan realisasi biaya Rp ".number_format($proposal->realized_amount, 0, ',', '.').'.',
                'funding',
                route('admin.funding.show', $proposal->id)
            );
        }

        return back()->with('success', 'Laporan Pertanggungjawaban (LPJ) dan realisasi biaya berhasil diunggah dan menunggu verifikasi.');
    }

    /**
     * Upload an expense receipt (LPJ) for an approved proposal.
     */
    public function storeReceipt(Request $request, FundingProposal $proposal): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $proposal->ukm_id !== $ukm->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! ($user->isCurrentPeriodRepresentative() || $user->hasUploadAccess($ukm))) {
            abort(403, 'Akses ditolak. Pengunggahan kuitansi LPJ hanya dapat dilakukan oleh Perwakilan Resmi UKM atau Pengurus yang memiliki mandat upload.');
        }

        if (! $proposal->canUploadReceipts()) {
            return back()->with('error', 'Unggah kuitansi hanya dapat dilakukan jika proposal telah disetujui dan berstatus pencairan dana.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'receipt_date' => ['required', 'date'],
            'receipt_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $filePath = $request->file('receipt_file')->store('funding_receipts/'.$ukm->slug, 'public');

        FundingReceipt::create([
            'funding_proposal_id' => $proposal->id,
            'ukm_id' => $ukm->id,
            'user_id' => $user->id,
            'title' => $validated['title'],
            'amount' => (int) $validated['amount'],
            'receipt_date' => $validated['receipt_date'],
            'receipt_file' => $filePath,
            'notes' => $validated['notes'] ?? null,
            'status' => FundingReceipt::STATUS_PENDING,
        ]);

        return back()->with('success', 'Bukti kuitansi / nota berhasil diunggah dan menunggu verifikasi Admin Kemahasiswaan.');
    }
}
