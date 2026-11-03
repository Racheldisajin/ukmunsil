<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'funding_proposal_id',
    'ukm_id',
    'user_id',
    'title',
    'amount',
    'receipt_date',
    'receipt_file',
    'status',
    'notes',
    'verification_notes',
    'verified_by',
    'verified_at',
])]
class FundingReceipt extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_APPROVED = 'verified';

    public const STATUS_REVISION_REQUIRED = 'revision_required';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'receipt_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Get the proposal this receipt belongs to.
     */
    public function fundingProposal(): BelongsTo
    {
        return $this->belongsTo(FundingProposal::class);
    }

    /**
     * Get the UKM that submitted this receipt.
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Get the user who uploaded this receipt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reviewer who verified this receipt.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Download URL for receipt file.
     */
    public function getReceiptFileUrlAttribute(): string
    {
        return Storage::url($this->receipt_file);
    }

    /**
     * Status Badge Configuration.
     *
     * @return array{label: string, bg: string, text: string, border: string}
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_VERIFIED => [
                'label' => 'Kuitansi Sah / Diverifikasi',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-300',
            ],
            self::STATUS_REVISION_REQUIRED => [
                'label' => 'Perlu Perbaikan / Nota Buram',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
            ],
            default => [
                'label' => 'Menunggu Verifikasi',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
            ],
        };
    }
}
