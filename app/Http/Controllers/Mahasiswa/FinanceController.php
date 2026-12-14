<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\UkmFinancialTransaction;
use App\Models\UkmMemberDue;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FinanceController extends Controller
{
    /**
     * Display internal finance dashboard, cash book transactions, and member dues.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akses ditolak. Masa kepengurusan Anda tidak aktif.');
        }

        $activePeriod = Period::where('is_active', true)->first();

        // 1. Transactions Query
        $trxQuery = $ukm->financialTransactions()->with(['user', 'period']);

        if ($request->filled('type') && in_array($request->query('type'), [UkmFinancialTransaction::TYPE_INCOME, UkmFinancialTransaction::TYPE_EXPENSE], true)) {
            $trxQuery->where('type', $request->query('type'));
        }

        if ($request->filled('category')) {
            $trxQuery->where('category', $request->query('category'));
        }

        if ($request->filled('start_date')) {
            $trxQuery->whereDate('transaction_date', '>=', $request->query('start_date'));
        }

        if ($request->filled('end_date')) {
            $trxQuery->whereDate('transaction_date', '<=', $request->query('end_date'));
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $trxQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('transaction_code', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $transactions = $trxQuery->latest('transaction_date')->latest('id')->paginate(15, ['*'], 'trx_page')->withQueryString();

        // 2. Member Dues Query
        $duesQuery = $ukm->memberDues()->with(['member', 'recordedBy', 'period']);

        if ($request->filled('due_status') && in_array($request->query('due_status'), [UkmMemberDue::STATUS_UNPAID, UkmMemberDue::STATUS_PAID], true)) {
            $duesQuery->where('status', $request->query('due_status'));
        }

        if ($request->filled('due_q')) {
            $searchDue = $request->query('due_q');
            $duesQuery->where(function ($q) use ($searchDue) {
                $q->where('title', 'like', "%{$searchDue}%")
                    ->orWhereHas('member', fn ($mq) => $mq->where('name', 'like', "%{$searchDue}%")->orWhere('nim', 'like', "%{$searchDue}%"));
            });
        }

        $dues = $duesQuery->latest('created_at')->paginate(15, ['*'], 'due_page')->withQueryString();

        // 3. Stats & Balances
        $currentBalance = $ukm->currentBalance();
        $totalIncome = $ukm->totalIncome();
        $totalExpense = $ukm->totalExpense();

        $duesStats = [
            'total_collected' => (float) $ukm->memberDues()->where('status', UkmMemberDue::STATUS_PAID)->sum('amount'),
            'total_unpaid' => (float) $ukm->memberDues()->where('status', UkmMemberDue::STATUS_UNPAID)->sum('amount'),
            'paid_count' => $ukm->memberDues()->where('status', UkmMemberDue::STATUS_PAID)->count(),
            'unpaid_count' => $ukm->memberDues()->where('status', UkmMemberDue::STATUS_UNPAID)->count(),
        ];

        // 4. Active Members for Dues Target Selection
        $activeMembers = $ukm->members()
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->orderBy('level')
            ->orderBy('order')
            ->get();

        // 5. Detail Disposisi Dana Bantuan (Item 12 & 16: masuk ke Bendahara Khusus)
        $disbursedProposals = $ukm->fundingProposals()
            ->with(['activity', 'receipts'])
            ->whereIn('status', [
                FundingProposal::STATUS_APPROVED_BY_ADMIN,
                FundingProposal::STATUS_COMPLETED,
            ])
            ->latest()
            ->get();

        $periodReport = $ukm->periodReports()
            ->where('period_id', $activePeriod?->id)
            ->first();

        $virtualAccounts = $ukm->virtualAccounts()
            ->with(['creator', 'period'])
            ->latest()
            ->get();

        return view('mahasiswa.finance.index', compact(
            'ukm',
            'activePeriod',
            'transactions',
            'dues',
            'currentBalance',
            'totalIncome',
            'totalExpense',
            'duesStats',
            'activeMembers',
            'disbursedProposals',
            'periodReport',
            'virtualAccounts'
        ));
    }

    /**
     * Store new income / expense cash transaction.
     */
    public function storeTransaction(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:500'],
            'transaction_date' => ['required', 'date'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('finances/receipts', 'public');
        }

        $activePeriod = Period::where('is_active', true)->first();

        UkmFinancialTransaction::create([
            'ukm_id' => $ukm->id,
            'period_id' => $activePeriod?->id,
            'user_id' => $user->id,
            'type' => $validated['type'],
            'category' => $validated['category'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'receipt_path' => $receiptPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        $typeLabel = $validated['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran';

        return back()->with('success', "Transaksi {$typeLabel} sebesar Rp ".number_format($validated['amount'], 0, ',', '.').' berhasil dicatat!');
    }

    /**
     * Delete a cash transaction record.
     */
    public function destroyTransaction(UkmFinancialTransaction $transaction): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm || $transaction->ukm_id !== $ukm->id) {
            abort(403);
        }

        if ($transaction->receipt_path && Storage::disk('public')->exists($transaction->receipt_path)) {
            Storage::disk('public')->delete($transaction->receipt_path);
        }

        $title = $transaction->title;
        $transaction->delete();

        return back()->with('success', "Transaksi '{$title}' berhasil dihapus.");
    }

    /**
     * Store new member due bills (single member or mass creation for all active members).
     */
    public function storeDueBill(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            abort(403);
        }

        $validated = $request->validate([
            'target_type' => ['required', 'in:all,single'],
            'organization_member_id' => ['required_if:target_type,single', 'nullable', 'exists:organization_members,id'],
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $activePeriod = Period::where('is_active', true)->first();

        if ($validated['target_type'] === 'all') {
            $members = $ukm->members()
                ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
                ->get();

            if ($members->isEmpty()) {
                return back()->with('error', 'Tidak ada pengurus aktif yang terdaftar untuk penagihan.');
            }

            foreach ($members as $member) {
                $due = UkmMemberDue::create([
                    'ukm_id' => $ukm->id,
                    'period_id' => $activePeriod?->id,
                    'organization_member_id' => $member->id,
                    'title' => $validated['title'],
                    'amount' => $validated['amount'],
                    'due_date' => $validated['due_date'] ?? null,
                    'status' => UkmMemberDue::STATUS_UNPAID,
                    'notes' => $validated['notes'] ?? null,
                ]);

                if ($member->user_id) {
                    AppNotification::send(
                        $member->user_id,
                        'Tagihan Iuran Baru',
                        "Tagihan {$due->title} sebesar Rp ".number_format($due->amount, 0, ',', '.')." telah diterbitkan untuk kas {$ukm->name}.",
                        'due_created',
                        route('mahasiswa.finance.index')
                    );
                }
            }

            return back()->with('success', 'Tagihan iuran berhasil diterbitkan untuk '.$members->count().' pengurus aktif!');
        }

        // Single member target
        $member = $ukm->members()->findOrFail($validated['organization_member_id']);

        $due = UkmMemberDue::create([
            'ukm_id' => $ukm->id,
            'period_id' => $activePeriod?->id,
            'organization_member_id' => $member->id,
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => UkmMemberDue::STATUS_UNPAID,
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($member->user_id) {
            AppNotification::send(
                $member->user_id,
                'Tagihan Iuran Baru',
                "Tagihan {$due->title} sebesar Rp ".number_format($due->amount, 0, ',', '.')." telah diterbitkan untuk kas {$ukm->name}.",
                'due_created',
                route('mahasiswa.finance.index')
            );
        }

        return back()->with('success', "Tagihan iuran untuk {$member->name} berhasil diterbitkan!");
    }

    /**
     * Mark a member due as paid, with option to auto-record as cash income transaction.
     */
    public function markDueAsPaid(Request $request, UkmMemberDue $due): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm || $due->ukm_id !== $ukm->id) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:cash,transfer_bank,qris'],
            'paid_at' => ['nullable', 'date'],
            'record_to_cashbook' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ]);

        $receiptPath = $due->receipt_path;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('finances/dues', 'public');
        }

        $paidAt = $validated['paid_at'] ? now()->parse($validated['paid_at']) : now();

        $due->update([
            'status' => UkmMemberDue::STATUS_PAID,
            'paid_at' => $paidAt,
            'payment_method' => $validated['payment_method'],
            'recorded_by' => $user->id,
            'receipt_path' => $receiptPath,
            'notes' => $validated['notes'] ?? $due->notes,
        ]);

        // Auto-record to cash book ledger if checked
        if ($request->boolean('record_to_cashbook', true)) {
            UkmFinancialTransaction::create([
                'ukm_id' => $ukm->id,
                'period_id' => $due->period_id,
                'user_id' => $user->id,
                'type' => UkmFinancialTransaction::TYPE_INCOME,
                'category' => 'Iuran Anggota',
                'title' => "Penerimaan Iuran: {$due->title} ({$due->member->name})",
                'amount' => $due->amount,
                'transaction_date' => $paidAt->toDateString(),
                'receipt_path' => $receiptPath,
                'notes' => 'Metode: '.strtoupper($validated['payment_method']).". Dikonfirmasi oleh {$user->name}.",
            ]);
        }

        if ($due->member && $due->member->user_id) {
            AppNotification::send(
                $due->member->user_id,
                'Pembayaran Iuran Dikonfirmasi',
                "Pembayaran {$due->title} Anda sebesar Rp ".number_format($due->amount, 0, ',', '.').' telah dikonfirmasi LUNAS.',
                'due_paid',
                route('mahasiswa.finance.index')
            );
        }

        return back()->with('success', "Iuran {$due->member->name} ({$due->title}) berhasil ditandai LUNAS!");
    }

    /**
     * Delete a member due bill record.
     */
    public function destroyDue(UkmMemberDue $due): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm || $due->ukm_id !== $ukm->id) {
            abort(403);
        }

        if ($due->receipt_path && Storage::disk('public')->exists($due->receipt_path)) {
            Storage::disk('public')->delete($due->receipt_path);
        }

        $due->delete();

        return back()->with('success', 'Catatan tagihan iuran berhasil dihapus.');
    }

    /**
     * Print official financial statement / cash ledger report.
     */
    public function printReport(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            abort(403);
        }

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $trxQuery = $ukm->financialTransactions()->with(['user', 'period'])->orderBy('transaction_date', 'asc');

        if ($startDate) {
            $trxQuery->whereDate('transaction_date', '>=', $startDate);
        }
        if ($endDate) {
            $trxQuery->whereDate('transaction_date', '<=', $endDate);
        }

        $transactions = $trxQuery->get();

        $totalIncome = (float) $transactions->where('type', UkmFinancialTransaction::TYPE_INCOME)->sum('amount');
        $totalExpense = (float) $transactions->where('type', UkmFinancialTransaction::TYPE_EXPENSE)->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('mahasiswa.finance.print', compact(
            'ukm',
            'transactions',
            'startDate',
            'endDate',
            'totalIncome',
            'totalExpense',
            'balance'
        ));
    }
}
