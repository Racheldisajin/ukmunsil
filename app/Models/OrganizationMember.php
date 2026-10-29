<?php

namespace App\Models;

use Database\Factories\OrganizationMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ukm_id',
    'period_id',
    'user_id',
    'name',
    'nim',
    'position',
    'department_division',
    'level',
    'order',
    'can_upload',
    'can_upload_activity',
    'can_upload_document',
    'upload_role_notes',
    'photo',
    'phone',
    'email',
    'instagram',
    'linkedin',
])]
class OrganizationMember extends Model
{
    /** @use HasFactory<OrganizationMemberFactory> */
    use HasFactory;

    /**
     * Cast attributes
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'order' => 'integer',
            'can_upload' => 'boolean',
            'can_upload_activity' => 'boolean',
            'can_upload_document' => 'boolean',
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
     * Kepengurusan Period
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    /**
     * Associated Student User Account (if linked)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dues(): HasMany
    {
        return $this->hasMany(UkmMemberDue::class, 'organization_member_id');
    }

    /**
     * Check if this member has general or activity upload permissions.
     */
    public function hasActivityUploadAccess(): bool
    {
        return (bool) ($this->can_upload || $this->can_upload_activity);
    }

    /**
     * Check if this member has general or document upload permissions.
     */
    public function hasDocumentUploadAccess(): bool
    {
        return (bool) ($this->can_upload || $this->can_upload_document);
    }

    /**
     * Check if this member has any upload permissions.
     */
    public function hasUploadAccess(): bool
    {
        return (bool) ($this->can_upload || $this->can_upload_activity || $this->can_upload_document);
    }

    /**
     * Photo URL accessor
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return str_starts_with($this->photo, 'http')
                ? $this->photo
                : Storage::url($this->photo);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=6366f1&color=fff&size=150';
    }
}
