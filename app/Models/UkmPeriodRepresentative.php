<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'period_id',
    'ukm_id',
    'user_id',
    'name',
    'nim',
    'department',
    'phone',
    'email',
    'instagram',
    'avatar',
    'position',
    'notes',
])]
class UkmPeriodRepresentative extends Model
{
    use HasFactory;

    /**
     * Parent Period.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    /**
     * Parent UKM.
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Associated login account (if any).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Avatar URL accessor.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return str_starts_with($this->avatar, 'http')
                ? $this->avatar
                : Storage::url($this->avatar);
        }

        if ($this->user && $this->user->avatar) {
            return str_starts_with($this->user->avatar, 'http')
                ? $this->user->avatar
                : Storage::url($this->user->avatar);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=047857&color=fff&size=150';
    }

    /**
     * Clean WhatsApp click-to-chat URL.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        // Strip non-digits
        $digits = preg_replace('/\D+/', '', $this->phone);

        if (! $digits) {
            return null;
        }

        // Convert leading 0 to 62 (Indonesian standard)
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62') && str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }
}
