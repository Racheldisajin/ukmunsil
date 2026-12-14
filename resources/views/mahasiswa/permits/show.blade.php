@extends('layouts.dashboard')

@section('title', 'Detail Permohonan SIK - ' . $permit->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Navigation & Status Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('mahasiswa.permits.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar SIK</span>
        </a>

        <div class="flex items-center gap-2">
            @php
                $statusBadge = $permit->getStatusBadge();
                $typeBadge = $permit->getTypeBadge();
            @endphp
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $typeBadge['bg'] }}">
                {{ $typeBadge['label'] }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $statusBadge['bg'] }}">
                <span>{{ $statusBadge['label'] }}</span>
            </span>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Header Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block">Surat Izin Kegiatan Ormawa</span>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $permit->title }}</h1>
                <p class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                    <span>Oleh: <strong>{{ $permit->organizer_display }}</strong></span>
                    <span>&bull;</span>
                    <span>Diajukan: {{ $permit->created_at->translatedFormat('d F Y H:i') }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- 1. Tombol Cetak Surat Permohonan Pengajuan Mahasiswa -->
                <a href="{{ route('mahasiswa.permits.request.print', $permit->id) }}" target="_blank"
                   class="px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-800 border border-teal-300 font-bold text-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Cetak Surat Permohonan Mahasiswa</span>
                </a>

                <!-- 2. Tombol Cetak Surat Balasan Resmi SIK (Setelah Disetujui WR 3) -->
                @if($permit->isApproved() || $permit->isLetterSent())
                    <a href="{{ route('mahasiswa.permits.letter.docx', $permit->id) }}"
                       class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-700/20 transition flex items-center gap-2"
                       title="Unduh naskah dalam format Microsoft Word (.docx)">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh .docx</span>
                    </a>
                    <a href="{{ route('mahasiswa.permits.letter.print', ['permit' => $permit->id, 'download' => 'pdf']) }}" target="_blank"
                       class="px-4 py-2.5 rounded-xl bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs shadow-md shadow-rose-700/20 transition flex items-center gap-2"
                       title="Unduh berkas PDF resmi secara langsung">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh PDF</span>
                    </a>
                    <a href="{{ route('mahasiswa.permits.letter.print', $permit->id) }}" target="_blank"
                       class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Pratinjau / Cetak</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Official Permit Registration Badge if Approved -->
        @if($permit->isApproved() || $permit->isLetterSent())
            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800 block">Nomor Surat Dinas Resmi Universitas Siliwangi</span>
                        <p class="text-sm sm:text-base font-black text-emerald-950 font-mono tracking-tight">{{ $permit->letter_number ?: $permit->permit_number }}</p>
                    </div>
                </div>
                <div class="text-left sm:text-right text-[11px] text-slate-500">
                    <p>Diterbitkan pada: <strong>{{ $permit->approved_at ? $permit->approved_at->translatedFormat('d F Y') : ($permit->letter_sent_at ? $permit->letter_sent_at->translatedFormat('d F Y') : '-') }}</strong></p>
                    <p>Penandatangan: <strong>{{ $permit->signatory_name ?: 'Nurul Hiron' }} (WR 3)</strong></p>
                    <a href="{{ route('sik.verify', ['permitNumber' => $permit->letter_number ?: $permit->permit_number]) }}"
                       class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 underline">
                        <span>Verifikasi Keabsahan SIK &rarr;</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Admin Notes / Disposition Callout -->
        @if($permit->admin_notes)
            <div class="p-4 rounded-2xl {{ $permit->isRejected() ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-slate-50 border-slate-200 text-slate-800' }} border text-xs space-y-1">
                <p class="font-bold uppercase tracking-wider text-[11px] {{ $permit->isRejected() ? 'text-rose-700' : 'text-slate-500' }}">
                    Catatan &amp; Disposisi Biro Kemahasiswaan:
                </p>
                <p class="leading-relaxed whitespace-pre-line">{{ $permit->admin_notes }}</p>
            </div>
        @endif

        <!-- Detail Grid Information -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 pt-2">
            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Lokasi Pelaksanaan</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->location }}</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Jadwal Tanggal</span>
                <p class="text-xs font-bold text-slate-900">
                    {{ $permit->start_date->translatedFormat('d M Y') }}
                    @if($permit->end_date && $permit->end_date->ne($permit->start_date))
                        &minus; {{ $permit->end_date->translatedFormat('d M Y') }}
                    @endif
                </p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Waktu / Jam</span>
                <p class="text-xs font-bold text-slate-900">
                    {{ $permit->start_time ?: '08:00' }} &minus; {{ $permit->end_time ?: 'Selesai' }} WIB
                </p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Estimasi Peserta</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->participant_count }} Orang</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Sasaran Peserta</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->target_audience ?: 'Umum / Mahasiswa' }}</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">PJ / Ketua Pelaksana</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->person_in_charge_name }}</p>
                <p class="text-[10px] font-mono text-slate-400">{{ $permit->person_in_charge_phone }}</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-teal-50/60 border border-teal-200/80 space-y-0.5 sm:col-span-2 md:col-span-3">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-teal-700 block">Nomor Surat Permohonan Mahasiswa / UKM</span>
                <p class="text-xs font-mono font-bold text-teal-950">{{ $permit->reference_letter_number ?: '-' }}</p>
                <p class="text-[10px] text-slate-500">Nomor ini menjadi rujukan resmi dalam Surat Balasan yang diterbitkan oleh Universitas Siliwangi.</p>
            </div>
        </div>

        @if($permit->description)
            <div class="pt-3 border-t border-slate-100">
                <span class="text-xs font-bold text-slate-900 block mb-1">Deskripsi &amp; Ringkasan Kegiatan:</span>
                <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $permit->description }}</p>
            </div>
        @endif
    </div>

    <!-- Surat Balasan Resmi Kemahasiswaan Card -->
    <div class="bg-white rounded-3xl border {{ $permit->isLetterSent() ? 'border-emerald-300 shadow-sm' : 'border-slate-200 shadow-xs' }} p-6 sm:p-8 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl {{ $permit->isLetterSent() ? 'bg-emerald-700 text-white shadow-emerald-700/20' : 'bg-slate-100 text-slate-500' }} shadow-sm flex items-center justify-center font-bold text-xl shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Surat Dinas Rektorat / Kemahasiswaan</span>
                        @if($permit->isLetterSent())
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                Resmi Diterbitkan
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                Dalam Proses
                            </span>
                        @endif
                    </div>
                    <h2 class="text-base font-bold text-slate-900 mt-0.5">Surat Balasan Izin Kegiatan Resmi (Format UNSIL)</h2>
                </div>
            </div>

            @if($permit->isLetterSent())
                <a href="{{ route('mahasiswa.permits.letter.print', $permit->id) }}" target="_blank"
                   class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Unduh / Cetak Surat Balasan (PDF)</span>
                </a>
            @endif
        </div>

        @if($permit->isLetterSent())
            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Nomor Surat Dinas</span>
                        <p class="text-xs font-mono font-bold text-slate-900 mt-0.5">{{ $permit->letter_number }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Tanggal Surat</span>
                        <p class="text-xs font-bold text-slate-900 mt-0.5">{{ $permit->letter_date ? $permit->letter_date->translatedFormat('d F Y') : '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Penandatangan</span>
                        <p class="text-xs font-bold text-slate-900 mt-0.5">{{ $permit->signatory_name }}</p>
                        <p class="text-[10px] text-slate-500">{{ $permit->signatory_title }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Diterbitkan Pada</span>
                        <p class="text-xs font-bold text-emerald-800 mt-0.5">{{ $permit->letter_sent_at ? $permit->letter_sent_at->translatedFormat('d F Y H:i') : '-' }}</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-xs text-emerald-950 space-y-2">
                    <div class="flex items-center gap-2 font-bold text-emerald-900">
                        <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Surat balasan resmi berkop Universitas Siliwangi telah siap digunakan.</span>
                    </div>
                    <p class="text-emerald-800 leading-relaxed">
                        Surat ini merupakan dokumen resmi izin kegiatan yang diterbitkan oleh Wakil Rektor Bidang Kemahasiswaan dan Alumni. Silakan cetak atau simpan sebagai lampiran izin penggunaan fasilitas kampus atau kepanitiaan.
                    </p>
                </div>
            </div>
        @else
            <div class="p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-xs text-slate-600 space-y-1">
                <p class="font-bold text-slate-800">Surat balasan dinas resmi saat ini belum diterbitkan.</p>
                <p class="leading-relaxed text-slate-500">
                    Biro Kemahasiswaan dan Pimpinan akan menelaah berkas permohonan terlebih dahulu. Setelah disetujui, surat balasan resmi format universitas beserta nomor surat dinas akan langsung tersedia untuk diunduh di halaman ini.
                </p>
            </div>
        @endif
    </div>

    <!-- Uploaded Documents Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <h2 class="text-base font-bold text-slate-900">Berkas &amp; Dokumen Pendukung</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Proposal -->
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Proposal / Rundown</span>
                    <p class="text-xs font-bold text-slate-800 mt-1">Proposal Kegiatan</p>
                </div>
                <div class="pt-3">
                    @if($permit->proposal_file)
                        <a href="{{ $permit->getProposalUrl() }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-300 text-xs font-bold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh File</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 italic">Tidak ada file</span>
                    @endif
                </div>
            </div>

            <!-- Surat Pengantar -->
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Surat Pengantar UKM</span>
                    <p class="text-xs font-bold text-slate-800 mt-1">Permohonan Izin</p>
                </div>
                <div class="pt-3">
                    @if($permit->cover_letter_file)
                        <a href="{{ $permit->getCoverLetterUrl() }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-teal-50 text-teal-800 border border-teal-300 text-xs font-bold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh File</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 italic">Tidak ada file</span>
                    @endif
                </div>
            </div>

            <!-- Undangan Eksternal -->
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Undangan Eksternal</span>
                    <p class="text-xs font-bold text-slate-800 mt-1">Surat Kerjasama/Pihak Luar</p>
                </div>
                <div class="pt-3">
                    @if($permit->external_invitation_file)
                        <a href="{{ $permit->getExternalInvitationUrl() }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-purple-50 text-purple-800 border border-purple-300 text-xs font-bold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh File</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 italic">Tidak ada file</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actions / Cancelation Option -->
    @if($permit->isPending())
        <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-800">Ingin membatalkan permohonan ini?</p>
                <p class="text-[11px] text-slate-500">Anda dapat membatalkan permohonan selama belum ditinjau oleh Kemahasiswaan.</p>
            </div>
            <form action="{{ route('mahasiswa.permits.cancel', $permit->id) }}" method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan SIK ini?');">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold transition">
                    Batalkan Pengajuan
                </button>
            </form>
        </div>
    @endif

</div>
@endsection

