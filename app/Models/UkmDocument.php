<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ukm_id',
    'user_id',
    'title',
    'category',
    'file_path',
    'file_name',
    'file_size',
    'file_type',
    'description',
])]
class UkmDocument extends Model
{
    use HasFactory;

    /**
     * Category labels
     */
    public const CATEGORIES = [
        'sk_kepengurusan' => 'SK Kepengurusan Sah',
        'ad_art' => 'AD / ART Organisasi',
        'proposal' => 'Proposal Kegiatan / Acara',
        'lembar_pengesahan' => 'Lembar Pengesahan Dosen/Admin',
        'surat_pengantar' => 'Surat Pengantar & Rekomendasi',
        'laporan_kegiatan' => 'Laporan Pertanggungjawaban (LPJ)',
        'lainnya' => 'Dokumen Pendukung Lainnya',
    ];

    /**
     * Get the UKM that owns this document.
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * Get the user who uploaded this document.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get human readable category name.
     */
    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Dokumen';
    }

    /**
     * Get download / view URL.
     */
    public function getDownloadUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    /**
     * Format file size to KB / MB.
     */
    public function getFormattedSizeAttribute(): string
    {
        if (! $this->file_size) {
            return '-';
        }

        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 2).' MB';
        }

        return number_format($this->file_size / 1024, 1).' KB';
    }
}
