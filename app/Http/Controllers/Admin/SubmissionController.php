<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    /**
     * List submissions for validation.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', Ukm::STATUS_APPROVED_BY_LECTURER);

        $query = Ukm::with(['category', 'leader', 'advisor'])->withCount(['members', 'activities']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $submissions = $query->latest('updated_at')->paginate(10)->withQueryString();

        $counts = [
            'pending_admin' => Ukm::where('status', Ukm::STATUS_APPROVED_BY_LECTURER)->count(),
            'pending_lecturer' => Ukm::where('status', Ukm::STATUS_SUBMITTED_TO_LECTURER)->count(),
            'revision_required' => Ukm::where('status', Ukm::STATUS_REVISION_REQUIRED)->count(),
            'published' => Ukm::where('status', Ukm::STATUS_PUBLISHED)->count(),
            'draft' => Ukm::where('status', Ukm::STATUS_DRAFT)->count(),
            'all' => Ukm::count(),
        ];

        return view('admin.submissions.index', compact('submissions', 'status', 'counts'));
    }

    /**
     * Show detail of submission for final inspection.
     */
    public function show(Ukm $ukm): View
    {
        $ukm->load(['category', 'leader', 'advisor', 'advisors']);

        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();

        $members = $ukm->members()
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->orderBy('level')
            ->orderBy('order')
            ->get();

        $activities = $ukm->activities()->latest('event_date')->take(10)->get();
        $logs = $ukm->approvalLogs()->with('user')->get();

        $documents = $ukm->documents()->with('user')->latest()->get();

        $groupedDocuments = [
            'sk' => $documents->where('category', UkmDocument::CATEGORY_SK_KEPENGURUSAN),
            'ad_art' => $documents->where('category', UkmDocument::CATEGORY_AD_ART),
            'proposal' => $documents->where('category', UkmDocument::CATEGORY_PROPOSAL),
            'pengesahan' => $documents->where('category', UkmDocument::CATEGORY_LEMBAR_PENGESAHAN),
            'surat_pengantar' => $documents->where('category', UkmDocument::CATEGORY_SURAT_PENGANTAR),
            'lpj' => $documents->where('category', UkmDocument::CATEGORY_LAPORAN_KEGIATAN),
            'others' => $documents->whereNotIn('category', [
                UkmDocument::CATEGORY_SK_KEPENGURUSAN,
                UkmDocument::CATEGORY_AD_ART,
                UkmDocument::CATEGORY_PROPOSAL,
                UkmDocument::CATEGORY_LEMBAR_PENGESAHAN,
                UkmDocument::CATEGORY_SURAT_PENGANTAR,
                UkmDocument::CATEGORY_LAPORAN_KEGIATAN,
            ]),
        ];

        // Gather all supervising advisors (Multi-Pembina support)
        $allAdvisors = $ukm->advisors->isNotEmpty()
            ? $ukm->advisors
            : ($ukm->advisor ? collect([$ukm->advisor]) : collect());

        return view('admin.submissions.show', compact(
            'ukm',
            'activePeriod',
            'members',
            'activities',
            'logs',
            'documents',
            'groupedDocuments',
            'allAdvisors'
        ));
    }

    /**
     * Validate and publish UKM profile to public web.
     */
    public function publish(Request $request, Ukm $ukm): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $notes = $request->input('notes') ?? 'Data profil dan struktur organisasi UKM telah divalidasi dan disetujui untuk dipublikasikan.';

        DB::transaction(function () use ($ukm, $user, $notes) {
            $fromStatus = $ukm->status;

            $ukm->update([
                'status' => Ukm::STATUS_PUBLISHED,
                'admin_notes' => $notes,
                'published_at' => now(),
            ]);

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => Ukm::STATUS_PUBLISHED,
                'action' => 'admin_publish',
                'notes' => $notes,
            ]);

            if ($ukm->leader_id) {
                AppNotification::send(
                    $ukm->leader_id,
                    'Profil UKM Resmi Dipublikasikan!',
                    "Selamat! Berkas legalitas & profil {$ukm->name} telah diverifikasi dan resmi tayang di portal publik Universitas Siliwangi.",
                    'approval',
                    route('ukm.show', $ukm->slug)
                );
            }

            // Notify all designated advisors
            $advisorIds = $ukm->advisors()->pluck('users.id')->all();
            if ($ukm->advisor_id && ! in_array($ukm->advisor_id, $advisorIds, true)) {
                $advisorIds[] = $ukm->advisor_id;
            }

            foreach ($advisorIds as $advisorId) {
                AppNotification::send(
                    $advisorId,
                    'UKM Bimbingan Resmi Dipublikasikan',
                    "Profil & berkas legalitas UKM {$ukm->name} telah divalidasi Admin Kemahasiswaan dan kini tayang publik.",
                    'approval',
                    route('dosen.dashboard')
                );
            }
        });

        return redirect()->route('admin.submissions.index')
            ->with('success', "Sukses! Berkas legalitas & profil {$ukm->name} telah divalidasi dan sekarang resmi tayang di portal publik.");
    }

    /**
     * Return submission for revision.
     */
    public function reject(Request $request, Ukm $ukm): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'notes.required' => 'Catatan koreksi/revisi wajib diisi.',
        ]);

        $notes = $request->input('notes');

        DB::transaction(function () use ($ukm, $user, $notes) {
            $fromStatus = $ukm->status;

            $ukm->update([
                'status' => Ukm::STATUS_REVISION_REQUIRED,
                'admin_notes' => $notes,
            ]);

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => Ukm::STATUS_REVISION_REQUIRED,
                'action' => 'admin_reject',
                'notes' => $notes,
            ]);

            if ($ukm->leader_id) {
                AppNotification::send(
                    $ukm->leader_id,
                    'Catatan Koreksi dari Kemahasiswaan',
                    "Admin Kemahasiswaan mengembalikan berkas {$ukm->name} untuk diperbaiki: {$notes}",
                    'revision',
                    route('mahasiswa.dashboard')
                );
            }

            // Notify all designated advisors
            $advisorIds = $ukm->advisors()->pluck('users.id')->all();
            if ($ukm->advisor_id && ! in_array($ukm->advisor_id, $advisorIds, true)) {
                $advisorIds[] = $ukm->advisor_id;
            }

            foreach ($advisorIds as $advisorId) {
                AppNotification::send(
                    $advisorId,
                    'Catatan Koreksi Berkas UKM Binaan',
                    "Admin Kemahasiswaan mengembalikan pengajuan UKM {$ukm->name} untuk direvisi oleh pengurus: {$notes}",
                    'revision',
                    route('dosen.dashboard')
                );
            }
        });

        return redirect()->route('admin.submissions.index')
            ->with('warning', "Pengajuan {$ukm->name} dikembalikan dengan catatan revisi.");
    }
}
