<?php

namespace App\Models;

use App\Services\QrisService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ukm_id',
    'period_id',
    'created_by',
    'va_number',
    'bank_name',
    'account_name',
    'purpose',
    'target_amount',
    'paid_amount',
    'status',
    'paid_at',
    'notes',
])]
class UkmVirtualAccount extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_PAID = 'paid';

    public const STATUS_EXPIRED = 'expired';

    /**
     * Cast attributes.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_amount' => 'integer',
            'paid_amount' => 'integer',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Dynamic EMVCo QRIS payload tied to this Virtual Account.
     */
    public function getQrisPayloadAttribute(): string
    {
        return app(QrisService::class)->buildQrisPayload($this);
    }

    /**
     * Inline crisp QRIS SVG markup for this Virtual Account.
     */
    public function getQrisSvgAttribute(): string
    {
        return app(QrisService::class)->renderVaQrisSvg($this, 220);
    }

    /**
     * Generate unique university rectorate virtual account number for an UKM.
     */
    public static function generateVaNumber(Ukm $ukm): string
    {
        $prefix = (string) config('services.rectorate_va.va_prefix', '8808');
        $prefix = $prefix !== '' ? $prefix : '8808';
        $paddedUkm = str_pad((string) $ukm->id, 3, '0', STR_PAD_LEFT);

        return $prefix.$paddedUkm.now()->format('ymd').str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }
}
