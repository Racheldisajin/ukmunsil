<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'facility_id',
    'ukm_id',
    'user_id',
    'activity_id',
    'booking_code',
    'purpose',
    'start_time',
    'end_time',
    'status',
    'borrower_name',
    'borrower_phone',
    'admin_notes',
    'approved_by',
    'approved_at',
    'supporting_document',
])]
class FacilityBooking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_COMPLETED = 'completed';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Boot model to auto-generate unique booking code.
     */
    protected static function booted(): void
    {
        static::creating(function (FacilityBooking $booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
            }
        });
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Get badge styling details.
     *
     * @return array{label: string, bg: string, dot: string}
     */
    public function getStatusBadgeDetails(): array
    {
        return match ($this->status) {
            self::STATUS_APPROVED => [
                'label' => 'Disetujui',
                'bg' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'dot' => 'bg-emerald-600',
            ],
            self::STATUS_PENDING => [
                'label' => 'Menunggu Verifikasi',
                'bg' => 'bg-amber-50 text-amber-800 border-amber-200',
                'dot' => 'bg-amber-600 animate-pulse',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Ditolak',
                'bg' => 'bg-rose-50 text-rose-800 border-rose-200',
                'dot' => 'bg-rose-600',
            ],
            self::STATUS_CANCELLED => [
                'label' => 'Dibatalkan',
                'bg' => 'bg-slate-100 text-slate-700 border-slate-300',
                'dot' => 'bg-slate-400',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Selesai',
                'bg' => 'bg-blue-50 text-blue-800 border-blue-200',
                'dot' => 'bg-blue-600',
            ],
            default => [
                'label' => ucfirst($this->status),
                'bg' => 'bg-slate-100 text-slate-700 border-slate-300',
                'dot' => 'bg-slate-400',
            ],
        };
    }
}
