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
    'is_recruitment_open',
    'recruitment_title',
    'recruitment_start_date',
    'recruitment_end_date',
    'recruitment_requirements',
    'recruitment_contact',
    'recruitment_banner',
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

    public const STATUS_INACTIVE = 'inactive';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_recruitment_open' => 'boolean',
            'recruitment_start_date' => 'datetime',
            'recruitment_end_date' => 'datetime',
            'submitted_at' => 'datetime',
            'reviewed_by_lecturer_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Check if UKM is actively recruiting new members.
     */
    public function isRecruiting(): bool
    {
        if (! $this->is_recruitment_open) {
            return false;
        }

        $now = now();
        if ($this->recruitment_start_date && $now->lt($this->recruitment_start_date)) {
            return false;
        }

        if ($this->recruitment_end_date && $now->gt($this->recruitment_end_date)) {
            return false;
        }

        return true;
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
        return $this->belongsToMany(User::class, 'ukm_advisors', 'ukm_id', 'user_id')
            ->withPivot('period_id')
            ->withTimestamps();
    }

    /**
     * Check if a specific user is one of the designated advisors/lecturers for this UKM (period-aware).
     */
    public function hasAdvisor(int|User $user, ?Period $period = null): bool
    {
        $userId = $user instanceof User ? $user->id : $user;

        $query = $this->advisors()->where('users.id', $userId);

        if ($period) {
            $query->where(function ($q) use ($period) {
                $q->where('ukm_advisors.period_id', $period->id)
                    ->orWhereNull('ukm_advisors.period_id');
            });
        }

        if ($query->exists()) {
            return true;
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
     * Get SIK (Surat Izin Kegiatan) activity permits
     */
    public function activityPermits(): HasMany
    {
        return $this->hasMany(ActivityPermit::class)->latest();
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
     * Scope for active UKMs (not inactive)
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', '!=', self::STATUS_INACTIVE);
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

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function isActive(): bool
    {
        return $this->isPublished();
    }

    /**
     * Get list of all available statuses with human-readable labels and metadata
     *
     * @return array<string, array{label: string, description: string, color: string}>
     */
    public static function availableStatuses(): array
    {
        return [
            self::STATUS_PUBLISHED => [
                'label' => 'Dipublikasikan (Aktif)',
                'description' => 'UKM aktif dan dapat diakses oleh publik serta mahasiswa.',
                'color' => 'emerald',
            ],
            self::STATUS_INACTIVE => [
                'label' => 'Non-Aktif / Dibekukan',
                'description' => 'Operasional UKM dinonaktifkan sementara dan disembunyikan dari portal publik.',
                'color' => 'rose',
            ],
            self::STATUS_APPROVED_BY_LECTURER => [
                'label' => 'Menunggu Validasi Admin',
                'description' => 'Disetujui Dosen Pembina, menunggu validasi akhir oleh Admin.',
                'color' => 'blue',
            ],
            self::STATUS_REVISION_REQUIRED => [
                'label' => 'Perlu Revisi',
                'description' => 'Memerlukan perbaikan berkas/data oleh pengurus mahasiswa.',
                'color' => 'rose',
            ],
            self::STATUS_SUBMITTED_TO_LECTURER => [
                'label' => 'Menunggu Review Dosen',
                'description' => 'Sedang dalam proses review oleh Dosen Pembina.',
                'color' => 'amber',
            ],
            self::STATUS_DRAFT => [
                'label' => 'Draft Mahasiswa',
                'description' => 'Masih dalam proses pengisian data oleh perwakilan mahasiswa.',
                'color' => 'slate',
            ],
        ];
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
            self::STATUS_INACTIVE => [
                'label' => 'Non-Aktif / Dibekukan',
                'bg' => 'bg-rose-50',
                'text' => 'text-rose-800',
                'border' => 'border-rose-300',
                'description' => 'Operasional UKM sedang dinonaktifkan / dibekukan',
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

    public function financialTransactions(): HasMany
    {
        return $this->hasMany(UkmFinancialTransaction::class);
    }

    public function memberDues(): HasMany
    {
        return $this->hasMany(UkmMemberDue::class);
    }

    public function currentBalance(): float
    {
        $income = (float) $this->financialTransactions()->where('type', UkmFinancialTransaction::TYPE_INCOME)->sum('amount');
        $expense = (float) $this->financialTransactions()->where('type', UkmFinancialTransaction::TYPE_EXPENSE)->sum('amount');

        return $income - $expense;
    }

    public function totalIncome(): float
    {
        return (float) $this->financialTransactions()->where('type', UkmFinancialTransaction::TYPE_INCOME)->sum('amount');
    }

    public function totalExpense(): float
    {
        return (float) $this->financialTransactions()->where('type', UkmFinancialTransaction::TYPE_EXPENSE)->sum('amount');
    }
}
