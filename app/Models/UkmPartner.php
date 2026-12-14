<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ukm_id',
    'name',
    'partner_type',
    'cooperation_field',
    'description',
    'logo',
    'website',
    'start_date',
    'end_date',
    'is_active',
])]
class UkmPartner extends Model
{
    /**
     * Cast attributes.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return str_starts_with($this->logo, 'http') ? $this->logo : Storage::url($this->logo);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=065f46&color=fff&bold=true&size=120';
    }
}
