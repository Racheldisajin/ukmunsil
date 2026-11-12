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
use Illuminate\Support\Facades\Storage;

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

    public const ROLE_OPERATOR = 'operator';

    public const ROLE_BENDAHARA = 'bendahara_univ';

    public const ROLE_KATIM = 'katim_kemahasiswaan';

    public const ROLE_WR3 = 'wr_3';

    public const ROLE_DOSEN = 'dosen';

    public const ROLE_PEMBINA = 'pembina';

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
     * Check if user is admin or operator kemahasiswaan
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_OPERATOR], true);
    }

    /**
     * Check if user is Super Administrator (Admin Kemahasiswaan full privilege)
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is operator kemahasiswaan
     */
    public function isOperator(): bool
    {
        return in_array($this->role, [self::ROLE_OPERATOR, self::ROLE_ADMIN], true);
    }

    /**
     * Check if user is bendahara universitas
     */
    public function isBendahara(): bool
    {
        return $this->role === self::ROLE_BENDAHARA;
    }

    /**
     * Check if user is Katim Kemahasiswaan
     */
    public function isKatim(): bool
    {
        return $this->role === self::ROLE_KATIM;
    }

    /**
     * Check if user is Wakil Rektor 3
     */
    public function isWr3(): bool
    {
        return $this->role === self::ROLE_WR3;
    }

    /**
     * Check if user is lecturer/advisor (Pembina)
     */
    public function isLecturer(): bool
    {
        return in_array($this->role, [self::ROLE_DOSEN, self::ROLE_PEMBINA], true);
    }

    /**
     * Alias for isLecturer
     */
    public function isPembina(): bool
    {
        return $this->isLecturer();
    }

    /**
     * Get all valid system roles with their descriptive labels.
     *
     * @return array<string, string>
     */
    public static function availableRoles(): array
    {
        return [
            self::ROLE_MAHASISWA => 'Mahasiswa (Perwakilan Resmi / Pengurus UKM)',
            self::ROLE_DOSEN => 'Dosen Pembimbing UKM',
            self::ROLE_PEMBINA => 'Dosen Pembina UKM',
            self::ROLE_OPERATOR => 'Operator Kemahasiswaan',
            self::ROLE_ADMIN => 'Administrator Kemahasiswaan',
            self::ROLE_KATIM => 'Ketua Tim Kemahasiswaan',
            self::ROLE_BENDAHARA => 'Bendahara Universitas',
            self::ROLE_WR3 => 'Wakil Rektor III (Bidang Kemahasiswaan)',
        ];
    }

    /**
     * Get badge configuration for role display.
     *
     * @return array{label: string, bg: string, dot: string}
     */
    public function getRoleBadge(): array
    {
        return match ($this->role) {
            self::ROLE_WR3 => [
                'label' => 'Wakil Rektor III',
                'bg' => 'bg-purple-50 text-purple-800 border-purple-200',
                'dot' => 'bg-purple-600',
            ],
            self::ROLE_KATIM => [
                'label' => 'Katim Kemahasiswaan',
                'bg' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                'dot' => 'bg-indigo-600',
            ],
            self::ROLE_BENDAHARA => [
                'label' => 'Bendahara Universitas',
                'bg' => 'bg-blue-50 text-blue-800 border-blue-200',
                'dot' => 'bg-blue-600',
            ],
            self::ROLE_OPERATOR => [
                'label' => 'Operator Kemahasiswaan',
                'bg' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                'dot' => 'bg-cyan-600',
            ],
            self::ROLE_ADMIN => [
                'label' => 'Admin Kemahasiswaan',
                'bg' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'dot' => 'bg-emerald-600',
            ],
            self::ROLE_DOSEN, self::ROLE_PEMBINA => [
                'label' => 'Dosen Pembimbing',
                'bg' => 'bg-amber-50 text-amber-800 border-amber-200',
                'dot' => 'bg-amber-600',
            ],
            default => [
                'label' => 'Mahasiswa',
                'bg' => 'bg-teal-50 text-teal-800 border-teal-200',
                'dot' => 'bg-teal-600',
            ],
        };
    }

    /**
     * Check if user has university-level leadership or staff oversight
     */
    public function isUniversityStaff(): bool
    {
        return in_array($this->role, [
            self::ROLE_ADMIN,
            self::ROLE_OPERATOR,
            self::ROLE_BENDAHARA,
            self::ROLE_KATIM,
            self::ROLE_WR3,
        ], true);
    }

    /**
     * Check if user can manage master data (categories, periods, UKMs).
     */
    public function canManageMasterData(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_OPERATOR], true);
    }

    /**
     * Check if user can manage users and system accounts.
     * Strictly restricted to Super Administrator only (Operator cannot manage users).
     */
    public function canManageUsers(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user can add, delete, and manage digital archives (Dokumen Ormawa, Foto Kegiatan, Arsip Periode).
     */
    public function canManageArchives(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_OPERATOR], true);
    }

    /**
     * Check if user can approve or adjust funding disbursement.
     */
    public function canApproveFunding(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_OPERATOR], true);
    }

    /**
     * Check if user can evaluate and approve RAB at Katim Kemahasiswaan stage (Tahap 2).
     */
    public function canApproveKatim(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_KATIM], true);
    }

    /**
     * Check if user can review and grant final approval at WR 3 stage (Tahap 3).
     */
    public function canApproveWr3(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_WR3], true);
    }

    /**
     * Check if user can audit and verify LPJ documents and financial receipts.
     */
    public function canVerifyLpj(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_OPERATOR, self::ROLE_BENDAHARA], true);
    }

    /**
     * Check if user has executive oversight/view-only privileges on operational actions.
     */
    public function isExecutiveViewer(): bool
    {
        return in_array($this->role, [self::ROLE_KATIM, self::ROLE_WR3], true);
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
     * Get UKMs advised by this lecturer (with pivot period_id).
     */
    public function advisedUkms(?Period $period = null): BelongsToMany
    {
        $relation = $this->belongsToMany(Ukm::class, 'ukm_advisors', 'user_id', 'ukm_id')
            ->withPivot('period_id')
            ->withTimestamps();

        if ($period) {
            $relation->where(function ($q) use ($period) {
                $q->where('ukm_advisors.period_id', $period->id)
                    ->orWhereNull('ukm_advisors.period_id');
            });
        }

        return $relation;
    }

    public function ukmsAsAdvisor(?Period $period = null): BelongsToMany
    {
        return $this->advisedUkms($period);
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
     * Get facility and room bookings submitted by this user
     */
    public function facilityBookings(): HasMany
    {
        return $this->hasMany(FacilityBooking::class);
    }

    /**
     * Get SIK activity permits submitted by this user
     */
    public function activityPermits(): HasMany
    {
        return $this->hasMany(ActivityPermit::class)->latest();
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

    /**
     * Get organization memberships for this student.
     */
    public function organizationMemberships(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    /**
     * Get the active organization member record for this student in the active period.
     */
    public function activeOrganizationMember(): ?OrganizationMember
    {
        if (! $this->isStudent()) {
            return null;
        }

        $activePeriod = Period::where('is_active', true)->first();
        if (! $activePeriod) {
            return null;
        }

        return OrganizationMember::with(['ukm.category', 'period'])
            ->where('period_id', $activePeriod->id)
            ->where(function ($query) {
                $query->where('user_id', $this->id);
                if ($this->email) {
                    $query->orWhere('email', $this->email);
                }
                if ($this->nip_nim) {
                    $query->orWhere('nim', $this->nip_nim);
                }
            })
            ->first();
    }

    /**
     * Check if this student has general upload access for an UKM (as representative or designated uploader member).
     */
    public function hasUploadAccess(?Ukm $ukm = null): bool
    {
        if (! $this->isStudent()) {
            return false;
        }

        // 1. If student is current representative, they have full upload access
        if ($this->isCurrentPeriodRepresentative()) {
            if ($ukm === null) {
                return true;
            }
            $represented = $this->activeRepresentedUkm();

            return $represented && (int) $represented->id === (int) $ukm->id;
        }

        // 2. Check if student has been assigned an active upload role as an organization member
        $member = $this->activeOrganizationMember();
        if ($member && $member->hasUploadAccess()) {
            if ($ukm === null) {
                return true;
            }

            return (int) $member->ukm_id === (int) $ukm->id;
        }

        return false;
    }

    /**
     * Check if this student has permission to upload / manage activities.
     */
    public function canUploadActivity(?Ukm $ukm = null): bool
    {
        if (! $this->isStudent()) {
            return false;
        }

        if ($this->isCurrentPeriodRepresentative()) {
            if ($ukm === null) {
                return true;
            }
            $represented = $this->activeRepresentedUkm();

            return $represented && (int) $represented->id === (int) $ukm->id;
        }

        $member = $this->activeOrganizationMember();
        if ($member && $member->hasActivityUploadAccess()) {
            if ($ukm === null) {
                return true;
            }

            return (int) $member->ukm_id === (int) $ukm->id;
        }

        return false;
    }

    /**
     * Check if this student has permission to upload / manage official documents.
     */
    public function canUploadDocument(?Ukm $ukm = null): bool
    {
        if (! $this->isStudent()) {
            return false;
        }

        if ($this->isCurrentPeriodRepresentative()) {
            if ($ukm === null) {
                return true;
            }
            $represented = $this->activeRepresentedUkm();

            return $represented && (int) $represented->id === (int) $ukm->id;
        }

        $member = $this->activeOrganizationMember();
        if ($member && $member->hasDocumentUploadAccess()) {
            if ($ukm === null) {
                return true;
            }

            return (int) $member->ukm_id === (int) $ukm->id;
        }

        return false;
    }

    /**
     * Get the UKM where this student has upload access as a member.
     */
    public function ukmWithUploadAccess(): ?Ukm
    {
        if ($this->isCurrentPeriodRepresentative()) {
            return $this->activeRepresentedUkm();
        }

        $member = $this->activeOrganizationMember();
        if ($member && $member->hasUploadAccess()) {
            return $member->ukm;
        }

        return null;
    }

    /**
     * Get the UKM accessible by this student (either as active representative or as member of the UKM).
     */
    public function accessibleUkm(): ?Ukm
    {
        if ($rep = $this->activeRepresentedUkm()) {
            return $rep;
        }

        $member = $this->activeOrganizationMember();
        if ($member && $member->ukm) {
            return $member->ukm;
        }

        return null;
    }

    /**
     * Get comprehensive role and permission details for a student.
     *
     * @return array{
     *     type: string,
     *     title: string,
     *     short_badge: string,
     *     ukm_name: ?string,
     *     ukm: ?Ukm,
     *     position: string,
     *     badge_classes: string,
     *     dot_class: string,
     *     permissions_summary: string,
     *     allowed_features: array<string>,
     *     restricted_features: array<string>
     * }
     */
    public function getStudentRoleDetails(): array
    {
        if (! $this->isStudent()) {
            $metadata = match ($this->role) {
                self::ROLE_WR3 => [
                    'title' => 'Wakil Rektor 3 (Bidang Kemahasiswaan & Alumni)',
                    'short_badge' => 'WAKIL REKTOR 3',
                    'position' => 'Pimpinan Universitas / Disposisi Akhir',
                    'badge_classes' => 'bg-purple-100 text-purple-900 border-purple-300',
                    'dot_class' => 'bg-purple-600',
                    'permissions_summary' => 'Disposisi Akhir Pencairan Dana, Pengawasan Eksekutif & Laporan Realisasi Tahunan',
                ],
                self::ROLE_KATIM => [
                    'title' => 'Ketua Tim Kemahasiswaan Universitas',
                    'short_badge' => 'KATIM KEMAHASISWAAN',
                    'position' => 'Koordinator Kemahasiswaan / Evaluasi Tahap 2',
                    'badge_classes' => 'bg-indigo-100 text-indigo-900 border-indigo-300',
                    'dot_class' => 'bg-indigo-600',
                    'permissions_summary' => 'Evaluasi & Persetujuan Tahap 2 RAB, Monitoring Program Kerja & Supervisi Ormawa',
                ],
                self::ROLE_BENDAHARA => [
                    'title' => 'Bendahara Universitas (PIC Pelaporan Kegiatan & Realisasi)',
                    'short_badge' => 'BENDAHARA (PIC LAPORAN)',
                    'position' => 'PIC Pelaporan Kegiatan & Audit SPJ/LPJ',
                    'badge_classes' => 'bg-blue-100 text-blue-900 border-blue-300',
                    'dot_class' => 'bg-blue-600',
                    'permissions_summary' => 'Penanggung Jawab Utama Pelaporan Kegiatan Ormawa: Verifikasi LPJ, Kuitansi SPJ Pembelanjaan, Audit Bukti Dokumentasi Kegiatan, & Laporan Realisasi Anggaran Tahunan',
                ],
                self::ROLE_OPERATOR => [
                    'title' => 'Operator Kemahasiswaan Universitas',
                    'short_badge' => 'OPERATOR KEMAHASISWAAN',
                    'position' => 'Operator Data & Pagu Kemahasiswaan',
                    'badge_classes' => 'bg-cyan-100 text-cyan-900 border-cyan-300',
                    'dot_class' => 'bg-cyan-600',
                    'permissions_summary' => 'Verifikasi Usulan Baru, Rasionalisasi Pagu Anggaran, Perizinan Kegiatan (SIK), dan Master Kategori/Periode',
                ],
                self::ROLE_ADMIN => [
                    'title' => 'Administrator Sistem Kemahasiswaan',
                    'short_badge' => 'ADMIN KEMAHASISWAAN',
                    'position' => 'Super Admin & Validasi Publikasi',
                    'badge_classes' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                    'dot_class' => 'bg-emerald-600',
                    'permissions_summary' => 'Akses Penuh: Kelola Status Aktif/Non-aktif UKM, Manajemen Akun Pengguna, Master Data, dan Validasi Publikasi',
                ],
                self::ROLE_DOSEN, self::ROLE_PEMBINA => [
                    'title' => 'Dosen Pembimbing / Pembina UKM',
                    'short_badge' => 'DOSEN PEMBIMBING',
                    'position' => 'Pembina Unit Kegiatan Mahasiswa',
                    'badge_classes' => 'bg-amber-100 text-amber-900 border-amber-300',
                    'dot_class' => 'bg-amber-600',
                    'permissions_summary' => 'Persetujuan Tahap 1 Usulan RAB, Bimbingan Program Kerja & Pengawasan LPJ',
                ],
                default => [
                    'title' => 'Pengguna Portal Kemahasiswaan',
                    'short_badge' => strtoupper($this->role),
                    'position' => 'Civitas Akademika',
                    'badge_classes' => 'bg-slate-100 text-slate-800 border-slate-300',
                    'dot_class' => 'bg-slate-600',
                    'permissions_summary' => 'Akses Terbatas Sistem Kemahasiswaan',
                ],
            };

            return [
                'type' => $this->role,
                'title' => $metadata['title'],
                'short_badge' => $metadata['short_badge'],
                'ukm_name' => null,
                'ukm' => null,
                'position' => $metadata['position'],
                'badge_classes' => $metadata['badge_classes'],
                'dot_class' => $metadata['dot_class'],
                'permissions_summary' => $metadata['permissions_summary'],
                'allowed_features' => [],
                'restricted_features' => [],
            ];
        }

        // 1. Check if user is Current Period Representative (Ketua / Penanggung Jawab Resmi)
        if ($this->isCurrentPeriodRepresentative()) {
            $ukm = $this->activeRepresentedUkm();

            return [
                'type' => 'representative',
                'title' => 'Perwakilan Resmi UKM (Ketua / Penanggung Jawab)',
                'short_badge' => 'PERWAKILAN RESMI',
                'ukm_name' => $ukm?->name,
                'ukm' => $ukm,
                'position' => 'Ketua / Penanggung Jawab UKM',
                'badge_classes' => 'bg-teal-100 text-teal-900 border-teal-300',
                'dot_class' => 'bg-teal-600',
                'permissions_summary' => 'Akses Penuh Pengelolaan UKM di Periode Aktif',
                'allowed_features' => [
                    'Edit Profil & Visi Misi UKM',
                    'Ajukan Profil ke Dosen Pembimbing',
                    'Kelola Struktur Organisasi & Delegasikan Hak Akses Anggota',
                    'Seleksi Calon Anggota Baru (Open Recruitment)',
                    'Upload & Kelola Program Kerja / Kegiatan UKM',
                    'Upload Dokumen Resmi, SK & LPJ',
                    'Pengajuan Bantuan Dana & LPJ Kuitansi',
                ],
                'restricted_features' => [],
            ];
        }

        // 2. Check if student has delegated modular upload access as an organization member
        $member = $this->activeOrganizationMember();
        if ($member && $member->hasUploadAccess()) {
            $ukm = $member->ukm;
            $hasAct = $member->hasActivityUploadAccess();
            $hasDoc = $member->hasDocumentUploadAccess();

            $allowed = [];
            $restricted = [
                'Edit Profil Utama & Kontak UKM (Hanya Perwakilan Resmi)',
                'Kelola Struktur Organisasi & Hak Akses (Hanya Perwakilan Resmi)',
                'Seleksi & Terima Pendaftar Oprec (Hanya Perwakilan Resmi)',
                'Kirimkan Pengajuan ke Dosen (Hanya Perwakilan Resmi)',
            ];

            if ($hasAct && $hasDoc) {
                $title = 'Pengurus UKM (Mandat Kegiatan & Dokumen)';
                $badge = 'PENGURUS (FULL UPLOAD)';
                $summary = 'Wewenang Pengunggahan Program Kerja, Kegiatan, dan Dokumen Resmi';
                $allowed[] = 'Upload & Kelola Program Kerja / Kegiatan UKM';
                $allowed[] = 'Upload Dokumen Resmi Organisasi & SK';
                $allowed[] = 'Upload Kuitansi & Laporan Penggunaan Dana (LPJ)';
            } elseif ($hasAct) {
                $title = 'Pengurus UKM (Mandat Kelola Kegiatan)';
                $badge = 'PENGURUS (KEGIATAN)';
                $summary = 'Wewenang Pengelolaan Program Kerja, Acara & Dokumentasi Kegiatan';
                $allowed[] = 'Upload & Kelola Program Kerja / Kegiatan UKM';
                $allowed[] = 'Dokumentasi & Publikasi Acara Organisasi';
                $restricted[] = 'Upload Dokumen Resmi & SK (Memerlukan Mandat Dokumen)';
            } else {
                $title = 'Pengurus UKM (Mandat Dokumen Resmi)';
                $badge = 'PENGURUS (DOKUMEN)';
                $summary = 'Wewenang Pengunggahan Dokumen Resmi, SK, dan Berkas LPJ';
                $allowed[] = 'Upload Dokumen Resmi Organisasi & SK Kepengurusan';
                $allowed[] = 'Upload Kuitansi & Berkas Laporan Pertanggungjawaban (LPJ)';
                $restricted[] = 'Upload Kegiatan & Acara (Memerlukan Mandat Kegiatan)';
            }

            return [
                'type' => 'uploader',
                'title' => $title,
                'short_badge' => $badge,
                'ukm_name' => $ukm?->name,
                'ukm' => $ukm,
                'position' => $member->position ?? 'Pengurus UKM',
                'badge_classes' => 'bg-indigo-100 text-indigo-900 border-indigo-300',
                'dot_class' => 'bg-indigo-600',
                'permissions_summary' => $summary,
                'allowed_features' => $allowed,
                'restricted_features' => $restricted,
            ];
        }

        // 3. Check if student is a recorded organization member (without upload access)
        if ($member) {
            $ukm = $member->ukm;

            return [
                'type' => 'member',
                'title' => 'Anggota Pengurus UKM Terdaftar (Akses Baca)',
                'short_badge' => 'ANGGOTA TERDAFTAR',
                'ukm_name' => $ukm?->name,
                'ukm' => $ukm,
                'position' => $member->position ?? 'Anggota',
                'badge_classes' => 'bg-teal-100 text-teal-900 border-teal-300',
                'dot_class' => 'bg-teal-600',
                'permissions_summary' => 'Tercatat Resmi dalam Struktur Kepengurusan Aktif (Hak Akses Baca)',
                'allowed_features' => [
                    'Melihat Status & Perkembangan Pengesahan Profil UKM',
                    'Melihat Profil Organisasi & Agenda Proker',
                    'Melihat Struktur Kepengurusan & Anggota Resmi',
                    'Melihat & Mengunduh Dokumen Publik Organisasi',
                ],
                'restricted_features' => [
                    'Upload Kegiatan (Membutuhkan Mandat Kegiatan dari Ketua)',
                    'Upload Dokumen Resmi (Membutuhkan Mandat Dokumen dari Ketua)',
                    'Pengelolaan Profil, Struktur & Pendanaan (Hanya Perwakilan Resmi)',
                ],
            ];
        }

        // 4. Check if student was a representative in past periods (Demisioner)
        $pastRep = $this->pastPeriodRepresentative();
        if ($pastRep) {
            $ukm = $pastRep->ukm;

            return [
                'type' => 'demisioner',
                'title' => 'Mahasiswa Demisioner (Masa Bakti Selesai)',
                'short_badge' => 'DEMISIONER',
                'ukm_name' => $ukm?->name,
                'ukm' => $ukm,
                'position' => $pastRep->position ?? 'Mantan Perwakilan UKM',
                'badge_classes' => 'bg-amber-100 text-amber-900 border-amber-300',
                'dot_class' => 'bg-amber-600',
                'permissions_summary' => 'Masa Kepengurusan Telah Berakhir (Arsip / Non-Aktif)',
                'allowed_features' => [
                    'Melihat Riwayat Arsip Masa Bakti Terdahulu',
                    'Akses ke Tautan Profil Publik UKM',
                ],
                'restricted_features' => [
                    'Hak Kelola Telah Dialihkan ke Perwakilan Periode Aktif Berjalan',
                ],
            ];
        }

        // 5. General student (Mahasiswa Umum)
        return [
            'type' => 'general',
            'title' => 'Mahasiswa Umum',
            'short_badge' => 'MAHASISWA UMUM',
            'ukm_name' => null,
            'ukm' => null,
            'position' => 'Mahasiswa Universitas Siliwangi',
            'badge_classes' => 'bg-slate-100 text-slate-800 border-slate-300',
            'dot_class' => 'bg-slate-500',
            'permissions_summary' => 'Belum Ditugaskan Sebagai Pengurus / Perwakilan UKM',
            'allowed_features' => [
                'Menjelajahi Direktori 33 UKM Kampus',
                'Mendaftar Open Recruitment Calon Anggota Baru',
                'Mengikuti Event & Kegiatan Terbuka Kampus',
            ],
            'restricted_features' => [
                'Pengelolaan Data UKM (Hubungi Admin Kemahasiswaan jika Anda Ketua UKM)',
            ],
        ];
    }

    /**
     * Get consistent circular profile and role visual theme tokens.
     *
     * @param  array<string, mixed>|null  $roleDetails
     * @return array{
     *     key: string,
     *     avatar_hex: string,
     *     ring: string,
     *     ring_subtle: string,
     *     card_bg: string,
     *     card_border: string,
     *     emblem_bg: string,
     *     dot: string,
     *     accent_gradient: string
     * }
     */
    public function getRoleVisualTheme(?array $roleDetails = null): array
    {
        $resolvedKey = $this->isStudent()
            ? ($roleDetails['type'] ?? 'representative')
            : $this->role;

        return match ($resolvedKey) {
            self::ROLE_WR3 => [
                'key' => 'wr_3',
                'avatar_hex' => '6b21a8',
                'ring' => 'ring-purple-500/40',
                'ring_subtle' => 'ring-4 ring-purple-100',
                'card_bg' => 'bg-gradient-to-br from-purple-50/75 via-white to-white',
                'card_border' => 'border-purple-200/80',
                'emblem_bg' => 'bg-purple-100 text-purple-800 border-purple-200',
                'dot' => 'bg-purple-600',
                'accent_gradient' => 'from-purple-600 to-violet-500',
            ],
            self::ROLE_KATIM => [
                'key' => 'katim',
                'avatar_hex' => '3730a3',
                'ring' => 'ring-indigo-500/40',
                'ring_subtle' => 'ring-4 ring-indigo-100',
                'card_bg' => 'bg-gradient-to-br from-indigo-50/75 via-white to-white',
                'card_border' => 'border-indigo-200/80',
                'emblem_bg' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                'dot' => 'bg-indigo-600',
                'accent_gradient' => 'from-indigo-600 to-blue-500',
            ],
            self::ROLE_BENDAHARA => [
                'key' => 'bendahara',
                'avatar_hex' => '1d4ed8',
                'ring' => 'ring-blue-500/40',
                'ring_subtle' => 'ring-4 ring-blue-100',
                'card_bg' => 'bg-gradient-to-br from-blue-50/75 via-white to-white',
                'card_border' => 'border-blue-200/80',
                'emblem_bg' => 'bg-blue-100 text-blue-800 border-blue-200',
                'dot' => 'bg-blue-600',
                'accent_gradient' => 'from-blue-600 to-sky-500',
            ],
            self::ROLE_OPERATOR => [
                'key' => 'operator',
                'avatar_hex' => '0e7490',
                'ring' => 'ring-cyan-500/40',
                'ring_subtle' => 'ring-4 ring-cyan-100',
                'card_bg' => 'bg-gradient-to-br from-cyan-50/75 via-white to-white',
                'card_border' => 'border-cyan-200/80',
                'emblem_bg' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
                'dot' => 'bg-cyan-600',
                'accent_gradient' => 'from-cyan-600 to-teal-500',
            ],
            self::ROLE_ADMIN => [
                'key' => 'admin',
                'avatar_hex' => '047857',
                'ring' => 'ring-emerald-500/40',
                'ring_subtle' => 'ring-4 ring-emerald-100',
                'card_bg' => 'bg-gradient-to-br from-emerald-50/80 via-white to-white',
                'card_border' => 'border-emerald-200/80',
                'emblem_bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'dot' => 'bg-emerald-600',
                'accent_gradient' => 'from-emerald-600 to-teal-500',
            ],
            self::ROLE_DOSEN, self::ROLE_PEMBINA => [
                'key' => 'dosen',
                'avatar_hex' => 'b45309',
                'ring' => 'ring-amber-500/45',
                'ring_subtle' => 'ring-4 ring-amber-100',
                'card_bg' => 'bg-gradient-to-br from-amber-50/80 via-white to-white',
                'card_border' => 'border-amber-200/90',
                'emblem_bg' => 'bg-amber-100 text-amber-900 border-amber-200',
                'dot' => 'bg-amber-600',
                'accent_gradient' => 'from-amber-500 to-orange-500',
            ],
            'uploader' => [
                'key' => 'uploader',
                'avatar_hex' => '4338ca',
                'ring' => 'ring-indigo-500/40',
                'ring_subtle' => 'ring-4 ring-indigo-100',
                'card_bg' => 'bg-gradient-to-br from-indigo-50/75 via-white to-white',
                'card_border' => 'border-indigo-200/80',
                'emblem_bg' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                'dot' => 'bg-indigo-600',
                'accent_gradient' => 'from-indigo-600 to-teal-500',
            ],
            'demisioner' => [
                'key' => 'demisioner',
                'avatar_hex' => 'd97706',
                'ring' => 'ring-amber-500/40',
                'ring_subtle' => 'ring-4 ring-amber-100',
                'card_bg' => 'bg-gradient-to-br from-amber-50/75 via-white to-white',
                'card_border' => 'border-amber-200/80',
                'emblem_bg' => 'bg-amber-100 text-amber-900 border-amber-200',
                'dot' => 'bg-amber-600',
                'accent_gradient' => 'from-amber-500 to-yellow-500',
            ],
            'member' => [
                'key' => 'member',
                'avatar_hex' => '0284c7',
                'ring' => 'ring-sky-500/35',
                'ring_subtle' => 'ring-4 ring-sky-100',
                'card_bg' => 'bg-gradient-to-br from-sky-50/75 via-white to-white',
                'card_border' => 'border-sky-200/80',
                'emblem_bg' => 'bg-sky-100 text-sky-800 border-sky-200',
                'dot' => 'bg-sky-600',
                'accent_gradient' => 'from-sky-500 to-teal-500',
            ],
            'general' => [
                'key' => 'general',
                'avatar_hex' => '475569',
                'ring' => 'ring-slate-300',
                'ring_subtle' => 'ring-4 ring-slate-100',
                'card_bg' => 'bg-gradient-to-br from-slate-50 via-white to-white',
                'card_border' => 'border-slate-200',
                'emblem_bg' => 'bg-slate-100 text-slate-700 border-slate-200',
                'dot' => 'bg-slate-500',
                'accent_gradient' => 'from-slate-500 to-slate-400',
            ],
            default => [
                'key' => 'representative',
                'avatar_hex' => '0f766e',
                'ring' => 'ring-teal-500/40',
                'ring_subtle' => 'ring-4 ring-teal-100',
                'card_bg' => 'bg-gradient-to-br from-teal-50/80 via-white to-white',
                'card_border' => 'border-teal-200/80',
                'emblem_bg' => 'bg-teal-100 text-teal-800 border-teal-200',
                'dot' => 'bg-teal-600',
                'accent_gradient' => 'from-teal-600 to-emerald-500',
            ],
        };
    }

    /**
     * Resolve circular user avatar URL or role-tinted initials fallback.
     *
     * @param  array<string, mixed>|null  $roleDetails
     */
    public function getAvatarUrl(?array $roleDetails = null): string
    {
        if (! empty($this->avatar)) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://') || str_starts_with($this->avatar, '/')) {
                return $this->avatar;
            }

            return Storage::url($this->avatar);
        }

        $theme = $this->getRoleVisualTheme($roleDetails);

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background='.$theme['avatar_hex'].'&color=fff&bold=true&rounded=true&size=160';
    }
}
