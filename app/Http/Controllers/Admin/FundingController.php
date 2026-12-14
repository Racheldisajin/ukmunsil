<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FundingController extends Controller
{
    /**
     * Display a paginated list of funding proposals with metrics and filters.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $ukmId = $request->query('ukm_id');
        $periodId = $request->query('period_id');
        $search = $request->query('search');

        $query = FundingProposal::with(['ukm.category', 'ukm.leader', 'period', 'receipts'])
            ->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($ukmId) {
            $query->where('ukm_id', $ukmId);
        }

        if ($periodId) {
            $query->where('period_id', $periodId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('ukm', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $proposals = $query->paginate(12)->withQueryString();

        // Key Financial & Review Metrics
        $stats = [
            'total_proposals' => FundingProposal::count(),
            'total_requested' => (int) FundingProposal::sum('amount_requested'),
            'total_approved' => (int) FundingProposal::whereIn('status', [
                FundingProposal::STATUS_APPROVED_BY_ADMIN,
                FundingProposal::STATUS_COMPLETED,
            ])->sum('amount_approved'),
            'total_verified_receipts' => (int) FundingReceipt::where('status', FundingReceipt::STATUS_VERIFIED)->sum('amount'),
            'pending_admin_count' => FundingProposal::whereIn('status', [
                FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                FundingProposal::STATUS_SUBMITTED,
            ])->count(),
            'pending_receipts_count' => FundingReceipt::where('status', FundingReceipt::STATUS_PENDING)->count(),
        ];

        $ukms = Ukm::orderBy('name')->get(['id', 'name', 'slug']);
        $periods = Period::orderByDesc('start_year')->get();
        $activePeriod = Period::where('is_active', true)->first();

        return view('admin.funding.index', compact('proposals', 'stats', 'ukms', 'periods', 'activePeriod', 'status', 'ukmId', 'periodId', 'search'));
    }

    /**
     * Display proposal details, disbursement details, and receipt audit log.
     */
    public function show(FundingProposal $proposal): View
    {
        $proposal->load([
            'ukm.category',
            'ukm.leader',
            'ukm.advisor',
            'period',
            'user',
            'receipts.user',
            'receipts.verifier',
        ]);

        $period = $proposal->period ?? Period::where('is_active', true)->first();
        $allocatedBudget = $proposal->ukm ? $proposal->ukm->getAllocatedBudget($period) : 0;
        $usedBudget = $proposal->ukm ? $proposal->ukm->getUsedBudget($period) : 0;
        $currentProposalCost = (int) ($proposal->amount_approved ?: $proposal->amount_requested);
        $isAlreadyApproved = in_array($proposal->status, [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ], true);

        $projectedTotal = $isAlreadyApproved ? $usedBudget : ($usedBudget + $currentProposalCost);
        $projectedRemaining = $allocatedBudget > 0 ? max(0, $allocatedBudget - $projectedTotal) : 0;
        $isOverbudget = $allocatedBudget > 0 && $projectedTotal > $allocatedBudget;
        $overbudgetAmount = $isOverbudget ? ($projectedTotal - $allocatedBudget) : 0;
        $usagePercentage = $allocatedBudget > 0 ? round(($projectedTotal / $allocatedBudget) * 100, 1) : 0.0;

        $budgetSummary = [
            'period' => $period,
            'allocated' => $allocatedBudget,
            'used_previous' => $isAlreadyApproved ? max(0, $usedBudget - $currentProposalCost) : $usedBudget,
            'current_cost' => $currentProposalCost,
            'projected_total' => $projectedTotal,
            'projected_remaining' => $projectedRemaining,
            'is_overbudget' => $isOverbudget,
            'overbudget_amount' => $overbudgetAmount,
            'usage_percentage' => $usagePercentage,
            'is_already_approved' => $isAlreadyApproved,
        ];

        return view('admin.funding.show', compact('proposal', 'budgetSummary'));
    }

    /**
     * Evaluasi kelayakan RAB oleh Ketua Tim (Katim) Kemahasiswaan (Tahap 2).
     */
    public function approveByKatim(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'amount_approved' => ['required', 'numeric', 'min:10000', 'max:500000000'],
            'katim_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $approvedAmount = (int) $validated['amount_approved'];
        $requestedAmount = (int) $proposal->amount_requested;

        $comparisonText = match (true) {
            $approvedAmount > $requestedAmount => ' (disesuaikan lebih besar)',
            $approvedAmount < $requestedAmount => ' (disesuaikan rasionalisasi lebih kecil)',
            default => ' (sesuai pagu pengajuan)',
        };

        $proposal->update([
            'amount_approved' => $approvedAmount,
            'katim_notes' => $validated['katim_notes'] ?? $proposal->katim_notes,
            'katim_approved_at' => now(),
            'status' => FundingProposal::STATUS_APPROVED_BY_KATIM,
        ]);

        // Kirim notifikasi ke WR 3
        $wr3Users = User::where('role', User::ROLE_WR3)->get();
        foreach ($wr3Users as $wr3) {
            AppNotification::send(
                $wr3->id,
                'Usulan RAB Disetujui Katim - Menunggu Disposisi WR 3',
                "Ketua Kemahasiswaan telah menyetujui evaluasi RAB UKM {$proposal->ukm->name} ('{$proposal->title}') sebesar Rp ".number_format($approvedAmount, 0, ',', '.')."{$comparisonText}. Menunggu peninjauan & disposisi pengesahan dari Pak WR 3.",
                'funding',
                route('admin.funding.show', $proposal->id)
            );
        }

        // Kirim notifikasi ke mahasiswa pengaju
        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                'RAB Disetujui Ketua Kemahasiswaan',
                "Ketua Kemahasiswaan telah menyetujui evaluasi RAB '{$proposal->title}' sebesar Rp ".number_format($approvedAmount, 0, ',', '.')."{$comparisonText}. Berkas diteruskan kepada Pak WR 3 untuk peninjauan dan disposisi pengesahan.",
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        return back()->with('success', 'RAB berhasil dievaluasi dan disetujui sebesar Rp '.number_format($approvedAmount, 0, ',', '.')."{$comparisonText}. Usulan diteruskan ke Pak WR 3 untuk peninjauan dan pengesahan akhir.");
    }

    /**
     * Tinjauan dan pengesahan akhir disposisi pencairan dana oleh Wakil Rektor 3 (Tahap 3).
     */
    public function approveByWr3(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'wr3_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $proposal->update([
            'wr3_notes' => $validated['wr3_notes'] ?? $proposal->wr3_notes,
            'wr3_approved_at' => now(),
            'approved_by_admin_at' => now(),
            'disbursed_at' => now(),
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        // Kirim notifikasi ke mahasiswa pengaju
        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                'Pengajuan Dana & RAB Disahkan Pak WR 3',
                "Pak Wakil Rektor 3 telah menyetujui dan mengesahkan usulan dana kegiatan '{$proposal->title}' sebesar Rp ".number_format($proposal->amount_approved, 0, ',', '.').'. Dana siap dicairkan, silakan laksanakan kegiatan dan unggah LPJ.',
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        // Kirim notifikasi ke Bendahara Universitas
        $bendaharaUsers = User::where('role', User::ROLE_BENDAHARA)->get();
        foreach ($bendaharaUsers as $b) {
            AppNotification::send(
                $b->id,
                'Disposisi Pencairan Dana UKM (WR 3)',
                "Pak WR 3 telah mengesahkan pengajuan dana '{$proposal->title}' (UKM {$proposal->ukm->name}) sebesar Rp ".number_format($proposal->amount_approved, 0, ',', '.').'. Disposisi pencairan siap diproses dan diaudit LPJ.',
                'funding',
                route('admin.funding.show', $proposal->id)
            );
        }

        return back()->with('success', 'Pengajuan dana resmi disahkan oleh Pak WR 3. Disposisi pencairan dana siap diproses dan dapat dipertanggungjawabkan melalui LPJ.');
    }

    /**
     * Approve proposal and disburse the allocated funds (can be equal, smaller, or larger than requested).
     */
    public function approve(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'amount_approved' => ['required', 'numeric', 'min:10000', 'max:500000000'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $approvedAmount = (int) $validated['amount_approved'];
        $requestedAmount = (int) $proposal->amount_requested;

        $comparisonText = match (true) {
            $approvedAmount > $requestedAmount => ' (disesuaikan lebih besar)',
            $approvedAmount < $requestedAmount => ' (disesuaikan rasionalisasi lebih kecil)',
            default => ' (sesuai pagu yang diajukan)',
        };

        $proposal->update([
            'amount_approved' => $approvedAmount,
            'admin_notes' => $validated['admin_notes'] ?? $proposal->admin_notes,
            'katim_approved_at' => $proposal->katim_approved_at ?? now(),
            'wr3_approved_at' => now(),
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'approved_by_admin_at' => now(),
            'disbursed_at' => now(),
        ]);

        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                'Pengajuan Anggaran RAB Disetujui Operator',
                "Operator Kemahasiswaan telah menyetujui anggaran '{$proposal->title}' sebesar Rp ".number_format($approvedAmount, 0, ',', '.')."{$comparisonText}. Silakan laksanakan kegiatan dan unggah LPJ realisasi.",
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        return back()->with('success', 'Pengajuan dana berhasil disetujui sebesar Rp '.number_format($approvedAmount, 0, ',', '.')."{$comparisonText} dan siap dipertanggungjawabkan melalui LPJ.");
    }

    /**
     * Reject or request revision for the funding proposal.
     */
    public function reject(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:revision_required,rejected,rejected_by_admin'],
            'admin_notes' => ['required', 'string', 'max:1000'],
        ]);

        $newStatus = $validated['status'] === 'rejected' ? FundingProposal::STATUS_REJECTED_BY_ADMIN : $validated['status'];
        $statusLabel = $newStatus === FundingProposal::STATUS_REVISION_REQUIRED ? 'diminta perbaikan/revisi' : 'ditolak';

        $proposal->update([
            'status' => $newStatus,
            'admin_notes' => $validated['admin_notes'],
        ]);

        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                "Pengajuan Anggaran RAB {$statusLabel}",
                "Catatan dari Operator Kemahasiswaan terkait '{$proposal->title}': {$validated['admin_notes']}",
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        return back()->with('info', "Pengajuan bantuan dana UKM telah {$statusLabel}.");
    }

    /**
     * Verifikasi berkas LPJ akhir dan nominal realisasi belanja aktual.
     */
    public function verifyLpj(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'lpj_status' => ['required', 'in:verified,revision_required'],
            'realized_amount' => ['required', 'numeric', 'min:0', 'max:500000000'],
            'lpj_verification_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $isVerified = $validated['lpj_status'] === FundingProposal::LPJ_STATUS_VERIFIED;

        $proposal->update([
            'lpj_status' => $validated['lpj_status'],
            'realized_amount' => (int) $validated['realized_amount'],
            'lpj_verification_notes' => $validated['lpj_verification_notes'] ?? null,
            'lpj_verified_at' => now(),
            'lpj_verified_by' => auth()->id(),
            'status' => $isVerified ? FundingProposal::STATUS_COMPLETED : FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                $isVerified ? 'LPJ Keuangan Terverifikasi Sah' : 'LPJ Memerlukan Revisi / Perbaikan',
                $isVerified
                    ? "Dokumen LPJ kegiatan '{$proposal->title}' telah dinyatakan SAH oleh Kemahasiswaan dengan realisasi Rp ".number_format($proposal->realized_amount, 0, ',', '.').'.'
                    : "Catatan perbaikan LPJ '{$proposal->title}': ".($validated['lpj_verification_notes'] ?? 'Harap lengkapi kuitansi dan nota belanja.'),
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        return back()->with('success', $isVerified
            ? 'LPJ berhasil diverifikasi sah dan status usulan ditutup resmi.'
            : 'Catatan perbaikan LPJ berhasil dikirimkan ke pengurus UKM.');
    }

    /**
     * Mark proposal LPJ as fully completed and verified.
     */
    public function complete(FundingProposal $proposal): RedirectResponse
    {
        if (! in_array($proposal->status, [FundingProposal::STATUS_APPROVED_BY_ADMIN, FundingProposal::STATUS_COMPLETED], true)) {
            return back()->with('error', 'Proposal harus disetujui terlebih dahulu sebelum ditandai selesai.');
        }

        $proposal->update([
            'status' => FundingProposal::STATUS_COMPLETED,
        ]);

        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                'LPJ Bantuan Dana Terverifikasi Selesai',
                "Laporan Pertanggungjawaban (LPJ) untuk kegiatan '{$proposal->title}' telah selesai diverifikasi oleh Kemahasiswaan.",
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        $proposal->update([
            'status' => FundingProposal::STATUS_COMPLETED,
        ]);

        return back()->with('success', 'Pertanggungjawaban LPJ Keuangan telah diverifikasi tuntas dan berkas ditutup resmi.');
    }

    /**
     * Audit and verify an individual expense receipt uploaded by student.
     */
    public function verifyReceipt(Request $request, FundingReceipt $receipt): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,revision_required,pending'],
            'verification_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $receipt->update([
            'status' => $validated['status'],
            'verification_notes' => $validated['verification_notes'] ?? null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        $statusMessage = match ($validated['status']) {
            FundingReceipt::STATUS_VERIFIED => 'Bukti kuitansi dinyatakan SAH dan terverifikasi.',
            FundingReceipt::STATUS_REVISION_REQUIRED => 'Bukti kuitansi ditandai perlu perbaikan oleh pengurus UKM.',
            default => 'Status kuitansi dikembalikan ke antrean.',
        };

        return back()->with('success', $statusMessage);
    }

    /**
     * Official print-ready Berita Acara Pendanaan & LPJ Keuangan.
     */
    public function print(FundingProposal $proposal): View
    {
        $proposal->load([
            'ukm.category',
            'ukm.leader',
            'ukm.advisor',
            'period',
            'user',
            'receipts' => fn ($q) => $q->orderBy('receipt_date'),
            'receipts.verifier',
        ]);

        return view('admin.funding.print', compact('proposal'));
    }
}
