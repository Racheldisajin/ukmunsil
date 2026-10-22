<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Period;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /**
     * Display activities management page.
     */
    public function index(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->first();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus UKM.');
        }

        $periods = Period::orderByDesc('start_year')->get();
        $activities = $ukm->activities()->with('period')->orderByDesc('event_date')->paginate(10);

        return view('mahasiswa.activities', compact('ukm', 'periods', 'activities'));
    }

    /**
     * Store a new activity.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'period_id' => ['nullable', 'exists:periods,id'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'is_paid' => ['nullable', 'boolean'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $validated['is_paid'] = $request->boolean('is_paid');
        $validated['ticket_price'] = $validated['is_paid'] ? (int) ($validated['ticket_price'] ?? 0) : 0;
        $validated['ticket_url'] = null;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        $validated['ukm_id'] = $ukm->id;
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);

        Activity::create($validated);

        return back()->with('success', 'Kegiatan/event baru berhasil ditambahkan.');
    }

    /**
     * Update an activity.
     */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        if ($activity->ukm_id !== $ukm->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'period_id' => ['nullable', 'exists:periods,id'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'is_paid' => ['nullable', 'boolean'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $validated['is_paid'] = $request->boolean('is_paid');
        $validated['ticket_price'] = $validated['is_paid'] ? (int) ($validated['ticket_price'] ?? 0) : 0;
        $validated['ticket_url'] = null;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($validated);

        return back()->with('success', 'Data kegiatan/event berhasil diperbarui.');
    }

    /**
     * Delete an activity.
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->ukmAsLeader()->firstOrFail();

        if ($activity->ukm_id !== $ukm->id) {
            abort(403);
        }

        $activity->delete();

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }
}
