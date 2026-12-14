<?php

use App\Http\Controllers\AccountProfileController;
use App\Http\Controllers\Admin\ActivityManagementController as AdminActivityController;
use App\Http\Controllers\Admin\ActivityPermitManagementController as AdminPermitController;
use App\Http\Controllers\Admin\BudgetManagementController as AdminBudgetController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentManagementController as AdminDocumentController;
use App\Http\Controllers\Admin\FundingController as AdminFundingController;
use App\Http\Controllers\Admin\LandingSlideController as AdminLandingSlideController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PeriodController as AdminPeriodController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Admin\UkmManagementController as AdminUkmController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dosen\ProkerController as DosenProkerController;
use App\Http\Controllers\Dosen\ReviewController as DosenReviewController;
use App\Http\Controllers\Dosen\VirtualAccountController as DosenVirtualAccountController;
use App\Http\Controllers\Mahasiswa\ActivityController as MahasiswaActivityController;
use App\Http\Controllers\Mahasiswa\ActivityPermitController as MahasiswaPermitController;
use App\Http\Controllers\Mahasiswa\ApplicantController as MahasiswaApplicantController;
use App\Http\Controllers\Mahasiswa\DocumentController as MahasiswaDocumentController;
use App\Http\Controllers\Mahasiswa\FinanceController as MahasiswaFinanceController;
use App\Http\Controllers\Mahasiswa\FundingController as MahasiswaFundingController;
use App\Http\Controllers\Mahasiswa\MemberAccountController as MahasiswaMemberAccountController;
use App\Http\Controllers\Mahasiswa\PartnerController as MahasiswaPartnerController;
use App\Http\Controllers\Mahasiswa\StructureController as MahasiswaStructureController;
use App\Http\Controllers\Mahasiswa\UkmController as MahasiswaUkmController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\VirtualAccountQrisController;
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
Route::get('/proker', [PublicController::class, 'prokers'])->name('prokers.index');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');
Route::get('/sik/verifikasi/{permitNumber?}', [PublicController::class, 'verifyPermit'])->name('sik.verify');
Route::get('/oprec', [PublicController::class, 'oprecIndex'])->name('oprec.index');
Route::get('/oprec/cek-status', [PublicController::class, 'checkApplicantStatus'])->name('oprec.check-status');
Route::get('/oprec/{slug}', [PublicController::class, 'oprecDetail'])->name('oprec.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/quick-login/{role}/{identifier?}', [AuthController::class, 'quickLogin'])->name('quick-login');
Route::get('/roles', [AuthController::class, 'rolesPage'])->name('roles.index');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Notifications Routes (All Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/test', [NotificationController::class, 'testDispatch'])->name('notifications.test');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Personal Account & Biodata Settings (All Authenticated Users)
    Route::get('/pengaturan-akun', [AccountProfileController::class, 'edit'])->name('account.edit');
    Route::put('/pengaturan-akun', [AccountProfileController::class, 'update'])->name('account.update');
    Route::put('/pengaturan-akun/password', [AccountProfileController::class, 'updatePassword'])->name('account.password.update');
    Route::delete('/pengaturan-akun/avatar', [AccountProfileController::class, 'destroyAvatar'])->name('account.avatar.destroy');

    // Shared Access to Official UKM Documents (Admin, Dosen, Mahasiswa)
    Route::get('/documents/{document}/download', [MahasiswaDocumentController::class, 'download'])->name('documents.download');
    Route::get('/virtual-accounts/{virtualAccount}/qris', VirtualAccountQrisController::class)->name('virtual-accounts.qris');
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

        // Struktur Organisasi & Pengaturan Role Anggota
        Route::get('/structure', [MahasiswaStructureController::class, 'index'])->name('structure.index');
        Route::post('/structure', [MahasiswaStructureController::class, 'store'])->name('structure.store');
        Route::put('/structure/{member}', [MahasiswaStructureController::class, 'update'])->name('structure.update');
        Route::match(['post', 'patch'], '/structure/{member}/toggle-upload-access', [MahasiswaStructureController::class, 'toggleUploadAccess'])->name('structure.toggle-upload');
        Route::delete('/structure/{member}', [MahasiswaStructureController::class, 'destroy'])->name('structure.destroy');

        // Manajemen Akun Login Anggota & Pengurus UKM
        Route::get('/accounts', [MahasiswaMemberAccountController::class, 'index'])->name('accounts.index');
        Route::post('/accounts', [MahasiswaMemberAccountController::class, 'store'])->name('accounts.store');
        Route::put('/accounts/{member}', [MahasiswaMemberAccountController::class, 'update'])->name('accounts.update');
        Route::delete('/accounts/{member}', [MahasiswaMemberAccountController::class, 'destroy'])->name('accounts.destroy');

        // Pendaftar Calon Anggota Baru (Open Recruitment)
        Route::get('/applicants', [MahasiswaApplicantController::class, 'index'])->name('applicants.index');
        Route::put('/applicants/settings', [MahasiswaApplicantController::class, 'updateSettings'])->name('applicants.settings.update');
        Route::get('/applicants/export', [MahasiswaApplicantController::class, 'exportCsv'])->name('applicants.export');
        Route::put('/applicants/{applicant}/status', [MahasiswaApplicantController::class, 'updateStatus'])->name('applicants.update-status');
        Route::delete('/applicants/{applicant}', [MahasiswaApplicantController::class, 'destroy'])->name('applicants.destroy');

        // Kegiatan / Program Kerja (Upload Event & Dokumentasi)
        Route::get('/activities', [MahasiswaActivityController::class, 'index'])->name('activities.index');
        Route::post('/activities', [MahasiswaActivityController::class, 'store'])->name('activities.store');
        Route::put('/activities/{activity}', [MahasiswaActivityController::class, 'update'])->name('activities.update');
        Route::delete('/activities/{activity}', [MahasiswaActivityController::class, 'destroy'])->name('activities.destroy');
        Route::post('/activities/{activity}/photos', [MahasiswaActivityController::class, 'storePhotos'])->name('activities.photos.store');
        Route::delete('/activities/{activity}/photos/{photo}', [MahasiswaActivityController::class, 'destroyPhoto'])->name('activities.photos.destroy');

        // Dokumen Resmi UKM (Upload Dokumen, SK, AD/ART, Proposal, LPJ)
        Route::get('/documents', [MahasiswaDocumentController::class, 'index'])->name('documents.index');
        Route::post('/documents', [MahasiswaDocumentController::class, 'store'])->name('documents.store');
        Route::delete('/documents/{document}', [MahasiswaDocumentController::class, 'destroy'])->name('documents.destroy');
        Route::get('/documents/{document}/download', [MahasiswaDocumentController::class, 'download'])->name('documents.download');

        // Pengajuan Dana Bantuan & LPJ Kuitansi
        Route::get('/funding', [MahasiswaFundingController::class, 'index'])->name('funding.index');
        Route::get('/funding/create', [MahasiswaFundingController::class, 'create'])->name('funding.create');
        Route::post('/funding', [MahasiswaFundingController::class, 'store'])->name('funding.store');
        Route::get('/funding/{proposal}', [MahasiswaFundingController::class, 'show'])->name('funding.show');
        Route::post('/funding/{proposal}/receipts', [MahasiswaFundingController::class, 'storeReceipt'])->name('funding.receipts.store');
        Route::post('/funding/{proposal}/lpj', [MahasiswaFundingController::class, 'submitLpj'])->name('funding.lpj');

        // Pengajuan & Manajemen SIK (Surat Izin Kegiatan) - Internal & External
        Route::get('/sik', [MahasiswaPermitController::class, 'index'])->name('permits.index');
        Route::get('/sik/ajukan', [MahasiswaPermitController::class, 'create'])->name('permits.create');
        Route::post('/sik', [MahasiswaPermitController::class, 'store'])->name('permits.store');
        Route::get('/sik/{permit}', [MahasiswaPermitController::class, 'show'])->name('permits.show');
        Route::post('/sik/{permit}/batal', [MahasiswaPermitController::class, 'cancel'])->name('permits.cancel');
        Route::get('/sik/{permit}/cetak', [MahasiswaPermitController::class, 'printSlip'])->name('permits.print');
        Route::get('/sik/{permit}/surat-balasan/cetak', [MahasiswaPermitController::class, 'printOfficialLetter'])->name('permits.letter.print');
        Route::get('/sik/{permit}/surat-balasan/pdf', [MahasiswaPermitController::class, 'downloadPdf'])->name('permits.letter.pdf');
        Route::get('/sik/{permit}/surat-balasan/docx', [MahasiswaPermitController::class, 'downloadDocx'])->name('permits.letter.docx');
        Route::get('/sik/{permit}/surat-permohonan/cetak', [MahasiswaPermitController::class, 'printRequestLetter'])->name('permits.request.print');
        Route::post('/sik/{permit}/surat-permohonan/update', [MahasiswaPermitController::class, 'updateRequestLetter'])->name('permits.request.update');

        // Mitra UKM (Kemitraan & Kolaborasi)
        Route::get('/partners', [MahasiswaPartnerController::class, 'index'])->name('partners.index');
        Route::post('/partners', [MahasiswaPartnerController::class, 'store'])->name('partners.store');
        Route::put('/partners/{partner}', [MahasiswaPartnerController::class, 'update'])->name('partners.update');
        Route::delete('/partners/{partner}', [MahasiswaPartnerController::class, 'destroy'])->name('partners.destroy');

        // Buku Bendahara (Khusus) & Iuran Internal UKM
        Route::get('/finance', [MahasiswaFinanceController::class, 'index'])->name('finance.index');
        Route::post('/finance/transactions', [MahasiswaFinanceController::class, 'storeTransaction'])->name('finance.transactions.store');
        Route::delete('/finance/transactions/{transaction}', [MahasiswaFinanceController::class, 'destroyTransaction'])->name('finance.transactions.destroy');
        Route::post('/finance/dues', [MahasiswaFinanceController::class, 'storeDueBill'])->name('finance.dues.store');
        Route::put('/finance/dues/{due}/pay', [MahasiswaFinanceController::class, 'markDueAsPaid'])->name('finance.dues.pay');
        Route::delete('/finance/dues/{due}', [MahasiswaFinanceController::class, 'destroyDue'])->name('finance.dues.destroy');
        Route::get('/finance/print', [MahasiswaFinanceController::class, 'printReport'])->name('finance.print');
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
        Route::get('/ukm-bimbingan', [DosenReviewController::class, 'ukmIndex'])->name('ukms.index');
        Route::get('/ukm/{ukm}', [DosenReviewController::class, 'show'])->name('ukm.show');
        Route::post('/ukm/{ukm}/approve', [DosenReviewController::class, 'approve'])->name('ukm.approve');
        Route::post('/ukm/{ukm}/reject', [DosenReviewController::class, 'requestRevision'])->name('ukm.reject');

        // Review Usulan RAB & Bantuan Dana UKM
        Route::get('/funding-proposals', [DosenReviewController::class, 'proposalIndex'])->name('funding.index');
        Route::get('/funding/{proposal}', [DosenReviewController::class, 'showProposal'])->name('funding.show');
        Route::post('/funding/{proposal}/approve', [DosenReviewController::class, 'approveProposal'])->name('funding.approve');
        Route::post('/funding/{proposal}/reject', [DosenReviewController::class, 'rejectProposal'])->name('funding.reject');

        // Perancangan & Evaluasi Proker serta Moderasi Dokumentasi Foto oleh Pembina
        Route::get('/prokers', [DosenProkerController::class, 'index'])->name('prokers.index');
        Route::post('/prokers', [DosenProkerController::class, 'store'])->name('prokers.store');
        Route::post('/prokers/{activity}/evaluate', [DosenProkerController::class, 'evaluate'])->name('prokers.evaluate');
        Route::delete('/prokers/{activity}', [DosenProkerController::class, 'destroy'])->name('prokers.destroy');
        Route::delete('/prokers/{activity}/photos/{photo}', [DosenProkerController::class, 'destroyPhoto'])->name('prokers.photos.destroy');

        // Virtual Account Rektorat dikelola Pembina UKM
        Route::get('/virtual-accounts', [DosenVirtualAccountController::class, 'index'])->name('virtual-accounts.index');
        Route::post('/virtual-accounts', [DosenVirtualAccountController::class, 'store'])->name('virtual-accounts.store');
        Route::post('/virtual-accounts/{virtualAccount}/mark-paid', [DosenVirtualAccountController::class, 'markPaid'])->name('virtual-accounts.mark-paid');
        Route::delete('/virtual-accounts/{virtualAccount}', [DosenVirtualAccountController::class, 'destroy'])->name('virtual-accounts.destroy');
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
        Route::get('/monitoring-wr3', [AdminDashboardController::class, 'monitoring'])->name('monitoring');

        // Konten Portal Publik: Slide Halaman Utama (Duta Kampus) & Berita UKM
        Route::get('/slides', [AdminLandingSlideController::class, 'index'])->name('slides.index');
        Route::post('/slides', [AdminLandingSlideController::class, 'store'])->name('slides.store');
        Route::put('/slides/{slide}', [AdminLandingSlideController::class, 'update'])->name('slides.update');
        Route::delete('/slides/{slide}', [AdminLandingSlideController::class, 'destroy'])->name('slides.destroy');

        Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
        Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');

        // Validasi & Publikasi Pengajuan UKM
        Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{ukm}', [AdminSubmissionController::class, 'show'])->name('submissions.show');
        Route::post('/submissions/{ukm}/publish', [AdminSubmissionController::class, 'publish'])->name('submissions.publish');
        Route::post('/submissions/{ukm}/reject', [AdminSubmissionController::class, 'reject'])->name('submissions.reject');

        // Manajemen UKM & Status Operasional
        Route::patch('/ukms/{ukm}/toggle-status', [AdminUkmController::class, 'toggleStatus'])->name('ukms.toggle-status');
        Route::put('/ukms/{ukm}/status', [AdminUkmController::class, 'updateStatus'])->name('ukms.update-status');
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
        Route::post('/funding/{proposal}/approve-katim', [AdminFundingController::class, 'approveByKatim'])->name('funding.katim.approve');
        Route::post('/funding/{proposal}/approve-wr3', [AdminFundingController::class, 'approveByWr3'])->name('funding.wr3.approve');
        Route::post('/funding/{proposal}/approve', [AdminFundingController::class, 'approve'])->name('funding.approve');
        Route::post('/funding/{proposal}/reject', [AdminFundingController::class, 'reject'])->name('funding.reject');
        Route::post('/funding/{proposal}/complete', [AdminFundingController::class, 'complete'])->name('funding.complete');
        Route::get('/funding/{proposal}/print', [AdminFundingController::class, 'print'])->name('funding.print');
        Route::post('/funding/receipts/{receipt}/verify', [AdminFundingController::class, 'verifyReceipt'])->name('funding.receipts.verify');
        Route::post('/funding/{proposal}/verify-lpj', [AdminFundingController::class, 'verifyLpj'])->name('funding.lpj.verify');

        // Manajemen Plafon Pagu Anggaran Tahunan UKM
        Route::get('/budgets', [AdminBudgetController::class, 'index'])->name('budgets.index');
        Route::put('/budgets/{ukm}', [AdminBudgetController::class, 'update'])->name('budgets.update');
        Route::post('/budgets/batch', [AdminBudgetController::class, 'batchUpdate'])->name('budgets.batch');

        // Rekapitulasi & Laporan Eksekutif Kemahasiswaan
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/ukm/{ukm}/single-report', [AdminReportController::class, 'storeUkmReport'])->name('reports.ukm-report.store');
        Route::get('/reports/ukm-report/{report}/download', [AdminReportController::class, 'downloadUkmReport'])->name('reports.ukm-report.download');
        Route::get('/reports/print', [AdminReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/realization', [AdminReportController::class, 'realizationRecap'])->name('reports.realization');
        Route::get('/reports/realization/export', [AdminReportController::class, 'exportRealizationRecap'])->name('reports.realization.export');
        Route::get('/reports/realization/print', [AdminReportController::class, 'printRealizationRecap'])->name('reports.realization.print');

        // Monitoring Galeri & Dokumentasi Kegiatan Seluruh UKM
        Route::get('/activities', [AdminActivityController::class, 'index'])->name('activities.index');
        Route::get('/activities/{activity}', [AdminActivityController::class, 'show'])->name('activities.show');
        Route::post('/activities/{activity}/remind', [AdminActivityController::class, 'sendReminder'])->name('activities.remind');
        Route::post('/activities/{activity}/photos', [AdminActivityController::class, 'storePhotos'])->name('activities.photos.store');
        Route::get('/activities/photos/{photo}/download', [AdminActivityController::class, 'downloadPhoto'])->name('activities.photos.download');
        Route::delete('/activities/{activity}/photos/{photo}', [AdminActivityController::class, 'destroyPhoto'])->name('activities.photos.destroy');

        // Arsip Dokumen Digital Ormawa (SK, AD/ART, Surat Keputusan, Proposal, LPJ) - Tambah & Hapus Arsip
        Route::get('/documents', [AdminDocumentController::class, 'index'])->name('documents.index');
        Route::post('/documents', [AdminDocumentController::class, 'store'])->name('documents.store');
        Route::delete('/documents/{document}', [AdminDocumentController::class, 'destroy'])->name('documents.destroy');
        Route::get('/documents/{document}/download', [AdminDocumentController::class, 'download'])->name('documents.download');

        // Manajemen SIK (Surat Izin Kegiatan) & Telaah Kemahasiswaan (Internal & External)
        Route::get('/sik', [AdminPermitController::class, 'index'])->name('permits.index');
        Route::get('/sik/tambah', [AdminPermitController::class, 'create'])->name('permits.create');
        Route::post('/sik', [AdminPermitController::class, 'store'])->name('permits.store');
        Route::get('/sik/{permit}', [AdminPermitController::class, 'show'])->name('permits.show');
        Route::post('/sik/{permit}/approve', [AdminPermitController::class, 'approve'])->name('permits.approve');
        Route::post('/sik/{permit}/reject', [AdminPermitController::class, 'reject'])->name('permits.reject');
        Route::post('/sik/{permit}/complete', [AdminPermitController::class, 'complete'])->name('permits.complete');
        Route::get('/sik/{permit}/cetak', [AdminPermitController::class, 'printPermit'])->name('permits.print');
        Route::get('/sik/{permit}/surat-balasan', [AdminPermitController::class, 'editLetter'])->name('permits.letter.edit');
        Route::put('/sik/{permit}/surat-balasan', [AdminPermitController::class, 'updateLetter'])->name('permits.letter.update');
        Route::post('/sik/{permit}/surat-balasan/kirim-warek', [AdminPermitController::class, 'sendToWr3'])->name('permits.letter.send-wr3');
        Route::post('/sik/{permit}/surat-balasan/ttd-warek', [AdminPermitController::class, 'signByWr3'])->name('permits.letter.sign-wr3');
        Route::post('/sik/{permit}/surat-balasan/kembalikan-revisi', [AdminPermitController::class, 'returnRevision'])->name('permits.letter.return-revision');
        Route::post('/sik/{permit}/surat-balasan/tarik-draft', [AdminPermitController::class, 'recallToDraft'])->name('permits.letter.recall-draft');
        Route::post('/sik/{permit}/surat-balasan/kirim', [AdminPermitController::class, 'sendLetter'])->name('permits.letter.send');
        Route::get('/sik/{permit}/surat-balasan/cetak', [AdminPermitController::class, 'printOfficialLetter'])->name('permits.letter.print');
        Route::get('/sik/{permit}/surat-balasan/pdf', [AdminPermitController::class, 'downloadPdf'])->name('permits.letter.pdf');
        Route::match(['get', 'post'], '/sik/{permit}/surat-balasan/docx', [AdminPermitController::class, 'downloadDocx'])->name('permits.letter.docx');
    });
