@extends('layouts.dashboard')

@section('title', 'Pengelolaan Dana Bantuan & LPJ UKM')

@section('content')
<div class="space-y-6">

    <!-- ========================================================================= -->
    <!-- HEADER                                                                    -->
    <!-- ========================================================================= -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-1">
                <span>Manajemen Keuangan Kemahasiswaan</span>
                <span>•</span>
                <span>Periode {{ $activePeriod->name ?? 'Aktif' }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengelolaan Dana Bantuan & LPJ UKM</h1>
            <p class="text-xs text-slate-500 mt-1">Verifikasi pengajuan proposal bantuan operasional/kegiatan UKM dan audit bukti kuitansi pertanggungjawaban (LPJ).</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.index') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 hover:text-emerald-900 transition shadow-xs">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Rekap Laporan Eksekutif</span>
            </a>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- FINANCIAL METRIC CARDS                                                    -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Metric 1: Total Proposal -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Proposal</span>
                <span class="w-7 h-7 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ number_format($stats['total_proposals']) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Usulan dana dari UKM</p>
        </div>

        <!-- Metric 2: Total Dana Diajukan -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Total Usulan Dana</span>
                <span class="w-7 h-7 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-xs">Rp</span>
            </div>
            <p class="text-lg font-black text-slate-900 truncate">Rp {{ number_format($stats['total_requested'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-amber-800 font-semibold mt-1">Nominal pengajuan kotor</p>
        </div>

        <!-- Metric 3: Total Dana Disetujui/Cair -->
        <div class="p-4 rounded-2xl bg-white border border-emerald-200/80 shadow-xs ring-1 ring-emerald-600/10">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Dana Cair / Disetujui</span>
                <span class="w-7 h-7 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <p class="text-lg font-black text-emerald-950 truncate">Rp {{ number_format($stats['total_approved'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-800 font-semibold mt-1">Alokasi resmi kemahasiswaan</p>
        </div>

        <!-- Metric 4: Kuitansi LPJ Sah -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-teal-700 uppercase tracking-wider">LPJ Kuitansi Sah</span>
                <span class="w-7 h-7 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
            </div>
            <p class="text-lg font-black text-slate-900 truncate">Rp {{ number_format($stats['total_verified_receipts'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-teal-800 font-semibold mt-1">Realisasi kuitansi sah</p>
        </div>

        <!-- Metric 5: Menunggu Verifikasi Admin -->
        <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-500 via-amber-600 to-amber-700 text-white shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-100">Antrean Aksi</span>
                <span class="w-7 h-7 rounded-xl bg-white/20 text-white flex items-center justify-center font-black text-xs">!</span>
            </div>
            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-black text-white">{{ $stats['pending_admin_count'] }}</p>
                <span class="text-xs text-amber-100">Proposal</span>
            </div>
            <p class="text-[11px] text-amber-100 font-medium mt-1">
                + {{ $stats['pending_receipts_count'] }} kuitansi LPJ belum diverifikasi
            </p>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- FILTERS & SEARCH                                                          -->
    <!-- ========================================================================= -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.funding.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Cari Pengajuan</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Judul kegiatan, nama UKM, pengusul..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Status Proposal</label>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                    <option value="all">Semua Status</option>
                    <option value="reviewed_by_lecturer" {{ $status === 'reviewed_by_lecturer' ? 'selected' : '' }}>Menunggu Verifikasi Admin</option>
                    <option value="approved_by_admin" {{ $status === 'approved_by_admin' ? 'selected' : '' }}>Disetujui / Dana Cair</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>LPJ Selesai & Terverifikasi</option>
                    <option value="revision_required" {{ $status === 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="submitted" {{ $status === 'submitted' ? 'selected' : '' }}>Diajukan ke Pembina</option>
                </select>
            </div>

            <!-- UKM Filter -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Filter UKM</label>
                <select name="ukm_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                    <option value="">Semua UKM</option>
                    @foreach($ukms as $u)
                        <option value="{{ $u->id }}" {{ (string)$ukmId === (string)$u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Periode Filter & Actions -->
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Periode</label>
                    <select name="period_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                        <option value="">Semua Periode</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ (string)$periodId === (string)$p->id ? 'selected' : '' }}>{{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition">
                    Filter
                </button>
                @if($status || $ukmId || $periodId || $search)
                    <a href="{{ route('admin.funding.index') }}" class="p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition" title="Reset Filter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- PROPOSALS TABLE                                                           -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
            <h2 class="text-sm font-bold text-slate-900">Daftar Pengajuan Dana Bantuan UKM</h2>
            <span class="text-xs font-semibold text-slate-500">Menampilkan {{ $proposals->total() }} data pengajuan</span>
        </div>

        @if($proposals->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-extrabold text-slate-800">Tidak ada pengajuan dana</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Belum ada proposal dana yang cocok dengan filter pencarian Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">UKM & Pengusul</th>
                            <th class="px-4 py-3.5">Kegiatan / Proposal</th>
                            <th class="px-4 py-3.5">Nominal Dana</th>
                            <th class="px-4 py-3.5">Status Pengajuan</th>
                            <th class="px-4 py-3.5">Progres LPJ</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($proposals as $prop)
                            @php
                                $badge = $prop->status_badge;
                                $verifiedAmount = $prop->total_receipts_amount;
                                $approvedAmount = $prop->amount_approved ?? 0;
                                $absorption = $approvedAmount > 0 ? min(100, round(($verifiedAmount / $approvedAmount) * 100)) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <!-- UKM & Pengusul -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center font-black text-xs shrink-0">
                                            {{ substr($prop->ukm->name, 0, 2) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-extrabold text-slate-900 truncate">{{ $prop->ukm->name }}</p>
                                            <p class="text-[11px] text-slate-500 truncate">
                                                {{ $prop->period->name ?? 'Periode -' }} • {{ $prop->ukm->category->name ?? 'Umum' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Judul Proposal & Tanggal -->
                                <td class="px-4 py-4">
                                    <p class="font-bold text-slate-900 line-clamp-1">{{ $prop->title }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Diajukan: {{ $prop->created_at->format('d M Y') }}
                                        @if($prop->proposal_file)
                                            • <span class="text-emerald-700 font-semibold">Ada Berkas PDF</span>
                                        @endif
                                    </p>
                                </td>

                                <!-- Nominal Dana -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div>
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Diajukan</span>
                                        <span class="font-bold text-slate-700">Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="mt-1">
                                        <span class="text-[10px] text-emerald-800 uppercase tracking-wider block font-semibold">Disetujui</span>
                                        @if($prop->amount_approved)
                                            <span class="font-black text-emerald-900">Rp {{ number_format($prop->amount_approved, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Belum ditetapkan</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                    @if($prop->status === \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER)
                                        <span class="block text-[10px] text-amber-700 font-bold mt-1 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Menunggu Aksi Admin
                                        </span>
                                    @endif
                                </td>

                                <!-- Progres LPJ Kuitansi -->
                                <td class="px-4 py-4 min-w-[160px]">
                                    @if($prop->amount_approved)
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between text-[11px]">
                                                <span class="text-slate-500">Serapan:</span>
                                                <span class="font-bold {{ $absorption >= 100 ? 'text-emerald-700' : 'text-slate-700' }}">{{ $absorption }}%</span>
                                            </div>
                                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                <div class="bg-emerald-600 h-1.5 rounded-full transition-all duration-300" style="width: {{ $absorption }}%"></div>
                                            </div>
                                            <p class="text-[10px] text-slate-400 truncate">
                                                Rp {{ number_format($verifiedAmount, 0, ',', '.') }} sah ({{ $prop->receipts->count() }} nota)
                                            </p>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-slate-400">-</span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.funding.show', $prop) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                                            <span>Audit & Telaah</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>

                                        @if($prop->isApproved())
                                            <a href="{{ route('admin.funding.print', $prop) }}" target="_blank"
                                               class="p-1.5 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition border border-slate-200" title="Cetak Berita Acara Resmi">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($proposals->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $proposals->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
