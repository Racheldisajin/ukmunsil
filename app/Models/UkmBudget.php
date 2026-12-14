<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UkmBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'ukm_id',
        'period_id',
        'allocated_amount',
        'notes',
        'set_by',
    ];

    protected function casts(): array
    {
        return [
            'allocated_amount' => 'integer',
        ];
    }

    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function setter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'set_by');
    }

    /**
     * Hitung total anggaran yang telah disetujui untuk UKM pada periode ini.
     */
    public function getUsedAmountAttribute(): int
    {
        return (int) FundingProposal::where('ukm_id', $this->ukm_id)
            ->where('period_id', $this->period_id)
            ->whereIn('status', [
                FundingProposal::STATUS_APPROVED_BY_ADMIN,
                FundingProposal::STATUS_COMPLETED,
            ])
            ->sum('amount_approved');
    }

    /**
     * Sisa pagu anggaran yang masih dapat diajukan / disetujui.
     */
    public function getRemainingAmountAttribute(): int
    {
        return max(0, $this->allocated_amount - $this->used_amount);
    }

    /**
     * Persentase penggunaan pagu anggaran tahunan.
     */
    public function getUsagePercentageAttribute(): float
    {
        if ($this->allocated_amount <= 0) {
            return 0.0;
        }

        return round(($this->used_amount / $this->allocated_amount) * 100, 1);
    }

    /**
     * Cek apakah total anggaran yang disetujui telah melebihi plafon pagu.
     */
    public function isOverbudget(): bool
    {
        return $this->allocated_amount > 0 && $this->used_amount > $this->allocated_amount;
    }

    /**
     * Label dan badge status kuota pagu.
     *
     * @return array{label: string, bg: string, text: string, border: string}
     */
    public function getStatusBadgeAttribute(): array
    {
        if ($this->allocated_amount <= 0) {
            return [
                'label' => 'Belum Ditetapkan',
                'bg' => 'bg-slate-50',
                'text' => 'text-slate-600',
                'border' => 'border-slate-200',
            ];
        }

        if ($this->isOverbudget()) {
            return [
                'label' => 'Melebihi Plafon Pagu',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
            ];
        }

        $pct = $this->usage_percentage;

        if ($pct >= 100) {
            return [
                'label' => 'Pagu Habis (100%)',
                'bg' => 'bg-purple-50',
                'text' => 'text-purple-800',
                'border' => 'border-purple-300',
            ];
        }

        if ($pct >= 75) {
            return [
                'label' => 'Mendekati Batas (>75%)',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
            ];
        }

        return [
            'label' => 'Pagu Tersedia',
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-800',
            'border' => 'border-emerald-300',
        ];
    }
}
