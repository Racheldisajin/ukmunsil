<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\AppNotification;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityManagementController extends Controller
{
    /**
     * Display gallery and activity documentation monitoring page.
     * Accessible by university staff roles: admin, operator, katim, wr_3, bendahara_univ.
     */
    public function index(Request $request): View
    {
        $query = Activity::query()
            ->with(['ukm.category', 'ukm.leader', 'period', 'photos', 'latestFundingProposal'])
            ->orderByDesc('event_date')
            ->orderByDesc('id');

        // Filter by UKM
        if ($request->filled('ukm_id')) {
            $query->where('ukm_id', $request->integer('ukm_id'));
        }

        // Filter by Category
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by Documentation Photos presence
        if ($request->input('has_photos') === 'yes') {
            $query->has('photos');
        } elseif ($request->input('has_photos') === 'no') {
            $query->doesntHave('photos');
        }

        // Keyword Search
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('ukm', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('short_name', 'like', "%{$search}%");
                    });
            });
        }

        $activities = $query->paginate(12)->withQueryString();

        // Key Summary Metrics for Campus Executive & Staff Monitoring
        $totalActivities = Activity::count();
        $activitiesWithPhotos = Activity::has('photos')->count();
        $totalPhotos = ActivityPhoto::count();
        $activeUkmsWithPhotos = Ukm::whereHas('activities.photos')->count();

        $ukms = Ukm::orderBy('name')->get(['id', 'name', 'short_name', 'category_id']);
        $categories = [
            'lomba' => '🏆 Lomba / Kompetisi',
            'pelatihan' => '🎓 Pelatihan / Workshop',
            'pelaksanaan_lomba' => '✨ Penyelenggaraan Lomba',
            'lainnya' => '📅 Kegiatan Rutin / Umum',
        ];

        // All activities list for quick picker modal in header
        $allActivitiesForPicker = Activity::with('ukm:id,name')
            ->orderBy('title')
            ->get(['id', 'ukm_id', 'title', 'category', 'status']);

        return view('admin.activities.index', compact(
            'activities',
            'totalActivities',
            'activitiesWithPhotos',
            'totalPhotos',
            'activeUkmsWithPhotos',
            'ukms',
            'categories',
            'allActivitiesForPicker'
        ));
    }

    /**
     * Upload documentation photos directly for an activity from the monitoring panel.
     */
    public function storePhotos(Request $request, Activity $activity): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ], [
            'photos.required' => 'Pilih minimal satu berkas foto dokumentasi kegiatan.',
            'photos.max' => 'Maksimal 10 foto dalam sekali unggah.',
            'photos.*.image' => 'Berkas harus berupa gambar (JPEG, PNG, WebP).',
            'photos.*.max' => 'Ukuran berkas setiap foto maksimal 5MB.',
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

        // Notify the UKM leader if exists
        if ($activity->ukm?->leader_id) {
            AppNotification::send(
                $activity->ukm->leader_id,
                'Dokumentasi Kegiatan Diperbarui',
                "Staf Kemahasiswaan telah mengunggah {$uploadedCount} foto dokumentasi resmi untuk kegiatan {$activity->title}.",
                'activity',
                route('mahasiswa.activities.index')
            );
        }

        return back()->with('success', "Berhasil menambahkan {$uploadedCount} foto dokumentasi untuk kegiatan \"{$activity->title}\".");
    }

    /**
     * Show comprehensive detailed inspection of all uploads for an activity.
     */
    public function show(Activity $activity): View
    {
        $activity->load([
            'ukm.category',
            'ukm.leader',
            'ukm.advisors',
            'period',
            'photos',
            'latestFundingProposal.receipts',
        ]);

        return view('admin.activities.show', compact('activity'));
    }

    /**
     * Send documentation upload reminder to UKM leader.
     */
    public function sendReminder(Activity $activity): RedirectResponse
    {
        if (! $activity->ukm?->leader_id) {
            return back()->with('error', 'Ketua ormawa untuk UKM ini belum terdaftar.');
        }

        AppNotification::send(
            $activity->ukm->leader_id,
            'Pengingat Unggah Dokumentasi Kegiatan',
            "Halo Ketua {$activity->ukm->name}, Bagian Kemahasiswaan mengingatkan untuk segera melengkapi berkas dokumentasi foto & laporan untuk kegiatan \"{$activity->title}\".",
            'activity',
            route('mahasiswa.activities.index')
        );

        return back()->with('success', "Notifikasi pengingat berhasil dikirim ke Ketua {$activity->ukm->name} ({$activity->ukm->leader->name}).");
    }

    /**
     * Download the original documentation photo file.
     */
    public function downloadPhoto(ActivityPhoto $photo): StreamedResponse|RedirectResponse
    {
        if (! $photo->photo_path || str_starts_with($photo->photo_path, 'http')) {
            return back()->with('error', 'Berkas foto tidak dapat diunduh (berada pada penyimpanan eksternal).');
        }

        if (! Storage::disk('public')->exists($photo->photo_path)) {
            return back()->with('error', 'Berkas fisik foto tidak ditemukan pada server.');
        }

        $extension = pathinfo($photo->photo_path, PATHINFO_EXTENSION) ?: 'jpg';
        $slug = Str::slug($photo->activity?->title ?? 'dokumentasi');
        $filename = "{$slug}-foto-{$photo->id}.{$extension}";

        return Storage::disk('public')->download($photo->photo_path, $filename);
    }

    /**
     * Delete an inappropriate documentation photo (Admin only).
     */
    public function destroyPhoto(Activity $activity, ActivityPhoto $photo): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->isAdmin()) {
            abort(403, 'Akses dibatasi. Hanya Admin Kemahasiswaan yang dapat menghapus foto dokumentasi.');
        }

        if ($photo->activity_id !== $activity->id) {
            abort(404, 'Foto tidak sesuai dengan kegiatan terkait.');
        }

        if ($photo->photo_path && ! str_starts_with($photo->photo_path, 'http')) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with('success', 'Foto dokumentasi kegiatan berhasil dihapus.');
    }
}
