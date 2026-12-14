@extends('layouts.dashboard')

@section('title', 'Rekapitulasi & Laporan Eksekutif UKM')

@section('content')
<div class="space-y-4">

    <!-- ========================================================================= -->
    <!-- HEADER                                                                    -->
    <!-- ========================================================================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-0.5">
                <span>Pusat Data & Evaluasi Kemahasiswaan</span>
                <span>•</span>
                <span>Universitas Siliwangi</span>
            </div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Rekapitulasi & Kinerja {{ $totalUkms }} UKM</h1>
            <p class="text-xs text-slate-500 mt-0.5">Laporan komprehensif kepatuhan organisasi, realisasi program kerja, dan serapan anggaran dana bantuan.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.print', ['period_id' => $activePeriod?->id, 'category_id' => $selectedCategoryId]) }}"
               target="_blank"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Laporan Eksekutif (PDF)</span>
            </a>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- EXECUTIVE SUMMARY KPI CARDS                                               -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <!-- Metric 1: Total UKM & Aktif -->
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Status Publikasi UKM</span>
            <div class="flex items-baseline gap-1.5 mt-1.5">
                <p class="text-xl font-black text-slate-900">{{ $publishedUkms }}</p>
                <span class="text-xs text-slate-400 font-semibold">/ {{ $totalUkms }} UKM</span>
            </div>
            <p class="text-[11px] text-emerald-800 font-semibold mt-0.5">{{ round(($publishedUkms / max(1, $totalUkms)) * 100) }}% terpublikasi aktif</p>
        </div>

        <!-- Metric 2: Program Kerja Terlaksana -->
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Program Kerja Terlaksana</span>
            <div class="flex items-baseline gap-1.5 mt-1.5">
                <p class="text-xl font-black text-slate-900">{{ $completedActivities }}</p>
                <span class="text-xs text-slate-400 font-semibold">/ {{ $totalActivities }} agenda</span>
            </div>
            <p class="text-[11px] text-teal-800 font-semibold mt-0.5">Kegiatan selesai periode ini</p>
        </div>

        <!-- Metric 3: Total Dana Bantuan Disetujui -->
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Bantuan Disetujui</span>
            <p class="text-lg font-black text-slate-900 mt-1.5 truncate">Rp {{ number_format($totalApprovedFunding, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-800 font-semibold mt-0.5">Tersalurkan ke UKM</p>
        </div>

        <!-- Metric 4: Realisasi Kuitansi LPJ Sah -->
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Kuitansi LPJ Sah</span>
            <p class="text-lg font-black text-slate-900 mt-1.5 truncate">Rp {{ number_format($totalVerifiedReceipts, 0, ',', '.') }}</p>
            <p class="text-[11px] text-teal-800 font-semibold mt-0.5">Realisasi nota akuntabel</p>
        </div>

        <!-- Metric 5: Tingkat Serapan Kampus -->
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Serapan LPJ Kampus</span>
            <div class="flex items-baseline gap-1.5 mt-1.5">
                <p class="text-xl font-black text-emerald-700">{{ $overallAbsorption }}%</p>
                <span class="text-[11px] text-emerald-800 font-semibold">Tervalidasi</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-0.5">Efisiensi pertanggungjawaban</p>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- FILTERS                                                                   -->
    <!-- ========================================================================= -->
    <div class="p-3 sm:p-3.5 rounded-2xl bg-white border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
            <!-- Filter Periode -->
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                <select name="period_id" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}" {{ (string)$activePeriod?->id === (string)$p->id ? 'selected' : '' }}>
                            {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Kategori -->
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kategori UKM</label>
                <select name="category_id" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$selectedCategoryId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Status Publikasi</label>
                <select name="status" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                    <option value="all">Semua Status</option>
                    <option value="{{ \App\Models\Ukm::STATUS_PUBLISHED }}" {{ $selectedStatus === \App\Models\Ukm::STATUS_PUBLISHED ? 'selected' : '' }}>Terpublikasi (Aktif)</option>
                    <option value="{{ \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER }}" {{ $selectedStatus === \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER ? 'selected' : '' }}>Menunggu Admin</option>
                    <option value="{{ \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER }}" {{ $selectedStatus === \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER ? 'selected' : '' }}>Menunggu Dosen</option>
                    <option value="{{ \App\Models\Ukm::STATUS_DRAFT }}" {{ $selectedStatus === \App\Models\Ukm::STATUS_DRAFT ? 'selected' : '' }}>Draf</option>
                </select>
            </div>

            <!-- Action -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition">
                    Tampilkan Rekap
                </button>
                @if($selectedCategoryId || $selectedStatus)
                    <a href="{{ route('admin.reports.index') }}" class="p-1.5 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition" title="Reset">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- UKM PERFORMANCE MATRIX TABLE                                              -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-900">Matriks Kinerja & Akuntabilitas {{ $totalUkms }} UKM Periode {{ $activePeriod->name ?? '' }}</h2>
            <span class="text-[11px] font-semibold text-slate-500">{{ $totalUkms }} Lembaga Mahasiswa Terdata</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-2.5">Unit Kegiatan Mahasiswa</th>
                        <th class="px-3 py-2.5">Ketua &amp; Kontak</th>
                        <th class="px-3 py-2.5">Dosen Pembimbing</th>
                        <th class="px-3 py-2.5 text-center">Proker</th>
                        <th class="px-3 py-2.5">Dana Disetujui</th>
                        <th class="px-3 py-2.5">LPJ Kuitansi</th>
                        <th class="px-3 py-2.5">Serapan</th>
                        <th class="px-3 py-2.5">Laporan 1 Berkas &amp; IGU</th>
                        <th class="px-4 py-2.5 text-center">Kepatuhan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ukms as $u)
                        @php
                            $approvedSum = $u->fundingProposals->whereIn('status', ['approved_by_admin', 'completed'])->sum('amount_approved');
                            $verifiedSum = $u->fundingProposals->sum(fn ($p) => $p->receipts->where('status', 'verified')->sum('amount'));
                            $absorption = $approvedSum > 0 ? min(100, round(($verifiedSum / $approvedSum) * 100)) : 0;
                            $rep = $u->periodRepresentatives->first() ?? null;
                            $leaderUser = $rep?->user ?? $u->leader;
                            $completedProker = $u->activities->where('status', 'completed')->count();
                            $totalProker = $u->activities->count();
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- UKM & Kategori -->
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($u->name, 0, 2) }}
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.ukms.edit', $u) }}" class="font-bold text-slate-900 hover:text-emerald-800 transition block truncate">
                                            {{ $u->name }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 block truncate">{{ $u->category->name ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Ketua & Kontak -->
                            <td class="px-3 py-2.5">
                                @if($leaderUser)
                                    <p class="font-bold text-slate-800 truncate">{{ $leaderUser->name }}</p>
                                    @if($leaderUser->phone)
                                        @php
                                            $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $leaderUser->phone));
                                        @endphp
                                        <a href="https://wa.me/{{ $wa }}" target="_blank" class="text-[10px] text-emerald-700 font-semibold hover:underline flex items-center gap-1 mt-0.5">
                                            <span>WA: {{ $leaderUser->phone }}</span>
                                        </a>
                                    @else
                                        <span class="text-[10px] text-slate-400 block mt-0.5">NIM: {{ $leaderUser->nip_nim ?? '-' }}</span>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Belum ditentukan</span>
                                @endif
                            </td>

                            <!-- Pembimbing -->
                            <td class="px-3 py-2.5">
                                <p class="font-semibold text-slate-800 truncate">{{ $u->advisor->name ?? 'Belum Ditugaskan' }}</p>
                                <span class="text-[10px] text-slate-400 block">NIP: {{ $u->advisor->nip_nim ?? '-' }}</span>
                            </td>

                            <!-- Proker -->
                            <td class="px-3 py-2.5 text-center">
                                <span class="font-black text-slate-900">{{ $completedProker }}</span>
                                <span class="text-slate-400 font-medium">/ {{ $totalProker }}</span>
                            </td>

                            <!-- Dana Disetujui -->
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                @if($approvedSum > 0)
                                    <span class="font-bold text-slate-900">Rp {{ number_format($approvedSum, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Tidak mengajukan</span>
                                @endif
                            </td>

                            <!-- Realisasi LPJ -->
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                @if($verifiedSum > 0)
                                    <span class="font-black text-emerald-900">Rp {{ number_format($verifiedSum, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>

                            <!-- Serapan % -->
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                @if($approvedSum > 0)
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold {{ $absorption >= 100 ? 'text-emerald-700' : 'text-slate-700' }}">{{ $absorption }}%</span>
                                        <div class="w-12 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $absorption }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>

                            <!-- Laporan 1 File, Presentasi & IGU -->
                            @php $periodRep = $u->periodReports->first(); @endphp
                            <td class="px-3 py-2.5">
                                @if($periodRep)
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                            Presentasi: {{ $periodRep->presentation_percent ?? 0 }}%
                                        </span>
                                        <p class="text-[10px] font-mono font-bold text-slate-800">IGU: Rp {{ number_format((int) $periodRep->igu_amount, 0, ',', '.') }}</p>
                                        <div class="flex items-center gap-1.5">
                                            @if($periodRep->report_file)
                                                <a href="{{ route('admin.reports.ukm-report.download', $periodRep) }}" class="text-[10px] font-bold text-teal-700 hover:underline">Unduh 1 Laporan</a>
                                            @endif
                                            <button type="button"
                                                    onclick="openPeriodReportModal({{ $u->id }}, {{ Js::from($u->name) }}, {{ Js::from($periodRep->report_title) }}, {{ $periodRep->presentation_percent ?? 0 }}, {{ (int) $periodRep->igu_amount }}, {{ Js::from($periodRep->notes ?? '') }})"
                                                    class="text-[10px] font-bold text-slate-600 hover:text-slate-900 underline">
                                                Edit
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <button type="button"
                                            onclick="openPeriodReportModal({{ $u->id }}, {{ Js::from($u->name) }}, {{ Js::from('Laporan Akhir ' . $u->name) }}, 0, 0, '')"
                                            class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 border border-slate-200 text-[10px] font-bold">
                                        + Input Laporan &amp; IGU
                                    </button>
                                @endif
                            </td>

                            <!-- Kepatuhan -->
                            <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                @if($u->status === \App\Models\Ukm::STATUS_PUBLISHED && ($approvedSum == 0 || $absorption >= 80))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-800 border border-emerald-300">
                                        Sangat Baik
                                    </span>
                                @elseif($u->status === \App\Models\Ukm::STATUS_PUBLISHED)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-300">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                        Butuh Pembinaan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400 italic">
                                Belum ada data UKM yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-2.5 border-t border-slate-100">
            {{ $ukms->links() }}
        </div>
    </div>

</div>

<!-- Modal 1 File Laporan Resmi, Presentasi & IGU UKM -->
<div id="modal-ukm-period-report" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Pelaporan 1 Berkas, Presentasi &amp; IGU</h3>
                <p id="report-modal-ukm-name" class="text-xs text-emerald-800 font-bold mt-0.5"></p>
            </div>
            <button type="button" onclick="document.getElementById('modal-ukm-period-report').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>
        <form id="form-ukm-period-report" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $activePeriod?->id }}">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berkas Laporan <span class="text-rose-500">*</span></label>
                <input type="text" name="report_title" id="rep-title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Presentasi Capaian (%)</label>
                    <input type="number" name="presentation_percent" id="rep-percent" min="0" max="100" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Uang Masuk / IGU (Rp)</label>
                    <input type="text" inputmode="numeric" data-nominal-input name="igu_amount" id="rep-igu" required placeholder="Contoh: 5.000.000" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">1 File Laporan Lengkap UKM (PDF/DOC/PPT/ZIP)</label>
                <input type="file" name="report_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip" class="w-full text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Presentasi / IGU</label>
                <textarea name="notes" id="rep-notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-ukm-period-report').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Simpan Laporan UKM</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPeriodReportModal(ukmId, ukmName, title, percent, iguAmount, notes) {
        document.getElementById('form-ukm-period-report').action = `/admin/reports/ukm/${ukmId}/single-report`;
        document.getElementById('report-modal-ukm-name').textContent = ukmName;
        document.getElementById('rep-title').value = title || '';
        document.getElementById('rep-percent').value = percent ?? 0;
        const iguInput = document.getElementById('rep-igu');
        iguInput.value = iguAmount ?? 0;
        if (window.formatNominalInput) {
            window.formatNominalInput(iguInput);
        }
        document.getElementById('rep-notes').value = notes || '';
        document.getElementById('modal-ukm-period-report').classList.remove('hidden');
    }
</script>
@endsection
