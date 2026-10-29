<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\UkmApplicant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantController extends Controller
{
    /**
     * Display listing of member applicants for the current UKM.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Akses ditolak. Masa kepengurusan Anda tidak aktif.');
        }

        $query = $ukm->applicants()->with('period');

        if ($request->filled('status') && in_array($request->query('status'), ['pending', 'interview', 'accepted', 'rejected'], true)) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('division_preference', 'like', "%{$search}%");
            });
        }

        $applicants = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => $ukm->applicants()->count(),
            'pending' => $ukm->applicants()->where('status', UkmApplicant::STATUS_PENDING)->count(),
            'interview' => $ukm->applicants()->where('status', UkmApplicant::STATUS_INTERVIEW)->count(),
            'accepted' => $ukm->applicants()->where('status', UkmApplicant::STATUS_ACCEPTED)->count(),
            'rejected' => $ukm->applicants()->where('status', UkmApplicant::STATUS_REJECTED)->count(),
        ];

        return view('mahasiswa.applicants.index', compact('ukm', 'applicants', 'stats'));
    }

    /**
     * Update UKM open recruitment settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            abort(403, 'Akses tidak sah.');
        }

        $validated = $request->validate([
            'is_recruitment_open' => ['nullable', 'boolean'],
            'recruitment_title' => ['required', 'string', 'max:150'],
            'recruitment_start_date' => ['nullable', 'date'],
            'recruitment_end_date' => ['nullable', 'date', 'after_or_equal:recruitment_start_date'],
            'recruitment_requirements' => ['nullable', 'string', 'max:2000'],
            'recruitment_contact' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['is_recruitment_open'] = $request->boolean('is_recruitment_open');

        $ukm->update($validated);

        return back()->with('success', 'Pengaturan Open Recruitment berhasil diperbarui.');
    }

    /**
     * Update recruitment status (Accept / Reject / Interview) with optional add to structure.
     */
    public function updateStatus(Request $request, UkmApplicant $applicant): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm || $applicant->ukm_id !== $ukm->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,interview,accepted,rejected'],
            'notes' => ['nullable', 'string', 'max:500'],
            'interview_stage' => ['nullable', 'string', 'max:50'],
            'interview_schedule' => ['nullable', 'date'],
            'interview_location' => ['nullable', 'string', 'max:150'],
            'interview_notes' => ['nullable', 'string', 'max:500'],
            'add_to_structure' => ['nullable', 'boolean'],
            'position' => ['nullable', 'string', 'max:100'],
        ]);

        $updateData = [
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $applicant->notes,
            'reviewed_at' => now(),
        ];

        if ($validated['status'] === UkmApplicant::STATUS_INTERVIEW) {
            $updateData['interview_stage'] = $validated['interview_stage'] ?? 'Wawancara / Audisi';
            $updateData['interview_schedule'] = $validated['interview_schedule'] ?? $applicant->interview_schedule;
            $updateData['interview_location'] = $validated['interview_location'] ?? $applicant->interview_location;
            $updateData['interview_notes'] = $validated['interview_notes'] ?? $applicant->interview_notes;
        }

        $applicant->update($updateData);

        // Find matched student user for notifications
        $matchedUser = null;
        if ($applicant->email) {
            $matchedUser = User::where('email', $applicant->email)->first();
        }
        if (! $matchedUser && $applicant->nim) {
            $matchedUser = User::where('nip_nim', $applicant->nim)->first();
        }

        if ($validated['status'] === UkmApplicant::STATUS_INTERVIEW && $matchedUser) {
            $loc = $applicant->interview_location ? " di {$applicant->interview_location}" : '';
            AppNotification::send(
                $matchedUser->id,
                'Lolos Berkas & Jadwal Wawancara UKM',
                "Selamat! Anda lolos tahap berkas di {$ukm->name}. Jadwal wawancara/audisi Anda{$loc}. Cek status pendaftaran Anda di portal Oprec.",
                'interview_scheduled',
                route('oprec.check-status', ['nim' => $applicant->nim])
            );
        }

        // If accepted and user chose to add to organization structure
        if ($validated['status'] === UkmApplicant::STATUS_ACCEPTED && $request->boolean('add_to_structure')) {
            $activePeriod = Period::where('is_active', true)->first();

            OrganizationMember::create([
                'ukm_id' => $ukm->id,
                'period_id' => $activePeriod?->id,
                'user_id' => $matchedUser?->id,
                'name' => $applicant->name,
                'nim' => $applicant->nim,
                'phone' => $applicant->phone,
                'email' => $applicant->email,
                'position' => $validated['position'] ?: ($applicant->division_preference ? "Anggota {$applicant->division_preference}" : 'Anggota Pengurus'),
                'department_division' => $applicant->division_preference ?: 'Divisi Umum',
                'level' => 3,
                'can_upload' => false,
                'can_upload_activity' => false,
                'can_upload_document' => false,
                'order' => OrganizationMember::where('ukm_id', $ukm->id)->max('order') + 1,
            ]);

            if ($matchedUser) {
                AppNotification::send(
                    $matchedUser->id,
                    'Pendaftaran Anggota Diterima',
                    "Selamat! Pendaftaran Anda di {$ukm->name} telah diterima dan Anda resmi terdaftar dalam struktur kepengurusan.",
                    'applicant_accepted',
                    route('mahasiswa.dashboard')
                );
            }
        } elseif ($validated['status'] === UkmApplicant::STATUS_ACCEPTED && $matchedUser) {
            AppNotification::send(
                $matchedUser->id,
                'Diterima Menjadi Anggota UKM',
                "Selamat! Anda dinyatakan lolos seleksi penerimaan anggota baru di {$ukm->name}!",
                'applicant_accepted',
                route('oprec.check-status', ['nim' => $applicant->nim])
            );
        }

        $statusLabels = [
            UkmApplicant::STATUS_ACCEPTED => 'diterima lolos',
            UkmApplicant::STATUS_INTERVIEW => 'dipindahkan ke tahap wawancara',
            UkmApplicant::STATUS_REJECTED => 'ditolak',
            UkmApplicant::STATUS_PENDING => 'dikembalikan ke seleksi berkas',
        ];

        $label = $statusLabels[$validated['status']] ?? 'diperbarui';

        return back()->with('success', "Status pendaftaran {$applicant->name} berhasil {$label}!");
    }

    /**
     * Remove applicant record.
     */
    public function destroy(UkmApplicant $applicant): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm || $applicant->ukm_id !== $ukm->id) {
            abort(403);
        }

        $name = $applicant->name;
        $applicant->delete();

        return back()->with('success', "Data pendaftar {$name} berhasil dihapus.");
    }

    /**
     * Export applicants to clean CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $ukm = $user->activeRepresentedUkm();

        if (! $ukm) {
            abort(403);
        }

        $fileName = 'pendaftar_'.str()->slug($ukm->name).'_'.date('Ymd_His').'.csv';

        $applicants = $ukm->applicants()->with('period')->get();

        return response()->streamDownload(function () use ($applicants) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'ID',
                'Nama Lengkap',
                'NIM',
                'Email',
                'No Telepon/WA',
                'Fakultas',
                'Jurusan',
                'Semester',
                'Pilihan Divisi',
                'Alasan Bergabung',
                'Status Seleksi',
                'Catatan Review',
                'Tanggal Mendaftar',
            ]);

            foreach ($applicants as $app) {
                fputcsv($handle, [
                    $app->id,
                    $app->name,
                    $app->nim,
                    $app->email,
                    $app->phone,
                    $app->faculty ?? '-',
                    $app->department ?? '-',
                    $app->semester ?? '-',
                    $app->division_preference ?? '-',
                    $app->reason ?? '-',
                    strtoupper($app->status),
                    $app->notes ?? '-',
                    $app->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
