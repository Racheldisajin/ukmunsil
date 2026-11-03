<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'permit_number',
    'ukm_id',
    'organizer_name',
    'organizer_type',
    'period_id',
    'user_id',
    'activity_id',
    'type',
    'title',
    'description',
    'location',
    'start_date',
    'end_date',
    'start_time',
    'end_time',
    'participant_count',
    'target_audience',
    'person_in_charge_name',
    'person_in_charge_nim',
    'person_in_charge_phone',
    'proposal_file',
    'cover_letter_file',
    'external_invitation_file',
    'status',
    'admin_notes',
    'reviewed_by',
    'reviewed_at',
    'approved_at',
])]
class ActivityPermit extends Model
{
    use HasFactory;

    public const TYPE_INTERNAL = 'internal';

    public const TYPE_EXTERNAL = 'external';

    public const ORGANIZER_UKM = 'ukm';

    public const ORGANIZER_NON_UKM = 'non_ukm';

    public const ORGANIZER_COMMITTEE = 'kepanitiaan';

    public const ORGANIZER_OTHER = 'ormawa_lain';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'participant_count' => 'integer',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isInternal(): bool
    {
        return $this->type === self::TYPE_INTERNAL;
    }

    public function isExternal(): bool
    {
        return $this->type === self::TYPE_EXTERNAL;
    }

    public function isNonUkm(): bool
    {
        return empty($this->ukm_id) || $this->organizer_type !== self::ORGANIZER_UKM;
    }

    /**
     * Get human-readable name of organizer (UKM name or custom typed organizer name).
     */
    public function getOrganizerDisplayAttribute(): string
    {
        if ($this->ukm_id && $this->relationLoaded('ukm') && $this->ukm) {
            return $this->ukm->name;
        }

        if ($this->ukm_id && $this->ukm) {
            return $this->ukm->name;
        }

        return $this->organizer_name ?: 'Non-UKM / Lembaga Mahasiswa';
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

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Get badge configuration for status.
     *
     * @return array{label: string, bg: string, text: string, dot: string}
     */
    public function getStatusBadge(): array
    {
        return match ($this->status) {
            self::STATUS_APPROVED => [
                'label' => 'SIK Disetujui (Diterbitkan)',
                'bg' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'text' => 'text-emerald-700',
                'dot' => 'bg-emerald-500',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Ditolak / Perlu Revisi',
                'bg' => 'bg-rose-50 border-rose-200 text-rose-800',
                'text' => 'text-rose-700',
                'dot' => 'bg-rose-500',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Kegiatan Selesai',
                'bg' => 'bg-blue-50 border-blue-200 text-blue-800',
                'text' => 'text-blue-700',
                'dot' => 'bg-blue-500',
            ],
            self::STATUS_CANCELLED => [
                'label' => 'Dibatalkan UKM',
                'bg' => 'bg-slate-100 border-slate-200 text-slate-600',
                'text' => 'text-slate-500',
                'dot' => 'bg-slate-400',
            ],
            default => [
                'label' => 'Menunggu Tinjauan Kemahasiswaan',
                'bg' => 'bg-amber-50 border-amber-200 text-amber-800',
                'text' => 'text-amber-700',
                'dot' => 'bg-amber-500',
            ],
        };
    }

    /**
     * Get badge configuration for SIK type (Internal vs External).
     *
     * @return array{label: string, bg: string, text: string, icon: string}
     */
    public function getTypeBadge(): array
    {
        if ($this->isExternal()) {
            return [
                'label' => 'SIK Eksternal (Luar Kampus)',
                'bg' => 'bg-purple-50 border-purple-200 text-purple-800',
                'text' => 'text-purple-700',
                'icon' => 'globe',
            ];
        }

        return [
            'label' => 'SIK Internal (Dalam Kampus)',
            'bg' => 'bg-teal-50 border-teal-200 text-teal-800',
            'text' => 'text-teal-700',
            'icon' => 'building',
        ];
    }

    /**
     * Generate standard SIK registration number.
     */
    public static function generatePermitNumber(): string
    {
        $year = now()->year;
        $month = now()->month;
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $roman = $romanMonths[$month] ?? 'I';

        $count = self::whereYear('created_at', $year)->count() + 1;
        $padded = str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        return "SIK/KM-UNSIL/{$year}/{$roman}/{$padded}";
    }

    public function getProposalUrl(): ?string
    {
        return $this->proposal_file ? Storage::url($this->proposal_file) : null;
    }

    public function getCoverLetterUrl(): ?string
    {
        return $this->cover_letter_file ? Storage::url($this->cover_letter_file) : null;
    }

    public function getExternalInvitationUrl(): ?string
    {
        return $this->external_invitation_file ? Storage::url($this->external_invitation_file) : null;
    }
}
