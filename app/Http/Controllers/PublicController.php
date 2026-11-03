<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Show public landing page.
     */
    public function index(): View
    {
        $categories = Category::withCount(['ukms' => function ($q) {
            $q->where('status', Ukm::STATUS_PUBLISHED);
        }])->get();

        $featuredUkms = Ukm::with(['category', 'leader', 'advisor'])
            ->withCount(['members', 'activities'])
            ->where('status', Ukm::STATUS_PUBLISHED)
            ->latest('published_at')
            ->take(3)
            ->get();

        $allUkms = Ukm::where('status', Ukm::STATUS_PUBLISHED)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'category_id', 'slogan', 'logo']);

        $upcomingActivities = Activity::with('ukm')
            ->whereHas('ukm', function ($q) {
                $q->where('status', Ukm::STATUS_PUBLISHED);
            })
            ->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->take(4)
            ->get();

        $stats = [
            'total_ukms' => Ukm::where('status', Ukm::STATUS_PUBLISHED)->count(),
            'total_categories' => Category::count(),
            'total_activities' => Activity::whereHas('ukm', fn ($q) => $q->where('status', Ukm::STATUS_PUBLISHED))->count(),
            'total_members' => OrganizationMember::whereHas('ukm', fn ($q) => $q->where('status', Ukm::STATUS_PUBLISHED))->count(),
        ];

        return view('public.index', compact('categories', 'featuredUkms', 'allUkms', 'upcomingActivities', 'stats'));
    }

    /**
     * Browse UKMs catalog with search & filter.
     */
    public function ukmList(Request $request): View
    {
        $query = Ukm::with(['category', 'leader'])
            ->withCount('members')
            ->where('status', Ukm::STATUS_PUBLISHED);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->query('category'));
            });
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slogan', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $ukms = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::withCount(['ukms' => fn ($q) => $q->where('status', Ukm::STATUS_PUBLISHED)])->get();

        return view('public.ukm-list', compact('ukms', 'categories'));
    }

    /**
     * Show UKM profile & structure detail.
     */
    public function ukmDetail(string $slug): View
    {
        // Allow author, advisor, or admin to preview non-published UKM
        $ukmQuery = Ukm::with(['category', 'leader', 'advisor', 'advisors']);

        if (! Auth::check() || ! (Auth::user()->isAdmin() || Auth::user()->isLecturer())) {
            $ukmQuery->where(function ($q) {
                $q->where('status', Ukm::STATUS_PUBLISHED);
                if (Auth::check()) {
                    $q->orWhere('leader_id', Auth::id());
                }
            });
        }

        $ukm = $ukmQuery->where('slug', $slug)->firstOrFail();

        // Get active period
        $activePeriod = Period::where('is_active', true)->first() ?? Period::latest()->first();

        // Load members for active period, or fallback to all members
        $membersQuery = $ukm->members();
        if ($activePeriod) {
            $membersQuery->where('period_id', $activePeriod->id);
        }
        $members = $membersQuery->orderBy('level')->orderBy('order')->get();

        // Group members by hierarchical tier
        $structure = [
            'pimpinan' => $members->whereIn('level', [1, 2]),
            'divisi' => $members->where('level', '>=', 3)->groupBy('department_division'),
        ];

        // Load activities
        $activities = $ukm->activities()->with('photos')->latest('event_date')->take(6)->get();

        return view('public.ukm-detail', compact('ukm', 'activePeriod', 'structure', 'members', 'activities'));
    }

    /**
     * Public activities & events list with pricing category filter (gratis / berbayar).
     */
    public function activities(Request $request): View
    {
        $baseQuery = Activity::with(['ukm.category'])
            ->whereHas('ukm', fn ($q) => $q->where('status', Ukm::STATUS_PUBLISHED));

        // Event pricing category: 'all', 'gratis', 'berbayar'
        $pricing = $request->query('pricing', $request->query('type', $request->query('category', 'all')));
        if (! in_array($pricing, ['gratis', 'berbayar', 'all'], true)) {
            $pricing = 'all';
        }

        $query = clone $baseQuery;

        if ($pricing === 'gratis') {
            $query->where('is_paid', false);
        } elseif ($pricing === 'berbayar') {
            $query->where('is_paid', true);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Event counters
        $totalEventsCount = (clone $baseQuery)->count();
        $freeEventsCount = (clone $baseQuery)->where('is_paid', false)->count();
        $paidEventsCount = (clone $baseQuery)->where('is_paid', true)->count();

        $activities = $query->orderByDesc('event_date')->paginate(12)->withQueryString();

        return view('public.activities', compact(
            'activities',
            'pricing',
            'totalEventsCount',
            'freeEventsCount',
            'paidEventsCount'
        ));
    }

    /**
     * Submit an open recruitment registration application for an UKM.
     */
    public function applyUkm(Request $request, string $slug): RedirectResponse
    {
        $ukm = Ukm::where('slug', $slug)->where('status', Ukm::STATUS_PUBLISHED)->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nim' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'faculty' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:100'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:14'],
            'division_preference' => ['nullable', 'string', 'max:100'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'ktm' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $activePeriod = Period::where('is_active', true)->first();
        $validated['ukm_id'] = $ukm->id;
        $validated['period_id'] = $activePeriod?->id;
        $validated['status'] = UkmApplicant::STATUS_PENDING;

        if ($request->hasFile('ktm')) {
            $validated['ktm_path'] = $request->file('ktm')->store('applicants/ktm', 'public');
        }

        if ($request->hasFile('cv')) {
            $validated['cv_path'] = $request->file('cv')->store('applicants/cv', 'public');
        }

        $applicant = UkmApplicant::create($validated);

        // Send in-app notification to the UKM leader/representative if exists
        if ($ukm->leader_id) {
            AppNotification::send(
                $ukm->leader_id,
                'Pendaftar Baru UKM',
                "Mahasiswa {$applicant->name} ({$applicant->nim}) telah mendaftar menjadi calon anggota {$ukm->name}.",
                'applicant',
                route('mahasiswa.applicants.index')
            );
        }

        return redirect()->route('oprec.check-status', ['nim' => $applicant->nim])
            ->with('success', "Pendaftaran Anda ke {$ukm->name} berhasil dikirim! Silakan pantau status seleksi Anda di halaman ini.");
    }

    /**
     * Portal Open Recruitment terpadu universitas.
     */
    public function oprecIndex(Request $request): View
    {
        $categories = Category::withCount(['ukms' => function ($q) {
            $q->where('status', Ukm::STATUS_PUBLISHED)->where('is_recruitment_open', true);
        }])->get();

        $query = Ukm::with(['category', 'leader'])
            ->withCount('applicants')
            ->where('status', Ukm::STATUS_PUBLISHED)
            ->where('is_recruitment_open', true);

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->query('kategori')));
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('recruitment_title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $recruitingUkms = $query->latest('recruitment_start_date')->paginate(9)->withQueryString();

        $stats = [
            'total_open' => Ukm::where('status', Ukm::STATUS_PUBLISHED)->where('is_recruitment_open', true)->count(),
            'total_applicants' => UkmApplicant::count(),
            'total_accepted' => UkmApplicant::where('status', UkmApplicant::STATUS_ACCEPTED)->count(),
        ];

        return view('public.oprec.index', compact('recruitingUkms', 'categories', 'stats'));
    }

    /**
     * Detail pendaftaran Open Recruitment per UKM.
     */
    public function oprecDetail(string $slug): View
    {
        $ukm = Ukm::with(['category', 'leader', 'activities' => fn ($q) => $q->latest('event_date')->take(3)])
            ->where('slug', $slug)
            ->where('status', Ukm::STATUS_PUBLISHED)
            ->firstOrFail();

        return view('public.oprec.detail', compact('ukm'));
    }

    /**
     * Mahasiswa dapat mengecek status kelulusan berkas & wawancara secara terbuka menggunakan NIM.
     */
    public function checkApplicantStatus(Request $request): View
    {
        $nim = trim((string) $request->query('nim'));
        $applications = collect();

        if ($nim !== '') {
            $applications = UkmApplicant::with(['ukm.category', 'period'])
                ->where('nim', $nim)
                ->latest()
                ->get();
        }

        return view('public.oprec.check-status', compact('nim', 'applications'));
    }

    /**
     * View campus facilities & public booking schedule.
     */
    public function facilitiesSchedule(Request $request): View
    {
        $type = $request->query('type');
        $facilityId = $request->query('facility_id');

        $facilitiesQuery = Facility::where('is_active', true);
        if ($type && in_array($type, [Facility::TYPE_ROOM, Facility::TYPE_EQUIPMENT], true)) {
            $facilitiesQuery->where('type', $type);
        }
        $facilities = $facilitiesQuery->orderBy('type')->orderBy('name')->get();

        $bookingsQuery = FacilityBooking::with(['facility', 'ukm'])
            ->where('status', FacilityBooking::STATUS_APPROVED)
            ->where('end_time', '>=', now()->startOfDay());

        if ($facilityId) {
            $bookingsQuery->where('facility_id', $facilityId);
        }

        $approvedBookings = $bookingsQuery->orderBy('start_time')->paginate(12)->withQueryString();

        return view('public.facilities', compact('facilities', 'approvedBookings', 'type', 'facilityId'));
    }

    /**
     * Public verification portal for SIK (Surat Izin Kegiatan).
     */
    public function verifyPermit(Request $request, ?string $permitNumber = null): View
    {
        $search = $permitNumber ?? $request->query('q');
        $permit = null;
        $searched = false;

        if ($search) {
            $searched = true;
            $permit = ActivityPermit::with(['ukm.category', 'ukm.leader', 'reviewer'])
                ->where(function ($q) use ($search) {
                    $q->where('permit_number', $search)
                        ->orWhere('permit_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                })
                ->where('status', ActivityPermit::STATUS_APPROVED)
                ->first();
        }

        $recentApprovedPermits = ActivityPermit::with(['ukm'])
            ->where('status', ActivityPermit::STATUS_APPROVED)
            ->latest('approved_at')
            ->take(6)
            ->get();

        return view('public.permits.verify', compact('permit', 'search', 'searched', 'recentApprovedPermits'));
    }
}
