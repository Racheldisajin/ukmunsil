<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityPermit;
use App\Models\AppNotification;
use App\Models\Period;
use App\Models\Ukm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityPermitManagementController extends Controller
{
    /**
     * Display all SIK submissions for Kemahasiswaan administrators.
     */
    public function index(Request $request): View
    {
        $query = ActivityPermit::with(['ukm.category', 'user', 'activity', 'reviewer']);

        if ($request->filled('type') && in_array($request->type, [ActivityPermit::TYPE_INTERNAL, ActivityPermit::TYPE_EXTERNAL])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('organizer_filter')) {
            if ($request->organizer_filter === 'ukm') {
                $query->whereNotNull('ukm_id');
            } elseif ($request->organizer_filter === 'non_ukm') {
                $query->whereNull('ukm_id');
            }
        }

        if ($request->filled('ukm_id')) {
            $query->where('ukm_id', $request->ukm_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('permit_number', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('person_in_charge_name', 'like', "%{$search}%")
                    ->orWhere('organizer_name', 'like', "%{$search}%")
                    ->orWhereHas('ukm', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $permits = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => ActivityPermit::count(),
            'pending' => ActivityPermit::where('status', ActivityPermit::STATUS_PENDING)->count(),
            'approved' => ActivityPermit::where('status', ActivityPermit::STATUS_APPROVED)->count(),
            'rejected' => ActivityPermit::where('status', ActivityPermit::STATUS_REJECTED)->count(),
            'internal' => ActivityPermit::where('type', ActivityPermit::TYPE_INTERNAL)->count(),
            'external' => ActivityPermit::where('type', ActivityPermit::TYPE_EXTERNAL)->count(),
            'non_ukm' => ActivityPermit::whereNull('ukm_id')->count(),
        ];

        $ukms = Ukm::orderBy('name')->get(['id', 'name']);

        return view('admin.permits.index', compact('permits', 'stats', 'ukms'));
    }

    /**
     * Show form to manually input and register an SIK (UKM or Non-UKM pengetikan manual).
     */
    public function create(): View
    {
        $ukms = Ukm::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $periods = Period::orderByDesc('start_year')->get();
        $activePeriod = Period::getActivePeriod() ?? Period::latest()->first();

        return view('admin.permits.create', compact('ukms', 'periods', 'activePeriod'));
    }

    /**
     * Store manually registered SIK by Kemahasiswaan.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'organizer_type' => ['required', 'in:ukm,non_ukm,kepanitiaan,ormawa_lain'],
            'ukm_id' => ['nullable', 'required_if:organizer_type,ukm', 'exists:ukms,id'],
            'organizer_name' => ['nullable', 'required_unless:organizer_type,ukm', 'string', 'max:255'],
            'type' => ['required', 'in:internal,external'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'participant_count' => ['required', 'integer', 'min:1'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'person_in_charge_name' => ['required', 'string', 'max:255'],
            'person_in_charge_nim' => ['nullable', 'string', 'max:50'],
            'person_in_charge_phone' => ['required', 'string', 'max:30'],
            'proposal_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'cover_letter_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'external_invitation_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'direct_approve' => ['nullable'],
            'custom_permit_number' => ['nullable', 'string', 'max:100'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $proposalPath = $request->hasFile('proposal_file')
            ? $request->file('proposal_file')->store('permits/proposals', 'public')
            : null;

        $coverLetterPath = $request->hasFile('cover_letter_file')
            ? $request->file('cover_letter_file')->store('permits/letters', 'public')
            : null;

        $externalInvitationPath = $request->hasFile('external_invitation_file')
            ? $request->file('external_invitation_file')->store('permits/invitations', 'public')
            : null;

        $ukmId = $request->organizer_type === 'ukm' ? $request->ukm_id : null;
        $organizerName = $request->organizer_type === 'ukm'
            ? (Ukm::find($ukmId)?->name ?? $request->organizer_name)
            : $request->organizer_name;

        $directApprove = $request->boolean('direct_approve', true);
        $permitNumber = $directApprove
            ? ($request->filled('custom_permit_number') ? $request->custom_permit_number : ActivityPermit::generatePermitNumber())
            : null;

        $activePeriod = Period::getActivePeriod() ?? Period::latest()->first();

        $permit = ActivityPermit::create([
            'ukm_id' => $ukmId,
            'organizer_name' => $organizerName,
            'organizer_type' => $request->organizer_type,
            'period_id' => $request->period_id ?: $activePeriod?->id,
            'user_id' => auth()->id(),
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'participant_count' => $request->participant_count,
            'target_audience' => $request->target_audience,
            'person_in_charge_name' => $request->person_in_charge_name,
            'person_in_charge_nim' => $request->person_in_charge_nim,
            'person_in_charge_phone' => $request->person_in_charge_phone,
            'proposal_file' => $proposalPath,
            'cover_letter_file' => $coverLetterPath,
            'external_invitation_file' => $externalInvitationPath,
            'status' => $directApprove ? ActivityPermit::STATUS_APPROVED : ActivityPermit::STATUS_PENDING,
            'permit_number' => $permitNumber,
            'admin_notes' => $request->admin_notes ?: ($directApprove ? 'SIK didaftarkan dan diterbitkan secara langsung oleh Bagian Kemahasiswaan.' : null),
            'reviewed_by' => $directApprove ? auth()->id() : null,
            'reviewed_at' => $directApprove ? now() : null,
            'approved_at' => $directApprove ? now() : null,
        ]);

        return redirect()->route('admin.permits.show', $permit->id)
            ->with('success', "Surat Izin Kegiatan (SIK) untuk '{$permit->organizer_display}' berhasil didaftarkan secara manual".($directApprove ? " dengan No. Registrasi {$permitNumber}." : '.'));
    }

    /**
     * Display detailed SIK review page.
     */
    public function show(ActivityPermit $permit): View
    {
        $permit->load(['ukm.category', 'ukm.leader', 'user', 'activity', 'reviewer']);

        return view('admin.permits.show', compact('permit'));
    }

    /**
     * Approve SIK and issue official SIK Permit Number.
     */
    public function approve(Request $request, ActivityPermit $permit): RedirectResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
            'custom_permit_number' => ['nullable', 'string', 'max:100'],
        ]);

        $permitNumber = $request->filled('custom_permit_number')
            ? $request->custom_permit_number
            : ($permit->permit_number ?: ActivityPermit::generatePermitNumber());

        $permit->update([
            'permit_number' => $permitNumber,
            'status' => ActivityPermit::STATUS_APPROVED,
            'admin_notes' => $request->notes ?: 'Permohonan SIK disetujui oleh Bagian Kemahasiswaan. Surat resmi telah diterbitkan.',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'approved_at' => now(),
        ]);

        // Send notification to UKM submitter and leader
        if ($permit->user_id) {
            AppNotification::create([
                'user_id' => $permit->user_id,
                'type' => 'sik_approved',
                'title' => 'SIK Disetujui & Diterbitkan',
                'message' => "Permohonan SIK kegiatan '{$permit->title}' telah disetujui dengan No. Registrasi {$permitNumber}.",
                'data' => [
                    'permit_id' => $permit->id,
                    'permit_number' => $permitNumber,
                ],
            ]);
        }

        return redirect()->back()
            ->with('success', "Permohonan SIK berhasil disetujui. Nomor Surat Resmi: {$permitNumber}.");
    }

    /**
     * Reject or request revision for SIK.
     */
    public function reject(Request $request, ActivityPermit $permit): RedirectResponse
    {
        $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $permit->update([
            'status' => ActivityPermit::STATUS_REJECTED,
            'admin_notes' => $request->notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        if ($permit->user_id) {
            AppNotification::create([
                'user_id' => $permit->user_id,
                'type' => 'sik_rejected',
                'title' => 'Permohonan SIK Perlu Revisi / Ditolak',
                'message' => "Permohonan SIK '{$permit->title}' memerlukan perbaikan: {$request->notes}",
                'data' => [
                    'permit_id' => $permit->id,
                ],
            ]);
        }

        return redirect()->back()
            ->with('success', 'Permohonan SIK telah dikembalikan dengan catatan revisi.');
    }

    /**
     * Mark activity as completed.
     */
    public function complete(ActivityPermit $permit): RedirectResponse
    {
        $permit->update([
            'status' => ActivityPermit::STATUS_COMPLETED,
        ]);

        return redirect()->back()
            ->with('success', 'Status kegiatan SIK telah ditandai selesai.');
    }

    /**
     * Official printable SIK sheet.
     */
    public function printPermit(ActivityPermit $permit): View
    {
        $permit->load(['ukm.category', 'ukm.leader', 'user', 'activity', 'reviewer']);

        return view('admin.permits.print', compact('permit'));
    }
}
