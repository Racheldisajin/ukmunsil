<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! empty($roles)) {
            $userRole = $request->user()->role;
            $allowed = false;

            foreach ($roles as $allowedRole) {
                if ($userRole === $allowedRole) {
                    $allowed = true;
                    break;
                }
                // Aliasing for backward compatibility & university staff roles
                if ($allowedRole === 'admin' && in_array($userRole, ['admin', 'operator', 'bendahara_univ', 'katim_kemahasiswaan', 'wr_3'], true)) {
                    $allowed = true;
                    break;
                }
                if ($allowedRole === 'dosen' && in_array($userRole, ['dosen', 'pembina'], true)) {
                    $allowed = true;
                    break;
                }
                if ($allowedRole === 'university_staff' && in_array($userRole, ['admin', 'operator', 'bendahara_univ', 'katim_kemahasiswaan', 'wr_3'], true)) {
                    $allowed = true;
                    break;
                }
            }

            if (! $allowed) {
                // Redirect to appropriate dashboard based on their role
                $dashboardRoute = match ($userRole) {
                    'admin', 'operator', 'katim_kemahasiswaan', 'wr_3', 'bendahara_univ' => 'admin.dashboard',
                    'dosen', 'pembina' => 'dosen.dashboard',
                    default => 'mahasiswa.dashboard',
                };

                return redirect()->route($dashboardRoute)->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
            }
        }

        // Enforce fine-grained access boundaries among University Staff roles
        if ($request->user()->isUniversityStaff() && $request->routeIs('admin.*')) {
            $user = $request->user();

            // 1. User Account Management: Only Super Administrator (Operator, Katim, WR 3, Bendahara cannot manage users)
            if ($request->routeIs('admin.users.*') && ! $user->canManageUsers()) {
                return redirect()->route('admin.dashboard')->with('error', 'Akses dibatasi. Manajemen pengguna dan akun sistem hanya dapat dikelola oleh Super Administrator.');
            }

            // 2. UKM Master Mutating Actions (Create, Store, Edit, Update, Delete, Toggle Status, Update Status): Super Admin Only
            // Non-SuperAdmin roles (Operator, Warek, Katim, Bendahara) are read-only on UKM master records
            if ($request->routeIs(['admin.ukms.create', 'admin.ukms.store', 'admin.ukms.edit', 'admin.ukms.update', 'admin.ukms.destroy', 'admin.ukms.toggle-status', 'admin.ukms.update-status']) && ! $user->isSuperAdmin()) {
                return redirect()->route('admin.ukms.index')->with('error', 'Akses dibatasi. Pengelolaan dan penetapan data master UKM hanya dapat dilakukan oleh Super Administrator. Gunakan menu Validasi Pengajuan UKM untuk telaah ormawa.');
            }

            // 3. Centralized Ormawa Document Archives (Store & Destroy): Only Super Admin & Operator Kemahasiswaan
            // Katim, Warek & other executive roles have read-only oversight (view & download)
            if ($request->routeIs(['admin.documents.store', 'admin.documents.destroy']) && ! $user->canManageArchives()) {
                return redirect()->route('admin.documents.index')->with('error', 'Akses dibatasi. Pengelolaan berkas arsip ormawa (tambah & hapus) merupakan tugas operasional Staf Kemahasiswaan.');
            }

            // 4. Data Master (Kategori, Periode, Slide, Berita): Mutating actions only for Admin & Operator Kemahasiswaan
            // Katim and Warek have Read-Only view access to index, but cannot mutate records
            if ($request->routeIs(['admin.categories.store', 'admin.categories.update', 'admin.categories.destroy', 'admin.periods.store', 'admin.periods.update', 'admin.periods.destroy', 'admin.periods.set-active', 'admin.slides.store', 'admin.slides.update', 'admin.slides.destroy', 'admin.news.store', 'admin.news.update', 'admin.news.destroy']) && ! $user->canManageMasterData()) {
                $redirectRoute = 'admin.dashboard';
                if ($request->routeIs('admin.categories.*')) {
                    $redirectRoute = 'admin.categories.index';
                } elseif ($request->routeIs('admin.periods.*')) {
                    $redirectRoute = 'admin.periods.index';
                } elseif ($request->routeIs('admin.slides.*')) {
                    $redirectRoute = 'admin.slides.index';
                } elseif ($request->routeIs('admin.news.*')) {
                    $redirectRoute = 'admin.news.index';
                }

                return redirect()->route($redirectRoute)
                    ->with('error', 'Akses dibatasi. Modifikasi data master kategori, periode, slide, dan berita merupakan kewenangan Operator Kemahasiswaan.');
            }

            // Bendahara doesn't need to view categories or periods (focussed on financial & activity report audit)
            if (($request->routeIs('admin.categories.*') || $request->routeIs('admin.periods.*')) && $user->isBendahara()) {
                return redirect()->route('admin.dashboard')->with('error', 'Akses dibatasi. Bendahara Universitas berfokus sebagai PIC pelaporan kegiatan, audit pendanaan, dan verifikasi LPJ.');
            }

            // 5. Input Manual SIK Kegiatan: Super Admin, Operator, & Katim Kemahasiswaan
            // Warek is Read-Only on creation; Bendahara focuses on financial & activity audit
            if ($request->routeIs(['admin.permits.create', 'admin.permits.store'])) {
                if ($user->isWr3()) {
                    return redirect()->route('admin.permits.index')->with('error', 'Akses dibatasi. Pimpinan Rektorat (WR 3) berfokus pada pengawasan eksekutif dan validasi.');
                }
                if ($user->isBendahara()) {
                    return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Bendahara Universitas berfokus pada audit pendanaan, verifikasi LPJ, dan pelaporan kegiatan.');
                }
            }

            // 6. Atur & Kirim Surat Balasan Resmi SIK: Hanya Pengelola SIK (Admin, Operator, Katim, WR 3)
            if ($request->routeIs(['admin.permits.letter.edit', 'admin.permits.letter.update', 'admin.permits.letter.send'])) {
                if ($user->isBendahara()) {
                    return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Pengelolaan surat balasan resmi SIK merupakan kewenangan Pengelola SIK Kemahasiswaan.');
                }
            }

            // 3. Evaluasi & Persetujuan RAB Bertingkat (Katim & WR 3)
            if ($request->routeIs('admin.funding.katim.approve') && ! $user->canApproveKatim()) {
                return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Evaluasi dan persetujuan RAB tahap 2 merupakan wewenang Ketua Kemahasiswaan.');
            }

            if ($request->routeIs('admin.funding.wr3.approve') && ! $user->canApproveWr3()) {
                return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Pengesahan disposisi pencairan dana akhir merupakan wewenang Wakil Rektor 3.');
            }

            if (($request->routeIs('admin.funding.approve') || $request->routeIs('admin.funding.complete')) && ! $user->canApproveFunding()) {
                return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Penetapan dan rasionalisasi pagu dana bantuan UKM merupakan wewenang Operator Kemahasiswaan.');
            }

            if ($request->routeIs('admin.funding.reject') && ! ($user->canApproveFunding() || $user->canApproveKatim() || $user->canApproveWr3())) {
                return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Penolakan dan evaluasi dana bantuan UKM merupakan wewenang Kemahasiswaan dan Rektorat.');
            }

            // 4. Audit & Verifikasi LPJ / Kuitansi: Admin, Operator Kemahasiswaan, dan Bendahara Universitas
            if (($request->routeIs('admin.funding.lpj.verify') || $request->routeIs('admin.funding.receipts.verify')) && ! $user->canVerifyLpj()) {
                return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Audit dan verifikasi LPJ / kuitansi merupakan wewenang Operator Kemahasiswaan dan Bendahara Universitas.');
            }

            // 5. Validasi & Modifikasi Data UKM: Bendahara dibatasi (fokus pada keuangan & LPJ)
            if ($user->isBendahara() && ($request->routeIs('admin.submissions.*') || $request->routeIs('admin.ukms.create') || $request->routeIs('admin.ukms.edit') || $request->routeIs('admin.ukms.destroy') || $request->routeIs('admin.ukms.store') || $request->routeIs('admin.ukms.update'))) {
                return redirect()->route('admin.funding.index')->with('error', 'Akses dibatasi. Bendahara Universitas berfokus pada audit pendanaan, verifikasi LPJ, dan pelaporan realisasi.');
            }
        }

        if ($request->user()->isStudent() && $request->routeIs('mahasiswa.*') && ! $request->routeIs(['mahasiswa.dashboard', 'mahasiswa.permits.*'])) {
            $ukm = $request->user()->accessibleUkm();
            $isRep = $request->user()->isCurrentPeriodRepresentative();
            $hasUpload = $request->user()->hasUploadAccess();

            // If user has no associated UKM at all in active period
            if (! $ukm) {
                return redirect()->route('mahasiswa.dashboard')->with('error', 'Akses dibatasi. Hak akses pengelolaan UKM hanya berlaku untuk perwakilan mahasiswa dan anggota pada periode kepengurusan yang sedang aktif.');
            }

            // Representative only routes
            $representativeOnlyRoutes = [
                'mahasiswa.structure.*',
                'mahasiswa.accounts.*',
                'mahasiswa.profile.*',
                'mahasiswa.submit',
                'mahasiswa.applicants.*',
            ];

            if (! $isRep) {
                foreach ($representativeOnlyRoutes as $routePattern) {
                    if ($request->routeIs($routePattern)) {
                        return redirect()->route('mahasiswa.dashboard')->with('error', 'Halaman ini hanya dapat dikelola oleh Perwakilan Resmi UKM.');
                    }
                }
            }

            // If a member has NO upload access at all, they can view documents/activities, but cannot access funding
            if (! $isRep && ! $hasUpload && $request->routeIs('mahasiswa.funding.*')) {
                return redirect()->route('mahasiswa.dashboard')->with('error', 'Akses dibatasi. Pengajuan dana dan LPJ hanya dapat diakses oleh Perwakilan Resmi UKM.');
            }
        }

        return $next($request);
    }
}
