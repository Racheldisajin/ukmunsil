<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmFinancialTransaction;
use App\Models\UkmPeriodReport;
use App\Models\UkmVirtualAccount;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VirtualAccountService
{
    /**
     * Issue a Rectorate Virtual Account (internally or via configured bank gateway) and notify the UKM.
     *
     * @param  array{
     *     period_id?: int|null,
     *     bank_name: string,
     *     account_name: string,
     *     purpose: string,
     *     target_amount: int,
     *     notes?: string|null
     * }  $attributes
     */
    public function issue(Ukm $ukm, array $attributes, ?User $creator = null): UkmVirtualAccount
    {
        $periodId = $attributes['period_id'] ?? Period::where('is_active', true)->value('id');
        $vaNumber = $this->provisionGatewayVaNumber($ukm, $attributes) ?? UkmVirtualAccount::generateVaNumber($ukm);

        $va = UkmVirtualAccount::create([
            'ukm_id' => $ukm->id,
            'period_id' => $periodId,
            'created_by' => $creator?->id,
            'va_number' => $vaNumber,
            'bank_name' => $attributes['bank_name'],
            'account_name' => $attributes['account_name'],
            'purpose' => $attributes['purpose'],
            'target_amount' => (int) $attributes['target_amount'],
            'paid_amount' => 0,
            'status' => UkmVirtualAccount::STATUS_ACTIVE,
            'notes' => $attributes['notes'] ?? null,
        ]);

        if ($ukm->leader_id) {
            AppNotification::send(
                $ukm->leader_id,
                'Virtual Account Rektorat Diterbitkan',
                "Nomor VA {$va->va_number} ({$va->bank_name}) sebesar Rp ".number_format($va->target_amount, 0, ',', '.').' siap digunakan pada menu Bendahara (Khusus).',
                'virtual_account_issued',
                route('mahasiswa.finance.index', ['tab' => 'disposisi'])
            );
        }

        return $va;
    }

    /**
     * Settle a Virtual Account payment and synchronize IGU report, Bendahara Khusus ledger, and notifications.
     */
    public function settle(
        UkmVirtualAccount $va,
        int $paidAmount,
        ?string $notes = null,
        ?User $actor = null,
        string $source = 'pembina'
    ): UkmVirtualAccount {
        $settled = DB::transaction(function () use ($va, $paidAmount, $notes, $actor, $source): UkmVirtualAccount {
            /** @var UkmVirtualAccount $lockedVa */
            $lockedVa = UkmVirtualAccount::lockForUpdate()->findOrFail($va->id);
            $previousPaid = (int) $lockedVa->paid_amount;
            $deltaAmount = max(0, $paidAmount - $previousPaid);

            $lockedVa->update([
                'paid_amount' => $paidAmount,
                'status' => UkmVirtualAccount::STATUS_PAID,
                'paid_at' => $lockedVa->paid_at ?? now(),
                'notes' => $notes ?? $lockedVa->notes,
            ]);

            $periodId = $lockedVa->period_id ?? Period::where('is_active', true)->value('id') ?? Period::latest()->value('id');
            $ukm = $lockedVa->ukm;

            // 1. Sync automatically to consolidated UKM Period Report (IGU income)
            if ($periodId && $ukm) {
                $report = UkmPeriodReport::firstOrNew([
                    'ukm_id' => $ukm->id,
                    'period_id' => $periodId,
                ]);

                if (! $report->exists) {
                    $report->report_title = 'Laporan Konsolidasi '.$ukm->name;
                    $report->presentation_percent = 0;
                    $report->igu_amount = $paidAmount;
                    $report->uploaded_by = $actor?->id ?? $lockedVa->created_by;
                    $report->notes = "Sinkronisasi otomatis dari setoran VA Rektorat {$lockedVa->va_number}.";
                } else {
                    $report->igu_amount = (int) $report->igu_amount + $deltaAmount;
                }

                $report->save();
            }

            // 2. Sync idempotently to Bendahara (Khusus) financial ledger
            if ($ukm) {
                $trxCode = 'VA-'.$lockedVa->va_number;
                $recordedUserId = $actor?->id ?? $ukm->leader_id ?? $lockedVa->created_by;

                if ($recordedUserId) {
                    UkmFinancialTransaction::updateOrCreate(
                        [
                            'ukm_id' => $ukm->id,
                            'transaction_code' => $trxCode,
                        ],
                        [
                            'period_id' => $periodId,
                            'user_id' => $recordedUserId,
                            'type' => UkmFinancialTransaction::TYPE_INCOME,
                            'category' => 'Virtual Account Rektorat (IGU)',
                            'title' => "Setoran VA {$lockedVa->va_number} - {$lockedVa->purpose}",
                            'amount' => $paidAmount,
                            'transaction_date' => ($lockedVa->paid_at ?? now())->toDateString(),
                            'notes' => trim("Terintegrasi otomatis ({$source}) ke rekening {$lockedVa->bank_name} ({$lockedVa->account_name}). ".($notes ?? '')),
                        ]
                    );
                }
            }

            return $lockedVa->fresh(['ukm', 'period']);
        });

        $this->dispatchSettlementNotifications($settled);

        return $settled;
    }

    /**
     * Provision a VA number via external Rectorate bank / payment gateway when enabled.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function provisionGatewayVaNumber(Ukm $ukm, array $attributes): ?string
    {
        $driver = config('services.rectorate_va.driver', 'internal');
        $gatewayUrl = config('services.rectorate_va.gateway_url');

        if ($driver !== 'gateway' || empty($gatewayUrl)) {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withToken((string) config('services.rectorate_va.api_key', ''))
                ->post(rtrim((string) $gatewayUrl, '/').'/virtual-accounts', [
                    'ukm_id' => $ukm->id,
                    'ukm_name' => $ukm->name,
                    'bank_name' => $attributes['bank_name'],
                    'account_name' => $attributes['account_name'],
                    'purpose' => $attributes['purpose'],
                    'target_amount' => (int) $attributes['target_amount'],
                ]);

            if ($response->successful() && filled($response->json('va_number'))) {
                return (string) $response->json('va_number');
            }

            Log::warning('Rectorate VA gateway returned non-success status; falling back to local VA generator.', [
                'status' => $response->status(),
                'ukm_id' => $ukm->id,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Rectorate VA gateway unreachable; falling back to local VA generator.', [
                'error' => $e->getMessage(),
                'ukm_id' => $ukm->id,
            ]);
        }

        return null;
    }

    /**
     * Notify UKM representative, Bendahara Universitas, and WR 3 after VA settlement.
     */
    private function dispatchSettlementNotifications(UkmVirtualAccount $va): void
    {
        $ukm = $va->ukm;
        $formattedAmount = 'Rp '.number_format($va->paid_amount, 0, ',', '.');
        $ukmName = $ukm?->name ?? 'UKM';

        if ($ukm && $ukm->leader_id) {
            AppNotification::send(
                $ukm->leader_id,
                'Setoran Virtual Account Lunas & Tersinkron',
                "Pembayaran VA {$va->va_number} sebesar {$formattedAmount} telah lunas dan otomatis tercatat di Bendahara (Khusus) & IGU.",
                'virtual_account_paid',
                route('mahasiswa.finance.index', ['tab' => 'disposisi'])
            );
        }

        $financeAndExecs = User::whereIn('role', [User::ROLE_BENDAHARA, User::ROLE_WR3])->get();
        foreach ($financeAndExecs as $staff) {
            $targetRoute = $staff->isWr3() ? route('admin.monitoring') : route('admin.reports.index');
            AppNotification::send(
                $staff->id,
                'Dana Virtual Account Masuk Rektorat',
                "{$ukmName} melunasi VA {$va->va_number} senilai {$formattedAmount} (tersinkron ke IGU & Monitoring WR 3).",
                'virtual_account_paid',
                $targetRoute
            );
        }
    }
}
