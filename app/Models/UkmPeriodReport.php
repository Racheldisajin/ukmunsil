<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ukm_id',
    'period_id',
    'uploaded_by',
    'report_title',
    'report_file',
    'igu_amount',
    'presentation_percent',
    'notes',
])]
class UkmPeriodReport extends Model
{
    /**
     * Cast attributes.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'igu_amount' => 'integer',
            'presentation_percent' => 'integer',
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

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getDownloadUrlAttribute(): ?string
    {
        return $this->report_file ? Storage::url($this->report_file) : null;
    }
}
