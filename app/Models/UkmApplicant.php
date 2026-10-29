<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class UkmApplicant extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_INTERVIEW = 'interview';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ukm_id',
        'period_id',
        'name',
        'nim',
        'email',
        'phone',
        'faculty',
        'department',
        'semester',
        'division_preference',
        'reason',
        'ktm_path',
        'cv_path',
        'status',
        'interview_stage',
        'interview_schedule',
        'interview_location',
        'interview_notes',
        'notes',
        'reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'interview_schedule' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Get the UKM that the student applied to.
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Get the period during which the registration occurred.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isInterview(): bool
    {
        return $this->status === self::STATUS_INTERVIEW;
    }

    public function isAccepted(): bool
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * @return array{label: string, bg: string, text: string, border: string}
     */
    public function getStatusBadgeDetails(): array
    {
        return match ($this->status) {
            self::STATUS_ACCEPTED => [
                'label' => 'Diterima Lolos',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-700',
                'border' => 'border-emerald-200',
            ],
            self::STATUS_INTERVIEW => [
                'label' => 'Tahap Wawancara',
                'bg' => 'bg-indigo-50',
                'text' => 'text-indigo-700',
                'border' => 'border-indigo-200',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Tidak Lolos',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-700',
                'border' => 'border-rose-200',
            ],
            default => [
                'label' => 'Seleksi Berkas',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-700',
                'border' => 'border-amber-200',
            ],
        };
    }

    public function getKtmUrlAttribute(): ?string
    {
        if (! $this->ktm_path) {
            return null;
        }

        return Storage::url($this->ktm_path);
    }

    public function getCvUrlAttribute(): ?string
    {
        if (! $this->cv_path) {
            return null;
        }

        return Storage::url($this->cv_path);
    }
}
