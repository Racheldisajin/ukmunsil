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
    'title',
    'description',
    'amount_requested',
    'amount_approved',
    'proposal_file',
    'status',
    'lecturer_notes',
    'admin_notes',
    'reviewed_by_lecturer_at',
    'approved_by_admin_at',
    'disbursed_at',
])]
class FundingProposal extends Model
{
    use HasFactory;

    /**
     * Status Constants
     */
    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_REVIEWED_BY_LECTURER = 'reviewed_by_lecturer';

    public const STATUS_APPROVED_BY_ADMIN = 'approved_by_admin';

    public const STATUS_REVISION_REQUIRED = 'revision_required';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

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
            'reviewed_by_lecturer_at' => 'datetime',
            'approved_by_admin_at' => 'datetime',
            'disbursed_at' => 'datetime',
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
     * Download URL for proposal file.
     */
    public function getProposalFileUrlAttribute(): ?string
    {
        return $this->proposal_file ? Storage::url($this->proposal_file) : null;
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
                'label' => 'Diajukan ke Dosen',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
            ],
            self::STATUS_REVIEWED_BY_LECTURER => [
                'label' => 'Disetujui Dosen / Menunggu Admin',
                'bg' => 'bg-blue-50',
                'text' => 'text-blue-800',
                'border' => 'border-blue-300',
            ],
            self::STATUS_APPROVED_BY_ADMIN => [
                'label' => 'Disetujui Admin / Dana Cair',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-300',
            ],
            self::STATUS_REVISION_REQUIRED => [
                'label' => 'Perlu Revisi',
                'bg' => 'bg-orange-50',
                'text' => 'text-orange-800',
                'border' => 'border-orange-300',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Ditolak',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Selesai & Kuitansi Terverifikasi',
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
