@extends('layouts.dashboard')

@section('title', 'Audit & Verifikasi Dana: ' . $proposal->title)

@section('content')
<div class="space-y-6">

    <!-- ========================================================================= -->
    <!-- BREADCRUMBS & TOP BAR                                                     -->
    <!-- ========================================================================= -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.funding.index') }}" class="hover:text-emerald-800 transition">Dana Bantuan UKM</a>
                <span>/</span>
                <span class="text-slate-800">Detail Pengajuan #{{ $proposal->id }}</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $proposal->title }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Diajukan oleh <span class="font-bold text-slate-800">{{ $proposal->ukm->name }}</span> • Periode {{ $proposal->period->name ?? 'Aktif' }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.funding.index') }}"
               class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs">
                &larr; Kembali
            </a>

            @if($proposal->isApproved())
                <a href="{{ route('admin.funding.print', $proposal) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Berita Acara & LPJ</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Feedback messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('info'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2-COLUMN BALANCED WORKFLOW LAYOUT                                         -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ===================================================================== -->
        <!-- LEFT COLUMN: Proposal Content, Documents & LPJ Audit (Col 7)          -->
        <!-- ===================================================================== -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Card 1: Status Banner & Key Numbers -->
            @php
                $badge = $proposal->status_badge;
                $compBadge = $proposal->comparison_badge;
            @endphp
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">ID: #PROP-{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <!-- Approval Stages Stepper -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                    <span class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider block">Alur Persetujuan Bertingkat</span>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px]">
                        <!-- Step 1: Pembina UKM -->
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="font-bold text-slate-700 block">1. Pembina UKM:</span>
                            @if(in_array($proposal->status, ['reviewed_by_lecturer', 'approved_by_katim', 'approved_by_admin', 'completed']))
                                <span class="text-emerald-700 font-bold">&#10003; Disetujui</span>
                            @elseif($proposal->status === 'rejected_by_pembina')
                                <span class="text-rose-600 font-bold">&#10007; Ditolak</span>
                            @else
                                <span class="text-amber-600 font-semibold">&bull; Menunggu</span>
                            @endif
                        </div>

                        <!-- Step 2: Katim Kemahasiswaan -->
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="font-bold text-slate-700 block">2. Katim Kemhs:</span>
                            @if(in_array($proposal->status, ['approved_by_katim', 'approved_by_admin', 'completed']))
                                <span class="text-emerald-700 font-bold">&#10003; Disetujui</span>
                            @elseif($proposal->status === 'reviewed_by_lecturer')
                                <span class="text-blue-600 font-bold">&bull; Evaluasi RAB</span>
                            @elseif(in_array($proposal->status, ['rejected_by_admin', 'rejected']))
                                <span class="text-rose-600 font-bold">&#10007; Ditolak</span>
                            @else
                                <span class="text-slate-400 font-semibold">&bull; Menunggu</span>
                            @endif
                        </div>

                        <!-- Step 3: Wakil Rektor 3 -->
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="font-bold text-slate-700 block">3. Pak WR 3:</span>
                            @if(in_array($proposal->status, ['approved_by_admin', 'completed']))
                                <span class="text-emerald-700 font-bold">&#10003; Disahkan</span>
                            @elseif($proposal->status === 'approved_by_katim')
                                <span class="text-indigo-600 font-bold">&bull; Ditinjau WR 3</span>
                            @else
                                <span class="text-slate-400 font-semibold">&bull; Menunggu</span>
                            @endif
                        </div>

                        <!-- Step 4: LPJ & Realisasi -->
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="font-bold text-slate-700 block">4. LPJ Realisasi:</span>
                            @if($proposal->lpj_status === 'verified' || $proposal->status === 'completed')
                                <span class="text-teal-700 font-bold">&#10003; Sah & Tuntas</span>
                            @elseif($proposal->lpj_status === 'pending')
                                <span class="text-amber-600 font-bold">&bull; Audit LPJ</span>
                            @elseif($proposal->isApproved())
                                <span class="text-slate-600 font-semibold">&bull; Unggah LPJ</span>
                            @else
                                <span class="text-slate-400 font-semibold">&bull; Menunggu</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Nominal Diajukan (RAB)</span>
                        <p class="text-lg font-black text-slate-900 mt-0.5">Rp {{ number_format($proposal->amount_requested, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50/80 border border-emerald-200">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Nominal Disetujui</span>
                            @if($compBadge)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold border {{ $compBadge['bg'] }} {{ $compBadge['text'] }} {{ $compBadge['border'] }}">
                                    {{ $compBadge['label'] }}
                                </span>
                            @endif
                        </div>
                        <p class="text-lg font-black text-emerald-950 mt-0.5">
                            @if($proposal->amount_approved)
                                Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}
                            @else
                                <span class="text-xs text-slate-400 font-semibold italic">Menunggu penetapan</span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Plafon Pagu Anggaran UKM Context -->
                @if(isset($budgetSummary))
                    <div class="mt-4 pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Plafon Pagu Anggaran (Periode {{ $budgetSummary['period']?->name ?? 'Aktif' }})</h3>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.budgets.index', ['period_id' => $budgetSummary['period']?->id]) }}" class="text-[10px] font-bold text-emerald-700 hover:text-emerald-900 underline">
                                    Kelola Pagu &rarr;
                                </a>
                            @endif
                        </div>

                        @if($budgetSummary['allocated'] <= 0)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-start gap-2">
                                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <span class="font-bold text-slate-800">Plafon Belum Ditetapkan</span>
                                    <p class="text-[11px] text-slate-500 mt-0.5">UKM ini belum memiliki batas plafon anggaran tahunan untuk periode ini. Admin / Bagian Keuangan dapat mengatur plafon di menu Pagu Anggaran.</p>
                                </div>
                            </div>
                        @else
                            <div class="p-3.5 rounded-xl {{ $budgetSummary['is_overbudget'] ? 'bg-rose-50 border border-rose-200' : 'bg-slate-50 border border-slate-200' }}">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                                    <div class="p-2 rounded-lg bg-white border border-slate-200/80 shadow-2xs">
                                        <span class="text-[10px] font-bold text-slate-500 uppercase block">Total Pagu</span>
                                        <span class="text-xs font-black text-slate-900 mt-0.5 block">Rp {{ number_format($budgetSummary['allocated'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="p-2 rounded-lg bg-white border border-slate-200/80 shadow-2xs">
                                        <span class="text-[10px] font-bold text-slate-500 uppercase block">Realisasi Lain</span>
                                        <span class="text-xs font-black text-slate-900 mt-0.5 block">Rp {{ number_format($budgetSummary['used_previous'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="p-2 rounded-lg bg-white border border-slate-200/80 shadow-2xs">
                                        <span class="text-[10px] font-bold text-slate-500 uppercase block">{{ $budgetSummary['is_already_approved'] ? 'Usulan Disahkan' : 'Usulan Ini' }}</span>
                                        <span class="text-xs font-black text-emerald-800 mt-0.5 block">Rp {{ number_format($budgetSummary['current_cost'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="p-2 rounded-lg {{ $budgetSummary['is_overbudget'] ? 'bg-rose-100 border border-rose-300' : 'bg-white border border-slate-200/80' }} shadow-2xs">
                                        <span class="text-[10px] font-bold {{ $budgetSummary['is_overbudget'] ? 'text-rose-700' : 'text-slate-500' }} uppercase block">
                                            {{ $budgetSummary['is_overbudget'] ? 'Defisit / Lewat' : 'Sisa Pagu' }}
                                        </span>
                                        <span class="text-xs font-black {{ $budgetSummary['is_overbudget'] ? 'text-rose-700' : 'text-slate-900' }} mt-0.5 block">
                                            @if($budgetSummary['is_overbudget'])
                                                +Rp {{ number_format($budgetSummary['overbudget_amount'], 0, ',', '.') }}
                                            @else
                                                Rp {{ number_format($budgetSummary['projected_remaining'], 0, ',', '.') }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="mt-3">
                                    <div class="flex items-center justify-between text-[11px] mb-1">
                                        <span class="font-bold {{ $budgetSummary['is_overbudget'] ? 'text-rose-700' : 'text-slate-700' }}">
                                            @if($budgetSummary['is_overbudget'])
                                                &bull; Peringatan Overbudget: Usulan ini melampaui plafon tahunan UKM!
                                            @else
                                                &bull; Proyeksi Realisasi Pagu: {{ $budgetSummary['usage_percentage'] }}%
                                            @endif
                                        </span>
                                        <span class="font-extrabold {{ $budgetSummary['is_overbudget'] ? 'text-rose-700' : 'text-slate-900' }}">
                                            {{ $budgetSummary['usage_percentage'] }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="h-2 rounded-full transition-all duration-500 {{ $budgetSummary['is_overbudget'] ? 'bg-rose-500' : ($budgetSummary['usage_percentage'] > 85 ? 'bg-amber-500' : 'bg-emerald-600') }}"
                                             style="width: {{ min(100, $budgetSummary['usage_percentage']) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Card 2: Rincian Kegiatan & Berkas Lampiran -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Deskripsi & Dokumen Pendukung</h2>

                <div class="text-xs text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <p class="font-bold text-slate-900 mb-1">Rencana Anggaran Biaya & Uraian Kegiatan:</p>
                    <p class="whitespace-pre-line">{{ $proposal->description }}</p>
                </div>

                <div class="space-y-2">
                    @if($proposal->rab_file)
                        <div class="flex items-center justify-between p-3.5 rounded-xl bg-teal-50/60 border border-teal-200">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 border border-teal-200 flex items-center justify-center font-black text-xs">RAB</span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-teal-950 truncate">Dokumen Rincian Anggaran (RAB)</p>
                                    <p class="text-[10px] text-teal-700">Tabel anggaran pos belanja yang diunggah</p>
                                </div>
                            </div>
                            <a href="{{ $proposal->rab_file_url }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-teal-800 bg-white hover:bg-teal-50 transition border border-teal-300">
                                <span>Buka RAB</span>
                            </a>
                        </div>
                    @endif

                    @if($proposal->proposal_file)
                        <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center font-black text-xs">PDF</span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate">Berkas Dokumen Proposal</p>
                                    <p class="text-[10px] text-slate-500">Proposal resmi terlampir</p>
                                </div>
                            </div>
                            <a href="{{ $proposal->proposal_file_url }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                                <span>Unduh / Buka</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 italic">
                            Pengusul tidak melampirkan berkas PDF terpisah.
                        </div>
                    @endif
                </div>

                @if($proposal->lecturer_notes)
                    <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs">
                        <span class="text-[10px] font-bold text-blue-800 uppercase tracking-wider block">Catatan Dosen Pembimbing:</span>
                        <p class="text-blue-900 mt-1">{{ $proposal->lecturer_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Card 3: Terkait Program Kerja (Proker) -->
            @if($proposal->activity)
                @php $catBadge = $proposal->activity->category_badge; @endphp
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Program Kerja (Proker) Terkait</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                            {{ $catBadge['label'] }}
                        </span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-900">{{ $proposal->activity->title }}</h3>
                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                        <div class="p-2 bg-slate-50 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-400 block font-bold">Waktu:</span>
                            <span class="font-semibold">{{ $proposal->activity->start_date ? $proposal->activity->start_date->format('d M Y') : 'Tentatif' }}</span>
                        </div>
                        <div class="p-2 bg-slate-50 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-400 block font-bold">Lokasi:</span>
                            <span class="font-semibold truncate block">{{ $proposal->activity->location ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Card 4: Verifikasi Laporan Pertanggungjawaban (LPJ) & Kuitansi -->
            @if($proposal->isApproved() || $proposal->lpj_file || $proposal->receipts->isNotEmpty())
                <!-- Card: Audit Dokumen LPJ & Pengesahan Realisasi Akhir -->
                @php $lpjBadge = $proposal->lpj_badge; @endphp
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Verifikasi Laporan Pertanggungjawaban (LPJ)</h2>
                            <p class="text-sm font-black text-slate-900 mt-0.5">Status Pengesahan LPJ & Realisasi</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $lpjBadge['bg'] }} {{ $lpjBadge['text'] }} {{ $lpjBadge['border'] }}">
                            {{ $lpjBadge['label'] }}
                        </span>
                    </div>

                    <!-- LPJ File details if uploaded -->
                    @if($proposal->lpj_file)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">LPJ</span>
                                <div>
                                    <span class="font-bold text-slate-900 block">Berkas Dokumen LPJ Resmi</span>
                                    <span class="text-[10px] text-slate-500">
                                        Diunggah {{ $proposal->lpj_submitted_at ? $proposal->lpj_submitted_at->format('d M Y H:i') : '' }}
                                    </span>
                                </div>
                            </div>
                            <a href="{{ $proposal->lpj_file_url }}" target="_blank"
                               class="px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                Buka Berkas LPJ
                            </a>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900">
                            <p class="font-bold">Dokumen Berkas LPJ Belum Diunggah</p>
                            <p class="text-[11px] text-amber-800 mt-0.5">Pengurus UKM belum mengunggah dokumen final LPJ kegiatan ini.</p>
                        </div>
                    @endif

                    @if($proposal->lpj_notes)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Catatan Realisasi dari Pengurus:</span>
                            <p>{{ $proposal->lpj_notes }}</p>
                        </div>
                    @endif

                    @if($proposal->lpj_verified_at)
                        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950">
                            <p class="font-bold">LPJ Telah Diverifikasi Sah</p>
                            <p class="text-[11px] text-emerald-800 mt-0.5">
                                Diverifikasi oleh <strong>{{ $proposal->lpjVerifier->name ?? 'Operator Kemahasiswaan' }}</strong> pada {{ $proposal->lpj_verified_at->format('d M Y H:i') }}.
                            </p>
                            @if($proposal->lpj_verification_notes)
                                <p class="text-[11px] text-emerald-900 mt-1 italic">"{{ $proposal->lpj_verification_notes }}"</p>
                            @endif
                        </div>
                    @endif

                    <!-- Form Verifikasi LPJ (Active if proposal is approved) -->
                    @if($proposal->isApproved())
                        @if(auth()->user()->canVerifyLpj())
                            <div class="pt-3 border-t border-slate-200">
                                <h3 class="text-xs font-bold text-slate-800 mb-2">Formulir Verifikasi / Validasi LPJ Kemahasiswaan</h3>
                                <form method="POST" action="{{ route('admin.funding.lpj.verify', $proposal) }}" class="space-y-3">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1">Keputusan Status LPJ <span class="text-rose-500">*</span></label>
                                            <select name="lpj_status" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white font-medium">
                                                <option value="verified" {{ $proposal->lpj_status === 'verified' ? 'selected' : '' }}>Nyatakan SAH & Terverifikasi</option>
                                                <option value="revision_required" {{ $proposal->lpj_status === 'revision_required' ? 'selected' : '' }}>Minta Perbaikan / Revisi</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1">Total Realisasi Belanja (Rp) <span class="text-rose-500">*</span></label>
                                            <input type="text" inputmode="numeric" data-nominal-input name="realized_amount" required placeholder="Contoh: 4.500.000"
                                                   value="{{ old('realized_amount', $proposal->realized_amount ?? $proposal->total_receipts_amount) }}"
                                                   class="w-full px-3 py-2 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Verifikasi LPJ</label>
                                        <textarea name="lpj_verification_notes" rows="2"
                                                  placeholder="Tuliskan catatan verifikasi kesesuaian nota, kuitansi, atau instruksi perbaikan dokumen..."
                                                  class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">{{ old('lpj_verification_notes', $proposal->lpj_verification_notes) }}</textarea>
                                    </div>

                                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-black transition shadow-xs">
                                        Simpan Hasil Verifikasi LPJ
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="pt-3 border-t border-slate-200">
                                <p class="text-[11px] text-slate-500 italic">
                                    Catatan: Audit dan verifikasi keabsahan dokumen LPJ merupakan kewenangan Operator Kemahasiswaan dan Bendahara Universitas.
                                </p>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Card: Progress Serapan LPJ -->
                @php
                    $verifiedAmount = $proposal->total_receipts_amount;
                    $approvedAmount = $proposal->amount_approved ?? 0;
                    $absorption = $approvedAmount > 0 ? min(100, round(($verifiedAmount / $approvedAmount) * 100)) : 0;
                @endphp
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Audit Kuitansi & Nota LPJ</h2>
                            <p class="text-sm font-black text-slate-900 mt-0.5">Penyerapan Anggaran Terverifikasi</p>
                        </div>
                        <span class="text-xl font-black {{ $absorption >= 100 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $absorption }}%</span>
                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 h-2.5 rounded-full transition-all duration-300" style="width: {{ $absorption }}%"></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-1 text-center text-xs">
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Dana Disetujui</span>
                            <span class="font-extrabold text-slate-800 text-xs">Rp {{ number_format($approvedAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-100">
                            <span class="text-[10px] text-emerald-800 uppercase tracking-wider block font-semibold">Kuitansi Sah</span>
                            <span class="font-black text-emerald-950 text-xs">Rp {{ number_format($verifiedAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Selisih/Sisa</span>
                            <span class="font-bold text-slate-700 text-xs">
                                Rp {{ number_format(max(0, $approvedAmount - $verifiedAmount), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card: List of Uploaded Receipts -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">
                            Daftar Kuitansi / Bukti Nota ({{ $proposal->receipts->count() }})
                        </h2>
                    </div>

                    @if($proposal->receipts->isEmpty())
                        <div class="p-8 text-center rounded-xl bg-slate-50 border border-dashed border-slate-300">
                            <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-xs font-bold text-slate-700">Belum Ada Kuitansi yang Diunggah</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pengurus UKM belum mengunggah nota/kuitansi pengeluaran untuk kegiatan ini.</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($proposal->receipts as $receipt)
                                @php $receiptBadge = $receipt->status_badge; @endphp
                                <div class="p-4 rounded-xl border border-slate-200 hover:border-slate-300 transition space-y-3 bg-white">
                                    <!-- Receipt Header -->
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <span class="text-[10px] text-slate-400 block">{{ $receipt->receipt_date->format('d F Y') }}</span>
                                            <p class="font-extrabold text-slate-900 text-xs">{{ $receipt->title }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs font-black text-slate-900 block">Rp {{ number_format($receipt->amount, 0, ',', '.') }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border mt-0.5 {{ $receiptBadge['bg'] }} {{ $receiptBadge['text'] }} {{ $receiptBadge['border'] }}">
                                                {{ $receiptBadge['label'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Receipt Notes -->
                                    @if($receipt->notes)
                                        <p class="text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                            <span class="font-semibold text-slate-700">Keterangan UKM:</span> {{ $receipt->notes }}
                                        </p>
                                    @endif

                                    @if($receipt->verification_notes)
                                        <p class="text-[11px] text-amber-900 bg-amber-50/80 p-2.5 rounded-lg border border-amber-200">
                                            <span class="font-semibold text-amber-800">Catatan Admin:</span> {{ $receipt->verification_notes }}
                                        </p>
                                    @endif

                                    <!-- File Preview & Verification Controls -->
                                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                        <a href="{{ $receipt->receipt_file_url }}" target="_blank"
                                           class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>Lihat Bukti Foto/Nota</span>
                                        </a>

                                        <button type="button"
                                                onclick="document.getElementById('verify-box-{{ $receipt->id }}').classList.toggle('hidden')"
                                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                            Audit Kuitansi
                                        </button>
                                    </div>

                                    <!-- Verification Box Toggle -->
                                    <div id="verify-box-{{ $receipt->id }}" class="hidden pt-2 border-t border-slate-200">
                                        <form method="POST" action="{{ route('admin.funding.receipts.verify', $receipt) }}" class="space-y-2 bg-slate-50 p-3 rounded-lg border border-slate-200">
                                            @csrf
                                            <label class="block text-[11px] font-bold text-slate-700">Tentukan Status Verifikasi:</label>
                                            <div class="flex gap-4 text-xs">
                                                <label class="inline-flex items-center gap-1.5">
                                                    <input type="radio" name="status" value="verified" {{ $receipt->status === 'verified' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                                    <span class="font-bold text-emerald-800">Kuitansi Sah</span>
                                                </label>
                                                <label class="inline-flex items-center gap-1.5">
                                                    <input type="radio" name="status" value="revision_required" {{ $receipt->status === 'revision_required' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                                                    <span class="font-bold text-rose-800">Perlu Perbaikan</span>
                                                </label>
                                            </div>
                                            <input type="text" name="verification_notes"
                                                   value="{{ $receipt->verification_notes }}"
                                                   placeholder="Catatan verifikasi (misal: nota sah, stempel toko jelas)..."
                                                   class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                                            <button type="submit" class="w-full py-1.5 px-3 rounded-lg text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition">
                                                Simpan Status Kuitansi
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <!-- Placeholder saat usulan masih dalam alur telaah proposal -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Verifikasi Laporan Pertanggungjawaban (LPJ)</h2>
                            <p class="text-sm font-black text-slate-900 mt-0.5">Audit Realisasi & Bukti Kuitansi</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border bg-slate-50 text-slate-600 border-slate-200">
                            Menunggu Pengesahan Proposal
                        </span>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                        <p class="font-bold text-slate-800">Tahap Pelaksanaan & Pengunggahan LPJ Belum Dibuka</p>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Pengunggahan berkas LPJ resmi dan nota bukti pengeluaran riil akan dibuka untuk pengurus UKM setelah usulan dana bantuan disahkan dan ditetapkan nominalnya oleh Wakil Rektor 3 (Tahap 4 alur persetujuan).
                        </p>
                    </div>
                </div>
            @endif

        </div>

        <!-- ===================================================================== -->
        <!-- RIGHT COLUMN: Applicant Info & Decision / Disposition Action Panel    -->
        <!-- ===================================================================== -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Card: Informasi Pemohon & Pembina -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Informasi Pemohon & Pembina</h2>

                <div class="space-y-3 text-xs">
                    <!-- UKM -->
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0">
                            {{ substr($proposal->ukm->name, 0, 2) }}
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 block">Unit Kegiatan Mahasiswa</span>
                            <span class="font-bold text-slate-900 text-sm">{{ $proposal->ukm->name }}</span>
                            <span class="text-slate-500 block text-[11px]">{{ $proposal->ukm->category->name ?? 'Kategori Umum' }}</span>
                        </div>
                    </div>

                    <!-- Perwakilan / Pengusul -->
                    <div class="flex items-start justify-between gap-3 pt-3 border-t border-slate-100">
                        <div>
                            <span class="text-[10px] text-slate-400 block">Perwakilan Mahasiswa / Ketua</span>
                            <span class="font-bold text-slate-800">{{ $proposal->user->name ?? $proposal->ukm->leader->name ?? 'Mahasiswa UKM' }}</span>
                            <p class="text-slate-500 text-[11px]">NIM: {{ $proposal->user->nip_nim ?? '-' }} • {{ $proposal->user->department ?? '-' }}</p>
                        </div>
                        @if($proposal->user?->phone)
                            @php
                                $waPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $proposal->user->phone));
                            @endphp
                            <a href="https://wa.me/{{ $waPhone }}?text=Halo%20{{ urlencode($proposal->user->name) }},%20mengenai%20pengajuan%20dana%20UKM%20{{ urlencode($proposal->ukm->name) }}"
                               target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                                <span>WhatsApp</span>
                            </a>
                        @endif
                    </div>

                    <!-- Dosen Pembimbing -->
                    <div class="flex items-start justify-between gap-3 pt-3 border-t border-slate-100">
                        <div>
                            <span class="text-[10px] text-slate-400 block">Dosen Pembimbing UKM</span>
                            <span class="font-bold text-slate-800">{{ $proposal->ukm->advisor->name ?? 'Belum Ditugaskan' }}</span>
                            <p class="text-slate-500 text-[11px]">NIP: {{ $proposal->ukm->advisor->nip_nim ?? '-' }}</p>
                        </div>
                        @if($proposal->reviewed_by_lecturer_at)
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200 self-center">
                                Ditelaah {{ $proposal->reviewed_by_lecturer_at->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Card: Formulir Keputusan Bertingkat (Katim Kemahasiswaan & Pak WR 3) -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Persetujuan & Disposisi Dana</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Alur bertingkat: Pembina &rarr; Katim &rarr; WR 3.</p>
                    </div>
                    @if($proposal->approved_by_admin_at || $proposal->wr3_approved_at)
                        <span class="text-[10px] text-emerald-800 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                            Disahkan WR 3: {{ ($proposal->wr3_approved_at ?? $proposal->approved_by_admin_at)->format('d M Y H:i') }}
                        </span>
                    @elseif($proposal->katim_approved_at)
                        <span class="text-[10px] text-indigo-800 font-bold bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200">
                            Disetujui Katim: {{ $proposal->katim_approved_at->format('d M Y H:i') }}
                        </span>
                    @endif
                </div>

                {{-- TAHAP 1: Menunggu Telaah Pembina --}}
                @if($proposal->status === \App\Models\FundingProposal::STATUS_SUBMITTED)
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs space-y-1.5">
                        <div class="flex items-center gap-2 text-amber-900 font-bold">
                            <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Tahap 1: Menunggu Telaah Awal Pembina UKM</span>
                        </div>
                        <p class="text-amber-800 text-[11px] leading-relaxed">
                            Proposal kegiatan dan berkas RAB saat ini berada dalam antrean telaah Dosen Pembimbing UKM (<strong>{{ $proposal->ukm->advisor->name ?? 'Dosen Pembina' }}</strong>). Setelah disetujui Pembina, masalah RAB akan otomatis diteruskan ke <strong>Ketua Tim Kemahasiswaan</strong> untuk evaluasi anggaran.
                        </p>
                    </div>

                {{-- TAHAP 2: Evaluasi RAB oleh Ketua Kemahasiswaan --}}
                @elseif($proposal->status === \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER)
                    <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs mb-2">
                        <span class="font-bold text-blue-900 block text-xs">Tahap 2: Evaluasi RAB oleh Ketua Kemahasiswaan</span>
                        <p class="text-[11px] text-blue-800 mt-0.5">Dosen Pembina telah menyetujui usulan. Ketua Kemahasiswaan mengevaluasi kelayakan anggaran (RAB) dan menetapkan nominal alokasi dana sebelum diteruskan ke Pak WR 3.</p>
                    </div>

                    @if(auth()->user()->canApproveKatim())
                        @if(isset($budgetSummary) && $budgetSummary['is_overbudget'])
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 mb-2 flex items-start gap-2">
                                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <div>
                                    <span class="font-bold">Peringatan Kuota Anggaran:</span>
                                    <p class="text-[11px] mt-0.5">Usulan ini diproyeksikan melebihi plafon pagu tahunan UKM sebesar <strong>Rp {{ number_format($budgetSummary['overbudget_amount'], 0, ',', '.') }}</strong>. Katim disarankan merasionalisasi nominal persetujuan agar tidak melampaui pagu.</p>
                                </div>
                            </div>
                        @endif
                        <!-- Form Persetujuan Katim Kemahasiswaan -->
                        <form method="POST" action="{{ route('admin.funding.katim.approve', $proposal) }}" class="space-y-3 pt-1">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Nominal Dana Hasil Evaluasi RAB (Rupiah) <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2.5 text-xs font-bold text-slate-500">Rp</span>
                                    <input type="text" inputmode="numeric" data-nominal-input name="amount_approved"
                                           value="{{ old('amount_approved', $proposal->amount_approved ?? $proposal->amount_requested) }}"
                                           required placeholder="Contoh: 5.000.000"
                                           class="w-full pl-9 pr-3 py-2 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                                </div>
                                <p class="text-[10px] text-slate-500 mt-1">Katim dapat menetapkan nominal sesuai pengajuan (100%), rasionalisasi lebih kecil, atau disesuaikan lebih besar.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Evaluasi RAB dari Katim Kemahasiswaan</label>
                                <textarea name="katim_notes" rows="2"
                                          placeholder="Contoh: Rincian pos sewa dan akomodasi telah dirasionalisasi. Direkomendasikan persetujuan pagu untuk ditinjau Pak WR 3."
                                          class="w-full p-3 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">{{ old('katim_notes', $proposal->katim_notes) }}</textarea>
                            </div>

                            <button type="submit"
                                    onclick="return confirm('Setujui evaluasi RAB ini dan teruskan berkas kepada Pak WR 3 untuk peninjauan akhir?')"
                                    class="w-full py-2.5 px-4 rounded-xl text-xs font-black text-white bg-indigo-700 hover:bg-indigo-800 transition flex items-center justify-center gap-1.5 shadow-xs">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Setujui RAB & Teruskan ke Pak WR 3</span>
                            </button>
                        </form>

                        <!-- Opsi Revisi / Penolakan Katim -->
                        <div class="pt-3 border-t border-slate-200">
                            <button type="button"
                                    onclick="document.getElementById('reject-form-panel').classList.toggle('hidden')"
                                    class="text-xs font-bold text-slate-500 hover:text-rose-700 flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <span>Opsi Kembalikan Revisi atau Tolak Usulan</span>
                            </button>

                            <div id="reject-form-panel" class="hidden mt-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <form method="POST" action="{{ route('admin.funding.reject', $proposal) }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Tindakan</label>
                                        <div class="flex gap-4">
                                            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                                <input type="radio" name="status" value="revision_required" checked class="text-amber-600 focus:ring-amber-500">
                                                <span>Minta Revisi RAB</span>
                                            </label>
                                            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                                <input type="radio" name="status" value="rejected" class="text-rose-600 focus:ring-rose-500">
                                                <span>Tolak Usulan</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Evaluasi / Alasan Penolakan <span class="text-rose-500">*</span></label>
                                        <textarea name="admin_notes" rows="2" required placeholder="Jelaskan alasan penolakan atau bagian RAB yang perlu diperbaiki mahasiswa..." class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-rose-600 focus:ring-1 focus:ring-rose-600"></textarea>
                                    </div>
                                    <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-900 transition">
                                        Kirim Keputusan ke UKM
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                            <p class="font-bold text-slate-800">Menunggu Evaluasi RAB oleh Ketua Kemahasiswaan</p>
                            <p class="text-[11px] mt-0.5">Sebagai {{ strtoupper(auth()->user()->role) }}, Anda dapat memantau usulan. Keputusan evaluasi kelayakan RAB merupakan kewenangan Ketua Tim Kemahasiswaan.</p>
                        </div>
                    @endif

                {{-- TAHAP 3: Tinjauan & Pengesahan oleh Pak WR 3 --}}
                @elseif($proposal->status === \App\Models\FundingProposal::STATUS_APPROVED_BY_KATIM)
                    <!-- Ringkasan Persetujuan Katim -->
                    <div class="p-3.5 rounded-xl bg-indigo-50/70 border border-indigo-200 text-xs space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-indigo-950 text-xs">Hasil Evaluasi RAB Ketua Kemahasiswaan:</span>
                            <span class="font-bold text-indigo-800">Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}</span>
                        </div>
                        @if($proposal->katim_notes)
                            <p class="text-[11px] text-indigo-900 italic">"{{ $proposal->katim_notes }}"</p>
                        @endif
                        <p class="text-[10px] text-indigo-700">Disetujui Katim: {{ $proposal->katim_approved_at?->format('d M Y H:i') }}</p>
                    </div>

                    @if(auth()->user()->canApproveWr3())
                        @if(isset($budgetSummary) && $budgetSummary['is_overbudget'])
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 mb-2 flex items-start gap-2">
                                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <div>
                                    <span class="font-bold">Peringatan Disposisi WR 3:</span>
                                    <p class="text-[11px] mt-0.5">Nominal yang diajukan melebihi alokasi pagu tahunan UKM sebesar <strong>Rp {{ number_format($budgetSummary['overbudget_amount'], 0, ',', '.') }}</strong>. Pengesahan akan menyebabkan status overbudget pada UKM ini.</p>
                                </div>
                            </div>
                        @endif
                        <!-- Form Pengesahan WR 3 -->
                        <form method="POST" action="{{ route('admin.funding.wr3.approve', $proposal) }}" class="space-y-3 pt-2">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Catatan / Disposisi Pak Wakil Rektor 3
                                </label>
                                <textarea name="wr3_notes" rows="2"
                                          placeholder="Contoh: Disetujui alokasi dana sebesar Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}. Laksanakan kegiatan sesuai rencana dan serahkan LPJ tepat waktu."
                                          class="w-full p-3 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">{{ old('wr3_notes', $proposal->wr3_notes) }}</textarea>
                            </div>

                            <button type="submit"
                                    onclick="return confirm('Apakah Bapak WR 3 menyetujui dan mengesahkan pencairan dana bantuan sebesar Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }} untuk UKM ini?')"
                                    class="w-full py-2.5 px-4 rounded-xl text-xs font-black text-white bg-emerald-800 hover:bg-emerald-900 transition flex items-center justify-center gap-2 shadow-sm">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Sahkan & Setujui Pencairan Dana (Disposisi Pak WR 3)</span>
                            </button>
                        </form>

                        <!-- Opsi Revisi / Penolakan WR 3 -->
                        <div class="pt-3 border-t border-slate-200">
                            <button type="button"
                                    onclick="document.getElementById('reject-form-panel-wr3').classList.toggle('hidden')"
                                    class="text-xs font-bold text-slate-500 hover:text-rose-700 flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <span>Opsi Tolak atau Kembalikan ke Katim / UKM</span>
                            </button>

                            <div id="reject-form-panel-wr3" class="hidden mt-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <form method="POST" action="{{ route('admin.funding.reject', $proposal) }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Tindakan</label>
                                        <div class="flex gap-4">
                                            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                                <input type="radio" name="status" value="revision_required" checked class="text-amber-600 focus:ring-amber-500">
                                                <span>Minta Perbaikan Anggaran</span>
                                            </label>
                                            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                                <input type="radio" name="status" value="rejected" class="text-rose-600 focus:ring-rose-500">
                                                <span>Tolak Usulan</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Arahan WR 3 <span class="text-rose-500">*</span></label>
                                        <textarea name="admin_notes" rows="2" required placeholder="Jelaskan alasan penolakan atau instruksi perbaikan dari WR 3..." class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-rose-600 focus:ring-1 focus:ring-rose-600"></textarea>
                                    </div>
                                    <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-900 transition">
                                        Kirim Keputusan WR 3
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                            <p class="font-bold text-slate-800">Menunggu Peninjauan Pak WR 3</p>
                            <p class="text-[11px] mt-0.5">RAB telah disetujui Katim (Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}). Berkas saat ini sedang ditinjau oleh Pak WR 3 untuk pengesahan disposisi pencairan.</p>
                        </div>
                    @endif

                {{-- TAHAP 4: Disahkan WR 3 / Pelaksanaan & LPJ --}}
                @elseif($proposal->status === \App\Models\FundingProposal::STATUS_APPROVED_BY_ADMIN)
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs space-y-2">
                        <div class="flex items-center gap-2 text-emerald-900 font-bold">
                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Usulan Resmi Disahkan oleh Pak WR 3</span>
                        </div>
                        <p class="text-emerald-800 text-[11px]">
                            Alokasi dana bantuan telah disetujui dan disahkan sebesar <strong>Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}</strong>. Pengurus UKM dapat melaksanakan kegiatan dan mengunggah LPJ kuitansi.
                        </p>
                        @if($proposal->katim_notes)
                            <div class="p-2.5 bg-white rounded-lg border border-indigo-200 text-[11px] text-slate-700">
                                <strong class="text-indigo-900">Evaluasi Katim:</strong> {{ $proposal->katim_notes }}
                            </div>
                        @endif
                        @if($proposal->wr3_notes)
                            <div class="p-2.5 bg-white rounded-lg border border-emerald-200 text-[11px] text-slate-700">
                                <strong class="text-emerald-900">Disposisi Pak WR 3:</strong> {{ $proposal->wr3_notes }}
                            </div>
                        @endif
                    </div>

                    @if(auth()->user()->canApproveFunding())
                        <!-- Form Tutup Berkas / Finalisasi LPJ -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Tutup Berkas & Finalisasi</p>
                                <p class="text-[10px] text-slate-500">Tutup usulan jika dokumen LPJ dan kuitansi telah sah.</p>
                            </div>
                            <form method="POST" action="{{ route('admin.funding.complete', $proposal) }}">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Tandai proposal dan pertanggungjawaban dana ini sebagai SELESAI?')"
                                        class="px-3 py-1.5 rounded-xl text-xs font-bold text-teal-800 bg-teal-50 hover:bg-teal-100 border border-teal-200 transition">
                                    Finalisasi LPJ Selesai
                                </button>
                            </form>
                        </div>
                    @endif

                {{-- TAHAP 5: Selesai & LPJ Ditutup --}}
                @elseif($proposal->status === \App\Models\FundingProposal::STATUS_COMPLETED)
                    <div class="p-4 rounded-xl bg-teal-50 border border-teal-200 text-teal-900 text-xs space-y-1.5">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Pertanggungjawaban LPJ Resmi Selesai & Ditutup</span>
                        </div>
                        <p class="text-[11px] text-teal-800">Kegiatan dan dokumen LPJ telah selesai diverifikasi secara sah dan akuntabel.</p>
                        @if($proposal->wr3_notes)
                            <p class="text-[11px] font-semibold text-slate-700">Disposisi WR 3: {{ $proposal->wr3_notes }}</p>
                        @endif
                    </div>

                {{-- STATUS DITOLAK / REVISI --}}
                @else
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs">
                        <p class="font-bold">Pengajuan {{ $badge['label'] }}</p>
                        @if($proposal->admin_notes)
                            <p class="mt-1 text-[11px]">{{ $proposal->admin_notes }}</p>
                        @endif
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
