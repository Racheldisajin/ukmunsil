<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('admin.ukms.index', compact('ukms', 'categories'));
    }

    /**
     * Show form for creating a new UKM.
     */
    public function create(): View
    {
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
            'status' => ['required', 'in:draft,submitted_to_lecturer,revision_required,approved_by_lecturer,published'],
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
            'status' => ['required', 'in:draft,submitted_to_lecturer,revision_required,approved_by_lecturer,published'],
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
        $name = $ukm->name;
        $ukm->delete();

        return redirect()->route('admin.ukms.index')->with('success', "UKM {$name} berhasil dihapus.");
    }
}
