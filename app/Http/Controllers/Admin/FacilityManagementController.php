<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Facility;
use App\Models\FacilityBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FacilityManagementController extends Controller
{
    /**
     * Display list of all facility booking requests for verification.
     */
    public function bookings(Request $request): View
    {
        $status = $request->query('status');
        $facilityId = $request->query('facility_id');

        $query = FacilityBooking::with(['facility', 'ukm', 'user', 'approver', 'activity']);

        if ($status && in_array($status, [
            FacilityBooking::STATUS_PENDING,
            FacilityBooking::STATUS_APPROVED,
            FacilityBooking::STATUS_REJECTED,
            FacilityBooking::STATUS_CANCELLED,
            FacilityBooking::STATUS_COMPLETED,
        ], true)) {
            $query->where('status', $status);
        }

        if ($facilityId) {
            $query->where('facility_id', $facilityId);
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhere('borrower_name', 'like', "%{$search}%")
                    ->orWhereHas('ukm', function ($ukmQ) use ($search) {
                        $ukmQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->orderByDesc('created_at')->paginate(12)->withQueryString();
        $facilities = Facility::orderBy('name')->get();

        $counts = [
            'total' => FacilityBooking::count(),
            'pending' => FacilityBooking::where('status', FacilityBooking::STATUS_PENDING)->count(),
            'approved' => FacilityBooking::where('status', FacilityBooking::STATUS_APPROVED)->count(),
            'rejected' => FacilityBooking::where('status', FacilityBooking::STATUS_REJECTED)->count(),
            'completed' => FacilityBooking::where('status', FacilityBooking::STATUS_COMPLETED)->count(),
        ];

        return view('admin.facilities.bookings', compact('bookings', 'facilities', 'counts', 'status', 'facilityId'));
    }

    /**
     * Display list of master campus facilities (rooms & equipment).
     */
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $query = Facility::withCount(['bookings', 'approvedBookings']);

        if ($type && in_array($type, [Facility::TYPE_ROOM, Facility::TYPE_EQUIPMENT], true)) {
            $query->where('type', $type);
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $facilities = $query->orderBy('type')->orderBy('name')->paginate(12)->withQueryString();

        $counts = [
            'total' => Facility::count(),
            'room' => Facility::where('type', Facility::TYPE_ROOM)->count(),
            'equipment' => Facility::where('type', Facility::TYPE_EQUIPMENT)->count(),
            'active' => Facility::where('is_active', true)->count(),
        ];

        return view('admin.facilities.index', compact('facilities', 'counts', 'type'));
    }

    /**
     * Approve a facility booking request.
     */
    public function approve(Request $request, FacilityBooking $booking): RedirectResponse
    {
        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $facility = $booking->facility;

        // Double check conflict before final approval
        $conflicting = $facility->bookings()
            ->where('status', FacilityBooking::STATUS_APPROVED)
            ->where('id', '!=', $booking->id)
            ->where(function ($q) use ($booking) {
                $q->where('start_time', '<', $booking->end_time)
                    ->where('end_time', '>', $booking->start_time);
            })
            ->with('ukm')
            ->first();

        if ($conflicting) {
            $ukmName = $conflicting->ukm?->name ?? 'organisasi lain';

            return back()->with('error', "Gagal menyetujui! Terdapat jadwal bentrok dengan peminjaman oleh {$ukmName} yang telah disetujui sebelumnya.");
        }

        $booking->update([
            'status' => FacilityBooking::STATUS_APPROVED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_notes' => $request->input('admin_notes') ?? 'Peminjaman disetujui oleh Kemahasiswaan.',
        ]);

        // Send notification to the student borrower
        AppNotification::send(
            $booking->user,
            'Peminjaman Fasilitas Disetujui',
            "Pengajuan peminjaman {$facility->name} ({$booking->booking_code}) telah disetujui oleh Biro Kemahasiswaan. Silakan unduh bukti peminjaman resmi.",
            'success',
            route('mahasiswa.facilities.show', $booking)
        );

        return back()->with('success', "Peminjaman {$facility->name} untuk {$booking->ukm->name} berhasil disetujui.");
    }

    /**
     * Reject a facility booking request.
     */
    public function reject(Request $request, FacilityBooking $booking): RedirectResponse
    {
        $request->validate([
            'admin_notes' => ['required', 'string', 'max:500'],
        ], [
            'admin_notes.required' => 'Wajib mencantumkan alasan penolakan peminjaman.',
        ]);

        $booking->update([
            'status' => FacilityBooking::STATUS_REJECTED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        AppNotification::send(
            $booking->user,
            'Pengajuan Peminjaman Ditolak',
            "Pengajuan peminjaman {$booking->facility->name} ({$booking->booking_code}) ditolak dengan alasan: {$request->input('admin_notes')}.",
            'danger',
            route('mahasiswa.facilities.show', $booking)
        );

        return back()->with('success', 'Pengajuan peminjaman fasilitas telah ditolak.');
    }

    /**
     * Mark booking as completed (event finished / equipment returned).
     */
    public function complete(FacilityBooking $booking): RedirectResponse
    {
        $booking->update([
            'status' => FacilityBooking::STATUS_COMPLETED,
        ]);

        return back()->with('success', "Peminjaman ({$booking->booking_code}) ditandai telah selesai.");
    }

    /**
     * Store a new master facility (room/equipment).
     */
    public function storeFacility(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:room,equipment'],
            'category' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'terms' => ['nullable', 'string'],
            'image' => ['nullable', 'url', 'max:255'],
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(4);
        $validated['is_active'] = $request->boolean('is_active', true);

        Facility::create($validated);

        return back()->with('success', 'Fasilitas kampus baru berhasil ditambahkan.');
    }

    /**
     * Update an existing master facility.
     */
    public function updateFacility(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:room,equipment'],
            'category' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'terms' => ['nullable', 'string'],
            'image' => ['nullable', 'url', 'max:255'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $facility->update($validated);

        return back()->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    /**
     * Toggle active state of a facility.
     */
    public function toggleFacilityStatus(Facility $facility): RedirectResponse
    {
        $facility->update(['is_active' => ! $facility->is_active]);
        $statusMsg = $facility->is_active ? 'diaktifkan kembali' : 'dinonaktifkan sementara';

        return back()->with('success', "Fasilitas {$facility->name} berhasil {$statusMsg}.");
    }

    /**
     * Delete a facility.
     */
    public function destroyFacility(Facility $facility): RedirectResponse
    {
        $activeBookingsCount = $facility->bookings()
            ->whereIn('status', [FacilityBooking::STATUS_PENDING, FacilityBooking::STATUS_APPROVED])
            ->count();

        if ($activeBookingsCount > 0) {
            return back()->with('error', 'Fasilitas tidak dapat dihapus karena masih memiliki peminjaman aktif/menunggu.');
        }

        $name = $facility->name;
        $facility->delete();

        return back()->with('success', "Fasilitas {$name} berhasil dihapus.");
    }
}
