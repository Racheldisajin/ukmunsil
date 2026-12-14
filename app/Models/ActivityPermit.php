<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'permit_number',
    'ukm_id',
    'organizer_name',
    'organizer_type',
    'period_id',
    'user_id',
    'activity_id',
    'type',
    'title',
    'description',
    'location',
    'start_date',
    'end_date',
    'start_time',
    'end_time',
    'participant_count',
    'target_audience',
    'person_in_charge_name',
    'person_in_charge_nim',
    'person_in_charge_phone',
    'approver_title',
    'approver_name',
    'approver_nim',
    'proposal_file',
    'cover_letter_file',
    'external_invitation_file',
    'status',
    'admin_notes',
    'reviewed_by',
    'reviewed_at',
    'approved_at',
    'letter_number',
    'letter_date',
    'letter_attachment',
    'letter_subject',
    'letter_recipient',
    'reference_letter_number',
    'letter_schedule_day_date',
    'letter_schedule_time',
    'letter_schedule_place',
    'letter_conditions',
    'signatory_title',
    'signatory_name',
    'signatory_nip',
    'signatory_signature',
    'approver_signature',
    'pic_signature',
    'letter_status',
    'letter_sent_at',
    'letter_signed_at',
    'letter_signed_by',
    'letter_wr3_notes',
])]
class ActivityPermit extends Model
{
    use HasFactory;

    public const TYPE_INTERNAL = 'internal';

    public const TYPE_EXTERNAL = 'external';

    public const ORGANIZER_UKM = 'ukm';

    public const ORGANIZER_NON_UKM = 'non_ukm';

    public const ORGANIZER_COMMITTEE = 'kepanitiaan';

    public const ORGANIZER_OTHER = 'ormawa_lain';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const LETTER_STATUS_DRAFT = 'draft';

    public const LETTER_STATUS_SENT_TO_WR3 = 'sent_to_wr3';

    public const LETTER_STATUS_SIGNED = 'signed';

    public const LETTER_STATUS_REVISION = 'revision';

    public const LETTER_STATUS_SENT = 'sent';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'letter_date' => 'date',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'letter_sent_at' => 'datetime',
            'letter_signed_at' => 'datetime',
            'participant_count' => 'integer',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function letterSigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'letter_signed_by');
    }

    /**
     * Get badge configuration for official letter status.
     *
     * @return array{label: string, bg: string, dot: string}
     */
    public function getLetterStatusBadgeAttribute(): array
    {
        return match ($this->letter_status) {
            self::LETTER_STATUS_SENT_TO_WR3 => [
                'label' => 'Menunggu TTD WR 3',
                'bg' => 'bg-amber-50 text-amber-800 border-amber-200',
                'dot' => 'bg-amber-500',
            ],
            self::LETTER_STATUS_SIGNED => [
                'label' => 'Sudah Di-TTD',
                'bg' => 'bg-purple-50 text-purple-800 border-purple-200',
                'dot' => 'bg-purple-600',
            ],
            self::LETTER_STATUS_REVISION => [
                'label' => 'Revisi WR 3',
                'bg' => 'bg-rose-50 text-rose-800 border-rose-200',
                'dot' => 'bg-rose-500',
            ],
            self::LETTER_STATUS_SENT => [
                'label' => 'Surat Terkirim',
                'bg' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'dot' => 'bg-emerald-600',
            ],
            default => [
                'label' => 'Draft Operator',
                'bg' => 'bg-slate-100 text-slate-700 border-slate-300',
                'dot' => 'bg-slate-500',
            ],
        };
    }

    public function isInternal(): bool
    {
        return $this->type === self::TYPE_INTERNAL;
    }

    public function isExternal(): bool
    {
        return $this->type === self::TYPE_EXTERNAL;
    }

    public function isNonUkm(): bool
    {
        return empty($this->ukm_id) || $this->organizer_type !== self::ORGANIZER_UKM;
    }

    /**
     * Get human-readable name of organizer (UKM name or custom typed organizer name).
     */
    public function getOrganizerDisplayAttribute(): string
    {
        if ($this->ukm_id && $this->relationLoaded('ukm') && $this->ukm) {
            return $this->ukm->name;
        }

        if ($this->ukm_id && $this->ukm) {
            return $this->ukm->name;
        }

        return $this->organizer_name ?: 'Non-UKM / Lembaga Mahasiswa';
    }

    /**
     * Get display title for the approving official/leader.
     */
    public function getApproverTitleDisplayAttribute(): string
    {
        return $this->approver_title ?: "Ketua Umum {$this->organizer_display}";
    }

    /**
     * Get display name for the approving official/leader.
     */
    public function getApproverNameDisplayAttribute(): string
    {
        return $this->approver_name ?: ($this->ukm?->leader?->name ?: $this->user->name);
    }

    /**
     * Get display NIM for the approving official/leader.
     */
    public function getApproverNimDisplayAttribute(): string
    {
        return $this->approver_nim ?: ($this->ukm?->leader?->nip_nim ?: ($this->user->nip_nim ?? '-'));
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Get badge configuration for status.
     *
     * @return array{label: string, bg: string, text: string, dot: string}
     */
    public function getStatusBadge(): array
    {
        return match ($this->status) {
            self::STATUS_APPROVED => [
                'label' => 'SIK Disetujui',
                'sublabel' => 'Diterbitkan',
                'bg' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'text' => 'text-emerald-700',
                'dot' => 'bg-emerald-500',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Ditolak / Revisi',
                'sublabel' => 'Perlu Perbaikan',
                'bg' => 'bg-rose-50 border-rose-200 text-rose-800',
                'text' => 'text-rose-700',
                'dot' => 'bg-rose-500',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Selesai Terlaksana',
                'sublabel' => 'Kegiatan Rampung',
                'bg' => 'bg-blue-50 border-blue-200 text-blue-800',
                'text' => 'text-blue-700',
                'dot' => 'bg-blue-500',
            ],
            self::STATUS_CANCELLED => [
                'label' => 'Dibatalkan',
                'sublabel' => 'Oleh Pemohon',
                'bg' => 'bg-slate-100 border-slate-200 text-slate-600',
                'text' => 'text-slate-500',
                'dot' => 'bg-slate-400',
            ],
            default => [
                'label' => 'Menunggu Review',
                'sublabel' => 'Kemahasiswaan',
                'bg' => 'bg-amber-50 border-amber-200 text-amber-800',
                'text' => 'text-amber-700',
                'dot' => 'bg-amber-500',
            ],
        };
    }

    /**
     * Get badge configuration for SIK type (Internal vs External).
     *
     * @return array{label: string, sublabel: string, bg: string, text: string, icon: string}
     */
    public function getTypeBadge(): array
    {
        if ($this->isExternal()) {
            return [
                'label' => 'SIK Eksternal',
                'sublabel' => 'Luar Kampus',
                'bg' => 'bg-purple-50 border-purple-200 text-purple-800',
                'text' => 'text-purple-700',
                'icon' => 'globe',
            ];
        }

        return [
            'label' => 'SIK Internal',
            'sublabel' => 'Dalam Kampus',
            'bg' => 'bg-teal-50 border-teal-200 text-teal-800',
            'text' => 'text-teal-700',
            'icon' => 'building',
        ];
    }

    /**
     * Generate standard SIK registration number.
     */
    public static function generatePermitNumber(): string
    {
        $year = now()->year;
        $month = now()->month;
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $roman = $romanMonths[$month] ?? 'I';

        $count = self::whereYear('created_at', $year)->count() + 1;
        $padded = str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        return "SIK/KM-UNSIL/{$year}/{$roman}/{$padded}";
    }

    public function getProposalUrl(): ?string
    {
        return $this->proposal_file ? Storage::url($this->proposal_file) : null;
    }

    public function getCoverLetterUrl(): ?string
    {
        return $this->cover_letter_file ? Storage::url($this->cover_letter_file) : null;
    }

    public function getExternalInvitationUrl(): ?string
    {
        return $this->external_invitation_file ? Storage::url($this->external_invitation_file) : null;
    }

    /**
     * Check if official response letter has been sent to student.
     */
    public function isLetterSent(): bool
    {
        return $this->letter_status === self::LETTER_STATUS_SENT;
    }

    public function isLetterWaitingWr3(): bool
    {
        return $this->letter_status === self::LETTER_STATUS_SENT_TO_WR3;
    }

    public function isLetterSigned(): bool
    {
        return $this->letter_status === self::LETTER_STATUS_SIGNED;
    }

    public function isLetterRevision(): bool
    {
        return $this->letter_status === self::LETTER_STATUS_REVISION;
    }

    public function isLetterDraft(): bool
    {
        return empty($this->letter_status) || $this->letter_status === self::LETTER_STATUS_DRAFT;
    }

    /**
     * Default standard 8 conditions from Universitas Siliwangi template.
     *
     * @return array<int, string>
     */
    public static function defaultConditions(): array
    {
        return [
            'Berkoordinasi dengan pihak terkait sebelum dan selama pelaksanaan kegiatan;',
            'Mematuhi peraturan dan ketentuan yang berlaku di Universitas Siliwangi serta ketentuan yang ditetapkan oleh penyelenggara kegiatan;',
            'Menjaga kesehatan dan keselamatan seluruh peserta selama perjalanan dan pelaksanaan kegiatan;',
            'Menjaga nama baik Universitas Siliwangi selama mengikuti kegiatan;',
            'Menjaga keamanan, ketertiban, dan kedisiplinan selama kegiatan berlangsung;',
            'Ketua pelaksana/ketua kontingen bertanggung jawab atas pelaksanaan kegiatan dan seluruh peserta yang mengikuti kegiatan;',
            'Pelaksanaan kegiatan tidak dibebankan kepada DIPA Universitas Siliwangi; dan',
            'Kegiatan yang menggunakan dana DIPA Universitas Siliwangi wajib menyampaikan laporan pelaksanaan kegiatan dan pertanggungjawaban keuangan kepada Wakil Rektor Bidang Kemahasiswaan dan Alumni paling lambat 7 (tujuh) hari kerja setelah kegiatan selesai.',
        ];
    }

    /**
     * Get conditions as structured array for listing and display.
     *
     * @return array<int, string>
     */
    public function getConditionsArray(): array
    {
        if (empty($this->letter_conditions)) {
            return self::defaultConditions();
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($this->letter_conditions));
        $cleaned = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '') {
                $line = preg_replace('/^\d+[\.\)]\s*/', '', $line);
                $cleaned[] = $line;
            }
        }

        return ! empty($cleaned) ? $cleaned : self::defaultConditions();
    }

    /**
     * Format a condition string (clean text without bold, stripping any markdown bold).
     */
    public static function formatConditionWithEmphasis(string $condition): string
    {
        $clean = preg_replace('/\*\*(.*?)\*\*/', '$1', $condition);

        return e((string) $clean);
    }

    /**
     * Get signatory signature URL or Data URI.
     */
    public function getSignatorySignatureUrlAttribute(): ?string
    {
        if (! $this->signatory_signature) {
            return null;
        }

        if (str_starts_with($this->signatory_signature, 'data:image/') || str_starts_with($this->signatory_signature, 'http://') || str_starts_with($this->signatory_signature, 'https://')) {
            return $this->signatory_signature;
        }

        $publicStoragePath = public_path('storage/'.$this->signatory_signature);
        if (file_exists($publicStoragePath)) {
            $mime = mime_content_type($publicStoragePath) ?: 'image/png';

            return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($publicStoragePath));
        }

        return asset('storage/'.$this->signatory_signature);
    }

    /**
     * Get approver signature URL or Data URI.
     */
    public function getApproverSignatureUrlAttribute(): ?string
    {
        if (! $this->approver_signature) {
            return null;
        }

        if (str_starts_with($this->approver_signature, 'data:image/') || str_starts_with($this->approver_signature, 'http://') || str_starts_with($this->approver_signature, 'https://')) {
            return $this->approver_signature;
        }

        $publicStoragePath = public_path('storage/'.$this->approver_signature);
        if (file_exists($publicStoragePath)) {
            $mime = mime_content_type($publicStoragePath) ?: 'image/png';

            return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($publicStoragePath));
        }

        return asset('storage/'.$this->approver_signature);
    }

    /**
     * Get PIC signature URL or Data URI.
     */
    public function getPicSignatureUrlAttribute(): ?string
    {
        if (! $this->pic_signature) {
            return null;
        }

        if (str_starts_with($this->pic_signature, 'data:image/') || str_starts_with($this->pic_signature, 'http://') || str_starts_with($this->pic_signature, 'https://')) {
            return $this->pic_signature;
        }

        $publicStoragePath = public_path('storage/'.$this->pic_signature);
        if (file_exists($publicStoragePath)) {
            $mime = mime_content_type($publicStoragePath) ?: 'image/png';

            return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($publicStoragePath));
        }

        return asset('storage/'.$this->pic_signature);
    }

    /**
     * Get default recipient string (Yth. ... di Universitas Siliwangi).
     */
    public function getDefaultRecipient(): string
    {
        $orgName = $this->organizer_display;

        return "Ketua Umum {$orgName}\ndi Universitas Siliwangi";
    }

    /**
     * Convert English day and month names to Indonesian.
     */
    public static function formatToIndonesianDayDate(?string $value): string
    {
        if (! $value) {
            return '-';
        }

        $enToId = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember',
        ];

        return strtr($value, $enToId);
    }

    /**
     * Get default schedule day and date formatted in Indonesian.
     */
    public function getDefaultScheduleDayDate(): string
    {
        if (! $this->start_date) {
            return '-';
        }

        $start = $this->start_date->copy()->locale('id');

        if (! $this->end_date || $this->end_date->eq($this->start_date)) {
            return static::formatToIndonesianDayDate($start->translatedFormat('l, d F Y'));
        }

        $end = $this->end_date->copy()->locale('id');
        $startDay = $start->translatedFormat('l');
        $endDay = $end->translatedFormat('l');

        // Same year and same month: e.g. Kamis - Senin, 5 - 9 November 2026
        if ($start->format('Y-m') === $end->format('Y-m')) {
            $startNum = (int) $start->format('j');
            $endNum = (int) $end->format('j');
            $monthYear = $end->translatedFormat('F Y');

            return static::formatToIndonesianDayDate(
                "{$startDay} - {$endDay}, {$startNum} - {$endNum} {$monthYear}"
            );
        }

        // Same year, different months: e.g. Rabu - Selasa, 28 Oktober - 3 November 2026
        if ($start->format('Y') === $end->format('Y')) {
            $startNum = (int) $start->format('j');
            $endNum = (int) $end->format('j');
            $startMonth = $start->translatedFormat('F');
            $endMonth = $end->translatedFormat('F');
            $year = $end->format('Y');

            return static::formatToIndonesianDayDate(
                "{$startDay} - {$endDay}, {$startNum} {$startMonth} - {$endNum} {$endMonth} {$year}"
            );
        }

        // Different years: e.g. Kamis, 31 Desember 2026 - Jumat, 1 Januari 2027
        return static::formatToIndonesianDayDate(
            $start->translatedFormat('l, d F Y').' - '.$end->translatedFormat('l, d F Y')
        );
    }

    /**
     * Get formatted schedule day and date in Indonesian.
     */
    public function getFormattedScheduleDayDateAttribute(): string
    {
        $raw = $this->letter_schedule_day_date ?: $this->getDefaultScheduleDayDate();

        return static::formatToIndonesianDayDate($raw);
    }

    /**
     * Get default schedule time string.
     */
    public function getDefaultScheduleTime(): string
    {
        if ($this->start_time && $this->end_time) {
            return "{$this->start_time} s.d {$this->end_time} WIB";
        } elseif ($this->start_time) {
            return "{$this->start_time} WIB s.d Selesai";
        }

        return '18.00 WIB s.d Selesai';
    }

    /**
     * Generate standard reference letter number for student / UKM request.
     * Example: 020/KM/UN58.33.4/2026
     */
    public static function generateReferenceLetterNumber(?int $ukmId = null): string
    {
        $year = now()->year;
        $count = static::count() + 1;
        $padded = str_pad((string) $count, 3, '0', STR_PAD_LEFT);
        $code = $ukmId ? "UN58.{$ukmId}" : 'UN58.KM';

        return "{$padded}/KM/{$code}/{$year}";
    }

    /**
     * Generate standard official university letter number.
     */
    public static function generateOfficialLetterNumber(): string
    {
        $year = now()->year;
        $count = static::whereNotNull('letter_number')->count() + 1;
        $padded = str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        return "{$padded}/UN58/KM.01.00/{$year}";
    }
}
