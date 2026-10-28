<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\Period;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus atau pemegang akses UKM.');
        }

        $canUploadActivity = $user->canUploadActivity($ukm);
        $periods = Period::orderByDesc('start_year')->get();
        $activities = $ukm->activities()->with(['period', 'photos'])->orderByDesc('event_date')->paginate(10);

        return view('mahasiswa.activities', compact('ukm', 'periods', 'activities', 'canUploadActivity'));
    }

    /**
     * Store a new activity.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'in:lomba,pelatihan,pelaksanaan_lomba,lainnya'],
            'period_id' => ['nullable', 'exists:periods,id'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'is_paid' => ['nullable', 'boolean'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $validated['category'] = $validated['category'] ?? Activity::CATEGORY_LAINNYA;
        $validated['is_paid'] = $request->boolean('is_paid');
        $validated['ticket_price'] = $validated['is_paid'] ? (int) ($validated['ticket_price'] ?? 0) : 0;
        $validated['ticket_url'] = null;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        $validated['ukm_id'] = $ukm->id;
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);

        Activity::create($validated);

        return back()->with('success', 'Kegiatan/program kerja baru berhasil ditambahkan.');
    }

    /**
     * Update an activity.
     */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $activity->ukm_id !== $ukm->id || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'in:lomba,pelatihan,pelaksanaan_lomba,lainnya'],
            'period_id' => ['nullable', 'exists:periods,id'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:150'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'is_paid' => ['nullable', 'boolean'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $validated['category'] = $validated['category'] ?? $activity->category ?? Activity::CATEGORY_LAINNYA;
        $validated['is_paid'] = $request->boolean('is_paid');
        $validated['ticket_price'] = $validated['is_paid'] ? (int) ($validated['ticket_price'] ?? 0) : 0;
        $validated['ticket_url'] = null;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($validated);

        return back()->with('success', 'Data kegiatan/program kerja berhasil diperbarui.');
    }

    /**
     * Delete an activity.
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $activity->ukm_id !== $ukm->id || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        $activity->delete();

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    /**
     * Store documentation photos for an activity.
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
        ], [
            'photos.required' => 'Pilih minimal satu foto dokumentasi kegiatan.',
            'photos.max' => 'Maksimal 10 foto dalam sekali unggah.',
            'photos.*.image' => 'Berkas harus berupa gambar.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        $uploadedCount = 0;
        foreach ($request->file('photos') as $photoFile) {
            $path = $photoFile->store('activity_photos', 'public');
            $activity->photos()->create([
                'photo_path' => $path,
                'caption' => $request->input('caption'),
                'order' => $activity->photos()->count(),
            ]);
            $uploadedCount++;
        }

        return back()->with('success', "Berhasil mengunggah {$uploadedCount} foto dokumentasi kegiatan.");
    }

    /**
     * Delete a documentation photo.
     */
    public function destroyPhoto(Activity $activity, ActivityPhoto $photo): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $activity->ukm_id !== $ukm->id || $photo->activity_id !== $activity->id || ! $user->canUploadActivity($ukm)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin kelola kegiatan untuk UKM ini.');
        }

        if ($photo->photo_path && ! str_starts_with($photo->photo_path, 'http')) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with('success', 'Foto dokumentasi kegiatan berhasil dihapus.');
    }
}
