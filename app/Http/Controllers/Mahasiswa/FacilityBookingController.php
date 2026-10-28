<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityBookingController extends Controller
{
    /**
     * Display a listing of facilities and the UKM's booking history.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus atau pemegang akses UKM.');
        }

        $typeFilter = $request->query('type');
        $facilitiesQuery = Facility::where('is_active', true);

        if ($typeFilter && in_array($typeFilter, [Facility::TYPE_ROOM, Facility::TYPE_EQUIPMENT], true)) {
            $facilitiesQuery->where('type', $typeFilter);
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $facilitiesQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $facilities = $facilitiesQuery->orderBy('type')->orderBy('name')->get();

        $bookings = $ukm->facilityBookings()
            ->with(['facility', 'approver', 'activity'])
            ->latest()
            ->paginate(10);

        // Schedule of approved bookings across campus for conflict visibility
        $upcomingBookings = FacilityBooking::with(['facility', 'ukm'])
            ->where('status', FacilityBooking::STATUS_APPROVED)
            ->where('end_time', '>=', now())
            ->orderBy('start_time')
            ->take(12)
            ->get();

        return view('mahasiswa.facilities.index', compact(
            'ukm',
            'facilities',
            'bookings',
            'upcomingBookings',
            'typeFilter'
        ));
    }

    /**
     * Show the form for creating a new booking request.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus atau pemegang akses UKM.');
        }

        $facilities = Facility::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $activities = $ukm->activities()->orderByDesc('event_date')->take(15)->get();
        $selectedFacilityId = $request->query('facility_id');

        return view('mahasiswa.facilities.create', compact(
            'ukm',
            'facilities',
            'activities',
            'selectedFacilityId'
        ));
    }

    /**
     * Store a newly created facility booking request.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $ukm = $user->accessibleUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum terdaftar sebagai pengurus atau pemegang akses UKM.');
        }

        $validated = $request->validate([
            'facility_id' => ['required', 'exists:facilities,id'],
            'purpose' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date', 'after:now'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'borrower_name' => ['required', 'string', 'max:150'],
            'borrower_phone' => ['required', 'string', 'max:50'],
            'activity_id' => ['nullable', 'exists:activities,id'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'start_time.after' => 'Waktu mulai peminjaman harus berupa waktu yang akan datang.',
            'end_time.after' => 'Waktu selesai peminjaman harus setelah waktu mulai.',
            'supporting_document.max' => 'Ukuran file surat permohonan maksimal 5MB.',
        ]);

        $facility = Facility::findOrFail($validated['facility_id']);

        if (! $facility->is_active) {
            return back()->withInput()->with('error', 'Fasilitas ini sedang dinonaktifkan untuk pemeliharaan/perbaikan.');
        }

        // Strict Conflict Prevention (Anti-Bentrok)
        if ($facility->hasConflict($validated['start_time'], $validated['end_time'])) {
            $conflictingBooking = $facility->bookings()
                ->whereIn('status', [FacilityBooking::STATUS_APPROVED, FacilityBooking::STATUS_PENDING])
                ->where(function ($q) use ($validated) {
                    $q->where('start_time', '<', $validated['end_time'])
                        ->where('end_time', '>', $validated['start_time']);
                })
                ->with('ukm')
                ->first();

            $ukmName = $conflictingBooking?->ukm?->name ?? 'organisasi lain';
            $startTimeFormatted = Carbon::parse($conflictingBooking?->start_time)->isoFormat('dddd, D MMMM Y HH:mm');
            $endTimeFormatted = Carbon::parse($conflictingBooking?->end_time)->format('HH:mm');

            return back()->withInput()->with('error', "Jadwal bentrok! {$facility->name} telah dipesan oleh {$ukmName} pada rentang waktu {$startTimeFormatted} - {$endTimeFormatted} WIB. Silakan pilih ruangan lain atau atur jam yang berbeda.");
        }

        // Handle document upload
        $docPath = null;
        if ($request->hasFile('supporting_document')) {
            $docPath = $request->file('supporting_document')->store('facility-documents', 'public');
        }

        $booking = FacilityBooking::create([
            'facility_id' => $facility->id,
            'ukm_id' => $ukm->id,
            'user_id' => $user->id,
            'activity_id' => $validated['activity_id'] ?? null,
            'purpose' => $validated['purpose'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => FacilityBooking::STATUS_PENDING,
            'borrower_name' => $validated['borrower_name'],
            'borrower_phone' => $validated['borrower_phone'],
            'supporting_document' => $docPath,
        ]);

        // Send In-App notification to operators and administrators
        $staffMembers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])->get();
        foreach ($staffMembers as $staff) {
            AppNotification::send(
                $staff,
                'Pengajuan Peminjaman Fasilitas Baru',
                "{$ukm->name} mengajukan peminjaman {$facility->name} untuk acara: {$booking->purpose}.",
                'info',
                route('admin.facilities.bookings')
            );
        }

        return redirect()->route('mahasiswa.facilities.show', $booking)
            ->with('success', "Pengajuan peminjaman {$facility->name} berhasil dikirim dengan kode: {$booking->booking_code}. Menunggu verifikasi Biro Kemahasiswaan.");
    }

    /**
     * Display the specified booking details.
     */
    public function show(FacilityBooking $booking): View|RedirectResponse
    {
        $user = auth()->user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $booking->ukm_id !== $ukm->id) {
            abort(403, 'Akses ditolak. Anda tidak memiliki akses ke berkas peminjaman ini.');
        }

        $booking->load(['facility', 'ukm', 'approver', 'activity']);

        return view('mahasiswa.facilities.show', compact('ukm', 'booking'));
    }

    /**
     * Cancel a pending booking request.
     */
    public function cancel(FacilityBooking $booking): RedirectResponse
    {
        $user = auth()->user();
        $ukm = $user->accessibleUkm();

        if (! $ukm || $booking->ukm_id !== $ukm->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $booking->isPending()) {
            return back()->with('error', 'Hanya pengajuan dengan status Menunggu yang dapat dibatalkan.');
        }

        $booking->update([
            'status' => FacilityBooking::STATUS_CANCELLED,
            'admin_notes' => 'Dibatalkan oleh pemohon UKM pada '.now()->format('d/m/Y H:i'),
        ]);

        return back()->with('success', 'Pengajuan peminjaman fasilitas berhasil dibatalkan.');
    }

    /**
     * Print official booking confirmation slip.
     */
    public function printSlip(FacilityBooking $booking): View|RedirectResponse
    {
        $user = auth()->user();
        $ukm = $user->accessibleUkm();

        // Accessible by the owning UKM or University Staff
        if (! $user->isUniversityStaff() && (! $ukm || $booking->ukm_id !== $ukm->id)) {
            abort(403, 'Akses ditolak.');
        }

        $booking->load(['facility', 'ukm', 'approver', 'activity']);

        return view('mahasiswa.facilities.print', compact('booking'));
    }
}
