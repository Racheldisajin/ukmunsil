<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\AppNotification;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use App\Services\SikDocxService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActivityPermitController extends Controller
{
    /**
     * Display list of SIK (Surat Izin Kegiatan) for the UKM or student applicant.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $query = ActivityPermit::with(['ukm', 'user', 'activity', 'reviewer']);

        if ($ukm) {
            $query->where(function ($q) use ($user, $ukm) {
                $q->where('ukm_id', $ukm->id)
                    ->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('type') && in_array($request->type, [ActivityPermit::TYPE_INTERNAL, ActivityPermit::TYPE_EXTERNAL])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && in_array($request->status, [
            ActivityPermit::STATUS_PENDING,
            ActivityPermit::STATUS_APPROVED,
            ActivityPermit::STATUS_REJECTED,
            ActivityPermit::STATUS_COMPLETED,
            ActivityPermit::STATUS_CANCELLED,
        ])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('permit_number', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('person_in_charge_name', 'like', "%{$search}%")
                    ->orWhere('organizer_name', 'like', "%{$search}%");
            });
        }

        $permits = $query->latest()->paginate(10)->withQueryString();

        $statsQuery = ActivityPermit::query();
        if ($ukm) {
            $statsQuery->where(function ($q) use ($user, $ukm) {
                $q->where('ukm_id', $ukm->id)
                    ->orWhere('user_id', $user->id);
            });
        } else {
            $statsQuery->where('user_id', $user->id);
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'pending' => (clone $statsQuery)->where('status', ActivityPermit::STATUS_PENDING)->count(),
            'approved' => (clone $statsQuery)->where('status', ActivityPermit::STATUS_APPROVED)->count(),
            'internal' => (clone $statsQuery)->where('type', ActivityPermit::TYPE_INTERNAL)->count(),
            'external' => (clone $statsQuery)->where('type', ActivityPermit::TYPE_EXTERNAL)->count(),
        ];

        return view('mahasiswa.permits.index', compact('ukm', 'permits', 'stats'));
    }

    /**
     * Show form to submit new SIK.
     */
    public function create(Request $request): View
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $upcomingActivities = $ukm
            ? Activity::where('ukm_id', $ukm->id)
                ->where('end_date', '>=', now()->startOfDay())
                ->orderBy('start_date')
                ->get()
            : collect();

        $defaultType = $request->query('type', ActivityPermit::TYPE_INTERNAL);

        return view('mahasiswa.permits.create', compact('ukm', 'upcomingActivities', 'defaultType'));
    }

    /**
     * Store new SIK submission.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $representedUkm = $user->activeRepresentedUkm();

        $validated = $request->validate([
            'organizer_type' => ['nullable', 'in:my_ukm,ukm,non_ukm,kepanitiaan,ormawa_lain'],
            'ukm_id' => ['nullable', 'exists:ukms,id'],
            'organizer_name' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:internal,external'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'activity_id' => ['nullable', 'exists:activities,id'],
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
            'reference_letter_number' => ['nullable', 'string', 'max:150'],
            'proposal_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'cover_letter_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'external_invitation_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        $proposalPath = null;
        if ($request->hasFile('proposal_file')) {
            $proposalPath = $request->file('proposal_file')->store('permits/proposals', 'public');
        }

        $coverLetterPath = null;
        if ($request->hasFile('cover_letter_file')) {
            $coverLetterPath = $request->file('cover_letter_file')->store('permits/letters', 'public');
        }

        $externalInvitationPath = null;
        if ($request->hasFile('external_invitation_file')) {
            $externalInvitationPath = $request->file('external_invitation_file')->store('permits/invitations', 'public');
        }

        $activePeriod = Period::where('is_active', true)->first();

        $ukmId = null;
        $organizerName = null;
        $organizerType = $validated['organizer_type'] ?? ($representedUkm ? 'my_ukm' : 'non_ukm');

        if ($organizerType === 'my_ukm' && $representedUkm) {
            $ukmId = $representedUkm->id;
            $organizerName = $representedUkm->name;
            $organizerType = ActivityPermit::ORGANIZER_UKM;
        } elseif ($organizerType === 'ukm' && ! empty($validated['ukm_id'])) {
            $selectedUkm = Ukm::find($validated['ukm_id']);
            $ukmId = $selectedUkm?->id;
            $organizerName = $selectedUkm?->name;
            $organizerType = ActivityPermit::ORGANIZER_UKM;
        } else {
            $ukmId = null;
            $organizerName = $validated['organizer_name'] ?? ($representedUkm?->name ?? 'Non-UKM / Lembaga Mahasiswa');
        }

        $referenceNumber = $request->filled('reference_letter_number')
            ? $request->reference_letter_number
            : ActivityPermit::generateReferenceLetterNumber($ukmId);

        $permit = ActivityPermit::create([
            'ukm_id' => $ukmId,
            'organizer_name' => $organizerName,
            'organizer_type' => $organizerType,
            'period_id' => $activePeriod?->id,
            'user_id' => $user->id,
            'activity_id' => $validated['activity_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'participant_count' => $validated['participant_count'],
            'target_audience' => $validated['target_audience'] ?? null,
            'person_in_charge_name' => $validated['person_in_charge_name'],
            'person_in_charge_nim' => $validated['person_in_charge_nim'] ?? null,
            'person_in_charge_phone' => $validated['person_in_charge_phone'],
            'approver_title' => $validated['approver_title'] ?? null,
            'approver_name' => $validated['approver_name'] ?? null,
            'approver_nim' => $validated['approver_nim'] ?? null,
            'reference_letter_number' => $referenceNumber,
            'proposal_file' => $proposalPath,
            'cover_letter_file' => $coverLetterPath,
            'external_invitation_file' => $externalInvitationPath,
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        // Send notification to Kemahasiswaan administrators
        $admins = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])->get();
        $organizerText = $permit->organizer_display;
        foreach ($admins as $admin) {
            AppNotification::create([
                'user_id' => $admin->id,
                'type' => 'sik_submission',
                'title' => 'Permohonan SIK Baru',
                'message' => "Pengajuan SIK {$permit->getTypeBadge()['label']}: '{$permit->title}' dari {$organizerText} menunggu peninjauan.",
                'data' => [
                    'permit_id' => $permit->id,
                    'ukm_id' => $permit->ukm_id,
                    'type' => $permit->type,
                ],
            ]);
        }

        return redirect()->route('mahasiswa.permits.show', $permit->id)
            ->with('success', 'Permohonan SIK berhasil diajukan dan sedang menunggu peninjauan dari Biro Kemahasiswaan.');
    }

    /**
     * Show detail of an SIK.
     */
    public function show(ActivityPermit $permit): View|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Anda tidak memiliki hak akses untuk melihat permohonan SIK ini.');
        }

        $permit->load(['ukm', 'user', 'activity', 'reviewer']);

        return view('mahasiswa.permits.show', compact('ukm', 'permit'));
    }

    /**
     * Cancel a pending SIK.
     */
    public function cancel(ActivityPermit $permit): RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Akses ditolak.');
        }

        if (! $permit->isPending()) {
            return redirect()->route('mahasiswa.permits.show', $permit->id)
                ->with('error', 'Hanya permohonan SIK yang masih berstatus menunggu peninjauan yang dapat dibatalkan.');
        }

        $permit->update([
            'status' => ActivityPermit::STATUS_CANCELLED,
            'admin_notes' => 'Dibatalkan oleh pihak pemohon/penyelenggara pada '.now()->translatedFormat('d F Y H:i'),
        ]);

        return redirect()->route('mahasiswa.permits.index')
            ->with('success', 'Permohonan SIK berhasil dibatalkan.');
    }

    /**
     * Printable view of official SIK.
     */
    public function printSlip(ActivityPermit $permit): View|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Akses ditolak.');
        }

        $permit->load(['ukm', 'user', 'activity', 'reviewer']);

        return view('mahasiswa.permits.print', compact('ukm', 'permit'));
    }

    /**
     * Printable view of official Kemahasiswaan response letter (Surat Balasan Dinas dari WR 3).
     */
    public function printOfficialLetter(ActivityPermit $permit): View|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Akses ditolak.');
        }

        if (! $permit->isLetterSent() && ! $permit->isApproved()) {
            return redirect()->route('mahasiswa.permits.show', $permit->id)
                ->with('error', 'Surat balasan resmi dari Kemahasiswaan belum diterbitkan untuk permohonan ini.');
        }

        $permit->load(['ukm', 'user', 'activity', 'reviewer']);

        return view('admin.permits.official-letter-print', compact('permit'));
    }

    /**
     * Direct PDF download for official response letter (Mahasiswa).
     */
    public function downloadPdf(ActivityPermit $permit): View|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Akses ditolak.');
        }

        if (! $permit->isLetterSent() && ! $permit->isApproved()) {
            return redirect()->route('mahasiswa.permits.show', $permit->id)
                ->with('error', 'Surat balasan resmi dari Kemahasiswaan belum diterbitkan untuk permohonan ini.');
        }

        $permit->load(['ukm', 'user', 'activity', 'reviewer']);
        request()->merge(['download' => 'pdf']);

        return view('admin.permits.official-letter-print', compact('permit'));
    }

    /**
     * Printable view of student / UKM request letter (Surat Permohonan dari Mahasiswa ke Kemahasiswaan).
     */
    public function printRequestLetter(ActivityPermit $permit): View|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Akses ditolak.');
        }

        $permit->load(['ukm.category', 'ukm.leader', 'user', 'activity']);

        return view('mahasiswa.permits.request-letter-print', compact('ukm', 'permit'));
    }

    /**
     * Update manual signatures / approver details for the student request letter.
     */
    public function updateRequestLetter(Request $request, ActivityPermit $permit): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id) || $user->isAdmin();

        if (! $canAccess) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
            }

            return redirect()->route('mahasiswa.permits.index')->with('error', 'Akses ditolak.');
        }

        $validated = $request->validate([
            'reference_letter_number' => ['nullable', 'string', 'max:150'],
            'letter_schedule_day_date' => ['nullable', 'string', 'max:255'],
            'approver_title' => ['nullable', 'string', 'max:255'],
            'approver_name' => ['nullable', 'string', 'max:255'],
            'approver_nim' => ['nullable', 'string', 'max:50'],
            'person_in_charge_name' => ['nullable', 'string', 'max:255'],
            'person_in_charge_nim' => ['nullable', 'string', 'max:50'],
            'approver_signature' => ['nullable', 'string'],
            'approver_signature_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'pic_signature' => ['nullable', 'string'],
            'pic_signature_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('approver_signature_file')) {
            $path = $request->file('approver_signature_file')->store('signatures', 'public');
            $validated['approver_signature'] = $path;
        } elseif ($request->has('approver_signature')) {
            $validated['approver_signature'] = $request->input('approver_signature') ?: null;
        }
        unset($validated['approver_signature_file']);

        if ($request->hasFile('pic_signature_file')) {
            $path = $request->file('pic_signature_file')->store('signatures', 'public');
            $validated['pic_signature'] = $path;
        } elseif ($request->has('pic_signature')) {
            $validated['pic_signature'] = $request->input('pic_signature') ?: null;
        }
        unset($validated['pic_signature_file']);

        $permit->update(array_filter($validated, fn ($val, $key) => in_array($key, ['approver_signature', 'pic_signature']) ? true : ! is_null($val), ARRAY_FILTER_USE_BOTH));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data surat permohonan berhasil disimpan.',
                'data' => [
                    'reference_letter_number' => $permit->reference_letter_number,
                    'letter_schedule_day_date' => $permit->formatted_schedule_day_date,
                    'approver_title' => $permit->approver_title_display,
                    'approver_name' => $permit->approver_name_display,
                    'approver_nim' => $permit->approver_nim_display,
                    'person_in_charge_name' => $permit->person_in_charge_name,
                    'person_in_charge_nim' => $permit->person_in_charge_nim,
                    'approver_signature_url' => $permit->approver_signature_url,
                    'pic_signature_url' => $permit->pic_signature_url,
                ],
            ]);
        }

        return back()->with('success', 'Data surat permohonan berhasil diperbarui.');
    }

    /**
     * Download official response letter as .docx Word document for student.
     */
    public function downloadDocx(ActivityPermit $permit, SikDocxService $docxService): BinaryFileResponse|RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $ukm = $user->activeRepresentedUkm();

        $canAccess = ($permit->user_id === $user->id) || ($ukm && $permit->ukm_id === $ukm->id);

        if (! $canAccess) {
            return redirect()->route('mahasiswa.permits.index')
                ->with('error', 'Akses ditolak.');
        }

        if (! $permit->isLetterSent() && ! $permit->isApproved()) {
            return redirect()->route('mahasiswa.permits.show', $permit->id)
                ->with('error', 'Surat balasan resmi dari Kemahasiswaan belum diterbitkan untuk permohonan ini.');
        }

        try {
            $payload = $docxService->buildPayloadFromPermit($permit);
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
