@extends('layouts.dashboard')

@section('title', 'Rekapitulasi Realisasi Anggaran & LPJ Akhir Tahun')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="ui-surface rounded-3xl p-5 sm:p-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-1">
                <span>Biro Kemahasiswaan &amp; Keuangan</span>
                <span aria-hidden="true">/</span>
                <span>Universitas Siliwangi</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Rekapitulasi Realisasi Anggaran &amp; LPJ Akhir Tahun</h1>
            <p class="text-xs text-slate-500 mt-1 max-w-3xl">
                Laporan pertanggungjawaban realisasi belanja proker UKM untuk evaluasi Operator Kemahasiswaan, Bendahara Universitas, Katim Kemahasiswaan, dan Wakil Rektor 3.
            </p>
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <a href="{{ route('admin.reports.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-xl text-xs font-bold text-slate-700 bg-slate-50 border border-slate-200 hover:bg-emerald-50 hover:text-emerald-900 hover:border-emerald-200 transition w-fit whitespace-nowrap">
                <span>Kinerja Organisasi UKM</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.reports.realization.export', ['format' => 'xls', 'period_id' => $activePeriod?->id, 'category' => $selectedCategory, 'ukm_id' => $selectedUkmId]) }}"
                   class="btn-tactile inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-xl text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 transition shadow-sm whitespace-nowrap"
                   title="Unduh Rekapitulasi Format Microsoft Excel Terformat Lengkap">
                    <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Ekspor Excel (.xls)</span>
                </a>

                <a href="{{ route('admin.reports.realization.print', ['period_id' => $activePeriod?->id, 'category' => $selectedCategory, 'ukm_id' => $selectedUkmId]) }}"
                   target="_blank"
                   class="btn-tactile inline-flex items-center gap-2 px-4 py-2 min-h-[40px] rounded-xl text-xs font-bold text-white bg-emerald-900 hover:bg-emerald-950 transition shadow-sm whitespace-nowrap">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Berita Acara Rekap (PDF)</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.reports.realization') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <!-- Filter Periode -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                <select name="period_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white font-medium">
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}" {{ $activePeriod?->id == $period->id ? 'selected' : '' }}>
                            {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Kategori Proker -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kategori Program Kerja</label>
                <select name="category" onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white font-medium">
                    <option value="">Semua Kategori Proker</option>
                    @foreach(\App\Models\Activity::CATEGORY_OPTIONS as $catKey => $catLabel)
                        <option value="{{ $catKey }}" {{ $selectedCategory === $catKey ? 'selected' : '' }}>{{ $catLabel }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter UKM -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Pilih Lembaga UKM</label>
                <select name="ukm_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white font-medium">
                    <option value="">Semua UKM (Universitas)</option>
                    @foreach($ukms as $ukm)
                        <option value="{{ $ukm->id }}" {{ $selectedUkmId == $ukm->id ? 'selected' : '' }}>
                            {{ $ukm->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Filter -->
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-2xs">
                    Terapkan Filter
                </button>
                @if($selectedCategory || $selectedUkmId)
                    <a href="{{ route('admin.reports.realization', ['period_id' => $activePeriod?->id]) }}" class="py-2 px-3 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4 Key Financial KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total RAB Usulan -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Usulan RAB Diajukan</span>
            <p class="text-xl font-black text-slate-900 mt-2 truncate">Rp {{ number_format($totalRequested, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $proposals->count() }} usulan kegiatan proker</p>
        </div>

        <!-- 2. Total Disetujui Operator -->
        <div class="p-4 rounded-2xl bg-white border border-emerald-200 shadow-xs ring-1 ring-emerald-600/10">
            <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Plafon Disetujui Operator</span>
            <p class="text-xl font-black text-emerald-950 mt-2 truncate">Rp {{ number_format($totalApproved, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-800 font-semibold mt-1">Alokasi resmi dana kemahasiswaan</p>
        </div>

        <!-- 3. Realisasi Belanja LPJ -->
        <div class="p-4 rounded-2xl bg-white border border-teal-200 shadow-xs ring-1 ring-teal-600/10">
            <span class="text-[11px] font-bold text-teal-800 uppercase tracking-wider block">Realisasi Belanja Aktual (LPJ)</span>
            <p class="text-xl font-black text-teal-950 mt-2 truncate">Rp {{ number_format($totalRealized, 0, ',', '.') }}</p>
            <p class="text-[11px] text-teal-700 font-semibold mt-1">Penyerapan: <strong>{{ $absorptionRate }}%</strong></p>
        </div>

        <!-- 4. Sisa / Efisiensi Anggaran -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Sisa / Efisiensi Anggaran</span>
            <p class="text-xl font-black text-slate-900 mt-2 truncate">Rp {{ number_format($totalRemaining, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-1">{{ $lpjVerifiedCount }} LPJ sah terverifikasi</p>
        </div>
    </div>

    <!-- Breakdown per Kategori Proker: Lomba, Pelatihan, Pelaksanaan Lomba, Lainnya -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Rekapitulasi Berdasarkan Kategori Program Kerja</h2>
                <p class="text-xs text-slate-500 mt-0.5">Sebaran pagu anggaran dan serapan belanja riil per jenis proker UKM.</p>
            </div>
            <span class="text-xs font-semibold text-slate-400">Periode {{ $activePeriod->name ?? 'Aktif' }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach($categoryStats as $cKey => $cData)
                <div class="p-4 rounded-xl border border-slate-200 hover:border-slate-300 transition bg-slate-50/50 space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold border whitespace-nowrap shrink-0 {{ $cData['badge'] }}">
                            {{ $cData['label'] }}
                        </span>
                        <span class="text-xs font-bold text-slate-600 whitespace-nowrap shrink-0">
                            <strong class="text-slate-900 font-extrabold">{{ $cData['count'] }}</strong> Proker
                        </span>
                    </div>

                    <div class="space-y-1.5 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Plafon Disetujui:</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($cData['approved'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Realisasi LPJ:</span>
                            <span class="font-extrabold text-teal-800">Rp {{ number_format($cData['realized'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-500 text-[11px]">
                            <span>Sisa Anggaran:</span>
                            <span>Rp {{ number_format($cData['remaining'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Mini Progress Bar -->
                    <div class="pt-1">
                        <div class="flex items-center justify-between text-[10px] font-bold text-slate-500 mb-1">
                            <span>Serapan Anggaran</span>
                            <span>{{ $cData['absorption'] }}%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ min(100, $cData['absorption']) }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Status Kepatuhan LPJ Akhir Tahun -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-xs space-y-1">
            <span class="text-[10px] sm:text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">LPJ Sah Terverifikasi</span>
            <span class="text-xl sm:text-2xl font-black text-emerald-950 mt-1 block tracking-tight">{{ $lpjVerifiedCount }} Usulan</span>
            <span class="text-[10px] sm:text-[11px] text-emerald-700 font-medium block">Telah diaudit resmi Operator &amp; Bendahara</span>
        </div>

        <div class="p-4 sm:p-5 rounded-2xl bg-amber-50/70 border border-amber-200 text-xs space-y-1">
            <span class="text-[10px] sm:text-[11px] font-bold text-amber-800 uppercase tracking-wider block">LPJ Menunggu Verifikasi</span>
            <span class="text-xl sm:text-2xl font-black text-amber-950 mt-1 block tracking-tight">{{ $lpjPendingCount }} Usulan</span>
            <span class="text-[10px] sm:text-[11px] text-amber-700 font-medium block">Dokumen telah diunggah oleh pengurus UKM</span>
        </div>

        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/70 border border-slate-200 text-xs space-y-1">
            <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Belum Mengunggah LPJ</span>
            <span class="text-xl sm:text-2xl font-black text-slate-900 mt-1 block tracking-tight">{{ $lpjUnsubmittedCount }} Usulan</span>
            <span class="text-[10px] sm:text-[11px] text-slate-500 font-medium block">Dalam masa pelaksanaan / penyusunan berkas</span>
        </div>
    </div>

    <!-- Proposals & Activities Realization Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Daftar Rincian Realisasi Proker & LPJ</h2>
            <span class="text-xs font-semibold text-slate-500">{{ $proposals->count() }} Data Pengajuan</span>
        </div>

        @if($proposals->isEmpty())
            <div class="p-12 text-center text-slate-400 italic">
                Tidak ada data usulan RAB dan kegiatan yang sesuai dengan filter yang dipilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3.5">No</th>
                            <th class="px-4 py-3.5">Lembaga UKM & Proker</th>
                            <th class="px-4 py-3.5">Kategori Proker</th>
                            <th class="px-4 py-3.5">RAB Diajukan</th>
                            <th class="px-4 py-3.5">Disetujui Operator</th>
                            <th class="px-4 py-3.5">Realisasi LPJ</th>
                            <th class="px-4 py-3.5">Sisa / Efisiensi</th>
                            <th class="px-4 py-3.5">Status LPJ</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($proposals as $idx => $prop)
                            @php
                                $compBadge = $prop->comparison_badge;
                                $lpjBadge = $prop->lpj_badge;
                                $catBadge = $prop->activity ? $prop->activity->category_badge : ['label' => 'Umum', 'bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-200'];
                                $appr = $prop->amount_approved ?? 0;
                                $real = $prop->effective_realized_amount;
                                $diff = $prop->difference_amount;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-4 text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="px-4 py-4 min-w-[200px]">
                                    <span class="text-xs font-bold text-slate-900 block">{{ $prop->ukm->name }}</span>
                                    <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-1">{{ $prop->title }}</p>
                                    @if($prop->activity)
                                        <p class="text-[10px] text-slate-400 mt-0.5">
                                            Jadwal: {{ $prop->activity->start_date ? $prop->activity->start_date->translatedFormat('j F Y') : 'Tentatif' }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                        {{ $catBadge['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap font-bold text-slate-700">
                                    Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($prop->amount_approved)
                                        <span class="font-black text-emerald-950 block">Rp {{ number_format($prop->amount_approved, 0, ',', '.') }}</span>
                                        @if($compBadge)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold border mt-0.5 {{ $compBadge['bg'] }} {{ $compBadge['text'] }} {{ $compBadge['border'] }}">
                                                {{ $compBadge['label'] }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">Menunggu penetapan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="font-extrabold text-teal-800 block">Rp {{ number_format($real, 0, ',', '.') }}</span>
                                    @if($appr > 0)
                                        <span class="text-[10px] text-slate-400 block">{{ round(($real / $appr) * 100) }}% serapan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="font-bold {{ $diff >= 0 ? 'text-slate-800' : 'text-rose-600' }}">
                                        Rp {{ number_format($diff, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $lpjBadge['bg'] }} {{ $lpjBadge['text'] }} {{ $lpjBadge['border'] }}">
                                        {{ $lpjBadge['label'] }}
                                    </span>
                                    @if($prop->lpj_verified_at)
                                        <span class="text-[9px] text-emerald-700 block mt-0.5">Sah oleh {{ $prop->lpjVerifier->name ?? 'Kemahasiswaan' }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.funding.show', $prop) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold text-slate-700 hover:text-emerald-800 bg-slate-100 hover:bg-emerald-50 transition border border-slate-200">
                                        <span>Audit Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-100/80 font-bold border-t-2 border-slate-300 text-xs text-slate-900">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right uppercase tracking-wider font-extrabold">Total Rekapitulasi Akhir Tahun:</td>
                            <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($totalRequested, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-emerald-950 font-black">Rp {{ number_format($totalApproved, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-teal-800 font-black">Rp {{ number_format($totalRealized, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-800 font-black">Rp {{ number_format($totalRemaining, 0, ',', '.') }}</td>
                            <td colspan="2" class="px-4 py-3 text-right text-emerald-800 font-extrabold">Rata-rata Serapan: {{ $absorptionRate }}%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
