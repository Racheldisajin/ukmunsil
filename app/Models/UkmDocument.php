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
     * Category constants
     */
    public const CATEGORY_SK_KEPENGURUSAN = 'sk_kepengurusan';

    public const CATEGORY_SK_STRUKTUR = 'sk_kepengurusan';

    public const CATEGORY_FOTO_PENGURUS = 'foto_pengurus';

    public const CATEGORY_MOU = 'mou';

    public const CATEGORY_PKS = 'pks';

    public const CATEGORY_AD_ART = 'ad_art';

    public const CATEGORY_PROPOSAL = 'proposal';

    public const CATEGORY_LEMBAR_PENGESAHAN = 'lembar_pengesahan';

    public const CATEGORY_SURAT_PENGANTAR = 'surat_pengantar';

    public const CATEGORY_LAPORAN_KEGIATAN = 'laporan_kegiatan';

    public const CATEGORY_LAINNYA = 'lainnya';

    /**
     * Official UKM document categories (SK, Foto Pengurus, MoU, PKS).
     *
     * @var array<string, string>
     */
    public const OFFICIAL_CATEGORIES = [
        self::CATEGORY_SK_KEPENGURUSAN => 'SK Kepengurusan Sah',
        self::CATEGORY_FOTO_PENGURUS => 'Foto Pengurus Resmi',
        self::CATEGORY_MOU => 'MoU (Memorandum of Understanding)',
        self::CATEGORY_PKS => 'PKS (Perjanjian Kerja Sama)',
    ];

    /**
     * Category labels (official categories + legacy aliases for backward compatibility)
     */
    public const CATEGORIES = [
        self::CATEGORY_SK_KEPENGURUSAN => 'SK Kepengurusan Sah',
        self::CATEGORY_FOTO_PENGURUS => 'Foto Pengurus Resmi',
        self::CATEGORY_MOU => 'MoU (Memorandum of Understanding)',
        self::CATEGORY_PKS => 'PKS (Perjanjian Kerja Sama)',
        self::CATEGORY_AD_ART => 'AD / ART Organisasi',
        self::CATEGORY_PROPOSAL => 'Proposal Kegiatan / Acara',
        self::CATEGORY_LEMBAR_PENGESAHAN => 'Lembar Pengesahan Dosen/Admin',
        self::CATEGORY_SURAT_PENGANTAR => 'Surat Pengantar & Rekomendasi',
        self::CATEGORY_LAPORAN_KEGIATAN => 'Laporan Pertanggungjawaban (LPJ)',
        self::CATEGORY_LAINNYA => 'Dokumen Pendukung Lainnya',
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
