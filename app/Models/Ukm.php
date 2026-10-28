<?php

namespace App\Models;

use Database\Factories\UkmFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'slug',
    'category_id',
    'leader_id',
    'advisor_id',
    'slogan',
    'short_description',
    'description',
    'vision',
    'mission',
    'history',
    'logo',
    'cover_image',
    'room_location',
    'email',
    'phone',
    'instagram',
    'youtube',
    'website',
    'status',
    'submission_notes',
    'lecturer_notes',
    'admin_notes',
    'submitted_at',
    'reviewed_by_lecturer_at',
    'published_at',
])]
class Ukm extends Model
{
    /** @use HasFactory<UkmFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_SUBMITTED_TO_LECTURER = 'submitted_to_lecturer';

    public const STATUS_REVISION_REQUIRED = 'revision_required';

    public const STATUS_APPROVED_BY_LECTURER = 'approved_by_lecturer';

    public const STATUS_PUBLISHED = 'published';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_by_lecturer_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get category of this UKM
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get leader/student representative
     */
    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    /**
     * Get primary advisor/lecturer
     */
    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    /**
     * Get all supervising lecturers (Dosen Pembimbing/Pembina) - can be more than 1 person.
     */
    public function advisors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ukm_advisors', 'ukm_id', 'user_id')->withTimestamps();
    }

    /**
     * Check if a specific user is one of the designated advisors/lecturers for this UKM.
     */
    public function hasAdvisor(int|User $user): bool
    {
        $userId = $user instanceof User ? $user->id : $user;

        if ($this->relationLoaded('advisors')) {
            if ($this->advisors->contains('id', $userId)) {
                return true;
            }
        } else {
            if ($this->advisors()->where('users.id', $userId)->exists()) {
                return true;
            }
        }

        return (int) $this->advisor_id === (int) $userId;
    }

    /**
     * Get organization members
     */
    public function members(): HasMany
    {
        return $this->hasMany(OrganizationMember::class)->orderBy('order')->orderBy('level');
    }

    /**
     * Get historical student representatives across periods
     */
    public function periodRepresentatives(): HasMany
    {
        return $this->hasMany(UkmPeriodRepresentative::class)->latest();
    }

    /**
     * Get activities
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class)->orderByDesc('event_date');
    }

    /**
     * Get approval history logs
     */
    public function approvalLogs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class)->latest();
    }

    /**
     * Get shared documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(UkmDocument::class)->latest();
    }

    /**
     * Get funding proposals
     */
    public function fundingProposals(): HasMany
    {
        return $this->hasMany(FundingProposal::class)->latest();
    }

    /**
     * Get member applicants / open recruitment submissions.
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(UkmApplicant::class)->latest();
    }

    /**
     * Get funding receipts
     */
    public function fundingReceipts(): HasMany
    {
        return $this->hasMany(FundingReceipt::class)->latest();
    }

    /**
     * Get facility and room bookings
     */
    public function facilityBookings(): HasMany
    {
        return $this->hasMany(FacilityBooking::class)->latest();
    }

    /**
     * Scope for published UKMs (publicly visible)
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Status helper checks
     */
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isPendingLecturer(): bool
    {
        return $this->status === self::STATUS_SUBMITTED_TO_LECTURER;
    }

    public function isRevisionRequired(): bool
    {
        return $this->status === self::STATUS_REVISION_REQUIRED;
    }

    public function isPendingAdmin(): bool
    {
        return $this->status === self::STATUS_APPROVED_BY_LECTURER;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    /**
     * Get formatted status badge metadata
     *
     * @return array{label: string, bg: string, text: string, border: string, description: string}
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_DRAFT => [
                'label' => 'Draft',
                'bg' => 'bg-slate-100',
                'text' => 'text-slate-700',
                'border' => 'border-slate-200',
                'description' => 'Dalam proses pengisian oleh mahasiswa',
            ],
            self::STATUS_SUBMITTED_TO_LECTURER => [
                'label' => 'Menunggu Review Dosen',
                'bg' => 'bg-amber-100',
                'text' => 'text-amber-800',
                'border' => 'border-amber-300',
                'description' => 'Sedang ditinjau oleh Dosen Pembimbing',
            ],
            self::STATUS_REVISION_REQUIRED => [
                'label' => 'Perlu Revisi',
                'bg' => 'bg-rose-100',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
                'description' => 'Ada catatan revisi yang harus diperbaiki mahasiswa',
            ],
            self::STATUS_APPROVED_BY_LECTURER => [
                'label' => 'Menunggu Validasi Admin',
                'bg' => 'bg-blue-100',
                'text' => 'text-blue-800',
                'border' => 'border-blue-300',
                'description' => 'Disetujui Dosen, menunggu validasi & publikasi Admin',
            ],
            self::STATUS_PUBLISHED => [
                'label' => 'Dipublikasikan (Aktif)',
                'bg' => 'bg-emerald-100',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-300',
                'description' => 'Telah divalidasi Admin & tampil di web publik',
            ],
            default => [
                'label' => ucfirst($this->status),
                'bg' => 'bg-gray-100',
                'text' => 'text-gray-700',
                'border' => 'border-gray-200',
                'description' => '',
            ],
        };
    }

    /**
     * Get logo asset URL or fallback
     */
    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return str_starts_with($this->logo, 'http')
                ? $this->logo
                : Storage::url($this->logo);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=4f46e5&color=fff&size=200';
    }

    /**
     * Get cover image URL or fallback
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return str_starts_with($this->cover_image, 'http')
                ? $this->cover_image
                : Storage::url($this->cover_image);
        }

        return 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1400&q=80';
    }
}
