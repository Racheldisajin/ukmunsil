@extends('layouts.dashboard')

@section('title', 'Tinjau SIK - ' . $permit->title)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.permits.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Manajemen SIK</span>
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

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold space-y-1">
            <p class="font-bold">Terjadi kesalahan pada formulir review:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block">Tinjauan Permohonan Izin Kegiatan (SIK)</span>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $permit->title }}</h1>
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs text-slate-500 mt-2">
                    <span class="font-bold text-slate-800">{{ $permit->organizer_display }}</span>
                    <span>&bull;</span>
                    <span>Entitas: <strong>{{ $permit->ukm ? ($permit->ukm->category->name ?? 'UKM') : 'Non-UKM / Manual' }}</strong></span>
                    <span>&bull;</span>
                    <span>Diajukan: {{ $permit->created_at->translatedFormat('d F Y H:i') }}</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if(in_array(auth()->user()->role, ['super_admin', 'admin', 'operator', 'katim_kemahasiswaan', 'wr_3']))
                    <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                       class="px-4 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-900 border border-indigo-200 font-bold text-xs transition flex items-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>{{ ($permit->isApproved() || $permit->isLetterSent()) ? 'Edit Isi Surat' : 'Atur Isi Surat' }}</span>
                    </a>
                @endif

                @if($permit->isApproved() || $permit->isLetterSent())
                    <a href="{{ route('admin.permits.letter.docx', $permit->id) }}"
                       class="px-3.5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-700/20 transition flex items-center gap-1.5"
                       title="Unduh naskah dalam format Microsoft Word (.docx)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh .docx</span>
                    </a>
                    <a href="{{ route('admin.permits.letter.print', ['permit' => $permit->id, 'download' => 'pdf']) }}" target="_blank"
                       class="px-3.5 py-2.5 rounded-xl bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs shadow-md shadow-rose-700/20 transition flex items-center gap-1.5"
                       title="Unduh berkas PDF resmi secara langsung">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh PDF</span>
                    </a>
                    <a href="{{ route('admin.permits.letter.print', $permit->id) }}" target="_blank"
                       class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Surat Dinas</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Official Registration Banner if Approved -->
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
                    <p>Diterbitkan: <strong>{{ $permit->approved_at ? $permit->approved_at->translatedFormat('d F Y') : ($permit->letter_sent_at ? $permit->letter_sent_at->translatedFormat('d F Y') : '-') }}</strong></p>
                    <p>Penandatangan: <strong>{{ $permit->signatory_name ?: 'Nurul Hiron' }} ({{ $permit->signatory_title ?: 'Wakil Rektor 3' }})</strong></p>
                </div>
            </div>
        @endif

        <!-- Existing Notes -->
        @if($permit->admin_notes)
            <div class="p-4 rounded-2xl {{ $permit->isRejected() ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-slate-50 border-slate-200 text-slate-800' }} border text-xs space-y-1">
                <p class="font-bold uppercase tracking-wider text-[11px] {{ $permit->isRejected() ? 'text-rose-700' : 'text-slate-500' }}">
                    Catatan / Disposisi Kemahasiswaan Terakhir:
                </p>
                <p class="leading-relaxed whitespace-pre-line">{{ $permit->admin_notes }}</p>
            </div>
        @endif

        <!-- Details Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 pt-2">
            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Tipe Kegiatan</span>
                <p class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                    @if($permit->isExternal())
                        <span>Eksternal Kampus (Mitra/Delegasi)</span>
                    @else
                        <span>Internal Kampus (Lingkungan Unsil)</span>
                    @endif
                </p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Lokasi Kegiatan</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->location }}</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Jadwal Tanggal</span>
                <p class="text-xs font-bold text-slate-900">
                    {{ $permit->start_date ? $permit->start_date->translatedFormat('d M Y') : '-' }}
                    @if($permit->end_date && $permit->end_date->ne($permit->start_date))
                        &minus; {{ $permit->end_date->translatedFormat('d M Y') }}
                    @endif
                </p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Waktu Pelaksanaan</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->start_time ?: '08:00' }} &minus; {{ $permit->end_time ?: 'Selesai' }} WIB</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Estimasi Peserta</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->participant_count }} Orang ({{ $permit->target_audience ?: 'Mahasiswa/Umum' }})</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Penanggung Jawab / Ketua</span>
                <p class="text-xs font-bold text-slate-900">{{ $permit->person_in_charge_name }}</p>
                <p class="text-[10px] font-mono text-slate-500">NIM: {{ $permit->person_in_charge_nim ?: '-' }} | Telp: {{ $permit->person_in_charge_phone }}</p>
            </div>
        </div>

        @if($permit->description)
            <div class="pt-3 border-t border-slate-100">
                <span class="text-xs font-bold text-slate-900 block mb-1">Deskripsi Kegiatan:</span>
                <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $permit->description }}</p>
            </div>
        @endif
    </div>

    @if(in_array(auth()->user()->role, ['super_admin', 'admin', 'operator', 'katim_kemahasiswaan', 'wr_3']))
        <!-- Prominent Official Response Letter Management Card -->
        <div class="bg-white rounded-3xl border-2 {{ $permit->isLetterSent() ? 'border-emerald-300 shadow-emerald-500/5' : 'border-indigo-200 shadow-indigo-500/5' }} p-6 sm:p-7 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b {{ $permit->isLetterSent() ? 'border-emerald-100' : 'border-indigo-100' }} pb-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl {{ $permit->isLetterSent() ? 'bg-emerald-700 text-white shadow-emerald-700/20' : 'bg-indigo-700 text-white shadow-indigo-700/20' }} shadow-md flex items-center justify-center font-bold text-xl shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider {{ $permit->isLetterSent() ? 'text-emerald-800' : 'text-indigo-800' }}">Surat Balasan Resmi Universitas Siliwangi</span>
                            @if($permit->isLetterSent())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                                    Resmi Diterbitkan &amp; Terkirim
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 flex items-center gap-1">
                                    Belum Diterbitkan (Perlu Dibuat)
                                </span>
                            @endif
                        </div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900 mt-0.5">Surat Dinas Izin Kegiatan (Kop Kemahasiswaan &amp; WR 3)</h2>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                       class="px-5 py-2.5 rounded-xl {{ $permit->isLetterSent() ? 'bg-slate-800 hover:bg-slate-900 text-white' : 'bg-gradient-to-r from-indigo-600 to-indigo-800 hover:from-indigo-700 hover:to-indigo-900 text-white shadow-md shadow-indigo-600/20' }} font-bold text-xs transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>{{ $permit->isLetterSent() ? 'Edit Data Surat' : 'Buka Live Editor &amp; Terbitkan' }}</span>
                    </a>
                    @if($permit->isLetterSent() || $permit->isApproved())
                        <a href="{{ route('admin.permits.letter.docx', $permit->id) }}"
                           class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-700/20 transition flex items-center gap-2"
                           title="Unduh naskah dalam format Microsoft Word (.docx)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh .docx</span>
                        </a>
                        <a href="{{ route('admin.permits.letter.print', ['permit' => $permit->id, 'download' => 'pdf']) }}" target="_blank"
                           class="px-4 py-2.5 rounded-xl bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs shadow-md shadow-rose-700/20 transition flex items-center gap-2"
                           title="Unduh berkas PDF resmi secara langsung">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh PDF</span>
                        </a>
                        <a href="{{ route('admin.permits.letter.print', $permit->id) }}" target="_blank"
                           class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Pratinjau / Cetak</span>
                        </a>
                    @endif
                </div>
            </div>

            @if($permit->isLetterSent())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="p-3.5 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Nomor Surat Dinas</span>
                        <p class="text-xs font-mono font-bold text-emerald-950 mt-0.5">{{ $permit->letter_number }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Tanggal Surat</span>
                        <p class="text-xs font-bold text-emerald-950 mt-0.5">{{ $permit->letter_date ? $permit->letter_date->translatedFormat('d F Y') : '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Penandatangan</span>
                        <p class="text-xs font-bold text-emerald-950 mt-0.5">{{ $permit->signatory_name }}</p>
                        <p class="text-[10px] text-slate-500">{{ $permit->signatory_title }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Terkirim ke Mahasiswa</span>
                        <p class="text-xs font-bold text-emerald-800 mt-0.5">{{ $permit->letter_sent_at ? $permit->letter_sent_at->translatedFormat('d F Y H:i') : '-' }}</p>
                    </div>
                </div>
            @else
                <div class="p-4 rounded-2xl bg-indigo-50/50 border border-dashed border-indigo-200 text-xs text-indigo-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-0.5">
                        <p class="font-bold">Surat balasan resmi berkop Universitas Siliwangi belum diterbitkan untuk permohonan ini.</p>
                        <p class="text-slate-600 leading-relaxed">
                            Klik tombol <strong>"Buka Live Editor &amp; Terbitkan"</strong> di atas. Form akan langsung otomatis terisi dengan 8 poin ketentuan, jadwal acara, dan tanda tangan WR 3 Nurul Hiron.
                        </p>
                    </div>
                    <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                       class="shrink-0 px-4 py-2 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                        <span>Buka Editor Sekarang</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Uploaded Documents Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <h2 class="text-base font-bold text-slate-900">Berkas Pendukung Permohonan SIK</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Proposal -->
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">1. Proposal / Rundown</span>
                    <p class="text-xs font-bold text-slate-800 mt-1">Proposal Kegiatan</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Rincian susunan acara &amp; anggaran.</p>
                </div>
                <div class="pt-3">
                    @if($permit->proposal_file)
                        <a href="{{ $permit->getProposalUrl() }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-300 text-xs font-bold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh / Tinjau Berkas</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 italic">Tidak dilampirkan</span>
                    @endif
                </div>
            </div>

            <!-- Surat Pengantar UKM -->
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">2. Surat Pengantar UKM</span>
                    <p class="text-xs font-bold text-slate-800 mt-1">Surat Resmi Ormawa</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Surat permohonan bertandatangan ketua.</p>
                </div>
                <div class="pt-3">
                    @if($permit->cover_letter_file)
                        <a href="{{ $permit->getCoverLetterUrl() }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-teal-50 text-teal-800 border border-teal-300 text-xs font-bold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh / Tinjau Berkas</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 italic">Tidak dilampirkan</span>
                    @endif
                </div>
            </div>

            <!-- Undangan Eksternal -->
            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">3. Dokumen Eksternal</span>
                    <p class="text-xs font-bold text-slate-800 mt-1">Undangan / MoU Eksternal</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Khusus kegiatan luar kampus / mitra.</p>
                </div>
                <div class="pt-3">
                    @if($permit->external_invitation_file)
                        <a href="{{ $permit->getExternalInvitationUrl() }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-purple-50 text-purple-800 border border-purple-300 text-xs font-bold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh / Tinjau Berkas</span>
                        </a>
                    @else
                        <span class="text-[11px] text-slate-400 italic">Tidak dilampirkan</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Kemahasiswaan Decision Action Box -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Approve Box -->
        <div class="bg-white rounded-3xl border border-emerald-200 p-6 sm:p-7 shadow-xs flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Persetujuan &amp; Penerbitan Surat Balasan Resmi</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Menyetujui izin kegiatan ini dan menerbitkan surat balasan resmi berkop Universitas Siliwangi (sesuai template dinas) langsung kepada mahasiswa.
                </p>
            </div>

            <form action="{{ route('admin.permits.approve', $permit->id) }}" method="POST" class="space-y-3 pt-2 border-t border-emerald-100">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Nomor Surat Dinas Resmi (Input Manual)
                    </label>
                    <input type="text" name="custom_letter_number"
                           value="{{ old('custom_letter_number', $permit->letter_number ?: $permit->permit_number) }}"
                           placeholder="Masukkan nomor surat manual (Contoh: 0192/UN58/KM.01.00/2026)"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                    <p class="text-[10px] text-slate-400 mt-1">Nomor surat dinas dimasukkan secara manual sesuai agenda TU Kemahasiswaan.</p>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Catatan Disposisi (Opsional)
                    </label>
                    <textarea name="notes" rows="2"
                              placeholder="Contoh: Permohonan izin kegiatan disetujui. Harap mematuhi seluruh 8 butir ketentuan."
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">{{ old('notes', $permit->isApproved() ? $permit->admin_notes : '') }}</textarea>
                </div>

                <div class="space-y-2">
                    <button type="submit"
                            onclick="return confirm('Apakah Anda yakin ingin menyetujui dan menerbitkan Surat Balasan Resmi untuk kegiatan ini?');"
                            class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $permit->isApproved() ? 'Perbarui &amp; Simpan Surat' : 'Setujui &amp; Terbitkan Surat Balasan' }}</span>
                    </button>
                    @if(in_array(auth()->user()->role, ['super_admin', 'admin', 'operator', 'katim_kemahasiswaan', 'wr_3']))
                        <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                           class="w-full py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-900 border border-indigo-200 font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Ingin Ubah Poin Ketentuan Dulu? Buka Live Editor</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Reject / Request Revision Box -->
        <div class="bg-white rounded-3xl border border-rose-200 p-6 sm:p-7 shadow-xs flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center gap-2 text-rose-800 font-bold text-sm">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Tolak / Minta Revisi Berkas</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Kembalikan permohonan ke pengurus UKM bila terdapat berkas yang kurang lengkap, jadwal berbenturan, atau alasan lainnya.
                </p>
            </div>

            <form action="{{ route('admin.permits.reject', $permit->id) }}" method="POST" class="space-y-3 pt-2 border-t border-rose-100">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Alasan Penolakan / Catatan Revisi <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="notes" rows="4" required
                              placeholder="Tuliskan poin perbaikan atau alasan penolakan secara jelas bagi pengurus UKM..."
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:bg-white">{{ old('notes', $permit->isRejected() ? $permit->admin_notes : '') }}</textarea>
                </div>

                <button type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin menolak atau meminta revisi permohonan ini?');"
                        class="w-full py-2.5 rounded-xl bg-white hover:bg-rose-50 text-rose-700 border border-rose-300 font-bold text-xs transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Kembalikan / Minta Revisi</span>
                </button>
            </form>
        </div>

    </div>

    @if($permit->isApproved() && !$permit->isCompleted())
        <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-800">Kegiatan telah selesai terlaksana?</p>
                <p class="text-[11px] text-slate-500">Tandai status kegiatan SIK ini sebagai 'Selesai' untuk arsip kemahasiswaan.</p>
            </div>
            <form action="{{ route('admin.permits.complete', $permit->id) }}" method="POST"
                  onsubmit="return confirm('Tandai kegiatan ini sebagai selesai?');">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition shadow-xs">
                    Tandai Selesai
                </button>
            </form>
        </div>
    @endif

</div>
@endsection

