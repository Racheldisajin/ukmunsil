@extends('layouts.dashboard')

@section('title', 'Dashboard Pengurus UKM')
@section('header_title', 'Status & Dashboard UKM')

@section('content')
@if(! $ukm)
    @if($pastRep)
        <!-- Demisioner Notice Card -->
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="bg-white rounded-3xl border border-amber-200/80 p-8 sm:p-10 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-100/50 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>

                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-900 border border-amber-300">
                                Status: Demisioner
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                Masa Bakti: {{ $pastRep->period->name }}
                            </span>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900">Masa Bakti Kepengurusan Anda Telah Berakhir</h2>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Terima kasih atas dedikasi dan kontribusi Anda selama menjabat sebagai <strong>{{ $pastRep->position ?? 'Perwakilan Resmi' }}</strong> di <strong>{{ $pastRep->ukm->name }}</strong> untuk masa bakti <strong>{{ $pastRep->period->name }}</strong>.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">UKM Yang Pernah Dikelola</span>
                        <div class="font-bold text-slate-900">{{ $pastRep->ukm->name }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $pastRep->ukm->category->name }}</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Periode Aktif Saat Ini</span>
                        <div class="font-bold text-emerald-800">{{ $activePeriod?->name ?? 'Belum Ditentukan' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Akses dialihkan ke perwakilan aktif</div>
                    </div>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-xs text-amber-900 space-y-2">
                    <div class="flex items-center gap-2 font-bold">
                        <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Aturan Batasan Akses Per-Periode:</span>
                    </div>
                    <p class="leading-relaxed text-[11px] text-amber-800">
                        Untuk menjaga keamanan data dan tertib administrasi, hak edit data profil, struktur organisasi, program kerja, serta pengajuan dana UKM <strong>hanya dapat diakses oleh 1 orang perwakilan resmi pada periode yang sedang aktif</strong>. Karena masa kepengurusan periode {{ $pastRep->period->name }} telah selesai, hak kelola UKM Anda otomatis berakhir.
                    </p>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('ukm.show', $pastRep->ukm->slug) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold transition shadow-2xs">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Lihat Profil Publik {{ $pastRep->ukm->name }}</span>
                    </a>
                    <span class="text-[11px] text-slate-400">Silakan hubungi Kemahasiswaan jika ada pertanyaan.</span>
                </div>
            </div>
        </div>
    @else
        <!-- Unassigned student view -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center max-w-2xl mx-auto shadow-xs space-y-6">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300 mb-2">
                    Aturan Akses: 1 Mahasiswa Perwakilan / UKM
                </span>
                <h3 class="text-xl font-extrabold text-slate-900">Akun Anda Belum Terdaftar Sebagai Perwakilan UKM</h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Sesuai ketentuan universitas, hak akses pengelolaan sistem kemahasiswaan dibatasi hanya untuk <strong>1 orang perwakilan resmi</strong> (Ketua / Penanggung Jawab) dari masing-masing UKM pada periode aktif berjalan ({{ $activePeriod?->name ?? 'Periode Aktif' }}).
                </p>
            </div>

            <!-- Role explanation matrix -->
            <div class="text-left bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200 text-xs space-y-3">
                <p class="font-extrabold text-slate-900 text-xs uppercase tracking-wider">Peran Mahasiswa Dalam Sistem UKM:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-slate-600">
                    <div class="p-3 bg-white rounded-xl border border-slate-200">
                        <span class="font-bold text-teal-800 block mb-0.5">1. Perwakilan Resmi (Ketua UKM)</span>
                        <p class="text-[11px] text-slate-500">Didaftarkan oleh Admin Kemahasiswaan di Master Periode. Memegang hak kelola penuh profil, oprec, struktur, dan pengajuan dana.</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200">
                        <span class="font-bold text-indigo-800 block mb-0.5">2. Pengurus (Mandat Upload)</span>
                        <p class="text-[11px] text-slate-500">Diberikan mandat oleh Ketua UKM di menu Struktur Organisasi untuk membantu mengunggah dokumen, kegiatan, dan LPJ.</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200">
                        <span class="font-bold text-sky-800 block mb-0.5">3. Anggota Pengurus Terdaftar</span>
                        <p class="text-[11px] text-slate-500">Tercatat dalam susunan kepengurusan UKM resmi dan ditampilkan pada portal publik kampus.</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200">
                        <span class="font-bold text-slate-700 block mb-0.5">4. Mahasiswa Umum</span>
                        <p class="text-[11px] text-slate-500">Dapat menjelajahi direktori 33 UKM, mendaftar open recruitment calon anggota, dan mengikuti event kampus.</p>
                    </div>
                </div>
            </div>

            <div class="pt-2 text-xs text-slate-500 leading-relaxed">
                Jika Anda adalah perwakilan resmi pengurus UKM, silakan hubungi bagian <strong>Administrator Kemahasiswaan</strong> untuk didaftarkan pada direktori perwakilan periode aktif.
            </div>
        </div>
    @endif
@else
    <div class="space-y-8">
        @if(! $isCurrentActiveRep && $hasUploadAccess)
            <!-- Upload Role Delegation Notice -->
            <div class="bg-gradient-to-r from-emerald-500/10 via-teal-500/10 to-sky-500/10 rounded-3xl border border-emerald-200/80 p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                Mandat Akses Upload Diberikan
                            </span>
                            <span class="text-xs font-semibold text-slate-700">
                                Jabatan: <strong>{{ $activeMember?->position ?? 'Pengurus UKM' }}</strong>
                            </span>
                        </div>
                        <h4 class="text-sm font-extrabold text-slate-900">Peran Akses Pengunggahan Berkas & Dokumentasi UKM</h4>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                            Perwakilan resmi UKM telah memberikan wewenang kepada akun Anda untuk mengunggah berkas UKM sesuai mandat.
                            @if($activeMember?->upload_role_notes)
                                <span class="italic text-emerald-700 block mt-1 font-medium">Catatan mandat: "{{ $activeMember->upload_role_notes }}"</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(auth()->user()->canUploadDocument())
                        <a href="{{ route('mahasiswa.documents.index') }}"
                           class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <span>Upload Dokumen</span>
                        </a>
                    @endif
                    @if(auth()->user()->canUploadActivity())
                        <a href="{{ route('mahasiswa.activities.index') }}"
                           class="px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-white bg-white/70 text-slate-700 text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Upload Kegiatan</span>
                        </a>
                    @endif
                </div>
            </div>
        @elseif(! $isCurrentActiveRep && $activeMember)
            <!-- Member Welcome Notice -->
            <div class="bg-gradient-to-r from-teal-500/10 via-sky-500/10 to-indigo-500/10 rounded-3xl border border-teal-200/80 p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-teal-600/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-teal-100 text-teal-800 border border-teal-300">
                                Anggota Resmi Terdaftar
                            </span>
                            <span class="text-xs font-semibold text-slate-700">
                                Jabatan: <strong>{{ $activeMember->position ?? 'Anggota Organisasi' }}</strong>
                            </span>
                        </div>
                        <h4 class="text-sm font-extrabold text-slate-900">Akses Portal Kemahasiswaan Anggota</h4>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                            Akun Anda tercatat secara resmi dalam struktur kepengurusan {{ $ukm->name }} periode {{ $activePeriod?->name }}. Anda dapat melihat profil, jadwal program kerja, serta mengakses dokumen resmi organisasi.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Lihat Proker</span>
                    </a>
                    <a href="{{ route('mahasiswa.documents.index') }}"
                       class="px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-white bg-white/70 text-slate-700 text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Lihat Dokumen</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Top UKM Banner & Actions -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover ring-2 ring-slate-100 shadow-sm shrink-0">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-teal-50 text-teal-800 border border-teal-200/60">
                            {{ $ukm->category->name }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                            Periode Aktif: {{ $activePeriod?->name ?? 'Berjalan' }}
                        </span>
                        @if($isCurrentActiveRep)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-200">
                                Mandat Aktif (Perwakilan Resmi)
                            </span>
                        @elseif($hasUploadAccess)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                Pengurus (Mandat Upload)
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-200">
                                Anggota Terdaftar Resmi
                            </span>
                        @endif
                        <x-status-badge :status="$ukm->status" />
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $ukm->name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Dosen Pembimbing: <strong class="text-slate-800">{{ $ukm->advisor?->name ?? 'Belum Ditentukan' }}</strong> &bull;
                        @if($isCurrentActiveRep)
                            Peran Akun: <strong class="text-teal-800 font-extrabold">Perwakilan Resmi (Ketua UKM)</strong> &bull; {{ auth()->user()->name }} ({{ auth()->user()->nip_nim ?? 'Mahasiswa' }})
                        @elseif($hasUploadAccess)
                            Peran Akun: <strong class="text-indigo-800 font-extrabold">Pengurus (Izin Upload)</strong> &bull; {{ auth()->user()->name }} ({{ $activeMember?->position ?? 'Pengurus UKM' }})
                        @else
                            Peran Akun: <strong class="text-teal-800 font-extrabold">Anggota Terdaftar (Akses Baca)</strong> &bull; {{ auth()->user()->name }} ({{ $activeMember?->position ?? 'Anggota UKM' }})
                        @endif
                    </p>
                </div>
            </div>

            <!-- Action Buttons based on role and status -->
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                @if($isCurrentActiveRep)
                    @if(in_array($ukm->status, [\App\Models\Ukm::STATUS_DRAFT, \App\Models\Ukm::STATUS_REVISION_REQUIRED]))
                        <!-- Button trigger submit modal -->
                        <button type="button" onclick="document.getElementById('modal-submit-lecturer').classList.remove('hidden')"
                                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-600/25 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Ajukan ke Dosen Pembimbing</span>
                        </button>
                    @elseif($ukm->isPublished())
                        <a href="{{ route('ukm.show', $ukm->slug) }}" target="_blank"
                           class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Lihat Profil Publik (Live)</span>
                        </a>
                    @endif

                    <a href="{{ route('mahasiswa.profile.edit') }}"
                       class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit Profil UKM</span>
                    </a>
                @else
                    @if($ukm->isPublished())
                        <a href="{{ route('ukm.show', $ukm->slug) }}" target="_blank"
                           class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Lihat Profil Publik</span>
                        </a>
                    @endif

                    @if(auth()->user()->canUploadDocument())
                        <a href="{{ route('mahasiswa.documents.index') }}"
                           class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white text-xs font-bold shadow-md shadow-emerald-600/25 transition flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <span>Kelola Dokumen UKM</span>
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.documents.index') }}"
                           class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Lihat Dokumen Resmi</span>
                        </a>
                    @endif

                    @if(auth()->user()->canUploadActivity())
                        <a href="{{ route('mahasiswa.activities.index') }}"
                           class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-sm transition flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Kelola Kegiatan</span>
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.activities.index') }}"
                           class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Lihat Program Kerja</span>
                        </a>
                    @endif
                @endif
            </div>
        </div>



        <!-- Role & Permissions Clarity Card -->
        @php
            $currentRoleDetails = auth()->user()->getStudentRoleDetails();
        @endphp
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-start sm:items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 {{ $isCurrentActiveRep ? 'bg-teal-50 text-teal-700 border border-teal-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200' }}">
                        @if($isCurrentActiveRep)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        @endif
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $currentRoleDetails['badge_classes'] }}">
                                {{ $currentRoleDetails['short_badge'] }}
                            </span>
                            <span class="text-xs font-semibold text-slate-500">
                                Periode: <strong>{{ $activePeriod?->name ?? 'Aktif' }}</strong>
                            </span>
                        </div>
                        <h4 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $currentRoleDetails['title'] }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $currentRoleDetails['permissions_summary'] }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start md:self-center shrink-0">
                    <span class="text-[11px] font-semibold text-slate-500 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                        Status Mandat: <strong class="text-emerald-700">Aktif & Terverifikasi</strong>
                    </span>
                </div>
            </div>

            <!-- Capabilities Matrix -->
            <div class="mt-4 pt-1 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5 mb-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Hak Akses & Wewenang Akun Anda:</span>
                    </span>
                    @foreach($currentRoleDetails['allowed_features'] as $allowed)
                        <div class="flex items-center gap-2 text-slate-700 bg-emerald-50/50 p-2 rounded-xl border border-emerald-100">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span class="text-[11px] font-medium">{{ $allowed }}</span>
                        </div>
                    @endforeach
                </div>

                @if(!empty($currentRoleDetails['restricted_features']))
                    <div class="space-y-1.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5 mb-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Fitur Khusus Perwakilan Resmi (Ketua UKM):</span>
                        </span>
                        @foreach($currentRoleDetails['restricted_features'] as $restricted)
                            <div class="flex items-center gap-2 text-slate-500 bg-slate-50 p-2 rounded-xl border border-slate-200">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                <span class="text-[11px]">{{ $restricted }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-3.5 bg-teal-50/60 rounded-2xl border border-teal-200/80 text-xs text-teal-950 flex flex-col justify-between">
                        <div>
                            <span class="font-extrabold text-teal-900 block mb-1">Ketentuan Role Perwakilan Resmi</span>
                            <p class="text-[11px] text-teal-800 leading-relaxed">
                                Sebagai <strong>1 orang perwakilan resmi</strong> untuk {{ $ukm->name }} di periode {{ $activePeriod?->name }}, akun Anda memegang kendali administratif penuh. Anda juga dapat memberikan mandat upload berkas ke pengurus lain lewat menu <strong>Struktur & Hak Akses</strong>.
                            </p>
                        </div>
                        <div class="mt-3 pt-3 border-t border-teal-200/60 flex items-center justify-between text-[11px]">
                            <span class="text-teal-700 font-semibold">Tugas utama: lengkapi profil & ajukan ke Dosen</span>
                            <a href="{{ route('mahasiswa.structure.index') }}" class="font-bold text-teal-900 hover:underline">Kelola Delegasi &rarr;</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Approval Stepper Tracker Component -->
        <x-status-stepper
            :status="$ukm->status"
            :submissionNotes="$ukm->submission_notes"
            :lecturerNotes="$ukm->lecturer_notes"
            :adminNotes="$ukm->admin_notes"
        />

        <!-- Stats Grid for UKM -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @if($isCurrentActiveRep)
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-slate-900 block">{{ $ukm->members->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">Pengurus Terdaftar</span>
                    </div>
                    <a href="{{ route('mahasiswa.structure.index') }}" class="ml-auto text-xs font-bold text-teal-700 hover:text-teal-900">Kelola &rarr;</a>
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-slate-900 block">{{ $ukm->documents()->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">Dokumen Resmi UKM</span>
                    </div>
                    <a href="{{ route('mahasiswa.documents.index') }}" class="ml-auto text-xs font-bold text-teal-700 hover:text-teal-900">Upload &rarr;</a>
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 block">{{ $ukm->activities->count() }}</span>
                    <span class="text-xs text-slate-500 font-medium">Program Kerja / Kegiatan</span>
                </div>
                <a href="{{ route('mahasiswa.activities.index') }}" class="ml-auto text-xs font-bold text-emerald-600 hover:text-emerald-800">Kelola &rarr;</a>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <span class="text-sm font-extrabold text-slate-900 block truncate">{{ $ukm->status_badge['label'] }}</span>
                    <span class="text-xs text-slate-500 font-medium">Status Terkini</span>
                </div>
            </div>
        </div>

        <!-- Audit History & Logs -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Riwayat Aktivitas & Catatan Persetujuan</span>
            </h3>

            <div class="space-y-4">
                @forelse($logs as $log)
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0 font-bold text-xs text-slate-700 shadow-xs">
                            {{ substr($log->user->name, 0, 2) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-bold text-slate-900">
                                    {{ $log->user->name }}
                                    <span class="font-normal text-slate-500">({{ ucfirst($log->user->role) }})</span>
                                </p>
                                <span class="text-[11px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs font-semibold text-teal-700 mt-0.5">{{ $log->action_label }}</p>
                            @if($log->notes)
                                <p class="text-xs text-slate-600 mt-1.5 p-2 bg-white rounded-xl border border-slate-200/80 leading-relaxed">
                                    "{{ $log->notes }}"
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic text-center py-4">Belum ada riwayat pengajuan tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if($isCurrentActiveRep)
        <!-- Modal Submission to Lecturer -->
        <div id="modal-submit-lecturer" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
            <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
                <h3 class="text-lg font-bold text-slate-900 mb-1">Ajukan Data ke Dosen Pembimbing</h3>
                <p class="text-xs text-slate-500 mb-6">
                    Data profil dan struktur kepengurusan UKM akan dikirimkan kepada <strong>{{ $ukm->advisor?->name ?? 'Dosen Pembimbing' }}</strong> untuk ditinjau.
                </p>

                <form action="{{ route('mahasiswa.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Pengantar Pengajuan (Opsional)
                        </label>
                        <textarea name="submission_notes" rows="4" placeholder="Contoh: Yth. Bapak/Ibu Dosen, kami telah melengkapi susunan kepengurusan periode baru dan rancangan proker..."
                                  class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" onclick="document.getElementById('modal-submit-lecturer').classList.add('hidden')"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-600/25 transition">
                            Kirimkan Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endif
@endsection
