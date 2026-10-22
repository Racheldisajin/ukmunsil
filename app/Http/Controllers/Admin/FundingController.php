<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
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

        return view('admin.funding.show', compact('proposal'));
    }

    /**
     * Approve proposal and disburse the allocated funds.
     */
    public function approve(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'amount_approved' => ['required', 'numeric', 'min:10000', 'max:200000000'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $proposal->update([
            'amount_approved' => (int) $validated['amount_approved'],
            'admin_notes' => $validated['admin_notes'] ?? $proposal->admin_notes,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'approved_by_admin_at' => now(),
            'disbursed_at' => now(),
        ]);

        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                'Pengajuan Dana Bantuan Disetujui',
                "Biro Kemahasiswaan telah menyetujui bantuan dana '{$proposal->title}' sebesar Rp ".number_format($proposal->amount_approved, 0, ',', '.').'. Silakan unggah LPJ kuitansi saat kegiatan selesai.',
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        return back()->with('success', 'Pengajuan dana berhasil disetujui sebesar Rp '.number_format($proposal->amount_approved, 0, ',', '.').' dan siap dipertanggungjawabkan melalui LPJ.');
    }

    /**
     * Reject or request revision for the funding proposal.
     */
    public function reject(Request $request, FundingProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:revision_required,rejected'],
            'admin_notes' => ['required', 'string', 'max:1000'],
        ]);

        $statusLabel = $validated['status'] === FundingProposal::STATUS_REVISION_REQUIRED ? 'diminta perbaikan/revisi' : 'ditolak';

        $proposal->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
        ]);

        $recipientId = $proposal->user_id ?: $proposal->ukm->leader_id;
        if ($recipientId) {
            AppNotification::send(
                $recipientId,
                "Pengajuan Dana {$statusLabel}",
                "Catatan dari Kemahasiswaan terkait '{$proposal->title}': {$validated['admin_notes']}",
                'funding',
                route('mahasiswa.funding.show', $proposal->id)
            );
        }

        return back()->with('info', "Pengajuan bantuan dana UKM telah {$statusLabel}.");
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
