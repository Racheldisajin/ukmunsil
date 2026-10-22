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
        $ukm = $user->ukmAsLeader;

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
        $ukm = $user->ukmAsLeader;

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai perwakilan resmi UKM.');
        }

        $activePeriod = Period::where('is_active', true)->first();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada periode kepengurusan aktif saat ini.');
        }

        return view('mahasiswa.funding.create', compact('ukm', 'activePeriod'));
    }

    /**
     * Store newly submitted funding proposal.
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
            'title' => ['required', 'string', 'max:255'],
            'amount_requested' => ['required', 'numeric', 'min:100000', 'max:100000000'],
            'description' => ['required', 'string'],
            'proposal_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $filePath = null;
        if ($request->hasFile('proposal_file')) {
            $filePath = $request->file('proposal_file')->store('funding_proposals/'.$ukm->slug, 'public');
        }

        $proposal = FundingProposal::create([
            'ukm_id' => $ukm->id,
            'user_id' => $user->id,
            'period_id' => $activePeriod?->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'amount_requested' => (int) $validated['amount_requested'],
            'proposal_file' => $filePath,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER, // langsung diajukan ke admin / siap review
            'reviewed_by_lecturer_at' => now(),
        ]);

        $admins = User::where('role', User::ROLE_ADMIN)->get();
        foreach ($admins as $adminUser) {
            AppNotification::send(
                $adminUser->id,
                'Pengajuan Dana Bantuan UKM',
                "{$ukm->name} mengajukan permohonan dana '{$proposal->title}' sebesar Rp ".number_format($proposal->amount_requested, 0, ',', '.'),
                'funding',
                route('admin.funding.show', $proposal->id)
            );
        }

        return redirect()->route('mahasiswa.funding.show', $proposal)->with('success', 'Proposal pengajuan dana berhasil dikirimkan ke Biro Kemahasiswaan.');
    }

    /**
     * Display proposal details and LPJ receipt upload section.
     */
    public function show(FundingProposal $proposal): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm || $proposal->ukm_id !== $ukm->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengajuan ini.');
        }

        $proposal->load(['period', 'receipts' => fn ($q) => $q->latest()]);

        return view('mahasiswa.funding.show', compact('ukm', 'proposal'));
    }

    /**
     * Upload an expense receipt (LPJ) for an approved proposal.
     */
    public function storeReceipt(Request $request, FundingProposal $proposal): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader;

        if (! $ukm || $proposal->ukm_id !== $ukm->id) {
            abort(403, 'Akses tidak diizinkan.');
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
