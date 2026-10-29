<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class UkmMemberDue extends Model
{
    use HasFactory;

    public const STATUS_UNPAID = 'unpaid';

    public const STATUS_PAID = 'paid';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ukm_id',
        'period_id',
        'organization_member_id',
        'recorded_by',
        'title',
        'amount',
        'due_date',
        'status',
        'paid_at',
        'payment_method',
        'receipt_path',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'due_date' => 'date',
            'paid_at' => 'datetime',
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

    public function member(): BelongsTo
    {
        return $this->belongsTo(OrganizationMember::class, 'organization_member_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isUnpaid(): bool
    {
        return $this->status === self::STATUS_UNPAID;
    }

    public function getReceiptUrlAttribute(): ?string
    {
        if (! $this->receipt_path) {
            return null;
        }

        return Storage::url($this->receipt_path);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    /**
     * @return array{label: string, bg: string, text: string, border: string}
     */
    public function getStatusBadgeDetails(): array
    {
        if ($this->isPaid()) {
            return [
                'label' => 'Lunas',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-700',
                'border' => 'border-emerald-200',
            ];
        }

        $isOverdue = $this->due_date && now()->startOfDay()->gt($this->due_date);

        return [
            'label' => $isOverdue ? 'Jatuh Tempo' : 'Belum Bayar',
            'bg' => $isOverdue ? 'bg-rose-50' : 'bg-amber-50',
            'text' => $isOverdue ? 'text-rose-700' : 'text-amber-700',
            'border' => $isOverdue ? 'border-rose-200' : 'border-amber-200',
        ];
    }
}
