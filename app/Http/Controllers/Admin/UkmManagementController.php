<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UkmManagementController extends Controller
{
    /**
     * Display listing of all UKMs.
     */
    public function index(Request $request): View
    {
        $query = Ukm::with(['category', 'leader', 'advisor', 'advisors'])->withCount(['members', 'activities']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where('name', 'like', "%{$search}%");
        }

        $ukms = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        $stats = [
            'total' => Ukm::count(),
            'active' => Ukm::where('status', Ukm::STATUS_PUBLISHED)->count(),
            'inactive' => Ukm::where('status', Ukm::STATUS_INACTIVE)->count(),
            'pending' => Ukm::whereIn('status', [Ukm::STATUS_SUBMITTED_TO_LECTURER, Ukm::STATUS_APPROVED_BY_LECTURER])->count(),
        ];

        $availableStatuses = Ukm::availableStatuses();

        return view('admin.ukms.index', compact('ukms', 'categories', 'stats', 'availableStatuses'));
    }

    /**
     * Show form for creating a new UKM.
     */
    public function create(): View|RedirectResponse
    {
        if (! Auth::user()?->isSuperAdmin()) {
            return redirect()->route('admin.ukms.index')
                ->with('error', 'Akses dibatasi. Pendaftaran master UKM secara langsung hanya dapat dilakukan oleh Super Administrator. Gunakan menu Validasi Pengajuan UKM untuk telaah ormawa.');
        }

        $categories = Category::all();
        $lecturers = User::where('role', User::ROLE_DOSEN)->orderBy('name')->get();
        $students = User::where('role', User::ROLE_MAHASISWA)->with('ukmAsLeader')->orderBy('name')->get();

        return view('admin.ukms.create', compact('categories', 'lecturers', 'students'));
    }

    /**
     * Store a newly created UKM.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::user()?->isSuperAdmin()) {
            return redirect()->route('admin.ukms.index')
                ->with('error', 'Akses dibatasi. Pendaftaran master UKM secara langsung hanya dapat dilakukan oleh Super Administrator.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200', 'unique:ukms,name'],
            'category_id' => ['required', 'exists:categories,id'],
            'advisor_id' => ['nullable', 'exists:users,id'],
            'advisor_ids' => ['nullable', 'array'],
            'advisor_ids.*' => ['exists:users,id'],
            'leader_id' => ['nullable', 'exists:users,id'],
            'slogan' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'room_location' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:draft,submitted_to_lecturer,revision_required,approved_by_lecturer,published,inactive'],
        ]);

        $advisorIds = $request->input('advisor_ids', []);
        if (empty($advisorIds) && ! empty($validated['advisor_id'])) {
            $advisorIds = [(int) $validated['advisor_id']];
        }

        $validated['advisor_id'] = ! empty($advisorIds) ? (int) $advisorIds[0] : null;
        unset($validated['advisor_ids']);

        $validated['slug'] = Str::slug($validated['name']);

        // Enforce 1 representative per UKM: clear other UKMs led by this student
        if (! empty($validated['leader_id'])) {
            Ukm::where('leader_id', $validated['leader_id'])->update(['leader_id' => null]);
        }

        $ukm = Ukm::create($validated);
        $ukm->advisors()->sync($advisorIds);

        if (! empty($validated['leader_id'])) {
            $activePeriod = Period::where('is_active', true)->first();
            if ($activePeriod) {
                $leader = User::find($validated['leader_id']);
                if ($leader) {
                    UkmPeriodRepresentative::updateOrCreate(
                        [
                            'period_id' => $activePeriod->id,
                            'ukm_id' => $ukm->id,
                        ],
                        [
                            'user_id' => $leader->id,
                            'name' => $leader->name,
                            'nim' => $leader->nip_nim,
                            'department' => $leader->department,
                            'phone' => $leader->phone,
                            'email' => $leader->email,
                            'avatar' => $leader->avatar,
                            'position' => 'Ketua / Penanggung Jawab UKM',
                        ]
                    );
                }
            }
        }

        return redirect()->route('admin.ukms.index')->with('success', "UKM {$validated['name']} berhasil didaftarkan.");
    }

    /**
     * Show form for editing an existing UKM.
     */
    public function edit(Ukm $ukm): View
    {
        $ukm->load(['advisors', 'periodRepresentatives.period']);
        $categories = Category::all();
        $lecturers = User::where('role', User::ROLE_DOSEN)->orderBy('name')->get();
        $students = User::where('role', User::ROLE_MAHASISWA)->with('ukmAsLeader')->orderBy('name')->get();
        $periodRepresentatives = $ukm->periodRepresentatives;

        return view('admin.ukms.edit', compact('ukm', 'categories', 'lecturers', 'students', 'periodRepresentatives'));
    }

    /**
     * Update an existing UKM.
     */
    public function update(Request $request, Ukm $ukm): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200', 'unique:ukms,name,'.$ukm->id],
            'category_id' => ['required', 'exists:categories,id'],
            'advisor_id' => ['nullable', 'exists:users,id'],
            'advisor_ids' => ['nullable', 'array'],
            'advisor_ids.*' => ['exists:users,id'],
            'leader_id' => ['nullable', 'exists:users,id'],
            'slogan' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'room_location' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:draft,submitted_to_lecturer,revision_required,approved_by_lecturer,published,inactive'],
        ]);

        $advisorIds = $request->input('advisor_ids', []);
        if (empty($advisorIds) && ! empty($validated['advisor_id'])) {
            $advisorIds = [(int) $validated['advisor_id']];
        }

        $validated['advisor_id'] = ! empty($advisorIds) ? (int) $advisorIds[0] : null;
        unset($validated['advisor_ids']);

        $validated['slug'] = Str::slug($validated['name']);

        if ($validated['status'] === Ukm::STATUS_PUBLISHED && ! $ukm->published_at) {
            $validated['published_at'] = now();
        }

        // Enforce 1 representative per UKM: clear other UKMs led by this student
        if (! empty($validated['leader_id'])) {
            Ukm::where('leader_id', $validated['leader_id'])->where('id', '!=', $ukm->id)->update(['leader_id' => null]);
        }

        $ukm->update($validated);
        $ukm->advisors()->sync($advisorIds);

        if (! empty($validated['leader_id'])) {
            $activePeriod = Period::where('is_active', true)->first();
            if ($activePeriod) {
                $leader = User::find($validated['leader_id']);
                if ($leader) {
                    UkmPeriodRepresentative::updateOrCreate(
                        [
                            'period_id' => $activePeriod->id,
                            'ukm_id' => $ukm->id,
                        ],
                        [
                            'user_id' => $leader->id,
                            'name' => $leader->name,
                            'nim' => $leader->nip_nim,
                            'department' => $leader->department,
                            'phone' => $leader->phone,
                            'email' => $leader->email,
                            'avatar' => $leader->avatar,
                            'position' => 'Ketua / Penanggung Jawab UKM',
                        ]
                    );
                }
            }
        }

        return redirect()->route('admin.ukms.index')->with('success', "Data UKM {$ukm->name} berhasil diperbarui.");
    }

    /**
     * Remove an existing UKM.
     */
    public function destroy(Ukm $ukm): RedirectResponse
    {
        if (! Auth::user()?->isSuperAdmin()) {
            return redirect()->route('admin.ukms.index')
                ->with('error', 'Akses dibatasi. Penghapusan data master UKM secara permanen hanya dapat dilakukan oleh Super Administrator.');
        }

        $name = $ukm->name;
        $ukm->delete();

        return redirect()->route('admin.ukms.index')->with('success', "UKM {$name} berhasil dihapus.");
    }

    /**
     * Quick toggle UKM status between Published (Active) and Inactive (Disabled).
     */
    public function toggleStatus(Request $request, Ukm $ukm): RedirectResponse
    {
        if (! Auth::user()?->isSuperAdmin()) {
            return redirect()->back()
                ->with('error', 'Akses dibatasi. Pengaktifan atau pembekuan status operasional UKM hanya dapat dilakukan oleh Super Administrator.');
        }

        $fromStatus = $ukm->status;
        $toStatus = ($fromStatus === Ukm::STATUS_PUBLISHED)
            ? Ukm::STATUS_INACTIVE
            : Ukm::STATUS_PUBLISHED;

        $action = ($toStatus === Ukm::STATUS_PUBLISHED) ? 'admin_activate' : 'admin_deactivate';
        $note = $request->input('notes') ?: ($toStatus === Ukm::STATUS_PUBLISHED
            ? 'Diaktifkan kembali oleh Admin Kemahasiswaan.'
            : 'Dinonaktifkan / dibekukan sementara oleh Admin Kemahasiswaan.');

        DB::transaction(function () use ($ukm, $fromStatus, $toStatus, $action, $note) {
            $ukm->status = $toStatus;
            if ($toStatus === Ukm::STATUS_PUBLISHED && ! $ukm->published_at) {
                $ukm->published_at = now();
            }
            $ukm->save();

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => Auth::id(),
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'action' => $action,
                'notes' => $note,
            ]);

            $isNowActive = $toStatus === Ukm::STATUS_PUBLISHED;
            $title = $isNowActive
                ? "Status UKM Diaktifkan: {$ukm->name}"
                : "Status UKM Dinonaktifkan: {$ukm->name}";
            $message = $isNowActive
                ? "Selamat! Status operasional UKM {$ukm->name} telah diaktifkan kembali oleh Admin Kemahasiswaan dan kini tayang di portal publik."
                : "Status operasional UKM {$ukm->name} telah dinonaktifkan / dibekukan sementara oleh Admin Kemahasiswaan.";

            if ($ukm->leader_id) {
                AppNotification::send(
                    $ukm->leader_id,
                    $title,
                    $message,
                    'approval',
                    route('mahasiswa.dashboard')
                );
            }

            $advisors = $ukm->advisors()->exists() ? $ukm->advisors : ($ukm->advisor ? collect([$ukm->advisor]) : collect());
            foreach ($advisors as $advisor) {
                AppNotification::send(
                    $advisor->id,
                    $title,
                    $message,
                    'approval',
                    route('dosen.dashboard')
                );
            }
        });

        $statusLabel = $toStatus === Ukm::STATUS_PUBLISHED ? 'Dipublikasikan (Aktif)' : 'Non-Aktif / Dibekukan';

        return redirect()->back()->with('success', "Status UKM {$ukm->name} berhasil diubah menjadi {$statusLabel}.");
    }

    /**
     * Explicitly assign any status to an UKM with optional evaluation notes.
     */
    public function updateStatus(Request $request, Ukm $ukm): RedirectResponse
    {
        if (! Auth::user()?->isSuperAdmin()) {
            return redirect()->back()
                ->with('error', 'Akses dibatasi. Penetapan status operasional UKM hanya dapat dilakukan oleh Super Administrator.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:draft,submitted_to_lecturer,revision_required,approved_by_lecturer,published,inactive'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $fromStatus = $ukm->status;
        $toStatus = $validated['status'];
        $notes = $validated['admin_notes'] ?? null;

        if ($fromStatus === $toStatus && $notes === $ukm->admin_notes) {
            return redirect()->back()->with('info', 'Tidak ada perubahan pada status maupun catatan UKM.');
        }

        DB::transaction(function () use ($ukm, $fromStatus, $toStatus, $notes) {
            $ukm->status = $toStatus;
            $ukm->admin_notes = $notes;
            if ($toStatus === Ukm::STATUS_PUBLISHED && ! $ukm->published_at) {
                $ukm->published_at = now();
            }
            $ukm->save();

            $action = match ($toStatus) {
                Ukm::STATUS_PUBLISHED => 'admin_publish',
                Ukm::STATUS_INACTIVE => 'admin_deactivate',
                default => 'admin_set_status',
            };

            ApprovalLog::create([
                'ukm_id' => $ukm->id,
                'user_id' => Auth::id(),
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'action' => $action,
                'notes' => $notes ?: 'Status ditetapkan oleh Admin Kemahasiswaan.',
            ]);

            $availableStatuses = Ukm::availableStatuses();
            $statusLabel = $availableStatuses[$toStatus]['label'] ?? ucfirst($toStatus);

            $title = "Pembaruan Status UKM: {$ukm->name}";
            $message = "Admin Kemahasiswaan menetapkan status UKM menjadi '{$statusLabel}'.".($notes ? " Catatan: {$notes}" : '');

            if ($ukm->leader_id) {
                AppNotification::send(
                    $ukm->leader_id,
                    $title,
                    $message,
                    'approval',
                    route('mahasiswa.dashboard')
                );
            }

            $advisors = $ukm->advisors()->exists() ? $ukm->advisors : ($ukm->advisor ? collect([$ukm->advisor]) : collect());
            foreach ($advisors as $advisor) {
                AppNotification::send(
                    $advisor->id,
                    $title,
                    $message,
                    'approval',
                    route('dosen.dashboard')
                );
            }
        });

        $availableStatuses = Ukm::availableStatuses();
        $statusLabel = $availableStatuses[$toStatus]['label'] ?? ucfirst($toStatus);

        return redirect()->back()->with('success', "Status UKM {$ukm->name} berhasil ditetapkan menjadi {$statusLabel}.");
    }
}
