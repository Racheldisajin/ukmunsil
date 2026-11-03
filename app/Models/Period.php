<?php

namespace App\Models;

use Database\Factories\PeriodFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'start_year', 'end_year', 'is_active'])]
class Period extends Model
{
    /** @use HasFactory<PeriodFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope a query to only include active period.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Get the currently active period.
     */
    public static function getActivePeriod(): ?self
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Get members associated with this period.
     */
    public function organizationMembers(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    /**
     * Get activities associated with this period.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * Get UKM student representatives associated with this period.
     */
    public function representatives(): HasMany
    {
        return $this->hasMany(UkmPeriodRepresentative::class);
    }

    /**
     * Get member applicants associated with this period.
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(UkmApplicant::class);
    }
}
