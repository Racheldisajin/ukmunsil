<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\AppNotification;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /**
     * Display activities & proker management page with Lomba / Non-Lomba filter.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus atau pemegang akses UKM.');
        }

        $canUploadActivity = $user->canUploadActivity($ukm);
        $periods = Period::orderByDesc('start_year')->get();
        $programType = $request->query('program_type', 'all');

        $query = $ukm->activities()->with(['period', 'photos', 'validator', 'creator', 'latestFundingProposal']);

        if ($programType === Activity::PROGRAM_TYPE_LOMBA) {
            $query->where(function ($q) {
                $q->where('program_type', Activity::PROGRAM_TYPE_LOMBA)
                    ->orWhereIn('category', [Activity::CATEGORY_LOMBA, Activity::CATEGORY_PELAKSANAAN_LOMBA]);
            });
        } elseif ($programType === Activity::PROGRAM_TYPE_NON_LOMBA) {
            $query->where('program_type', '!=', Activity::PROGRAM_TYPE_LOMBA)
                ->whereNotIn('category', [Activity::CATEGORY_LOMBA, Activity::CATEGORY_PELAKSANAAN_LOMBA]);
        }

        $activities = $query->orderByDesc('event_date')->orderByDesc('id')->paginate(10)->withQueryString();
        $impactOptions = Activity::IMPACT_OPTIONS;

        return view('mahasiswa.activities', compact(
            'ukm',
            'periods',
            'activities',
            'canUploadActivity',
            'programType',
            'impactOptions'
        ));
    }

    /**
     * Store a new proker/activity (optionally submitting integrated funding proposal).
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        $rules = [
            'title' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'in:'.implode(',', array_keys(Activity::CATEGORY_OPTIONS))],
            'program_type' => ['nullable', 'string', 'in:lomba,non_lomba'],
            'period_id' => ['nullable', 'exists:periods,id'],
            'description' => ['nullable', 'string'],
            'impact_categories' => ['required', 'array', 'min:1'],
            'impact_categories.*' => ['string', 'in:ekonomi,sosial,lingkungan,kurikulum'],
            'impact_description' => ['required', 'string', 'min:5', 'max:2000'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'is_paid' => ['nullable', 'boolean'],
            'is_trending_event' => ['nullable', 'boolean'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'achievement_title' => ['nullable', 'string', 'max:200'],
            'achievement_level' => ['nullable', 'string', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'evidence_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            'request_funding' => ['nullable', 'boolean'],
        ];

        if ($request->boolean('request_funding')) {
            $rules['amount_requested'] = ['required', 'numeric', 'min:100000', 'max:100000000'];
            $rules['funding_description'] = ['nullable', 'string', 'max:2000'];
            $rules['proposal_file'] = ['nullable', 'file', 'mimes:pdf,xls,xlsx,doc,docx', 'max:15360'];
            $rules['rab_file'] = ['nullable', 'file', 'mimes:pdf,xls,xlsx,doc,docx', 'max:15360'];
        }

        $validated = $request->validate($rules, [
            'impact_categories.required' => 'Pilih minimal 1 capaian dampak program (Ekonomi, Sosial, Lingkungan, atau Kurikulum).',
            'impact_description.required' => 'Deskripsi capaian dampak program wajib diisi.',
        ]);

        $category = $validated['category'] ?? Activity::CATEGORY_LAINNYA;
        $programType = $validated['program_type']
            ?? (in_array($category, [Activity::CATEGORY_LOMBA, Activity::CATEGORY_PELAKSANAAN_LOMBA], true)
                ? Activity::PROGRAM_TYPE_LOMBA
                : Activity::PROGRAM_TYPE_NON_LOMBA);

        $isPaid = $request->boolean('is_paid');

        $activityData = [
            'ukm_id' => $ukm->id,
            'period_id' => $validated['period_id'] ?? Period::where('is_active', true)->value('id'),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::random(5),
            'category' => $category,
            'program_type' => $programType,
            'description' => $validated['description'] ?? null,
            'impact_categories' => array_values(array_unique($validated['impact_categories'])),
            'impact_description' => $validated['impact_description'],
            'location' => $validated['location'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'status' => $validated['status'],
            'validation_status' => Activity::VALIDATION_PENDING_PEMBINA,
            'created_by' => $user->id,
            'is_paid' => $isPaid,
            'is_trending_event' => $request->boolean('is_trending_event'),
            'ticket_price' => $isPaid ? (int) ($validated['ticket_price'] ?? 0) : 0,
            'ticket_url' => null,
            'achievement_title' => $validated['achievement_title'] ?? null,
            'achievement_level' => $validated['achievement_level'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $activityData['image'] = $request->file('image')->store('activities', 'public');
        }

        if ($request->hasFile('evidence_file')) {
            $activityData['evidence_file'] = $request->file('evidence_file')->store('activity_evidence', 'public');
        }

        $proposal = null;

        DB::transaction(function () use ($activityData, $request, $validated, $ukm, $user, &$proposal): void {
            $activity = Activity::create($activityData);

            if ($request->boolean('request_funding')) {
                $proposalFilePath = $request->hasFile('proposal_file')
                    ? $request->file('proposal_file')->store('funding_proposals/'.$ukm->slug, 'public')
                    : null;
                $rabFilePath = $request->hasFile('rab_file')
                    ? $request->file('rab_file')->store('funding_proposals/'.$ukm->slug, 'public')
                    : null;

                $proposal = FundingProposal::create([
                    'ukm_id' => $ukm->id,
                    'user_id' => $user->id,
                    'period_id' => $activity->period_id,
                    'activity_id' => $activity->id,
                    'title' => 'RAB Proker: '.$activity->title,
                    'description' => $validated['funding_description'] ?? ($activity->description ?: $activity->impact_description),
                    'amount_requested' => (int) $validated['amount_requested'],
                    'proposal_file' => $proposalFilePath ?? $rabFilePath,
                    'rab_file' => $rabFilePath ?? $proposalFilePath,
                    'status' => FundingProposal::STATUS_SUBMITTED,
                ]);
            }
        });

        // Notify Pembina to validate proker (and funding if submitted)
        $advisors = $ukm->advisors()->get();
        if ($ukm->advisor && ! $advisors->contains('id', $ukm->advisor_id)) {
            $advisors->push($ukm->advisor);
        }

        foreach ($advisors as $advisor) {
            AppNotification::send(
                $advisor->id,
                $proposal ? 'Usulan Proker & Dana Baru' : 'Usulan Proker Menunggu Validasi Pembina',
                "{$ukm->name} mendaftarkan proker '{$activityData['title']}' yang memerlukan validasi Pembina.",
                'proker_submission',
                route('dosen.prokers.index')
            );
        }

        $msg = $proposal
            ? 'Program kerja dan pengajuan dana berhasil didaftarkan untuk divalidasi Dosen Pembina.'
            : 'Program kerja berhasil didaftarkan dan menunggu validasi Dosen Pembina.';

        return back()->with('success', $msg);
    }

    /**
     * Update an activity / proker (blocked if validated & locked by Pembina).
     */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $activity->ukm_id !== $ukm->id || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        if ($activity->isLockedByPembina() || ($activity->creator && $activity->creator->isLecturer())) {
            abort(403, 'Rancangan proker ini telah dikunci/dirancang oleh Dosen Pembina sehingga tidak dapat diubah oleh pengurus.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'in:'.implode(',', array_keys(Activity::CATEGORY_OPTIONS))],
            'program_type' => ['nullable', 'string', 'in:lomba,non_lomba'],
            'period_id' => ['nullable', 'exists:periods,id'],
            'description' => ['nullable', 'string'],
            'impact_categories' => ['required', 'array', 'min:1'],
            'impact_categories.*' => ['string', 'in:ekonomi,sosial,lingkungan,kurikulum'],
            'impact_description' => ['required', 'string', 'min:5', 'max:2000'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'is_paid' => ['nullable', 'boolean'],
            'is_trending_event' => ['nullable', 'boolean'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'achievement_title' => ['nullable', 'string', 'max:200'],
            'achievement_level' => ['nullable', 'string', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'evidence_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
        ], [
            'impact_categories.required' => 'Pilih minimal 1 capaian dampak program.',
            'impact_description.required' => 'Deskripsi capaian dampak program wajib diisi.',
        ]);

        $category = $validated['category'] ?? $activity->category ?? Activity::CATEGORY_LAINNYA;
        $programType = $validated['program_type']
            ?? (in_array($category, [Activity::CATEGORY_LOMBA, Activity::CATEGORY_PELAKSANAAN_LOMBA], true)
                ? Activity::PROGRAM_TYPE_LOMBA
                : Activity::PROGRAM_TYPE_NON_LOMBA);

        $isPaid = $request->boolean('is_paid');

        $updates = [
            'title' => $validated['title'],
            'category' => $category,
            'program_type' => $programType,
            'period_id' => $validated['period_id'] ?? $activity->period_id,
            'description' => $validated['description'] ?? null,
            'impact_categories' => array_values(array_unique($validated['impact_categories'])),
            'impact_description' => $validated['impact_description'],
            'location' => $validated['location'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'status' => $validated['status'],
            'validation_status' => Activity::VALIDATION_PENDING_PEMBINA,
            'is_paid' => $isPaid,
            'is_trending_event' => $request->boolean('is_trending_event'),
            'ticket_price' => $isPaid ? (int) ($validated['ticket_price'] ?? 0) : 0,
            'ticket_url' => null,
            'achievement_title' => $validated['achievement_title'] ?? null,
            'achievement_level' => $validated['achievement_level'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $updates['image'] = $request->file('image')->store('activities', 'public');
        }

        if ($request->hasFile('evidence_file')) {
            $updates['evidence_file'] = $request->file('evidence_file')->store('activity_evidence', 'public');
        }

        $activity->update($updates);

        return back()->with('success', 'Data program kerja berhasil diperbarui dan diajukan untuk validasi Pembina.');
    }

    /**
     * Delete an unvalidated draft proker (blocked once validated or designed by Pembina).
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $activity->ukm_id !== $ukm->id || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        if ($activity->isLockedByPembina() || ($activity->creator && $activity->creator->isLecturer())) {
            abort(403, 'Proker yang sudah divalidasi atau dirancang oleh Dosen Pembina tidak boleh dihapus oleh pengurus UKM.');
        }

        $activity->delete();

        return back()->with('success', 'Draft kegiatan berhasil dihapus.');
    }

    /**
     * Store a new version of documentation photos for an activity (Item 7: append versions only).
     */
    public function storePhotos(Request $request, Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $activity->ukm_id !== $ukm->id || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
            'version_note' => ['nullable', 'string', 'max:180'],
        ], [
            'photos.required' => 'Pilih minimal satu foto dokumentasi kegiatan.',
            'photos.max' => 'Maksimal 10 foto dalam sekali unggah.',
            'photos.*.image' => 'Berkas harus berupa gambar.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        $nextVersion = ((int) $activity->photos()->max('version')) + 1;
        $uploadedCount = 0;

        foreach ($request->file('photos') as $photoFile) {
            $path = $photoFile->store('activity_photos', 'public');
            $activity->photos()->create([
                'photo_path' => $path,
                'caption' => $request->input('caption'),
                'version' => $nextVersion,
                'version_note' => $request->input('version_note') ?: "Versi {$nextVersion}",
                'uploaded_by' => $user->id,
                'order' => $activity->photos()->count(),
            ]);
            $uploadedCount++;
        }

        return back()->with('success', "Berhasil mengunggah {$uploadedCount} foto dokumentasi (Versi {$nextVersion}).");
    }

    /**
     * Pengurus is NOT allowed to delete documentation photos (Item 7: only Pembina can delete).
     */
    public function destroyPhoto(Activity $activity, ActivityPhoto $photo): RedirectResponse
    {
        abort(403, 'Pengurus UKM tidak diperbolehkan menghapus dokumentasi kegiatan. Anda dapat menambahkan versi dokumentasi baru, sedangkan penghapusan hanya dapat dilakukan oleh Dosen Pembina.');
    }
}
