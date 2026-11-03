<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ukm_id',
    'user_id',
    'period_id',
    'activity_id',
    'title',
    'description',
    'amount_requested',
    'amount_approved',
    'proposal_file',
    'rab_file',
    'status',
    'lecturer_notes',
    'admin_notes',
    'reviewed_by_lecturer_at',
    'katim_approved_at',
    'katim_notes',
    'approved_by_admin_at',
    'wr3_approved_at',
    'wr3_notes',
    'disbursed_at',
    'lpj_file',
    'lpj_status',
    'realized_amount',
    'lpj_submitted_at',
    'lpj_notes',
    'lpj_verified_at',
    'lpj_verified_by',
    'lpj_verification_notes',
])]
class FundingProposal extends Model
{
    use HasFactory;

    /**
     * Status Constants
     */
    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_REVIEWED_BY_LECTURER = 'reviewed_by_lecturer';

    public const STATUS_APPROVED_BY_KATIM = 'approved_by_katim';

    public const STATUS_REVIEWED_BY_KATIM = 'approved_by_katim';

    public const STATUS_APPROVED_BY_ADMIN = 'approved_by_admin';

    public const STATUS_APPROVED_BY_WR3 = 'approved_by_admin';

    public const STATUS_REVISION_REQUIRED = 'revision_required';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_REJECTED_BY_PEMBINA = 'rejected_by_pembina';

    public const STATUS_COMPLETED = 'completed';

    /**
     * LPJ Status Constants
     */
    public const LPJ_STATUS_NONE = 'none';

    public const LPJ_STATUS_PENDING = 'pending';

    public const LPJ_STATUS_VERIFIED = 'verified';

    public const LPJ_STATUS_REVISION = 'revision_required';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_requested' => 'integer',
            'amount_approved' => 'integer',
            'realized_amount' => 'integer',
            'reviewed_by_lecturer_at' => 'datetime',
            'katim_approved_at' => 'datetime',
            'approved_by_admin_at' => 'datetime',
            'wr3_approved_at' => 'datetime',
            'disbursed_at' => 'datetime',
            'lpj_submitted_at' => 'datetime',
            'lpj_verified_at' => 'datetime',
        ];
    }

    /**
     * Check if proposal has been approved by admin.
     */
    public function isApproved(): bool
    {
        return in_array($this->status, [self::STATUS_APPROVED_BY_ADMIN, self::STATUS_COMPLETED], true);
    }

    /**
     * Check if proposal allows receipt uploads.
     */
    public function canUploadReceipts(): bool
    {
        return $this->status === self::STATUS_APPROVED_BY_ADMIN;
    }

    /**
     * Calculate financial absorption percentage from verified receipts.
     */
    public function getAbsorptionRateAttribute(): int
    {
        if (! $this->amount_approved || $this->amount_approved <= 0) {
            return 0;
        }

        $rate = ($this->total_receipts_amount / $this->amount_approved) * 100;

        return (int) min(100, round($rate));
    }

    /**
     * Get the UKM that submitted this proposal.
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Get the activity / proker linked to this proposal.
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Get the student user who submitted this proposal.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the period for this proposal.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    /**
     * Get the staff user who verified the LPJ.
     */
    public function lpjVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lpj_verified_by');
    }

    /**
     * Get receipts associated with this proposal.
     */
    public function receipts(): HasMany
    {
        return $this->hasMany(FundingReceipt::class);
    }

    /**
     * Total amount from verified receipts.
     */
    public function getTotalReceiptsAmountAttribute(): int
    {
        return (int) $this->receipts()->where('status', FundingReceipt::STATUS_VERIFIED)->sum('amount');
    }

    /**
     * Total amount from all submitted receipts.
     */
    public function getAllReceiptsAmountAttribute(): int
    {
        return (int) $this->receipts()->sum('amount');
    }

    /**
     * Effective realized amount (from reported LPJ realized amount or verified receipts).
     */
    public function getEffectiveRealizedAmountAttribute(): int
    {
        return (int) ($this->realized_amount ?: $this->total_receipts_amount ?: 0);
    }

    /**
     * Difference between approved budget and actual realized spending.
     */
    public function getDifferenceAmountAttribute(): int
    {
        return (int) (($this->amount_approved ?? 0) - $this->effective_realized_amount);
    }

    /**
     * Download URL for proposal file.
     */
    public function getProposalFileUrlAttribute(): ?string
    {
        return $this->proposal_file ? Storage::url($this->proposal_file) : null;
    }

    /**
     * Download URL for separate RAB file (if uploaded).
     */
    public function getRabFileUrlAttribute(): ?string
    {
        if ($this->rab_file) {
            return Storage::url($this->rab_file);
        }

        return $this->getProposalFileUrlAttribute();
    }

    /**
     * Download URL for LPJ document file.
     */
    public function getLpjFileUrlAttribute(): ?string
    {
        return $this->lpj_file ? Storage::url($this->lpj_file) : null;
    }

    /**
     * Comparison badge when operator approves with smaller/larger/equal amount.
     *
     * @return array{label: string, bg: string, text: string, border: string, badge_class: string, diff: int, type: string}
     */
    public function getComparisonBadgeAttribute(): array
    {
        if (! $this->amount_approved) {
            return [
                'type' => 'pending',
                'label' => 'Menunggu Penetapan',
                'bg' => 'bg-slate-100',
                'text' => 'text-slate-700',
                'border' => 'border-slate-200',
                'badge_class' => 'bg-slate-100 text-slate-700 border-slate-200',
                'diff' => 0,
            ];
        }

        $diff = $this->amount_approved - $this->amount_requested;

        if ($diff === 0) {
            return [
                'type' => 'equal',
                'label' => 'Sesuai Pengajuan (100%)',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-200',
                'badge_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'diff' => 0,
            ];
        }

        if ($diff < 0) {
            return [
                'type' => 'smaller',
                'label' => 'Disesuaikan Lebih Kecil (-Rp '.number_format(abs($diff), 0, ',', '.').')',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-300',
                'diff' => $diff,
            ];
        }

        return [
            'type' => 'larger',
            'label' => 'Disesuaikan Lebih Besar (+Rp '.number_format($diff, 0, ',', '.').')',
            'bg' => 'bg-indigo-50',
            'text' => 'text-indigo-800',
            'border' => 'border-indigo-300',
            'badge_class' => 'bg-indigo-50 text-indigo-800 border-indigo-300',
            'diff' => $diff,
        ];
    }

    /**
     * LPJ Status Badge metadata.
     *
     * @return array{label: string, bg: string, text: string, border: string}
     */
    public function getLpjBadgeAttribute(): array
    {
        return match ($this->lpj_status) {
            self::LPJ_STATUS_PENDING => [
                'label' => 'LPJ Menunggu Verifikasi',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
            ],
            self::LPJ_STATUS_VERIFIED => [
                'label' => 'LPJ Sah & Terverifikasi',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-300',
            ],
            self::LPJ_STATUS_REVISION => [
                'label' => 'LPJ Perlu Revisi',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
            ],
            default => [
                'label' => 'Belum Ada LPJ',
                'bg' => 'bg-slate-100',
                'text' => 'text-slate-600',
                'border' => 'border-slate-200',
            ],
        };
    }

    /**
     * Status Badge Configuration.
     *
     * @return array{label: string, bg: string, text: string, border: string}
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_SUBMITTED => [
                'label' => 'Tahap 1: Menunggu Review Pembina UKM',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
            ],
            self::STATUS_REVIEWED_BY_LECTURER => [
                'label' => 'Tahap 2: Menunggu Evaluasi Katim Kemahasiswaan',
                'bg' => 'bg-blue-50',
                'text' => 'text-blue-800',
                'border' => 'border-blue-300',
            ],
            self::STATUS_APPROVED_BY_KATIM => [
                'label' => 'Tahap 3: Disetujui Katim / Menunggu Tinjauan WR 3',
                'bg' => 'bg-indigo-50',
                'text' => 'text-indigo-800',
                'border' => 'border-indigo-300',
            ],
            self::STATUS_APPROVED_BY_ADMIN => [
                'label' => 'Tahap 4: Disahkan WR 3 / Dana Siap Cair',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-300',
            ],
            self::STATUS_REVISION_REQUIRED => [
                'label' => 'Perlu Revisi (Kemahasiswaan)',
                'bg' => 'bg-orange-50',
                'text' => 'text-orange-800',
                'border' => 'border-orange-300',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Ditolak Kemahasiswaan / WR 3',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
            ],
            self::STATUS_REJECTED_BY_PEMBINA => [
                'label' => 'Ditolak Pembina',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Selesai & LPJ Terverifikasi',
                'bg' => 'bg-teal-50',
                'text' => 'text-teal-800',
                'border' => 'border-teal-300',
            ],
            default => [
                'label' => ucfirst($this->status),
                'bg' => 'bg-slate-100',
                'text' => 'text-slate-700',
                'border' => 'border-slate-300',
            ],
        };
    }
}
