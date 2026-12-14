<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\AppNotification;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProkerController extends Controller
{
    /**
     * Display Pembina's Proker design, validation & evaluation console.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();
        $periods = Period::orderByDesc('start_year')->get();
        $guidedUkms = $this->supervisedUkms($user);
        $guidedIds = $guidedUkms->pluck('id');

        $programType = $request->query('program_type', 'all');
        $validationFilter = $request->query('validation', 'all');

        $query = Activity::with(['ukm', 'period', 'photos', 'creator', 'latestFundingProposal'])
            ->whereIn('ukm_id', $guidedIds);

        if ($programType === Activity::PROGRAM_TYPE_LOMBA) {
            $query->where(function ($q) {
                $q->where('program_type', Activity::PROGRAM_TYPE_LOMBA)
                    ->orWhereIn('category', [Activity::CATEGORY_LOMBA, Activity::CATEGORY_PELAKSANAAN_LOMBA]);
            });
        } elseif ($programType === Activity::PROGRAM_TYPE_NON_LOMBA) {
            $query->where('program_type', '!=', Activity::PROGRAM_TYPE_LOMBA)
                ->whereNotIn('category', [Activity::CATEGORY_LOMBA, Activity::CATEGORY_PELAKSANAAN_LOMBA]);
        }

        if ($validationFilter !== 'all') {
            $query->where('validation_status', $validationFilter);
        }

        $activities = $query->orderByDesc('event_date')->orderByDesc('id')->paginate(12)->withQueryString();
        $impactOptions = Activity::IMPACT_OPTIONS;

        $counts = [
            'total' => Activity::whereIn('ukm_id', $guidedIds)->count(),
            'pending' => Activity::whereIn('ukm_id', $guidedIds)->where('validation_status', Activity::VALIDATION_PENDING_PEMBINA)->count(),
            'approved' => Activity::whereIn('ukm_id', $guidedIds)->where('validation_status', Activity::VALIDATION_APPROVED_PEMBINA)->count(),
            'revision' => Activity::whereIn('ukm_id', $guidedIds)->where('validation_status', Activity::VALIDATION_REVISION_PEMBINA)->count(),
        ];

        return view('dosen.prokers.index', compact(
            'guidedUkms',
            'periods',
            'activePeriod',
            'activities',
            'programType',
            'validationFilter',
            'impactOptions',
            'counts'
        ));
    }

    /**
     * Pembina designs & locks a new Proker directly so students cannot alter or delete it.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $guidedIds = $this->supervisedUkms($user)->pluck('id');

        $validated = $request->validate([
            'ukm_id' => ['required', 'integer', 'in:'.$guidedIds->implode(',')],
            'period_id' => ['nullable', 'exists:periods,id'],
            'title' => ['required', 'string', 'max:200'],
            'program_type' => ['required', 'in:lomba,non_lomba'],
            'category' => ['nullable', 'in:'.implode(',', array_keys(Activity::CATEGORY_OPTIONS))],
            'impact_categories' => ['required', 'array', 'min:1'],
            'impact_categories.*' => ['string', 'in:ekonomi,sosial,lingkungan,kurikulum'],
            'impact_description' => ['required', 'string', 'min:5', 'max:2000'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'validation_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $category = $validated['category'] ?? ($validated['program_type'] === Activity::PROGRAM_TYPE_LOMBA
            ? Activity::CATEGORY_LOMBA
            : Activity::CATEGORY_LAINNYA);

        $activity = Activity::create([
            'ukm_id' => (int) $validated['ukm_id'],
            'period_id' => $validated['period_id'] ?? Period::where('is_active', true)->value('id'),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::random(5),
            'category' => $category,
            'program_type' => $validated['program_type'],
            'description' => $validated['description'] ?? null,
            'impact_categories' => array_values(array_unique($validated['impact_categories'])),
            'impact_description' => $validated['impact_description'],
            'location' => $validated['location'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'status' => $validated['status'],
            'validation_status' => Activity::VALIDATION_APPROVED_PEMBINA,
            'validated_by' => $user->id,
            'validated_at' => now(),
            'validation_notes' => $validated['validation_notes'] ?? 'Dirancang langsung dan disahkan oleh Dosen Pembina.',
            'created_by' => $user->id,
        ]);

        return back()->with('success', "Rancangan proker '{$activity->title}' berhasil dibuat oleh Pembina dan dikunci untuk pelaksanaan UKM.");
    }

    /**
     * Validate & evaluate a student-submitted Proker (Approve or Request Revision).
     */
    public function evaluate(Request $request, Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $this->authorizeActivity($user, $activity);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,revision'],
            'validation_notes' => ['nullable', 'string', 'max:1500'],
            'achievement_title' => ['nullable', 'string', 'max:200'],
            'achievement_level' => ['nullable', 'string', 'max:60'],
        ]);

        if ($validated['decision'] === 'revision' && blank($validated['validation_notes'] ?? null)) {
            return back()->with('error', 'Catatan evaluasi wajib diisi saat mengembalikan proker untuk revisi.');
        }

        $newStatus = $validated['decision'] === 'approve'
            ? Activity::VALIDATION_APPROVED_PEMBINA
            : Activity::VALIDATION_REVISION_PEMBINA;

        $activity->update([
            'validation_status' => $newStatus,
            'validated_by' => $user->id,
            'validated_at' => now(),
            'validation_notes' => $validated['validation_notes'] ?? $activity->validation_notes,
            'achievement_title' => $validated['achievement_title'] ?? $activity->achievement_title,
            'achievement_level' => $validated['achievement_level'] ?? $activity->achievement_level,
        ]);

        $ukm = $activity->ukm;
        if ($ukm && $ukm->leader_id) {
            AppNotification::send(
                $ukm->leader_id,
                $newStatus === Activity::VALIDATION_APPROVED_PEMBINA ? 'Proker Disahkan & Dikunci Pembina' : 'Evaluasi Proker: Perlu Revisi',
                "Dosen Pembina memberi hasil evaluasi untuk proker '{$activity->title}'.",
                'proker_evaluation',
                route('mahasiswa.activities.index')
            );
        }

        $msg = $newStatus === Activity::VALIDATION_APPROVED_PEMBINA
            ? "Proker '{$activity->title}' berhasil divalidasi & dikunci oleh Pembina."
            : "Evaluasi revisi untuk proker '{$activity->title}' berhasil dikirim ke pengurus UKM.";

        return back()->with('success', $msg);
    }

    /**
     * Pembina deletes a Proker design if necessary.
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $this->authorizeActivity($user, $activity);

        if ($activity->image && ! Str::startsWith($activity->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($activity->image);
        }

        foreach ($activity->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $activity->delete();

        return back()->with('success', 'Rancangan proker dan dokumentasinya berhasil dihapus oleh Dosen Pembina.');
    }

    /**
     * Only Pembina (and Admin) may delete activity documentation photos.
     */
    public function destroyPhoto(Activity $activity, ActivityPhoto $photo): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $this->authorizeActivity($user, $activity);

        if ($photo->activity_id !== $activity->id) {
            abort(404);
        }

        if (! Str::startsWith($photo->photo_path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with('success', 'Foto dokumentasi kegiatan berhasil dihapus oleh Pembina.');
    }

    /**
     * Resolve all UKMs supervised by the current Pembina.
     *
     * @return Collection<int, Ukm>
     */
    private function supervisedUkms(User $user): Collection
    {
        return Ukm::where(function ($q) use ($user) {
            $q->whereHas('advisors', fn ($aq) => $aq->where('users.id', $user->id))
                ->orWhere('advisor_id', $user->id);
        })->orderBy('name')->get();
    }

    /**
     * Abort if the activity does not belong to any UKM guided by this Pembina.
     */
    private function authorizeActivity(User $user, Activity $activity): void
    {
        if (! $this->supervisedUkms($user)->contains('id', $activity->ukm_id)) {
            abort(403, 'Anda bukan Dosen Pembina untuk UKM pemilik proker ini.');
        }
    }
}
