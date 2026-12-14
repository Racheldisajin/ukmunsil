<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityPermit;
use App\Models\AppNotification;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use App\Services\SikDocxService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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

        if ($request->filled('letter_status')) {
            if ($request->letter_status === 'sent') {
                $query->where('letter_status', ActivityPermit::LETTER_STATUS_SENT);
            } elseif ($request->letter_status === 'sent_to_wr3') {
                $query->where('letter_status', ActivityPermit::LETTER_STATUS_SENT_TO_WR3);
            } elseif ($request->letter_status === 'signed') {
                $query->where('letter_status', ActivityPermit::LETTER_STATUS_SIGNED);
            } elseif ($request->letter_status === 'revision') {
                $query->where('letter_status', ActivityPermit::LETTER_STATUS_REVISION);
            } elseif ($request->letter_status === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('letter_status')
                        ->orWhereIn('letter_status', [ActivityPermit::LETTER_STATUS_DRAFT, ActivityPermit::LETTER_STATUS_REVISION]);
                });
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
                    ->orWhere('letter_number', 'like', "%{$search}%")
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
            'letter_sent' => ActivityPermit::where('letter_status', ActivityPermit::LETTER_STATUS_SENT)->count(),
            'letter_waiting_wr3' => ActivityPermit::where('letter_status', ActivityPermit::LETTER_STATUS_SENT_TO_WR3)->count(),
            'letter_signed' => ActivityPermit::where('letter_status', ActivityPermit::LETTER_STATUS_SIGNED)->count(),
            'letter_pending' => ActivityPermit::where(function ($q) {
                $q->whereNull('letter_status')
                    ->orWhereIn('letter_status', [ActivityPermit::LETTER_STATUS_DRAFT, ActivityPermit::LETTER_STATUS_REVISION]);
            })->where('status', '!=', ActivityPermit::STATUS_REJECTED)->count(),
        ];

        $ukms = Ukm::orderBy('name')->get(['id', 'name']);

        return view('admin.permits.index', compact('permits', 'stats', 'ukms'));
    }

    /**
     * Show form to manually input and register an SIK (UKM or Non-UKM pengetikan manual).
     */
    public function create(): View
    {
        $ukms = Ukm::where('status', '!=', Ukm::STATUS_INACTIVE)->orderBy('name')->get(['id', 'name']);
        if ($ukms->isEmpty()) {
            $ukms = Ukm::orderBy('name')->get(['id', 'name']);
        }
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
            'approver_title' => ['nullable', 'string', 'max:255'],
            'approver_name' => ['nullable', 'string', 'max:255'],
            'approver_nim' => ['nullable', 'string', 'max:50'],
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
        $officialNumber = $directApprove
            ? ($request->filled('custom_permit_number') ? $request->custom_permit_number : ActivityPermit::generateOfficialLetterNumber())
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
            'approver_title' => $request->approver_title,
            'approver_name' => $request->approver_name,
            'approver_nim' => $request->approver_nim,
            'proposal_file' => $proposalPath,
            'cover_letter_file' => $coverLetterPath,
            'external_invitation_file' => $externalInvitationPath,
            'status' => $directApprove ? ActivityPermit::STATUS_APPROVED : ActivityPermit::STATUS_PENDING,
            'permit_number' => $officialNumber,
            'letter_number' => $officialNumber,
            'letter_date' => $directApprove ? now() : null,
            'letter_attachment' => '-',
            'letter_subject' => 'Izin Kegiatan '.$request->title,
            'letter_recipient' => 'Ketua Pelaksana '.$request->title.($organizerName ? ' ('.$organizerName.')' : ''),
            'letter_schedule_time' => ($request->start_time ? $request->start_time.' s.d. '.($request->end_time ?: 'selesai') : 'Sesuai Jadwal'),
            'letter_schedule_place' => $request->location,
            'letter_conditions' => implode("\n", ActivityPermit::defaultConditions()),
            'signatory_title' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'signatory_name' => 'Nurul Hiron',
            'signatory_nip' => '197508192021211003',
            'letter_status' => $directApprove ? ActivityPermit::LETTER_STATUS_SENT : ActivityPermit::LETTER_STATUS_DRAFT,
            'letter_sent_at' => $directApprove ? now() : null,
            'admin_notes' => $request->admin_notes ?: ($directApprove ? 'Surat Balasan Izin Kegiatan Resmi didaftarkan dan diterbitkan secara langsung oleh Bagian Kemahasiswaan.' : null),
            'reviewed_by' => $directApprove ? auth()->id() : null,
            'reviewed_at' => $directApprove ? now() : null,
            'approved_at' => $directApprove ? now() : null,
        ]);

        if ($directApprove && ! $permit->letter_schedule_day_date) {
            $permit->update(['letter_schedule_day_date' => $permit->getDefaultScheduleDayDate()]);
        }

        return redirect()->route('admin.permits.show', $permit->id)
            ->with('success', "Surat Izin Kegiatan (SIK) untuk '{$permit->organizer_display}' berhasil didaftarkan secara manual".($directApprove ? " dengan No. Surat Resmi {$officialNumber}." : '.'));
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
            'custom_letter_number' => ['nullable', 'string', 'max:100'],
            'custom_permit_number' => ['nullable', 'string', 'max:100'],
        ]);

        $letterNumber = $request->filled('custom_letter_number')
            ? $request->custom_letter_number
            : ($request->filled('custom_permit_number')
                ? $request->custom_permit_number
                : ($permit->letter_number ?: ($permit->permit_number ?: ActivityPermit::generateOfficialLetterNumber())));

        $updateData = [
            'permit_number' => $letterNumber,
            'letter_number' => $letterNumber,
            'letter_date' => $permit->letter_date ?: now(),
            'letter_attachment' => $permit->letter_attachment ?: '-',
            'letter_subject' => $permit->letter_subject ?: 'Izin Kegiatan',
            'letter_recipient' => $permit->letter_recipient ?: $permit->getDefaultRecipient(),
            'letter_schedule_day_date' => $permit->letter_schedule_day_date ?: $permit->getDefaultScheduleDayDate(),
            'letter_schedule_time' => $permit->letter_schedule_time ?: $permit->getDefaultScheduleTime(),
            'letter_schedule_place' => $permit->letter_schedule_place ?: $permit->location,
            'letter_conditions' => $permit->letter_conditions ?: implode("\n", ActivityPermit::defaultConditions()),
            'signatory_title' => $permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'signatory_name' => $permit->signatory_name ?: 'Nurul Hiron',
            'signatory_nip' => $permit->signatory_nip ?: '197508192021211003',
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT,
            'letter_sent_at' => now(),
            'status' => ActivityPermit::STATUS_APPROVED,
            'admin_notes' => $request->notes ?: 'Permohonan SIK disetujui. Surat balasan izin kegiatan resmi telah diterbitkan oleh Wakil Rektor Bidang Kemahasiswaan dan Alumni.',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'approved_at' => now(),
        ];

        $permit->update($updateData);

        // Send notification to UKM submitter and leader
        if ($permit->user_id) {
            AppNotification::create([
                'user_id' => $permit->user_id,
                'type' => 'sik_approved',
                'title' => 'Surat Balasan Izin Kegiatan Resmi Diterbitkan',
                'message' => "Permohonan izin kegiatan '{$permit->title}' telah disetujui dengan Nomor Surat Resmi {$letterNumber}.",
                'data' => [
                    'permit_id' => $permit->id,
                    'letter_number' => $letterNumber,
                ],
            ]);
        }

        return redirect()->back()
            ->with('success', "Permohonan SIK disetujui dan Surat Balasan Resmi berhasil diterbitkan (No. {$letterNumber}).");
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

    /**
     * Show official response letter editor.
     */
    public function editLetter(ActivityPermit $permit): View
    {
        $permit->load(['ukm.category', 'ukm.leader', 'user', 'activity', 'reviewer']);

        // Initialize defaults if not yet customized
        if (! $permit->letter_number) {
            $permit->letter_number = $permit->permit_number ?: ActivityPermit::generateOfficialLetterNumber();
        }
        if (! $permit->letter_date) {
            $permit->letter_date = now();
        }
        if (! $permit->letter_recipient) {
            $permit->letter_recipient = $permit->getDefaultRecipient();
        }
        if (! $permit->letter_subject) {
            $permit->letter_subject = 'Izin Kegiatan';
        }
        if (! $permit->letter_attachment) {
            $permit->letter_attachment = '-';
        }
        if (! $permit->reference_letter_number) {
            $monthRoman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][(int) date('n') - 1];
            $permit->reference_letter_number = '019/B/SPM/RK-UNSIL/'.$monthRoman.'/'.date('Y');
        }
        if (! $permit->letter_schedule_day_date) {
            $permit->letter_schedule_day_date = $permit->getDefaultScheduleDayDate();
        }
        if (! $permit->letter_schedule_time) {
            $permit->letter_schedule_time = $permit->getDefaultScheduleTime();
        }
        if (! $permit->letter_schedule_place) {
            $permit->letter_schedule_place = $permit->location;
        }
        if (! $permit->letter_conditions) {
            $permit->letter_conditions = implode("\n", ActivityPermit::defaultConditions());
        }
        if (! $permit->signatory_title) {
            $permit->signatory_title = 'Wakil Rektor Bidang Kemahasiswaan dan Alumni';
        }
        if (! $permit->signatory_name) {
            $permit->signatory_name = 'Nurul Hiron';
        }
        if (! $permit->signatory_nip) {
            $permit->signatory_nip = '197508192021211003';
        }

        return view('admin.permits.letter-editor', compact('permit'));
    }

    /**
     * Update draft of official response letter.
     */
    public function updateLetter(Request $request, ActivityPermit $permit): RedirectResponse
    {
        if (! $request->filled('letter_number')) {
            $request->merge([
                'letter_number' => $permit->letter_number ?: ($permit->permit_number ?: ActivityPermit::generateOfficialLetterNumber()),
            ]);
        }

        $validated = $request->validate([
            'letter_number' => ['required', 'string', 'max:100'],
            'letter_date' => ['required', 'date'],
            'letter_attachment' => ['nullable', 'string', 'max:50'],
            'letter_subject' => ['required', 'string', 'max:100'],
            'letter_recipient' => ['required', 'string', 'max:255'],
            'reference_letter_number' => ['nullable', 'string', 'max:150'],
            'letter_schedule_day_date' => ['required', 'string', 'max:150'],
            'letter_schedule_time' => ['required', 'string', 'max:100'],
            'letter_schedule_place' => ['required', 'string', 'max:255'],
            'letter_conditions' => ['required', 'string', 'max:5000'],
            'signatory_title' => ['required', 'string', 'max:150'],
            'signatory_name' => ['required', 'string', 'max:150'],
            'signatory_nip' => ['required', 'string', 'max:50'],
            'signatory_signature' => ['nullable', 'string'],
            'signatory_signature_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'letter_number.required' => 'Nomor surat resmi wajib diisi.',
            'letter_date.required' => 'Tanggal surat dinas wajib diisi.',
            'letter_subject.required' => 'Perihal surat dinas wajib diisi.',
            'letter_recipient.required' => 'Tujuan surat wajib diisi.',
            'letter_schedule_day_date.required' => 'Hari dan tanggal pelaksanaan wajib diisi.',
            'letter_schedule_time.required' => 'Waktu kegiatan wajib diisi.',
            'letter_schedule_place.required' => 'Tempat kegiatan wajib diisi.',
            'letter_conditions.required' => 'Ketentuan surat dinas wajib diisi.',
            'signatory_title.required' => 'Jabatan penandatangan wajib diisi.',
            'signatory_name.required' => 'Nama pejabat penandatangan wajib diisi.',
            'signatory_nip.required' => 'NIP pejabat penandatangan wajib diisi.',
        ]);

        if ($request->hasFile('signatory_signature_file')) {
            $path = $request->file('signatory_signature_file')->store('signatures', 'public');
            $validated['signatory_signature'] = $path;
        } elseif ($request->has('signatory_signature')) {
            $validated['signatory_signature'] = $request->input('signatory_signature') ?: null;
        }
        unset($validated['signatory_signature_file']);

        $permit->update($validated);

        return redirect()->back()
            ->with('success', 'Draft surat balasan resmi berhasil diperbarui dan disimpan.');
    }

    /**
     * Operator sends official letter draft to Wakil Rektor 3 for signing.
     */
    public function sendToWr3(Request $request, ActivityPermit $permit): RedirectResponse
    {
        if (! $request->filled('letter_number')) {
            $request->merge([
                'letter_number' => $permit->letter_number ?: ($permit->permit_number ?: ActivityPermit::generateOfficialLetterNumber()),
            ]);
        }

        $validated = $request->validate([
            'letter_number' => ['required', 'string', 'max:100'],
            'letter_date' => ['required', 'date'],
            'letter_attachment' => ['nullable', 'string', 'max:50'],
            'letter_subject' => ['required', 'string', 'max:100'],
            'letter_recipient' => ['required', 'string', 'max:255'],
            'reference_letter_number' => ['nullable', 'string', 'max:150'],
            'letter_schedule_day_date' => ['required', 'string', 'max:150'],
            'letter_schedule_time' => ['required', 'string', 'max:100'],
            'letter_schedule_place' => ['required', 'string', 'max:255'],
            'letter_conditions' => ['required', 'string', 'max:5000'],
            'signatory_title' => ['required', 'string', 'max:150'],
            'signatory_name' => ['required', 'string', 'max:150'],
            'signatory_nip' => ['required', 'string', 'max:50'],
            'signatory_signature' => ['nullable', 'string'],
            'signatory_signature_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'letter_number.required' => 'Nomor surat resmi wajib diisi.',
            'letter_date.required' => 'Tanggal surat dinas wajib diisi.',
            'letter_subject.required' => 'Perihal surat dinas wajib diisi.',
            'letter_recipient.required' => 'Tujuan surat wajib diisi.',
            'letter_schedule_day_date.required' => 'Hari dan tanggal pelaksanaan wajib diisi.',
            'letter_schedule_time.required' => 'Waktu kegiatan wajib diisi.',
            'letter_schedule_place.required' => 'Tempat kegiatan wajib diisi.',
            'letter_conditions.required' => 'Ketentuan surat dinas wajib diisi.',
            'signatory_title.required' => 'Jabatan penandatangan wajib diisi.',
            'signatory_name.required' => 'Nama pejabat penandatangan wajib diisi.',
            'signatory_nip.required' => 'NIP pejabat penandatangan wajib diisi.',
        ]);

        if ($request->hasFile('signatory_signature_file')) {
            $path = $request->file('signatory_signature_file')->store('signatures', 'public');
            $validated['signatory_signature'] = $path;
        } elseif ($request->has('signatory_signature')) {
            $validated['signatory_signature'] = $request->input('signatory_signature') ?: null;
        }
        unset($validated['signatory_signature_file']);

        $permit->update(array_merge($validated, [
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT_TO_WR3,
        ]));

        // Notify WR 3 & Admin
        $wr3Users = User::whereIn('role', [User::ROLE_WR3, User::ROLE_ADMIN])->get();
        foreach ($wr3Users as $wr3) {
            AppNotification::create([
                'user_id' => $wr3->id,
                'type' => 'sik_letter_needs_signature',
                'title' => 'Pengajuan TTD Surat Balasan SIK',
                'message' => "Operator Kemahasiswaan mengajukan Surat Balasan Izin Kegiatan '{$permit->title}' ({$permit->organizer_display}) untuk ditandatangani.",
                'data' => [
                    'permit_id' => $permit->id,
                    'letter_number' => $permit->letter_number,
                ],
            ]);
        }

        return redirect()->back()
            ->with('success', 'Draft surat balasan resmi berhasil diajukan ke Wakil Rektor III untuk penandatanganan.');
    }

    /**
     * Wakil Rektor 3 digitally signs the letter and returns it to Operator.
     */
    public function signByWr3(Request $request, ActivityPermit $permit): RedirectResponse
    {
        abort_unless(auth()->user()->canApproveWr3(), 403, 'Hanya Wakil Rektor III atau Administrator yang berwenang menandatangani surat dinas ini.');

        $permitNumber = $permit->permit_number ?: ActivityPermit::generatePermitNumber();

        $updateData = [
            'letter_status' => ActivityPermit::LETTER_STATUS_SIGNED,
            'letter_signed_at' => now(),
            'letter_signed_by' => auth()->id(),
            'letter_wr3_notes' => $request->input('letter_wr3_notes'),
            'permit_number' => $permitNumber,
        ];

        if ($request->hasFile('signatory_signature_file')) {
            $path = $request->file('signatory_signature_file')->store('signatures', 'public');
            $updateData['signatory_signature'] = $path;
        } elseif ($request->filled('signatory_signature')) {
            $updateData['signatory_signature'] = $request->input('signatory_signature');
        }

        // If permit still pending, approve it upon WR 3 signature
        if ($permit->status === ActivityPermit::STATUS_PENDING) {
            $updateData['status'] = ActivityPermit::STATUS_APPROVED;
            $updateData['approved_at'] = now();
            $updateData['reviewed_by'] = auth()->id();
            $updateData['reviewed_at'] = now();
            if (empty($permit->admin_notes)) {
                $updateData['admin_notes'] = 'Surat Izin Kegiatan telah disetujui dan ditandatangani oleh Wakil Rektor Bidang Kemahasiswaan dan Alumni.';
            }
        }

        $permit->update($updateData);

        // Notify Operators
        $operators = User::whereIn('role', [User::ROLE_OPERATOR, User::ROLE_ADMIN])->get();
        foreach ($operators as $op) {
            AppNotification::create([
                'user_id' => $op->id,
                'type' => 'sik_letter_signed_by_wr3',
                'title' => 'Surat Balasan Telah Ditandatangani Warek 3',
                'message' => "Wakil Rektor III telah menandatangani Surat Balasan SIK untuk '{$permit->title}'. Surat telah dikembalikan ke Operator dan siap dikirimkan ke mahasiswa.",
                'data' => [
                    'permit_id' => $permit->id,
                    'letter_number' => $permit->letter_number,
                ],
            ]);
        }

        return redirect()->back()
            ->with('success', 'Surat balasan resmi berhasil ditandatangani oleh Wakil Rektor III dan dikembalikan ke Operator Kemahasiswaan.');
    }

    /**
     * Wakil Rektor 3 returns the letter to Operator for revision with notes.
     */
    public function returnRevision(Request $request, ActivityPermit $permit): RedirectResponse
    {
        abort_unless(auth()->user()->canApproveWr3(), 403, 'Hanya Wakil Rektor III atau Administrator yang berwenang mengembalikan surat untuk revisi.');

        $validated = $request->validate([
            'letter_wr3_notes' => ['required', 'string', 'max:1000'],
        ]);

        $permit->update([
            'letter_status' => ActivityPermit::LETTER_STATUS_REVISION,
            'letter_wr3_notes' => $validated['letter_wr3_notes'],
        ]);

        // Notify Operators
        $operators = User::whereIn('role', [User::ROLE_OPERATOR, User::ROLE_ADMIN])->get();
        foreach ($operators as $op) {
            AppNotification::create([
                'user_id' => $op->id,
                'type' => 'sik_letter_revision_requested',
                'title' => 'Catatan Revisi Surat Balasan dari Warek 3',
                'message' => "Wakil Rektor III mengembalikan Surat Balasan SIK '{$permit->title}' untuk direvisi: {$validated['letter_wr3_notes']}",
                'data' => [
                    'permit_id' => $permit->id,
                    'letter_number' => $permit->letter_number,
                    'notes' => $validated['letter_wr3_notes'],
                ],
            ]);
        }

        return redirect()->back()
            ->with('warning', 'Surat balasan berhasil dikembalikan ke Operator Kemahasiswaan dengan catatan revisi.');
    }

    /**
     * Recall letter back to Operator Draft (if not yet signed).
     */
    public function recallToDraft(ActivityPermit $permit): RedirectResponse
    {
        if ($permit->isLetterSent()) {
            return redirect()->back()->with('error', 'Surat balasan yang sudah terkirim ke mahasiswa tidak dapat ditarik ke draft.');
        }

        $permit->update([
            'letter_status' => ActivityPermit::LETTER_STATUS_DRAFT,
        ]);

        return redirect()->back()
            ->with('info', 'Status surat balasan ditarik kembali menjadi Draft Operator.');
    }

    /**
     * Send official response letter directly to student/applicant.
     */
    public function sendLetter(Request $request, ActivityPermit $permit): RedirectResponse
    {
        if (! $request->filled('letter_number')) {
            $request->merge([
                'letter_number' => $permit->letter_number ?: ($permit->permit_number ?: ActivityPermit::generateOfficialLetterNumber()),
            ]);
        }

        $validated = $request->validate([
            'letter_number' => ['required', 'string', 'max:100'],
            'letter_date' => ['required', 'date'],
            'letter_attachment' => ['nullable', 'string', 'max:50'],
            'letter_subject' => ['required', 'string', 'max:100'],
            'letter_recipient' => ['required', 'string', 'max:255'],
            'reference_letter_number' => ['nullable', 'string', 'max:150'],
            'letter_schedule_day_date' => ['required', 'string', 'max:150'],
            'letter_schedule_time' => ['required', 'string', 'max:100'],
            'letter_schedule_place' => ['required', 'string', 'max:255'],
            'letter_conditions' => ['required', 'string', 'max:5000'],
            'signatory_title' => ['required', 'string', 'max:150'],
            'signatory_name' => ['required', 'string', 'max:150'],
            'signatory_nip' => ['required', 'string', 'max:50'],
            'signatory_signature' => ['nullable', 'string'],
            'signatory_signature_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'letter_number.required' => 'Nomor surat resmi wajib diisi.',
            'letter_date.required' => 'Tanggal surat dinas wajib diisi.',
            'letter_subject.required' => 'Perihal surat dinas wajib diisi.',
            'letter_recipient.required' => 'Tujuan surat wajib diisi.',
            'letter_schedule_day_date.required' => 'Hari dan tanggal pelaksanaan wajib diisi.',
            'letter_schedule_time.required' => 'Waktu kegiatan wajib diisi.',
            'letter_schedule_place.required' => 'Tempat kegiatan wajib diisi.',
            'letter_conditions.required' => 'Ketentuan surat dinas wajib diisi.',
            'signatory_title.required' => 'Jabatan penandatangan wajib diisi.',
            'signatory_name.required' => 'Nama pejabat penandatangan wajib diisi.',
            'signatory_nip.required' => 'NIP pejabat penandatangan wajib diisi.',
        ]);

        if ($request->hasFile('signatory_signature_file')) {
            $path = $request->file('signatory_signature_file')->store('signatures', 'public');
            $validated['signatory_signature'] = $path;
        } elseif ($request->has('signatory_signature')) {
            $validated['signatory_signature'] = $request->input('signatory_signature') ?: null;
        }
        unset($validated['signatory_signature_file']);

        $permitNumber = $permit->permit_number ?: ActivityPermit::generatePermitNumber();

        $updateData = array_merge($validated, [
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT,
            'letter_sent_at' => now(),
            'permit_number' => $permitNumber,
        ]);

        if ($permit->status === ActivityPermit::STATUS_PENDING) {
            $updateData['status'] = ActivityPermit::STATUS_APPROVED;
            $updateData['approved_at'] = now();
            $updateData['reviewed_by'] = auth()->id();
            $updateData['reviewed_at'] = now();
            if (empty($permit->admin_notes)) {
                $updateData['admin_notes'] = 'Permohonan SIK disetujui dan Surat Balasan Resmi telah diterbitkan oleh Wakil Rektor Bidang Kemahasiswaan dan Alumni.';
            }
        }

        $permit->update($updateData);

        if ($permit->user_id) {
            AppNotification::create([
                'user_id' => $permit->user_id,
                'type' => 'sik_official_letter_sent',
                'title' => 'Surat Balasan Izin Kegiatan Telah Diterbitkan',
                'message' => "Surat balasan resmi Nomor {$permit->letter_number} untuk kegiatan '{$permit->title}' telah diterbitkan dan dapat langsung diunduh/dicetak.",
                'data' => [
                    'permit_id' => $permit->id,
                    'letter_number' => $permit->letter_number,
                ],
            ]);
        }

        return redirect()->route('admin.permits.show', $permit->id)
            ->with('success', "Surat balasan resmi berhasil dikirimkan langsung kepada mahasiswa. Nomor Surat: {$permit->letter_number}.");
    }

    /**
     * Print official response letter (Format Surat Dinas Resmi).
     */
    public function printOfficialLetter(ActivityPermit $permit): View
    {
        $permit->load(['ukm.category', 'ukm.leader', 'user', 'activity', 'reviewer']);

        return view('admin.permits.official-letter-print', compact('permit'));
    }

    /**
     * Direct PDF download for official response letter.
     */
    public function downloadPdf(ActivityPermit $permit): View
    {
        $permit->load(['ukm.category', 'ukm.leader', 'user', 'activity', 'reviewer']);
        request()->merge(['download' => 'pdf']);

        return view('admin.permits.official-letter-print', compact('permit'));
    }

    /**
     * Download official response letter as .docx Word document.
     */
    public function downloadDocx(Request $request, ActivityPermit $permit, SikDocxService $docxService): BinaryFileResponse|RedirectResponse
    {
        try {
            $overrides = [];
            if ($request->filled('letter_number')) {
                $overrides['nomor_urut'] = preg_replace('/\/.*$/', '', (string) $request->input('letter_number'));
            }
            if ($request->filled('letter_date')) {
                $overrides['tanggal_surat'] = (string) $request->input('letter_date');
            }
            if ($request->filled('date_mode')) {
                $overrides['date_mode'] = (string) $request->input('date_mode');
            }
            if ($request->filled('letter_attachment')) {
                $overrides['lampiran'] = (string) $request->input('letter_attachment');
            }
            if ($request->filled('letter_subject')) {
                $overrides['perihal'] = (string) $request->input('letter_subject');
            }
            if ($request->filled('letter_recipient')) {
                $overrides['penerima'] = trim(preg_replace('/\s*di Universitas Siliwangi\s*$/i', '', (string) $request->input('letter_recipient')));
            }
            if ($request->filled('reference_letter_number')) {
                $overrides['no_surat_pemohon'] = (string) $request->input('reference_letter_number');
            }
            if ($request->filled('letter_schedule_day_date')) {
                $overrides['hari_tanggal'] = (string) $request->input('letter_schedule_day_date');
            }
            if ($request->filled('letter_schedule_time')) {
                $overrides['waktu'] = (string) $request->input('letter_schedule_time');
            }
            if ($request->filled('letter_schedule_place')) {
                $overrides['tempat'] = (string) $request->input('letter_schedule_place');
            }
            if ($request->filled('pendanaan')) {
                $overrides['pendanaan'] = (string) $request->input('pendanaan');
            }
            if ($request->filled('letter_conditions')) {
                $lines = preg_split('/\r\n|\r|\n/', trim((string) $request->input('letter_conditions')));
                $cleaned = [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line !== '') {
                        $line = preg_replace('/^\d+[\.\)]\s*/', '', $line);
                        $cleaned[] = $line;
                    }
                }
                if (! empty($cleaned)) {
                    $overrides['ketentuan'] = $cleaned;
                }
            }
            if ($request->filled('signatory_name')) {
                $overrides['nama_pejabat'] = (string) $request->input('signatory_name');
            }
            if ($request->filled('signatory_nip')) {
                $overrides['nip_pejabat'] = (string) $request->input('signatory_nip');
            }

            $payload = $docxService->buildPayloadFromPermit($permit, $overrides);
            $filePath = $docxService->generateDocx($payload);

            $cleanKegiatan = Str::slug($permit->title, '_');
            $cleanTanggal = date('d_F_Y', strtotime($payload['tanggal_surat'] ?? now()->format('Y-m-d')));
            $fileName = "Format_SIK_{$cleanKegiatan}_{$cleanTanggal}.docx";

            return response()->download($filePath, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengunduh file .docx: '.$e->getMessage());
        }
    }
}
