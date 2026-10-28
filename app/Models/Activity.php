<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ukm_id',
    'period_id',
    'title',
    'slug',
    'category',
    'description',
    'location',
    'event_date',
    'status',
    'is_paid',
    'ticket_price',
    'ticket_url',
    'image',
])]
class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory;

    /**
     * Proker Category Constants
     */
    public const CATEGORY_LOMBA = 'lomba';

    public const CATEGORY_PELATIHAN = 'pelatihan';

    public const CATEGORY_PELAKSANAAN_LOMBA = 'pelaksanaan_lomba';

    public const CATEGORY_LAINNYA = 'lainnya';

    /**
     * Cast attributes
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_paid' => 'boolean',
            'ticket_price' => 'integer',
        ];
    }

    /**
     * Parent UKM
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Period
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    /**
     * Activity documentation and event photos
     */
    public function photos(): HasMany
    {
        return $this->hasMany(ActivityPhoto::class)->orderBy('order')->orderBy('id');
    }

    /**
     * Funding proposals linked to this activity / proker.
     */
    public function fundingProposals(): HasMany
    {
        return $this->hasMany(FundingProposal::class);
    }

    /**
     * Latest funding proposal for this activity.
     */
    public function latestFundingProposal(): HasOne
    {
        return $this->hasOne(FundingProposal::class)->latestOfMany();
    }

    /**
     * Category badge metadata
     *
     * @return array{label: string, short_label: string, bg: string, text: string, border: string, dot: string, icon: string}
     */
    public function getCategoryBadgeAttribute(): array
    {
        return match ($this->category) {
            self::CATEGORY_LOMBA => [
                'label' => 'Lomba (Partisipasi Kompetisi)',
                'short_label' => 'Lomba',
                'bg' => 'bg-amber-50',
                'text' => 'text-amber-800',
                'border' => 'border-amber-200',
                'dot' => 'bg-amber-500',
                'icon' => 'trophy',
            ],
            self::CATEGORY_PELATIHAN => [
                'label' => 'Pelatihan / Workshop / Seminar',
                'short_label' => 'Pelatihan',
                'bg' => 'bg-sky-50',
                'text' => 'text-sky-800',
                'border' => 'border-sky-200',
                'dot' => 'bg-sky-500',
                'icon' => 'academic-cap',
            ],
            self::CATEGORY_PELAKSANAAN_LOMBA => [
                'label' => 'Pelaksanaan Lomba (Penyelenggara Turnamen)',
                'short_label' => 'Pelaksanaan Lomba',
                'bg' => 'bg-emerald-50',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-200',
                'dot' => 'bg-emerald-600',
                'icon' => 'sparkles',
            ],
            default => [
                'label' => 'Kegiatan Umum / Rutin',
                'short_label' => 'Umum',
                'bg' => 'bg-slate-50',
                'text' => 'text-slate-700',
                'border' => 'border-slate-200',
                'dot' => 'bg-slate-500',
                'icon' => 'calendar',
            ],
        };
    }

    /**
     * Image URL accessor
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return str_starts_with($this->image, 'http')
                ? $this->image
                : Storage::url($this->image);
        }

        return 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80';
    }

    /**
     * Status badge metadata
     *
     * @return array{label: string, bg: string, text: string}
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'upcoming' => [
                'label' => 'Akan Datang',
                'bg' => 'bg-blue-100',
                'text' => 'text-blue-700',
            ],
            'ongoing' => [
                'label' => 'Sedang Berlangsung',
                'bg' => 'bg-emerald-100',
                'text' => 'text-emerald-700',
            ],
            'completed' => [
                'label' => 'Selesai Terlaksana',
                'bg' => 'bg-slate-100',
                'text' => 'text-slate-700',
            ],
            default => [
                'label' => ucfirst($this->status),
                'bg' => 'bg-gray-100',
                'text' => 'text-gray-700',
            ],
        };
    }

    /**
     * Determine if event is paid.
     */
    public function isPaid(): bool
    {
        return (bool) $this->is_paid;
    }

    /**
     * Determine if event is free.
     */
    public function isFree(): bool
    {
        return ! $this->is_paid;
    }

    /**
     * Formatted price accessor.
     */
    public function getFormattedPriceAttribute(): string
    {
        if (! $this->is_paid || $this->ticket_price <= 0) {
            return 'Gratis';
        }

        return 'Rp '.number_format($this->ticket_price, 0, ',', '.');
    }

    /**
     * Price badge metadata
     *
     * @return array{type: string, label: string, short_label: string, badge_class: string, pill_class: string}
     */
    public function getPriceBadgeAttribute(): array
    {
        if (! $this->is_paid) {
            return [
                'type' => 'gratis',
                'label' => 'GRATIS / FREE ENTRY',
                'short_label' => 'Gratis',
                'badge_class' => 'bg-emerald-600/90 text-white border-emerald-400/40',
                'pill_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ];
        }

        return [
            'type' => 'berbayar',
            'label' => 'HTM '.$this->formatted_price.' (Bayar di Tempat)',
            'short_label' => 'HTM '.$this->formatted_price.' (OTS)',
            'payment_note' => 'Bayar langsung di lokasi acara (On The Spot)',
            'badge_class' => 'bg-amber-400 text-slate-950 border-amber-300 font-black',
            'pill_class' => 'bg-amber-50 text-amber-800 border-amber-200',
        ];
    }

    /**
     * Scope query to free events.
     *
     * @param  Builder  $query
     * @return Builder
     */
    public function scopeFree($query)
    {
        return $query->where('is_paid', false);
    }

    /**
     * Scope query to paid events.
     *
     * @param  Builder  $query
     * @return Builder
     */
    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }
}
