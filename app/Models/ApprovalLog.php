<?php

namespace App\Models;

use Database\Factories\ApprovalLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ukm_id',
    'user_id',
    'from_status',
    'to_status',
    'action',
    'notes',
])]
class ApprovalLog extends Model
{
    /** @use HasFactory<ApprovalLogFactory> */
    use HasFactory;

    /**
     * Parent UKM
     */
    public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class);
    }

    /**
     * User who performed the action
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get human-readable action label
     */
    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'submit' => 'Diajukan ke Dosen Pembimbing',
            'lecturer_approve' => 'Disetujui oleh Dosen Pembimbing',
            'lecturer_reject' => 'Diminta Revisi oleh Dosen Pembimbing',
            'admin_publish' => 'Divalidasi & Dipublikasikan oleh Admin',
            'admin_reject' => 'Dikembalikan oleh Admin',
            'admin_set_status' => 'Status Ditetapkan oleh Admin',
            'admin_deactivate' => 'Dinonaktifkan oleh Admin',
            'admin_activate' => 'Diaktifkan Kembali oleh Admin',
            'update_draft' => 'Data Diperbarui oleh Mahasiswa',
            default => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }
}
