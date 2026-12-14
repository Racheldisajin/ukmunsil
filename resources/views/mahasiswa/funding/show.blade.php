@extends('layouts.dashboard')

@section('title', 'Detail & LPJ: ' . $proposal->title)

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('mahasiswa.funding.index') }}" class="hover:text-emerald-800 transition">Dana Bantuan</a>
                <span>/</span>
                <span class="text-slate-800">Detail Usulan #{{ $proposal->id }}</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $proposal->title }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Periode Kepengurusan {{ $proposal->period->name ?? 'Aktif' }} • {{ $ukm->name }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('mahasiswa.funding.index') }}"
               class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs">
                &larr; Kembali
            </a>
            @if($proposal->isApproved())
                <a href="{{ route('admin.funding.print', $proposal) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Lihat Berita Acara Resmi</span>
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
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- 2 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Proposal & Approval Details -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Card: Status & Stepper Banner -->
            @php
                $badge = $proposal->status_badge;
                $compBadge = $proposal->comparison_badge;
            @endphp
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">ID: #PROP-{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <!-- Approval Steps Stepper -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2.5">
                    <span class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider block">Tahapan Persetujuan Anggaran Bertingkat</span>

                    <!-- Step 1: Pembina -->
                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 font-bold text-[10px] {{ in_array($proposal->status, ['reviewed_by_lecturer', 'approved_by_katim', 'approved_by_admin', 'completed']) ? 'bg-emerald-600 text-white' : ($proposal->status === 'rejected_by_pembina' ? 'bg-rose-600 text-white' : 'bg-amber-400 text-slate-900') }}">
                            @if(in_array($proposal->status, ['reviewed_by_lecturer', 'approved_by_katim', 'approved_by_admin', 'completed']))
                                &#10003;
                            @elseif($proposal->status === 'rejected_by_pembina')
                                &#10007;
                            @else
                                1
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-800">Tahap 1: Dosen Pembina UKM</p>
                            @if(in_array($proposal->status, ['reviewed_by_lecturer', 'approved_by_katim', 'approved_by_admin', 'completed']))
                                <p class="text-[11px] text-emerald-700 font-semibold">Telah disetujui Pembina {{ $proposal->reviewed_by_lecturer_at ? '('.$proposal->reviewed_by_lecturer_at->format('d M Y').')' : '' }}</p>
                            @elseif($proposal->status === 'rejected_by_pembina')
                                <p class="text-[11px] text-rose-700 font-semibold">Ditolak oleh Pembina</p>
                            @else
                                <p class="text-[11px] text-amber-700 font-medium">Menunggu telaah & persetujuan Pembina</p>
                            @endif
                            @if($proposal->lecturer_notes)
                                <p class="text-[10px] text-slate-600 bg-white p-1.5 rounded-lg border border-slate-200 mt-1">
                                    <strong>Catatan Pembina:</strong> {{ $proposal->lecturer_notes }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Step 2: Ketua Kemahasiswaan -->
                    <div class="flex items-start gap-2.5 pt-2 border-t border-slate-200">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 font-bold text-[10px] {{ in_array($proposal->status, ['approved_by_katim', 'approved_by_admin', 'completed']) ? 'bg-emerald-600 text-white' : ($proposal->status === 'reviewed_by_lecturer' ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500') }}">
                            @if(in_array($proposal->status, ['approved_by_katim', 'approved_by_admin', 'completed']))
                                &#10003;
                            @else
                                2
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-800">Tahap 2: Ketua Kemahasiswaan (Evaluasi RAB)</p>
                            @if(in_array($proposal->status, ['approved_by_katim', 'approved_by_admin', 'completed']))
                                <p class="text-[11px] text-emerald-700 font-semibold">RAB disetujui & dialokasikan Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}</p>
                            @elseif($proposal->status === 'reviewed_by_lecturer')
                                <p class="text-[11px] text-blue-700 font-semibold">Sedang dievaluasi kelayakan anggaran oleh Katim Kemahasiswaan</p>
                            @else
                                <p class="text-[11px] text-slate-500 font-medium">Menunggu persetujuan Pembina terlebih dahulu</p>
                            @endif
                            @if($proposal->katim_notes)
                                <p class="text-[10px] text-slate-600 bg-white p-1.5 rounded-lg border border-slate-200 mt-1">
                                    <strong>Catatan Katim:</strong> {{ $proposal->katim_notes }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Step 3: Wakil Rektor 3 -->
                    <div class="flex items-start gap-2.5 pt-2 border-t border-slate-200">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 font-bold text-[10px] {{ in_array($proposal->status, ['approved_by_admin', 'completed']) ? 'bg-emerald-600 text-white' : ($proposal->status === 'approved_by_katim' ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-500') }}">
                            @if(in_array($proposal->status, ['approved_by_admin', 'completed']))
                                &#10003;
                            @elseif(in_array($proposal->status, ['rejected_by_admin', 'rejected']))
                                &#10007;
                            @else
                                3
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-800">Tahap 3: Wakil Rektor 3 (Disposisi Pencairan)</p>
                            @if(in_array($proposal->status, ['approved_by_admin', 'completed']))
                                <p class="text-[11px] text-emerald-700 font-semibold">Resmi disahkan Pak WR 3 & dana siap dicairkan</p>
                            @elseif($proposal->status === 'approved_by_katim')
                                <p class="text-[11px] text-indigo-700 font-semibold">Menunggu peninjauan & pengesahan disposisi Pak WR 3</p>
                            @elseif(in_array($proposal->status, ['rejected_by_admin', 'rejected']))
                                <p class="text-[11px] text-rose-700 font-semibold">Ditolak oleh Kemahasiswaan / WR 3</p>
                            @else
                                <p class="text-[11px] text-slate-500 font-medium">Menunggu persetujuan Katim Kemahasiswaan terlebih dahulu</p>
                            @endif
                            @if($proposal->wr3_notes)
                                <p class="text-[10px] text-slate-600 bg-white p-1.5 rounded-lg border border-slate-200 mt-1">
                                    <strong>Disposisi WR 3:</strong> {{ $proposal->wr3_notes }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Budget Box & Comparison -->
                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">RAB Diajukan</span>
                        <p class="text-lg font-black text-slate-900 mt-0.5">Rp {{ number_format($proposal->amount_requested, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Disetujui Operator</span>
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
                                <span class="text-xs text-slate-400 font-semibold italic">Dalam telaah</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card: Terkait Program Kerja (Proker) -->
            @if($proposal->activity)
                @php $catBadge = $proposal->activity->category_badge; @endphp
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Program Kerja Terkait</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                            {{ $catBadge['label'] }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $proposal->activity->title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-2">
                            <span>Jadwal: {{ $proposal->activity->start_date ? $proposal->activity->start_date->format('d M Y') : 'Tentatif' }}</span>
                            @if($proposal->activity->location)
                                <span>•</span>
                                <span>Lokasi: {{ $proposal->activity->location }}</span>
                            @endif
                        </p>
                        @if($proposal->activity->description)
                            <p class="text-xs text-slate-600 mt-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200 line-clamp-3">
                                {{ $proposal->activity->description }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Card: Uraian Kegiatan & Berkas Lampiran -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Rincian Kegiatan & RAB</h2>
                <div class="text-xs text-slate-700 bg-slate-50 p-3.5 rounded-xl border border-slate-200 leading-relaxed whitespace-pre-line">
                    {{ $proposal->description }}
                </div>

                <div class="space-y-2 pt-2">
                    @if($proposal->rab_file)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-700 border border-teal-200 flex items-center justify-center font-bold text-[10px]">RAB</span>
                                <div>
                                    <span class="font-bold text-slate-800 block">Rincian Anggaran (RAB)</span>
                                    <span class="text-[10px] text-slate-400">Berkas RAB yang diunggah</span>
                                </div>
                            </div>
                            <a href="{{ $proposal->rab_file_url }}" target="_blank"
                               class="text-xs font-bold text-emerald-800 hover:underline">
                                Buka RAB
                            </a>
                        </div>
                    @endif

                    @if($proposal->proposal_file)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center font-bold text-[10px]">PDF</span>
                                <div>
                                    <span class="font-bold text-slate-800 block">Berkas Proposal Resmi</span>
                                    <span class="text-[10px] text-slate-400">Proposal dengan lembar pengesahan</span>
                                </div>
                            </div>
                            <a href="{{ $proposal->proposal_file_url }}" target="_blank"
                               class="text-xs font-bold text-emerald-800 hover:underline">
                                Buka Proposal
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Right: Realisasi Akhir & LPJ & Receipts -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Card: Form & Status LPJ Realisasi Akhir -->
            @php
                $lpjBadge = $proposal->lpj_badge;
                $canSubmitLpj = auth()->user()->isCurrentPeriodRepresentative() || auth()->user()->hasUploadAccess($ukm);
            @endphp
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Laporan Pertanggungjawaban (LPJ)</h2>
                        <p class="text-sm font-bold text-slate-900 mt-0.5">Status Pengesahan LPJ & Realisasi Biaya</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $lpjBadge['bg'] }} {{ $lpjBadge['text'] }} {{ $lpjBadge['border'] }}">
                        {{ $lpjBadge['label'] }}
                    </span>
                </div>

                <!-- Financial Balance Summary -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                    <div>
                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider block">Plafon Disetujui</span>
                        <span class="font-extrabold text-slate-900 text-sm mt-0.5 block">Rp {{ number_format($proposal->amount_approved ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-emerald-800 font-bold uppercase tracking-wider block">Realisasi Aktual</span>
                        <span class="font-extrabold text-emerald-950 text-sm mt-0.5 block">Rp {{ number_format($proposal->effective_realized_amount, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider block">Sisa / Efisiensi</span>
                        <span class="font-extrabold {{ $proposal->difference_amount >= 0 ? 'text-teal-700' : 'text-rose-600' }} text-sm mt-0.5 block">
                            Rp {{ number_format($proposal->difference_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Existing LPJ file and verification info -->
                @if($proposal->lpj_file)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">LPJ</span>
                            <div>
                                <span class="font-bold text-slate-800 block">Dokumen Berkas LPJ</span>
                                <span class="text-[10px] text-slate-400">
                                    Diunggah {{ $proposal->lpj_submitted_at ? $proposal->lpj_submitted_at->format('d M Y H:i') : '' }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ $proposal->lpj_file_url }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                            Lihat Berkas LPJ
                        </a>
                    </div>
                @endif

                @if($proposal->lpj_notes)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Catatan Realisasi dari Pengurus UKM:</span>
                        <p>{{ $proposal->lpj_notes }}</p>
                    </div>
                @endif

                @if($proposal->lpj_verification_notes)
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950">
                        <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider block mb-1">Catatan Verifikasi LPJ Kemahasiswaan:</span>
                        <p>{{ $proposal->lpj_verification_notes }}</p>
                        @if($proposal->lpj_verified_at)
                            <p class="text-[10px] text-amber-700 mt-1">Diverifikasi pada {{ $proposal->lpj_verified_at->format('d M Y H:i') }} oleh {{ $proposal->lpjVerifier->name ?? 'Operator Kemahasiswaan' }}</p>
                        @endif
                    </div>
                @endif

                <!-- Upload LPJ Form (Only if proposal is approved and LPJ is not yet verified or needs revision) -->
                @if($proposal->isApproved() && $proposal->lpj_status !== 'verified')
                    @if($canSubmitLpj)
                        <div class="pt-4 border-t border-slate-200">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                {{ $proposal->lpj_file ? 'Perbarui / Unggah Ulang Dokumen LPJ' : 'Unggah Dokumen Laporan Pertanggungjawaban (LPJ)' }}
                            </h3>
                            <form method="POST" action="{{ route('mahasiswa.funding.lpj', $proposal) }}" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">
                                            Total Realisasi Belanja Aktual (Rp) <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" inputmode="numeric" data-nominal-input name="realized_amount" value="{{ old('realized_amount', $proposal->realized_amount ?? $proposal->total_receipts_amount) }}"
                                               required placeholder="Contoh: 4.800.000"
                                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                                        <p class="text-[10px] text-slate-400 mt-1">Total pengeluaran riil berdasarkan kuitansi.</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">
                                            Berkas Dokumen LPJ Resmi (PDF) {{ $proposal->lpj_file ? '(Opsional jika tidak ganti)' : '*' }}
                                        </label>
                                        <input type="file" name="lpj_file" accept=".pdf" {{ $proposal->lpj_file ? '' : 'required' }}
                                               class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-emerald-50 file:text-emerald-800 cursor-pointer border border-slate-200 rounded-xl p-1 bg-white">
                                        <p class="text-[10px] text-slate-400 mt-1">Format PDF, maks 15 MB. Memuat rekap nota & dokumentasi kegiatan.</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Ringkasan Realisasi & Kendala (Opsional)</label>
                                    <textarea name="lpj_notes" rows="2" placeholder="Tuliskan ringkasan hasil kegiatan, capaian luaran, serta keterangan bila ada sisa dana yang dikembalikan..."
                                              class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">{{ old('lpj_notes', $proposal->lpj_notes) }}</textarea>
                                </div>
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                                    Simpan & Ajukan LPJ ke Kemahasiswaan
                                </button>
                            </form>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Upload Receipt Form (Active if proposal is approved and user has upload access) -->
            @php
                $canUploadReceipt = auth()->user()->isCurrentPeriodRepresentative() || auth()->user()->hasUploadAccess($ukm);
            @endphp
            @if($proposal->canUploadReceipts())
                @if($canUploadReceipt)
                    <div class="p-5 rounded-2xl bg-white border border-emerald-200 shadow-xs ring-1 ring-emerald-600/10 space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">Unggah Kuitansi / Bukti Pembayaran Baru</h2>
                        </div>

                        <form method="POST" action="{{ route('mahasiswa.funding.receipts.store', $proposal) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keperluan / Judul Nota Belanja <span class="text-rose-500">*</span></label>
                                <input type="text" name="title" required placeholder="Contoh: Sewa Lapangan & Konsumsi Wasit" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Nota (Rupiah) <span class="text-rose-500">*</span></label>
                                    <input type="text" inputmode="numeric" data-nominal-input name="amount" required placeholder="Contoh: 750.000" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kuitansi <span class="text-rose-500">*</span></label>
                                    <input type="date" name="receipt_date" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Scan / Foto Kuitansi (JPG, PNG, PDF) <span class="text-rose-500">*</span></label>
                                <input type="file" name="receipt_file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 cursor-pointer border border-slate-200 rounded-xl p-1">
                                <p class="text-[10px] text-slate-400 mt-1">Pastikan stempel toko/pihak ketiga dan rincian belanja terlihat jelas.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Tambahan</label>
                                <input type="text" name="notes" placeholder="Opsional (misal: nota pembelian nomor 042)..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                            </div>

                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                                Unggah Bukti Kuitansi ke Admin
                            </button>
                        </form>
                    </div>
                @else
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 shadow-xs space-y-2 text-xs">
                        <div class="flex items-center gap-2 font-bold text-slate-700">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Mode Baca & Arsip Realisasi Dana</span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Pengunggahan bukti kuitansi belanja/LPJ hanya dapat dilakukan oleh <strong>Perwakilan Resmi UKM</strong> atau pengurus yang memiliki mandat upload berkas.
                        </p>
                    </div>
                @endif
            @endif

            <!-- Receipts List -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">
                    Daftar Bukti Kuitansi Diunggah ({{ $proposal->receipts->count() }})
                </h2>

                @if($proposal->receipts->isEmpty())
                    <div class="p-8 text-center rounded-xl bg-slate-50 border border-dashed border-slate-300">
                        <p class="text-xs font-bold text-slate-700">Belum ada kuitansi yang diunggah</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Unggah bukti nota pengeluaran setelah kegiatan berlangsung untuk verifikasi LPJ.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($proposal->receipts as $receipt)
                            @php $receiptBadge = $receipt->status_badge; @endphp
                            <div class="p-3.5 rounded-xl border border-slate-200 hover:border-slate-300 transition space-y-2 bg-white">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block">{{ $receipt->receipt_date->format('d M Y') }}</span>
                                        <p class="font-extrabold text-slate-900 text-xs">{{ $receipt->title }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-black text-slate-900 block">Rp {{ number_format($receipt->amount, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border mt-0.5 {{ $receiptBadge['bg'] }} {{ $receiptBadge['text'] }} {{ $receiptBadge['border'] }}">
                                            {{ $receiptBadge['label'] }}
                                        </span>
                                    </div>
                                </div>

                                @if($receipt->verification_notes)
                                    <p class="text-[11px] text-amber-900 bg-amber-50 p-2 rounded-lg border border-amber-200">
                                        <span class="font-bold text-amber-800">Catatan Admin:</span> {{ $receipt->verification_notes }}
                                    </p>
                                @endif

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                    <a href="{{ $receipt->receipt_file_url }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 hover:underline">
                                        <span>Lihat Bukti Foto / Dokumen</span>
                                    </a>
                                    <span class="text-[10px] text-slate-400">
                                        Diunggah {{ $receipt->created_at->diffForHumans() }}
                                    </span>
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
