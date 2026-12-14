<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'badge',
    'title',
    'subtitle',
    'image_path',
    'cta_label',
    'cta_url',
    'sort_order',
    'is_active',
])]
class LandingSlide extends Model
{
    /**
     * Cast attributes.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Resolved slide image URL.
     */
    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'http') || str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::url($this->image_path);
    }
}
