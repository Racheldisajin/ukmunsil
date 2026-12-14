<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the Executive Summary & UKM Performance Report for University Administration.
     */
    public function index(Request $request): View
    {
        $periods = Period::orderByDesc('start_year')->get();
        $categories = Category::orderBy('name')->get();

        $selectedPeriodId = $request->query('period_id');
        $selectedCategoryId = $request->query('category_id');
        $selectedStatus = $request->query('status');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? $periods->first());

        $query = Ukm::with([
            'category',
            'leader',
            'advisor',
            'activities' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
            },
            'fundingProposals' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
                $q->with('receipts');
            },
            'periodRepresentatives' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
                $q->with('user');
            },
            'periodReports' => function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('period_id', $activePeriod->id);
                }
            },
        ])->orderBy('name');

        if ($selectedCategoryId) {
            $query->where('category_id', $selectedCategoryId);
        }

        if ($selectedStatus && $selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }

        $allUkms = $query->get();

        // Calculate Executive Summary Metrics
        $totalUkms = $allUkms->count();
        $publishedUkms = $allUkms->where('status', Ukm::STATUS_PUBLISHED)->count();
        $draftUkms = $allUkms->where('status', Ukm::STATUS_DRAFT)->count();
        $reviewUkms = $allUkms->whereIn('status', [Ukm::STATUS_SUBMITTED_TO_LECTURER, Ukm::STATUS_APPROVED_BY_LECTURER])->count();

        $totalActivities = $allUkms->sum(fn ($u) => $u->activities->count());
        $completedActivities = $allUkms->sum(fn ($u) => $u->activities->where('status', 'completed')->count());

        $totalApprovedFunding = $allUkms->sum(function ($u) {
            return $u->fundingProposals
                ->whereIn('status', ['approved_by_admin', 'completed'])
                ->sum('amount_approved');
        });

        $totalVerifiedReceipts = $allUkms->sum(function ($u) {
            return $u->fundingProposals->sum(function ($p) {
                return $p->receipts->where('status', 'verified')->sum('amount');
            });
        });

        $overallAbsorption = $totalApprovedFunding > 0
            ? round(($totalVerifiedReceipts / $totalApprovedFunding) * 100)
            : 0;

        $ukms = (clone $query)->paginate(4)->withQueryString();

        return view('admin.reports.index', compact(
            'ukms',
            'periods',
            'categories',
            'activePeriod',
            'selectedPeriodId',
            'selectedCategoryId',
            'selectedStatus',
            'totalUkms',
            'publishedUkms',
            'draftUkms',
            'reviewUkms',
            'totalActivities',
            'completedActivities',
            'totalApprovedFunding',
            'totalVerifiedReceipts',
            'overallAbsorption'
        ));
    }

    /**
     * Printable formal University Executive Report.
     */
    public function print(Request $request): View
    {
        $selectedPeriodId = $request->query('period_id');
        $selectedCategoryId = $request->query('category_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? Period::latest()->first());

        $query = Ukm::with([
            'category',
            'leader',
            'advisor',
            'activities' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id) : null,
            'fundingProposals' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id)->with('receipts') : null,
            'periodRepresentatives' => fn ($q) => $activePeriod ? $q->where('period_id', $activePeriod->id) : null,
        ])->orderBy('category_id')->orderBy('name');

        if ($selectedCategoryId) {
            $query->where('category_id', $selectedCategoryId);
        }

        $ukms = $query->get();

        $totalApprovedFunding = $ukms->sum(fn ($u) => $u->fundingProposals->whereIn('status', ['approved_by_admin', 'completed'])->sum('amount_approved'));
        $totalVerifiedReceipts = $ukms->sum(fn ($u) => $u->fundingProposals->sum(fn ($p) => $p->receipts->where('status', 'verified')->sum('amount')));

        return view('admin.reports.print', compact('ukms', 'activePeriod', 'totalApprovedFunding', 'totalVerifiedReceipts'));
    }

    /**
     * Rekapitulasi Realisasi Anggaran & LPJ Akhir Tahun (Annual Financial Realization Recap).
     * Digunakan oleh Operator, Bendahara Univ, Katim Kemahasiswaan, dan WR 3.
     */
    public function realizationRecap(Request $request): View
    {
        $periods = Period::orderByDesc('start_year')->get();
        $selectedPeriodId = $request->query('period_id');
        $selectedCategory = $request->query('category');
        $selectedUkmId = $request->query('ukm_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? $periods->first());

        // Base query for funding proposals
        $proposalsQuery = FundingProposal::with(['ukm', 'activity', 'user', 'receipts', 'lpjVerifier'])
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->when($selectedUkmId, fn ($q) => $q->where('ukm_id', $selectedUkmId));

        if ($selectedCategory) {
            $proposalsQuery->whereHas('activity', fn ($q) => $q->where('category', $selectedCategory));
        }

        $proposals = $proposalsQuery->latest()->get();

        // Calculate Global Totals
        $totalRequested = (int) $proposals->sum('amount_requested');
        $totalApproved = (int) $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->sum('amount_approved');

        $totalRealized = (int) $proposals->sum(fn ($p) => $p->effective_realized_amount);
        $totalRemaining = max(0, $totalApproved - $totalRealized);
        $absorptionRate = $totalApproved > 0 ? round(($totalRealized / $totalApproved) * 100, 1) : 0;

        // LPJ Compliance Counts
        $lpjVerifiedCount = $proposals->where('lpj_status', FundingProposal::LPJ_STATUS_VERIFIED)->count();
        $lpjPendingCount = $proposals->where('lpj_status', FundingProposal::LPJ_STATUS_PENDING)->count();
        $lpjUnsubmittedCount = $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->where('lpj_status', FundingProposal::LPJ_STATUS_NONE)->count();

        // Breakdown by Proker Category
        $prokerCategories = [
            Activity::CATEGORY_LOMBA => [
                'label' => 'Partisipasi Lomba',
                'badge' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            ],
            Activity::CATEGORY_PELAKSANAAN_LOMBA => [
                'label' => 'Penyelenggaraan Lomba',
                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
            ],
            Activity::CATEGORY_PELATIHAN => [
                'label' => 'Pelatihan',
                'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            ],
            Activity::CATEGORY_WORKSHOP => [
                'label' => 'Workshop',
                'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            ],
            Activity::CATEGORY_SEMINAR => [
                'label' => 'Seminar',
                'badge' => 'bg-teal-50 text-teal-800 border-teal-200',
            ],
            Activity::CATEGORY_RUTIN => [
                'label' => 'Kegiatan Rutin',
                'badge' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
            Activity::CATEGORY_LAINNYA => [
                'label' => 'Kegiatan Umum',
                'badge' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
        ];

        $categoryStats = [];
        foreach ($prokerCategories as $catKey => $catMeta) {
            $catProps = $proposals->filter(fn ($p) => $p->activity?->category === $catKey || (! $p->activity && $catKey === Activity::CATEGORY_LAINNYA));
            $catApproved = $catProps->whereIn('status', [FundingProposal::STATUS_APPROVED_BY_ADMIN, FundingProposal::STATUS_COMPLETED])->sum('amount_approved');
            $catRealized = $catProps->sum(fn ($p) => $p->effective_realized_amount);

            $categoryStats[$catKey] = [
                'label' => $catMeta['label'],
                'badge' => $catMeta['badge'],
                'count' => $catProps->count(),
                'requested' => $catProps->sum('amount_requested'),
                'approved' => $catApproved,
                'realized' => $catRealized,
                'remaining' => max(0, $catApproved - $catRealized),
                'absorption' => $catApproved > 0 ? round(($catRealized / $catApproved) * 100, 1) : 0,
            ];
        }

        $ukms = Ukm::orderBy('name')->get(['id', 'name']);

        return view('admin.reports.realization', compact(
            'periods',
            'activePeriod',
            'selectedPeriodId',
            'selectedCategory',
            'selectedUkmId',
            'proposals',
            'totalRequested',
            'totalApproved',
            'totalRealized',
            'totalRemaining',
            'absorptionRate',
            'lpjVerifiedCount',
            'lpjPendingCount',
            'lpjUnsubmittedCount',
            'categoryStats',
            'ukms'
        ));
    }

    /**
     * Cetak Berita Acara Rekapitulasi Realisasi Anggaran Akhir Tahun
     * Dilengkapi 4 kolom tanda tangan resmi: Operator, Bendahara Univ, Katim Kemahasiswaan, WR 3.
     */
    public function printRealizationRecap(Request $request): View
    {
        $selectedPeriodId = $request->query('period_id');
        $selectedCategory = $request->query('category');
        $selectedUkmId = $request->query('ukm_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? Period::latest()->first());

        $proposalsQuery = FundingProposal::with(['ukm', 'activity', 'user', 'receipts', 'lpjVerifier'])
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->when($selectedUkmId, fn ($q) => $q->where('ukm_id', $selectedUkmId));

        if ($selectedCategory) {
            $proposalsQuery->whereHas('activity', fn ($q) => $q->where('category', $selectedCategory));
        }

        $proposals = $proposalsQuery->orderBy('ukm_id')->get();

        $totalRequested = (int) $proposals->sum('amount_requested');
        $totalApproved = (int) $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->sum('amount_approved');

        $totalRealized = (int) $proposals->sum(fn ($p) => $p->effective_realized_amount);
        $totalRemaining = max(0, $totalApproved - $totalRealized);
        $absorptionRate = $totalApproved > 0 ? round(($totalRealized / $totalApproved) * 100, 1) : 0;

        return view('admin.reports.realization-print', compact(
            'activePeriod',
            'proposals',
            'totalRequested',
            'totalApproved',
            'totalRealized',
            'totalRemaining',
            'absorptionRate'
        ));
    }

    /**
     * Ekspor Rekapitulasi Realisasi Anggaran & LPJ ke format Excel (.xls) atau CSV (.csv).
     * Digunakan oleh Bendahara Universitas, Katim Kemahasiswaan, Operator, dan Wakil Rektor 3.
     */
    public function exportRealizationRecap(Request $request): StreamedResponse
    {
        $format = strtolower((string) $request->query('format', 'xls'));
        $selectedPeriodId = $request->query('period_id');
        $selectedCategory = $request->query('category');
        $selectedUkmId = $request->query('ukm_id');

        $activePeriod = $selectedPeriodId
            ? Period::find($selectedPeriodId)
            : (Period::where('is_active', true)->first() ?? Period::latest()->first());

        $proposalsQuery = FundingProposal::with(['ukm', 'activity', 'user', 'receipts', 'lpjVerifier'])
            ->when($activePeriod, fn ($q) => $q->where('period_id', $activePeriod->id))
            ->when($selectedUkmId, fn ($q) => $q->where('ukm_id', $selectedUkmId));

        if ($selectedCategory) {
            $proposalsQuery->whereHas('activity', fn ($q) => $q->where('category', $selectedCategory));
        }

        $proposals = $proposalsQuery->orderBy('ukm_id')->latest()->get();

        $totalRequested = (int) $proposals->sum('amount_requested');
        $totalApproved = (int) $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->sum('amount_approved');

        $totalRealized = (int) $proposals->sum(fn ($p) => $p->effective_realized_amount);
        $totalRemaining = max(0, $totalApproved - $totalRealized);
        $absorptionRate = $totalApproved > 0 ? round(($totalRealized / $totalApproved) * 100, 1) : 0;

        $lpjVerifiedCount = $proposals->where('lpj_status', FundingProposal::LPJ_STATUS_VERIFIED)->count();
        $lpjPendingCount = $proposals->where('lpj_status', FundingProposal::LPJ_STATUS_PENDING)->count();
        $lpjUnsubmittedCount = $proposals->whereIn('status', [
            FundingProposal::STATUS_APPROVED_BY_ADMIN,
            FundingProposal::STATUS_COMPLETED,
        ])->where('lpj_status', FundingProposal::LPJ_STATUS_NONE)->count();

        $periodSlug = $activePeriod ? str($activePeriod->name)->slug('_')->toString() : 'semua_periode';
        $timestamp = now()->format('Ymd_His');

        if ($format === 'csv') {
            return $this->exportRealizationAsCsv(
                $proposals,
                $activePeriod,
                $selectedCategory,
                $selectedUkmId,
                $totalRequested,
                $totalApproved,
                $totalRealized,
                $totalRemaining,
                $absorptionRate,
                $lpjVerifiedCount,
                $lpjPendingCount,
                $lpjUnsubmittedCount,
                $periodSlug,
                $timestamp
            );
        }

        return $this->exportRealizationAsExcel(
            $proposals,
            $activePeriod,
            $selectedCategory,
            $selectedUkmId,
            $totalRequested,
            $totalApproved,
            $totalRealized,
            $totalRemaining,
            $absorptionRate,
            $lpjVerifiedCount,
            $lpjPendingCount,
            $lpjUnsubmittedCount,
            $periodSlug,
            $timestamp
        );
    }

    /**
     * Stream CSV export with UTF-8 BOM for universal spreadsheet compatibility.
     */
    protected function exportRealizationAsCsv(
        $proposals,
        $activePeriod,
        $selectedCategory,
        $selectedUkmId,
        int $totalRequested,
        int $totalApproved,
        int $totalRealized,
        int $totalRemaining,
        float $absorptionRate,
        int $lpjVerifiedCount,
        int $lpjPendingCount,
        int $lpjUnsubmittedCount,
        string $periodSlug,
        string $timestamp
    ): StreamedResponse {
        $fileName = "rekapitulasi_realisasi_anggaran_ukm_{$periodSlug}_{$timestamp}.csv";

        return response()->streamDownload(function () use (
            $proposals,
            $activePeriod,
            $selectedCategory,
            $selectedUkmId,
            $totalRequested,
            $totalApproved,
            $totalRealized,
            $totalRemaining,
            $absorptionRate,
            $lpjVerifiedCount,
            $lpjPendingCount,
            $lpjUnsubmittedCount
        ) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['REKAPITULASI REALISASI ANGGARAN & LPJ ORMAWA / UKM']);
            fputcsv($handle, ['UNIVERSITAS SILIWANGI - BIRO KEMAHASISWAAN & KEUANGAN']);
            fputcsv($handle, [
                'Tahun Anggaran / Periode',
                $activePeriod?->name ?? 'Semua Periode',
                'Tanggal Ekspor',
                now()->translatedFormat('d F Y H:i'),
                'Dicetak Oleh',
                auth()->user()?->name ?? 'Bendahara Universitas',
            ]);
            fputcsv($handle, [
                'Filter Kategori',
                $selectedCategory ?: 'Semua Kategori Proker',
                'Filter Lembaga UKM',
                $selectedUkmId ? ($proposals->first()?->ukm?->name ?? 'UKM Terpilih') : 'Semua Lembaga UKM',
            ]);
            fputcsv($handle, []);

            // Ringkasan Eksekutif
            fputcsv($handle, ['--- RINGKASAN EKSEKUTIF REALISASI ANGGARAN ---']);
            fputcsv($handle, [
                'Total Pagu Diajukan',
                'Total Pagu Disetujui WR 3',
                'Total Realisasi Belanja LPJ',
                'Total Sisa Anggaran (Efisiensi)',
                'Tingkat Penyerapan (%)',
                'Total Usulan Proker',
                'LPJ Sah Terverifikasi',
                'LPJ Menunggu Verifikasi',
                'Belum Mengunggah LPJ',
            ]);
            fputcsv($handle, [
                $totalRequested,
                $totalApproved,
                $totalRealized,
                $totalRemaining,
                $absorptionRate.'%',
                $proposals->count(),
                $lpjVerifiedCount,
                $lpjPendingCount,
                $lpjUnsubmittedCount,
            ]);
            fputcsv($handle, []);

            // Tabel Rincian Data
            fputcsv($handle, [
                'No',
                'Nama Lembaga UKM',
                'Judul Program Kerja / Kegiatan',
                'Kategori Proker',
                'PIC Pengusul',
                'Jadwal Kegiatan',
                'Pagu Diajukan (Rp)',
                'Pagu Disetujui WR 3 (Rp)',
                'Realisasi Belanja LPJ (Rp)',
                'Sisa Anggaran (Rp)',
                'Penyerapan (%)',
                'Status Usulan',
                'Status Kepatuhan LPJ',
                'Tanggal Verifikasi LPJ',
                'Verifikator LPJ',
            ]);

            foreach ($proposals as $idx => $p) {
                $appr = $p->amount_approved ?? 0;
                $real = $p->effective_realized_amount;
                $diff = max(0, $appr - $real);
                $rate = $appr > 0 ? round(($real / $appr) * 100, 1) : 0;
                $catLabel = $p->activity ? ($p->activity->category_badge['label'] ?? ucfirst($p->activity->category)) : 'Umum';

                fputcsv($handle, [
                    $idx + 1,
                    $p->ukm->name,
                    $p->title,
                    $catLabel,
                    $p->user?->name ?? '-',
                    $p->activity?->event_date ? $p->activity->event_date->format('d/m/Y') : 'Tentatif',
                    $p->amount_requested,
                    $appr,
                    $real,
                    $diff,
                    $rate.'%',
                    $p->status_badge['label'] ?? $p->status,
                    $p->lpj_badge['label'] ?? $p->lpj_status,
                    $p->lpj_verified_at ? $p->lpj_verified_at->format('d/m/Y H:i') : '-',
                    $p->lpjVerifier?->name ?? '-',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                'TOTAL KESELURUHAN',
                '',
                '',
                '',
                '',
                '',
                $totalRequested,
                $totalApproved,
                $totalRealized,
                $totalRemaining,
                $absorptionRate.'%',
                '',
                '',
                '',
                '',
            ]);

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    /**
     * Stream styled Excel (.xls / SpreadsheetML) export with borders and styling.
     */
    protected function exportRealizationAsExcel(
        $proposals,
        $activePeriod,
        $selectedCategory,
        $selectedUkmId,
        int $totalRequested,
        int $totalApproved,
        int $totalRealized,
        int $totalRemaining,
        float $absorptionRate,
        int $lpjVerifiedCount,
        int $lpjPendingCount,
        int $lpjUnsubmittedCount,
        string $periodSlug,
        string $timestamp
    ): StreamedResponse {
        $fileName = "rekapitulasi_realisasi_anggaran_ukm_{$periodSlug}_{$timestamp}.xls";

        return response()->streamDownload(function () use (
            $proposals,
            $activePeriod,
            $selectedCategory,
            $selectedUkmId,
            $totalRequested,
            $totalApproved,
            $totalRealized,
            $totalRemaining,
            $absorptionRate,
            $lpjVerifiedCount,
            $lpjPendingCount,
            $lpjUnsubmittedCount
        ) {
            echo view('admin.reports.realization-excel', compact(
                'proposals',
                'activePeriod',
                'selectedCategory',
                'selectedUkmId',
                'totalRequested',
                'totalApproved',
                'totalRealized',
                'totalRemaining',
                'absorptionRate',
                'lpjVerifiedCount',
                'lpjPendingCount',
                'lpjUnsubmittedCount'
            ))->render();
        }, $fileName, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Store or replace the single consolidated period report file + presentation % + IGU income for an UKM.
     */
    public function storeUkmReport(Request $request, Ukm $ukm): RedirectResponse
    {
        $validated = $request->validate([
            'period_id' => ['nullable', 'exists:periods,id'],
            'report_title' => ['required', 'string', 'max:200'],
            'presentation_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'igu_amount' => ['required', 'numeric', 'min:0', 'max:10000000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'report_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip', 'max:20480'],
        ]);

        $periodId = (int) ($validated['period_id'] ?? Period::where('is_active', true)->value('id') ?? Period::latest()->value('id'));

        $existing = UkmPeriodReport::where('ukm_id', $ukm->id)
            ->where('period_id', $periodId)
            ->first();

        $filePath = $existing?->report_file;
        if ($request->hasFile('report_file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('report_file')->store('ukm_period_reports/'.$ukm->slug, 'public');
        }

        UkmPeriodReport::updateOrCreate(
            ['ukm_id' => $ukm->id, 'period_id' => $periodId],
            [
                'uploaded_by' => Auth::id(),
                'report_title' => $validated['report_title'],
                'report_file' => $filePath,
                'presentation_percent' => (int) $validated['presentation_percent'],
                'igu_amount' => (int) $validated['igu_amount'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return back()->with('success', "Laporan akhir, presentasi ({$validated['presentation_percent']}%), dan data IGU UKM {$ukm->name} berhasil disimpan.");
    }

    /**
     * Download the single consolidated UKM period report file.
     */
    public function downloadUkmReport(UkmPeriodReport $report): BinaryFileResponse
    {
        if (! $report->report_file || ! Storage::disk('public')->exists($report->report_file)) {
            abort(404, 'Berkas laporan UKM tidak ditemukan.');
        }

        return response()->download(Storage::disk('public')->path($report->report_file));
    }
}
