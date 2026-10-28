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

        if ($request->filled('status') && in_array($request->query('status'), ['pending', 'accepted', 'rejected'], true)) {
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

        $applicants = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => $ukm->applicants()->count(),
            'pending' => $ukm->applicants()->where('status', UkmApplicant::STATUS_PENDING)->count(),
            'accepted' => $ukm->applicants()->where('status', UkmApplicant::STATUS_ACCEPTED)->count(),
            'rejected' => $ukm->applicants()->where('status', UkmApplicant::STATUS_REJECTED)->count(),
        ];

        return view('mahasiswa.applicants.index', compact('ukm', 'applicants', 'stats'));
    }

    /**
     * Update recruitment status (Accept / Reject) with optional add to structure.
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
            'status' => ['required', 'in:accepted,rejected'],
            'notes' => ['nullable', 'string', 'max:500'],
            'add_to_structure' => ['nullable', 'boolean'],
            'position' => ['nullable', 'string', 'max:100'],
        ]);

        $applicant->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'reviewed_at' => now(),
        ]);

        // If accepted and user chose to add to organization structure
        if ($validated['status'] === UkmApplicant::STATUS_ACCEPTED && $request->boolean('add_to_structure')) {
            $activePeriod = Period::where('is_active', true)->first();

            $matchedUser = null;
            if ($applicant->email) {
                $matchedUser = User::where('email', $applicant->email)->first();
            }
            if (! $matchedUser && $applicant->nim) {
                $matchedUser = User::where('nip_nim', $applicant->nim)->first();
            }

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
        }

        $statusLabel = $validated['status'] === UkmApplicant::STATUS_ACCEPTED ? 'diterima' : 'ditolak';

        return back()->with('success', "Pendaftaran {$applicant->name} berhasil {$statusLabel}!");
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
