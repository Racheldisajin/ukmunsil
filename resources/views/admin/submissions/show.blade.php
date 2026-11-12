@extends('layouts.dashboard')

@section('title', 'Verifikasi Berkas & Validasi Ormawa - ' . $ukm->name)
@section('header_title', 'Pemeriksaan Legalitas & Validasi Pengesahan UKM')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto">
    <!-- Back Navigation & Status Ribbon -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('admin.submissions.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Antrean Pengajuan Legalitas</span>
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-slate-700 border border-slate-200 shadow-xs">
                Periode: <strong class="text-emerald-700">{{ $activePeriod?->name ?? '2025/2026' }}</strong>
            </span>
            <div class="flex items-center gap-1.5 bg-white px-3 py-1 rounded-full border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-400 font-medium">Status:</span>
                <x-status-badge :status="$ukm->status" />
            </div>
        </div>
    </div>

    <!-- Official Header Banner: Identitas & Pengurus Legal Ormawa -->
    <div class="bg-white rounded-3xl border {{ $ukm->isPendingAdmin() ? 'border-emerald-500/80 ring-4 ring-emerald-500/10' : 'border-slate-200' }} p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 pb-6 border-b border-slate-100">
            <div class="flex items-start sm:items-center gap-4">
                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover ring-2 ring-slate-100 shadow-sm shrink-0">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $ukm->category->name }}
                        </span>
                        @if($ukm->isPublished())
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200 flex items-center gap-1">
                                <svg class="w-3 h-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Legalitas Sah &amp; Terdaftar
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                Proses Pengesahan SK
                            </span>
                        @endif
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $ukm->name }}</h2>
                    @if($ukm->slogan)
                        <p class="text-xs text-slate-500 italic mt-0.5 max-w-xl">"{{ $ukm->slogan }}"</p>
                    @endif
                </div>
            </div>

            <!-- Action Buttons for Admin Kemahasiswaan -->
            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto shrink-0">
                @if($ukm->isPendingAdmin() || $ukm->status === \App\Models\Ukm::STATUS_REVISION_REQUIRED)
                    <!-- Reject / Return for revision -->
                    <button type="button" onclick="document.getElementById('modal-admin-reject').classList.remove('hidden')"
                            class="px-4 sm:px-5 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition flex items-center gap-2 shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Kembalikan / Revisi Berkas</span>
                    </button>

                    <!-- Validate & Publish Button -->
                    <button type="button" onclick="document.getElementById('modal-admin-publish').classList.remove('hidden')"
                            class="px-5 sm:px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Validasi &amp; Terbitkan Pengesahan SK</span>
                    </button>
                @else
                    <a href="{{ route('ukm.show', $ukm->slug) }}" target="_blank"
                       class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-500 text-emerald-800 text-xs font-bold shadow-xs transition flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Lihat Profil di Direktori Publik</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Governance Contacts Grid: Multi-Pembina, Ketua Mahasiswa, & Ruang PKM -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-1">
            <!-- Multi-Dosen Pembina -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Dosen Pembina Ormawa</span>
                </div>
                @if($allAdvisors->isNotEmpty())
                    <div class="space-y-2">
                        @foreach($allAdvisors as $index => $adv)
                            <div class="text-xs">
                                <div class="flex items-center justify-between">
                                    <strong class="text-slate-900 font-bold">{{ $adv->name }}</strong>
                                    <span class="text-[10px] font-bold text-amber-700 bg-amber-100/70 px-1.5 py-0.2 rounded">
                                        {{ $index === 0 ? 'Pembina 1 (Utama)' : 'Pembina ' . ($index + 1) }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    NIP/NIDN: {{ $adv->nip_nim ?? '-' }} &bull; {{ $adv->department ?? 'Fakultas' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Belum ada dosen pembimbing yang ditugaskan.</p>
                @endif
            </div>

            <!-- Ketua Mahasiswa (Perwakilan Ormawa) -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Ketua Mahasiswa (Pengurus Inti)</span>
                </div>
                @if($ukm->leader)
                    <div class="text-xs">
                        <strong class="text-slate-900 font-bold block">{{ $ukm->leader->name }}</strong>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            NIM: {{ $ukm->leader->nip_nim ?? '-' }} &bull; {{ $ukm->leader->department ?? 'Mahasiswa Aktif' }}
                        </p>
                        <p class="text-[11px] text-slate-600 mt-1 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-teal-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $ukm->leader->phone ?? $ukm->phone ?? 'Kontak tidak dicantumkan' }}</span>
                        </p>
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Belum ada ketua mahasiswa yang ditunjuk.</p>
                @endif
            </div>

            <!-- Sekretariat & Lokasi Kampus -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Sekretariat PKM &amp; Email</span>
                </div>
                <div class="text-xs space-y-1 text-slate-700">
                    <p class="flex items-start gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="font-medium">{{ $ukm->room_location ?? 'Gedung PKM Kampus' }}</span>
                    </p>
                    <p class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>{{ $ukm->email ?? 'email@unsil.ac.id' }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stepper Tracker -->
    <x-status-stepper
        :status="$ukm->status"
        :submissionNotes="$ukm->submission_notes"
        :lecturerNotes="$ukm->lecturer_notes"
        :adminNotes="$ukm->admin_notes"
    />

    <!-- Lembar Rekomendasi Resmi Dosen Pembina -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Lembar Hasil Telaah &amp; Rekomendasi Dosen Pembina</h3>
                    <p class="text-xs text-slate-500">Bukti persetujuan dari dosen pendamping ormawa sebelum berkas diajukan ke Kemahasiswaan.</p>
                </div>
            </div>

            @if($ukm->reviewed_by_lecturer_at)
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1.5 self-start sm:self-auto">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Telah Diverifikasi Pembina ({{ $ukm->reviewed_by_lecturer_at->translatedFormat('d M Y, H:i') }} WIB)</span>
                </span>
            @elseif($ukm->isDraft())
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                    Belum Diajukan ke Pembina
                </span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                    Sedang Dalam Proses Telaah
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Catatan Mahasiswa -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                <span class="font-extrabold text-slate-700 block mb-1.5 uppercase tracking-wider text-[10px]">Surat Pengantar / Catatan Ketua UKM:</span>
                <p class="text-slate-700 leading-relaxed italic">
                    {{ $ukm->submission_notes ?? 'Tidak ada catatan pengantar yang disertakan saat pengajuan.' }}
                </p>
                @if($ukm->submitted_at)
                    <p class="text-[11px] text-slate-400 mt-2 font-medium">Diajukan pada: {{ $ukm->submitted_at->translatedFormat('d F Y, H:i') }} WIB</p>
                @endif
            </div>

            <!-- Catatan Dosen Pembina -->
            <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/80 text-xs">
                <span class="font-extrabold text-amber-900 block mb-1.5 uppercase tracking-wider text-[10px]">Catatan Rekomendasi Dosen Pembina:</span>
                <p class="text-amber-900 leading-relaxed font-medium italic">
                    "{{ $ukm->lecturer_notes ?? 'Pengajuan telah diperiksa dan disetujui untuk diteruskan ke Admin Biro Kemahasiswaan.' }}"
                </p>
                <div class="mt-2 text-[11px] text-amber-800/80 font-medium">
                    Dosen Penelaah: <strong>{{ $ukm->advisor?->name ?? 'Dosen Pembina Ormawa' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- DOKUMEN LEGALITAS & BERKAS ORMAWA (4 PILAR LEGALITAS) -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <h3 class="text-base font-extrabold text-slate-900">Berkas Legalitas &amp; Kelengkapan Dokumen Ormawa</h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Verifikasi 4 pilar dokumen resmi: SK Kepengurusan, AD/ART, Program Kerja, dan Lembar Pengesahan.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                    {{ $documents->count() }} Dokumen Terlampir
                </span>
            </div>
        </div>

        <!-- Grid 4 Pilar Berkas Wajib -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- 1. SK Kepengurusan Sah -->
            <div class="p-4 rounded-2xl border {{ $groupedDocuments['sk']->isNotEmpty() ? 'border-emerald-200 bg-emerald-50/20' : 'border-amber-200 bg-amber-50/30' }} flex flex-col justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $groupedDocuments['sk']->isNotEmpty() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-900">1. SK Kepengurusan Organisasi</h4>
                            @if($groupedDocuments['sk']->isNotEmpty())
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">Terlampir</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 shrink-0">Belum Diunggah</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Surat Keputusan pengesahan pengurus aktif dari rektorat / pembina.</p>

                        @if($groupedDocuments['sk']->isNotEmpty())
                            @foreach($groupedDocuments['sk'] as $doc)
                                <div class="mt-2.5 p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between gap-2">
                                    <div class="min-w-0 text-xs">
                                        <p class="font-bold text-slate-900 truncate">{{ $doc->title }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $doc->file_name }} &bull; {{ $doc->formatted_size }}</p>
                                    </div>
                                    <a href="{{ route('documents.download', $doc->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition flex items-center gap-1 shrink-0 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh PDF</span>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <p class="text-[11px] text-amber-800 font-medium mt-2 italic">
                                Catatan: Pengurus belum melampirkan berkas SK digital. Anda dapat meminta pengurus mengunggahnya melalui menu revisi.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 2. AD / ART Organisasi -->
            <div class="p-4 rounded-2xl border {{ $groupedDocuments['ad_art']->isNotEmpty() ? 'border-emerald-200 bg-emerald-50/20' : 'border-amber-200 bg-amber-50/30' }} flex flex-col justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $groupedDocuments['ad_art']->isNotEmpty() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-900">2. AD / ART Organisasi</h4>
                            @if($groupedDocuments['ad_art']->isNotEmpty())
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">Terlampir</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 shrink-0">Belum Diunggah</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Konstitusi Anggaran Dasar &amp; Anggaran Rumah Tangga hasil Mubes.</p>

                        @if($groupedDocuments['ad_art']->isNotEmpty())
                            @foreach($groupedDocuments['ad_art'] as $doc)
                                <div class="mt-2.5 p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between gap-2">
                                    <div class="min-w-0 text-xs">
                                        <p class="font-bold text-slate-900 truncate">{{ $doc->title }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $doc->file_name }} &bull; {{ $doc->formatted_size }}</p>
                                    </div>
                                    <a href="{{ route('documents.download', $doc->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition flex items-center gap-1 shrink-0 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh PDF</span>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <p class="text-[11px] text-amber-800 font-medium mt-2 italic">
                                Belum ada berkas AD/ART terunggah. Pastikan AD/ART sesuai dengan aturan ormawa perguruan tinggi.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 3. Rencana Program Kerja (Proker & Kalender) -->
            <div class="p-4 rounded-2xl border {{ $groupedDocuments['proposal']->isNotEmpty() ? 'border-emerald-200 bg-emerald-50/20' : 'border-amber-200 bg-amber-50/30' }} flex flex-col justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $groupedDocuments['proposal']->isNotEmpty() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-900">3. Program Kerja &amp; Kalender Kegiatan</h4>
                            @if($groupedDocuments['proposal']->isNotEmpty())
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">Terlampir</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 shrink-0">Belum Diunggah</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Rencana kerja operasional dan estimasi kalender kegiatan tahunan.</p>

                        @if($groupedDocuments['proposal']->isNotEmpty())
                            @foreach($groupedDocuments['proposal'] as $doc)
                                <div class="mt-2.5 p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between gap-2">
                                    <div class="min-w-0 text-xs">
                                        <p class="font-bold text-slate-900 truncate">{{ $doc->title }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $doc->file_name }} &bull; {{ $doc->formatted_size }}</p>
                                    </div>
                                    <a href="{{ route('documents.download', $doc->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition flex items-center gap-1 shrink-0 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh PDF</span>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <p class="text-[11px] text-amber-800 font-medium mt-2 italic">
                                Belum ada berkas program kerja yang diunggah.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 4. Lembar Pengesahan & Rekomendasi Dosen -->
            <div class="p-4 rounded-2xl border border-emerald-200 bg-emerald-50/20 flex flex-col justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-900">4. Lembar Rekomendasi &amp; Kesediaan Pembina</h4>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">Tervalidasi Digital</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Persetujuan resmi dosen pembimbing yang tercatat di sistem universitas.</p>

                        @if($groupedDocuments['pengesahan']->isNotEmpty() || $groupedDocuments['surat_pengantar']->isNotEmpty())
                            @foreach($groupedDocuments['pengesahan']->concat($groupedDocuments['surat_pengantar']) as $doc)
                                <div class="mt-2.5 p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between gap-2">
                                    <div class="min-w-0 text-xs">
                                        <p class="font-bold text-slate-900 truncate">{{ $doc->title }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $doc->file_name }} &bull; {{ $doc->formatted_size }}</p>
                                    </div>
                                    <a href="{{ route('documents.download', $doc->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition flex items-center gap-1 shrink-0 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh PDF</span>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <div class="mt-2 p-2.5 rounded-xl bg-white border border-emerald-100 text-[11px] text-emerald-900">
                                <strong>Status:</strong> Disetujui secara digital oleh <em>{{ $ukm->advisor?->name ?? 'Dosen Pembimbing' }}</em>
                                @if($ukm->reviewed_by_lecturer_at)
                                    pada {{ $ukm->reviewed_by_lecturer_at->translatedFormat('d M Y') }}.
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Berkas Tambahan (LPJ & Surat Pendukung) jika ada -->
        @if($groupedDocuments['lpj']->isNotEmpty() || $groupedDocuments['others']->isNotEmpty())
            <div class="pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Dokumen Tambahan &amp; LPJ Pendukung:</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($groupedDocuments['lpj']->concat($groupedDocuments['others']) as $doc)
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between gap-2">
                            <div class="min-w-0 text-xs">
                                <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $doc->category_label }}</span>
                                <p class="font-bold text-slate-900 truncate">{{ $doc->title }}</p>
                                <p class="text-[10px] text-slate-400">{{ $doc->file_name }} &bull; {{ $doc->formatted_size }}</p>
                            </div>
                            <a href="{{ route('documents.download', $doc->id) }}"
                               class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:border-emerald-600 text-emerald-800 text-xs font-bold transition shrink-0 shadow-xs">
                                Unduh
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- CHECKLIST KELAYAKAN ADMINISTRATIF SEBELUM PENGESAHAN -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    <h3 class="text-base font-extrabold text-slate-900">Checklist Kelayakan Administratif Ormawa</h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pastikan seluruh standar tata kelola organisasi kemahasiswaan telah terpenuhi sebelum pengesahan SK diterbitkan.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span id="checklist-counter" class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                    6 dari 6 Butir Terverifikasi
                </span>
                <button type="button" onclick="checkAllChecklist()" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 underline">
                    Centang Semua
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5" id="admin-checklist-items">
            <!-- Item 1 -->
            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/30 border border-slate-200 transition cursor-pointer">
                <input type="checkbox" checked onchange="updateChecklistCounter()" class="admin-check mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                <div class="text-xs">
                    <strong class="text-slate-900 font-bold block">1. SK Kepengurusan &amp; Masa Berlaku Sah</strong>
                    <span class="text-slate-500 text-[11px]">SK mencakup periode kepengurusan aktif dan ditandatangani oleh pejabat berwenang.</span>
                </div>
            </label>

            <!-- Item 2 -->
            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/30 border border-slate-200 transition cursor-pointer">
                <input type="checkbox" checked onchange="updateChecklistCounter()" class="admin-check mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                <div class="text-xs">
                    <strong class="text-slate-900 font-bold block">2. AD / ART Ormawa Selaras Statuta</strong>
                    <span class="text-slate-500 text-[11px]">Pasal dan aturan AD/ART tidak bertentangan dengan pedoman ormawa perguruan tinggi.</span>
                </div>
            </label>

            <!-- Item 3 -->
            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/30 border border-slate-200 transition cursor-pointer">
                <input type="checkbox" checked onchange="updateChecklistCounter()" class="admin-check mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                <div class="text-xs">
                    <strong class="text-slate-900 font-bold block">3. Kesediaan Dosen Pembimbing Terpenuhi</strong>
                    <span class="text-slate-500 text-[11px]">Minimal 1 dosen pembimbing aktif ber-NIDN telah menyetujui pengajuan bimbingan.</span>
                </div>
            </label>

            <!-- Item 4 -->
            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/30 border border-slate-200 transition cursor-pointer">
                <input type="checkbox" checked onchange="updateChecklistCounter()" class="admin-check mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                <div class="text-xs">
                    <strong class="text-slate-900 font-bold block">4. Struktur Pengurus Inti (KSB) Lengkap</strong>
                    <span class="text-slate-500 text-[11px]">Ketua, Sekretaris, dan Bendahara merupakan mahasiswa aktif dengan NIM terdaftar.</span>
                </div>
            </label>

            <!-- Item 5 -->
            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/30 border border-slate-200 transition cursor-pointer">
                <input type="checkbox" checked onchange="updateChecklistCounter()" class="admin-check mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                <div class="text-xs">
                    <strong class="text-slate-900 font-bold block">5. Kalender Program Kerja (Proker) Terjadwal</strong>
                    <span class="text-slate-500 text-[11px]">Kegiatan terstruktur rapi dan tidak bentrok dengan jadwal ujian universitas.</span>
                </div>
            </label>

            <!-- Item 6 -->
            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/30 border border-slate-200 transition cursor-pointer">
                <input type="checkbox" checked onchange="updateChecklistCounter()" class="admin-check mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                <div class="text-xs">
                    <strong class="text-slate-900 font-bold block">6. Sekretariat PKM &amp; Kontak Resmi Jelas</strong>
                    <span class="text-slate-500 text-[11px]">Ruang sekretariat di Pusat Kegiatan Mahasiswa atau alamat ormawa dapat diverifikasi.</span>
                </div>
            </label>
        </div>
    </div>

    <!-- DETAIL INSPEKSI: STRUKTUR KEPENGURUSAN & PROFIL LENGKAP -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Kolom Kiri: Struktur Kepengurusan & Visi Misi (2 Kolom) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Susunan Kepengurusan Lengkap -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h3 class="text-base font-extrabold text-slate-900">
                            Struktur Kepengurusan Resmi ({{ $members->count() }} Anggota)
                        </h3>
                    </div>
                    <span class="text-xs font-bold text-slate-500">Periode: {{ $activePeriod?->name ?? 'Aktif' }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @forelse($members as $m)
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/90 flex items-center gap-3 hover:border-emerald-300 transition">
                            <img src="{{ $m->photo_url }}" alt="{{ $m->name }}" class="w-12 h-12 rounded-full object-cover shrink-0 ring-2 ring-emerald-500/20 shadow-2xs">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-[10px] font-extrabold text-emerald-700 block truncate uppercase">{{ $m->position }}</span>
                                    @if($m->has_upload_access)
                                        <span class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-teal-100 text-teal-800 border border-teal-200/80 shrink-0" title="Diberi hak delegasi unggah dokumen ormawa">
                                            Akses Dokumen
                                        </span>
                                    @endif
                                </div>
                                <h5 class="text-xs font-bold text-slate-900 truncate">{{ $m->name }}</h5>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                    {{ $m->department_division ?? 'Anggota' }} &bull; {{ $m->nim ?? '-' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8 text-slate-400 text-xs italic bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                            Belum ada anggota kepengurusan yang dimasukkan dalam periode ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Visi, Misi & Deskripsi Organisasi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-6">
                <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <span>Kelengkapan Visi, Misi &amp; Profil Kegiatan</span>
                </h3>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Visi Organisasi</h4>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-800 font-semibold leading-relaxed">
                        {{ $ukm->vision ?? 'Belum ada visi tertulis' }}
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Misi Organisasi</h4>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-800 whitespace-pre-line leading-relaxed">
                        {{ $ukm->mission ?? 'Belum ada misi tertulis' }}
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Deskripsi Lengkap &amp; Sejarah</h4>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-700 leading-relaxed space-y-2">
                        <p>{{ $ukm->description ?? $ukm->short_description ?? 'Tidak ada deskripsi rinci.' }}</p>
                        @if($ukm->history)
                            <div class="pt-2 border-t border-slate-200">
                                <span class="font-bold text-slate-900 block mb-1">Sejarah Singkat:</span>
                                <p class="text-slate-600">{{ $ukm->history }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Cover Visual, Kontak, & Audit Trail -->
        <div class="space-y-8">
            <!-- Cover Visual & Banner -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Cover Visual &amp; Banner Ormawa</h4>
                <div class="h-36 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group">
                    <img src="{{ $ukm->cover_url }}" alt="Cover" class="w-full h-full object-cover">
                </div>

                <div class="text-xs text-slate-600 space-y-2 pt-1 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Ruang PKM:</span>
                        <strong class="text-slate-800">{{ $ukm->room_location ?? '-' }}</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Email Resmi:</span>
                        <strong class="text-slate-800">{{ $ukm->email ?? '-' }}</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Telepon / WhatsApp:</span>
                        <strong class="text-slate-800">{{ $ukm->phone ?? '-' }}</strong>
                    </div>
                    @if($ukm->instagram)
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Instagram:</span>
                            <strong class="text-slate-800">{{ $ukm->instagram }}</strong>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Audit Trail & Riwayat Persetujuan Lengkap -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Audit Trail Persetujuan</h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $logs->count() }} Entri</span>
                </div>

                <div class="space-y-3.5">
                    @forelse($logs as $log)
                        <div class="text-xs pb-3.5 border-b border-slate-100 last:border-0 last:pb-0 space-y-1">
                            <div class="flex items-center justify-between text-[11px] text-slate-400">
                                <span class="font-bold text-slate-800">{{ $log->user->name }} ({{ ucfirst($log->user->role) }})</span>
                                <span>{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <span class="font-extrabold text-emerald-800 block text-[11px]">{{ $log->action_label }}</span>
                            @if($log->notes)
                                <p class="text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-200/80 text-[11px] italic">
                                    "{{ $log->notes }}"
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic text-center py-4">Belum ada riwayat persetujuan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Validasi & Pengesahan SK Resmi -->
<div id="modal-admin-publish" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>

        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Sahkan SK &amp; Publikasikan UKM</h3>
        <p class="text-xs text-slate-500 mb-6 leading-relaxed">
            Legalitas berkas kepengurusan <strong>{{ $ukm->name }}</strong> akan dinyatakan sah, status berubah menjadi <strong>Aktif &amp; Publik</strong>, dan langsung tayang di portal direktori kampus.
        </p>

        <form action="{{ route('admin.submissions.publish', $ukm->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Catatan Pengesahan Biro Kemahasiswaan
                </label>
                <textarea name="notes" rows="3"
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                          placeholder="Contoh: Dokumen legalitas SK Kepengurusan, AD/ART, dan susunan pengurus telah diverifikasi lengkap dan sah oleh Biro Kemahasiswaan.">Berkas legalitas, SK Kepengurusan, AD/ART, dan susunan organisasi telah diverifikasi dan disahkan secara resmi oleh Biro Kemahasiswaan.</textarea>
            </div>

            <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900 space-y-1">
                <p class="font-bold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>Notifikasi Otomatis Terkirim</span>
                </p>
                <p class="text-[11px] text-emerald-800">Sistem akan otomatis mengirimkan notifikasi persetujuan resmi ke Ketua Mahasiswa dan seluruh Dosen Pembina.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-admin-publish').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/20 transition">
                    Ya, Sahkan &amp; Publikasikan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kembalikan / Minta Revisi Berkas -->
<div id="modal-admin-reject" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>

        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Kembalikan Berkas untuk Revisi</h3>
        <p class="text-xs text-slate-500 mb-5 leading-relaxed">
            Status pengajuan akan diubah menjadi <strong>Perlu Revisi</strong> dan dikembalikan ke mahasiswa pengurus serta dosen pembina untuk diperbaiki.
        </p>

        <form action="{{ route('admin.submissions.reject', $ukm->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-rose-700 uppercase tracking-wider mb-1.5">
                    Catatan Perbaikan / Kekurangan Berkas (Wajib)
                </label>
                <textarea id="admin-reject-notes" name="notes" rows="4" required
                          class="w-full text-xs p-3 rounded-xl border border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-500"
                          placeholder="Tuliskan poin perbaikan administratif yang perlu dilengkapi mahasiswa pengurus..."></textarea>
            </div>

            <!-- Quick Template Poin Revisi -->
            <div class="space-y-1.5">
                <span class="text-[11px] font-bold text-slate-500 block">Pilih Template Catatan Cepat:</span>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="appendRevisionNote('Mohon unggah dokumen SK Kepengurusan yang telah bertandatangan basah/digital sah.')"
                            class="text-[10px] px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">
                        + SK Belum Sah
                    </button>
                    <button type="button" onclick="appendRevisionNote('AD/ART perlu dilengkapi dengan pasal mengenai pemilihan ketua dan pelaporan pertanggungjawaban.')"
                            class="text-[10px] px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">
                        + Perbaikan AD/ART
                    </button>
                    <button type="button" onclick="appendRevisionNote('Susunan pengurus inti (Ketua, Sekretaris, Bendahara) wajib melampirkan foto profil dan NIM aktif.')"
                            class="text-[10px] px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">
                        + KSB Belum Lengkap
                    </button>
                    <button type="button" onclick="appendRevisionNote('Program kerja tahunan wajib mencantumkan estimasi tanggal dan target capaian.')"
                            class="text-[10px] px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">
                        + Proker Belum Jelas
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-admin-reject').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20 transition">
                    Kembalikan Berkas
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function appendRevisionNote(text) {
    const area = document.getElementById('admin-reject-notes');
    if (!area) return;
    if (area.value.trim() === '') {
        area.value = text;
    } else {
        area.value += '\n- ' + text;
    }
    area.focus();
}

function updateChecklistCounter() {
    const checks = document.querySelectorAll('.admin-check');
    const checked = Array.from(checks).filter(c => c.checked).length;
    const total = checks.length;
    const counter = document.getElementById('checklist-counter');
    if (counter) {
        counter.textContent = checked + ' dari ' + total + ' Butir Terverifikasi';
        if (checked === total) {
            counter.className = 'text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200';
        } else {
            counter.className = 'text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200';
        }
    }
}

function checkAllChecklist() {
    document.querySelectorAll('.admin-check').forEach(c => c.checked = true);
    updateChecklistCounter();
}
</script>
@endsection
