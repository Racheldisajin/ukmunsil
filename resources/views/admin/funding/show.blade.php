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
    <!-- 2-COLUMN WORKFLOW LAYOUT                                                  -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- ===================================================================== -->
        <!-- LEFT COLUMN: Proposal Details & Admin Decision Panel                  -->
        <!-- ===================================================================== -->
        <div class="lg:col-span-6 space-y-6">

            <!-- Card 1: Status Banner & Key Numbers -->
            @php $badge = $proposal->status_badge; @endphp
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">ID: #PROP-{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Nominal Diajukan</span>
                        <p class="text-lg font-black text-slate-900 mt-0.5">Rp {{ number_format($proposal->amount_requested, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50/80 border border-emerald-200">
                        <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Nominal Disetujui</span>
                        <p class="text-lg font-black text-emerald-950 mt-0.5">
                            @if($proposal->amount_approved)
                                Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}
                            @else
                                <span class="text-xs text-slate-400 font-semibold italic">Menunggu penetapan</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Pengusul & Pembimbing -->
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

            <!-- Card 3: Rincian Kegiatan & Berkas Proposal -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Deskripsi & Dokumen Pendukung</h2>

                <div class="text-xs text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <p class="font-bold text-slate-900 mb-1">Rencana Anggaran Biaya & Uraian Kegiatan:</p>
                    <p class="whitespace-pre-line">{{ $proposal->description }}</p>
                </div>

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

                @if($proposal->lecturer_notes)
                    <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs">
                        <span class="text-[10px] font-bold text-blue-800 uppercase tracking-wider block">Catatan Dosen Pembimbing:</span>
                        <p class="text-blue-900 mt-1">{{ $proposal->lecturer_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Card 4: Formulir Keputusan Admin Kemahasiswaan -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Keputusan Admin Kemahasiswaan</h2>
                    @if($proposal->approved_by_admin_at)
                        <span class="text-[10px] text-emerald-800 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                            Disetujui: {{ $proposal->approved_by_admin_at->format('d M Y H:i') }}
                        </span>
                    @endif
                </div>

                @if($proposal->status !== \App\Models\FundingProposal::STATUS_COMPLETED)
                    <!-- Form 1: Setujui & Cairkan Dana -->
                    <form method="POST" action="{{ route('admin.funding.approve', $proposal) }}" class="space-y-3 pt-2">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Nominal Dana yang Disetujui & Dicairkan (Rupiah) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-xs font-bold text-slate-500">Rp</span>
                                <input type="number" name="amount_approved"
                                       value="{{ old('amount_approved', $proposal->amount_approved ?? $proposal->amount_requested) }}"
                                       min="10000" max="200000000" required
                                       class="w-full pl-9 pr-3 py-2 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                            </div>
                            <p class="text-[10px] text-slate-500 mt-1">Admin dapat menyetujui nominal penuh atau disesuaikan dengan pagu anggaran kemahasiswaan.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Disposisi / Instruksi Pencairan</label>
                            <textarea name="admin_notes" rows="2"
                                      placeholder="Contoh: Disetujui sesuai pagu anggaran proker tahunan. Kuitansi dan nota LPJ wajib diunggah maksimal 14 hari setelah kegiatan."
                                      class="w-full p-3 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">{{ old('admin_notes', $proposal->admin_notes) }}</textarea>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <button type="submit"
                                    onclick="return confirm('Apakah Anda yakin menyetujui dan menetapkan pencairan dana untuk UKM ini?')"
                                    class="flex-1 py-2.5 px-4 rounded-xl text-xs font-black text-white bg-emerald-800 hover:bg-emerald-900 transition flex items-center justify-center gap-1.5 shadow-sm">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $proposal->isApproved() ? 'Perbarui Penetapan Dana' : 'Setujui & Cairkan Dana' }}</span>
                            </button>
                        </div>
                    </form>

                    <!-- Form 2: Minta Revisi / Tolak Proposal -->
                    <div class="pt-4 border-t border-slate-200">
                        <button type="button"
                                onclick="document.getElementById('reject-form-panel').classList.toggle('hidden')"
                                class="text-xs font-bold text-slate-500 hover:text-rose-700 flex items-center gap-1 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            <span>Opsi Tolak atau Minta Perbaikan Proposal</span>
                        </button>

                        <div id="reject-form-panel" class="hidden mt-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <form method="POST" action="{{ route('admin.funding.reject', $proposal) }}" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Tindakan</label>
                                    <div class="flex gap-4">
                                        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                            <input type="radio" name="status" value="revision_required" checked class="text-amber-600 focus:ring-amber-500">
                                            <span>Minta Revisi Proposal</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                            <input type="radio" name="status" value="rejected" class="text-rose-600 focus:ring-rose-500">
                                            <span>Tolak Pengajuan</span>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Penolakan / Catatan Perbaikan <span class="text-rose-500">*</span></label>
                                    <textarea name="admin_notes" rows="2" required placeholder="Jelaskan bagian proposal atau RAB yang perlu diperbaiki..." class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-rose-600 focus:ring-1 focus:ring-rose-600"></textarea>
                                </div>
                                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-900 transition">
                                    Kirim Keputusan ke UKM
                                </button>
                            </form>
                        </div>
                    </div>

                    @if($proposal->isApproved())
                        <!-- Form 3: Selesai LPJ -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Tutup Berkas & Tandai Selesai</p>
                                <p class="text-[10px] text-slate-500">Jika kuitansi telah lengkap dan terverifikasi secara akuntabel.</p>
                            </div>
                            <form method="POST" action="{{ route('admin.funding.complete', $proposal) }}">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Tandai proposal dan pertanggungjawaban dana ini sebagai SELESAI? Berkas akan diarsipkan.')"
                                        class="px-3 py-1.5 rounded-xl text-xs font-bold text-teal-800 bg-teal-50 hover:bg-teal-100 border border-teal-200 transition">
                                    Finalisasi LPJ Selesai
                                </button>
                            </form>
                        </div>
                    @endif

                @else
                    <div class="p-4 rounded-xl bg-teal-50 border border-teal-200 text-teal-900 text-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Pertanggungjawaban LPJ Resmi Ditutup</span>
                        </div>
                        <p class="text-[11px] text-teal-800">Pengajuan dana telah selesai dipertanggungjawabkan dengan seluruh bukti kuitansi yang sah.</p>
                        @if($proposal->admin_notes)
                            <p class="mt-2 text-[11px] font-semibold text-slate-600">Catatan Admin: {{ $proposal->admin_notes }}</p>
                        @endif
                    </div>
                @endif
            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- RIGHT COLUMN: Receipt Audit & Verification Panel                      -->
        <!-- ===================================================================== -->
        <div class="lg:col-span-6 space-y-6">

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

        </div>

    </div>

</div>
@endsection
