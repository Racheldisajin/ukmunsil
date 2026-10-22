<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nip_nim', 'phone', 'department', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Role constants
     */
    public const ROLE_ADMIN = 'admin';

    public const ROLE_DOSEN = 'dosen';

    public const ROLE_MAHASISWA = 'mahasiswa';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is lecturer/advisor
     */
    public function isLecturer(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    /**
     * Check if user is student leader
     */
    public function isStudent(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    /**
     * Get UKM led by this student
     */
    public function ukmAsLeader(): HasOne
    {
        return $this->hasOne(Ukm::class, 'leader_id');
    }

    /**
     * Get UKMs advised by this lecturer
     */
    public function advisedUkms(): BelongsToMany
    {
        return $this->belongsToMany(Ukm::class, 'ukm_advisors', 'user_id', 'ukm_id')->withTimestamps();
    }

    public function ukmsAsAdvisor(): BelongsToMany
    {
        return $this->advisedUkms();
    }

    /**
     * Get approval logs made by this user
     */
    public function approvalLogs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class);
    }

    /**
     * Get shared documents uploaded by this user
     */
    public function documents(): HasMany
    {
        return $this->hasMany(UkmDocument::class);
    }

    /**
     * Get funding proposals submitted by this user
     */
    public function fundingProposals(): HasMany
    {
        return $this->hasMany(FundingProposal::class);
    }

    /**
     * Get funding receipts uploaded by this user
     */
    public function fundingReceipts(): HasMany
    {
        return $this->hasMany(FundingReceipt::class);
    }

    /**
     * Get period representative records assigned to this student
     */
    public function periodRepresentatives(): HasMany
    {
        return $this->hasMany(UkmPeriodRepresentative::class);
    }

    /**
     * Get system notifications for this user.
     */
    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class)->latest();
    }

    /**
     * Get unread notifications count.
     */
    public function unreadNotificationsCount(): int
    {
        return $this->hasMany(AppNotification::class)->where('is_read', false)->count();
    }

    /**
     * Check if user is the designated active representative of the currently active period.
     */
    public function isCurrentPeriodRepresentative(): bool
    {
        if (! $this->isStudent()) {
            return false;
        }

        $activePeriod = Period::where('is_active', true)->first();
        if (! $activePeriod) {
            return false;
        }

        // Direct check: is there a representative record in the active period for this user?
        $hasActivePeriodRep = UkmPeriodRepresentative::where('period_id', $activePeriod->id)
            ->where('user_id', $this->id)
            ->exists();

        if ($hasActivePeriodRep) {
            return true;
        }

        // If user is recorded as representative of a past (inactive) period and NOT in active period,
        // they are demisioner and must NOT have active access.
        $isPastRep = UkmPeriodRepresentative::where('user_id', $this->id)
            ->whereHas('period', fn ($q) => $q->where('is_active', false))
            ->exists();

        if ($isPastRep) {
            return false;
        }

        // Fallback: check if user is ukm leader AND no different representative is set for active period
        $ukm = Ukm::where('leader_id', $this->id)->first();
        if ($ukm) {
            $otherRep = UkmPeriodRepresentative::where('period_id', $activePeriod->id)
                ->where('ukm_id', $ukm->id)
                ->whereNotNull('user_id')
                ->where('user_id', '!=', $this->id)
                ->exists();

            return ! $otherRep;
        }

        return false;
    }

    /**
     * Get the UKM that this student actively represents in the active period.
     */
    public function activeRepresentedUkm(): ?Ukm
    {
        if (! $this->isStudent()) {
            return null;
        }

        $activePeriod = Period::where('is_active', true)->first();
        if (! $activePeriod) {
            return null;
        }

        $rep = UkmPeriodRepresentative::where('period_id', $activePeriod->id)
            ->where('user_id', $this->id)
            ->first();

        if ($rep) {
            return $rep->ukm;
        }

        // If user is recorded as representative of a past (inactive) period, they are demisioner
        $isPastRep = UkmPeriodRepresentative::where('user_id', $this->id)
            ->whereHas('period', fn ($q) => $q->where('is_active', false))
            ->exists();

        if ($isPastRep) {
            return null;
        }

        $ukm = Ukm::where('leader_id', $this->id)->first();
        if ($ukm) {
            $otherRep = UkmPeriodRepresentative::where('period_id', $activePeriod->id)
                ->where('ukm_id', $ukm->id)
                ->whereNotNull('user_id')
                ->where('user_id', '!=', $this->id)
                ->exists();

            if (! $otherRep) {
                return $ukm;
            }
        }

        return null;
    }

    /**
     * Get historical / past period representative record for this user (demisioner check).
     */
    public function pastPeriodRepresentative(): ?UkmPeriodRepresentative
    {
        if (! $this->isStudent()) {
            return null;
        }

        return UkmPeriodRepresentative::with(['period', 'ukm.category'])
            ->where('user_id', $this->id)
            ->whereHas('period', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->first();
    }
}
