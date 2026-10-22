<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FundingController as AdminFundingController;
use App\Http\Controllers\Admin\PeriodController as AdminPeriodController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Admin\UkmManagementController as AdminUkmController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dosen\ReviewController as DosenReviewController;
use App\Http\Controllers\Mahasiswa\ActivityController as MahasiswaActivityController;
use App\Http\Controllers\Mahasiswa\ApplicantController as MahasiswaApplicantController;
use App\Http\Controllers\Mahasiswa\FundingController as MahasiswaFundingController;
use App\Http\Controllers\Mahasiswa\StructureController as MahasiswaStructureController;
use App\Http\Controllers\Mahasiswa\UkmController as MahasiswaUkmController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/ukm', [PublicController::class, 'ukmList'])->name('ukm.index');
Route::get('/ukm/{slug}', [PublicController::class, 'ukmDetail'])->name('ukm.show');
Route::post('/ukm/{slug}/apply', [PublicController::class, 'applyUkm'])->name('ukm.apply');
Route::get('/event', [PublicController::class, 'activities'])->name('events.index');
Route::get('/kegiatan', [PublicController::class, 'activities'])->name('activities.index');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/quick-login/{role}/{identifier?}', [AuthController::class, 'quickLogin'])->name('quick-login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Notifications Routes (All Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

/*
|--------------------------------------------------------------------------
| Mahasiswa (Pengurus UKM) Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [MahasiswaUkmController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [MahasiswaUkmController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [MahasiswaUkmController::class, 'updateProfile'])->name('profile.update');
        Route::post('/submit', [MahasiswaUkmController::class, 'submitForReview'])->name('submit');

        // Struktur Organisasi
        Route::get('/structure', [MahasiswaStructureController::class, 'index'])->name('structure.index');
        Route::post('/structure', [MahasiswaStructureController::class, 'store'])->name('structure.store');
        Route::put('/structure/{member}', [MahasiswaStructureController::class, 'update'])->name('structure.update');
        Route::delete('/structure/{member}', [MahasiswaStructureController::class, 'destroy'])->name('structure.destroy');

        // Pendaftar Calon Anggota Baru (Open Recruitment)
        Route::get('/applicants', [MahasiswaApplicantController::class, 'index'])->name('applicants.index');
        Route::get('/applicants/export', [MahasiswaApplicantController::class, 'exportCsv'])->name('applicants.export');
        Route::put('/applicants/{applicant}/status', [MahasiswaApplicantController::class, 'updateStatus'])->name('applicants.update-status');
        Route::delete('/applicants/{applicant}', [MahasiswaApplicantController::class, 'destroy'])->name('applicants.destroy');

        // Kegiatan / Program Kerja
        Route::get('/activities', [MahasiswaActivityController::class, 'index'])->name('activities.index');
        Route::post('/activities', [MahasiswaActivityController::class, 'store'])->name('activities.store');
        Route::put('/activities/{activity}', [MahasiswaActivityController::class, 'update'])->name('activities.update');
        Route::delete('/activities/{activity}', [MahasiswaActivityController::class, 'destroy'])->name('activities.destroy');

        // Pengajuan Dana Bantuan & LPJ Kuitansi
        Route::get('/funding', [MahasiswaFundingController::class, 'index'])->name('funding.index');
        Route::get('/funding/create', [MahasiswaFundingController::class, 'create'])->name('funding.create');
        Route::post('/funding', [MahasiswaFundingController::class, 'store'])->name('funding.store');
        Route::get('/funding/{proposal}', [MahasiswaFundingController::class, 'show'])->name('funding.show');
        Route::post('/funding/{proposal}/receipts', [MahasiswaFundingController::class, 'storeReceipt'])->name('funding.receipts.store');
    });

/*
|--------------------------------------------------------------------------
| Dosen Pembimbing Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        Route::get('/dashboard', [DosenReviewController::class, 'dashboard'])->name('dashboard');
        Route::get('/ukm/{ukm}', [DosenReviewController::class, 'show'])->name('ukm.show');
        Route::post('/ukm/{ukm}/approve', [DosenReviewController::class, 'approve'])->name('ukm.approve');
        Route::post('/ukm/{ukm}/reject', [DosenReviewController::class, 'requestRevision'])->name('ukm.reject');
    });

/*
|--------------------------------------------------------------------------
| Admin Kemahasiswaan Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Validasi & Publikasi Pengajuan UKM
        Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{ukm}', [AdminSubmissionController::class, 'show'])->name('submissions.show');
        Route::post('/submissions/{ukm}/publish', [AdminSubmissionController::class, 'publish'])->name('submissions.publish');
        Route::post('/submissions/{ukm}/reject', [AdminSubmissionController::class, 'reject'])->name('submissions.reject');

        // Manajemen UKM
        Route::resource('ukms', AdminUkmController::class)->except(['show']);

        // Data Master: Kategori
        Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        // Data Master: Periode Kepengurusan
        Route::get('/periods', [AdminPeriodController::class, 'index'])->name('periods.index');
        Route::post('/periods', [AdminPeriodController::class, 'store'])->name('periods.store');
        Route::put('/periods/{period}', [AdminPeriodController::class, 'update'])->name('periods.update');
        Route::post('/periods/{period}/set-active', [AdminPeriodController::class, 'setActive'])->name('periods.set-active');
        Route::delete('/periods/{period}', [AdminPeriodController::class, 'destroy'])->name('periods.destroy');
        Route::get('/periods/{period}/representatives', [AdminPeriodController::class, 'representatives'])->name('periods.representatives');
        Route::post('/periods/{period}/representatives', [AdminPeriodController::class, 'storeRepresentative'])->name('periods.representatives.store');
        Route::put('/periods/{period}/representatives/{representative}', [AdminPeriodController::class, 'updateRepresentative'])->name('periods.representatives.update');
        Route::delete('/periods/{period}/representatives/{representative}', [AdminPeriodController::class, 'destroyRepresentative'])->name('periods.representatives.destroy');

        // Manajemen Pengguna (Admin, Dosen, Mahasiswa)
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Pengelolaan Dana Bantuan & LPJ Kuitansi UKM
        Route::get('/funding', [AdminFundingController::class, 'index'])->name('funding.index');
        Route::get('/funding/{proposal}', [AdminFundingController::class, 'show'])->name('funding.show');
        Route::post('/funding/{proposal}/approve', [AdminFundingController::class, 'approve'])->name('funding.approve');
        Route::post('/funding/{proposal}/reject', [AdminFundingController::class, 'reject'])->name('funding.reject');
        Route::post('/funding/{proposal}/complete', [AdminFundingController::class, 'complete'])->name('funding.complete');
        Route::get('/funding/{proposal}/print', [AdminFundingController::class, 'print'])->name('funding.print');
        Route::post('/funding/receipts/{receipt}/verify', [AdminFundingController::class, 'verifyReceipt'])->name('funding.receipts.verify');

        // Rekapitulasi & Laporan Eksekutif Kemahasiswaan
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [AdminReportController::class, 'print'])->name('reports.print');
    });
