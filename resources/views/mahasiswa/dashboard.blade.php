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
                <h3 class="text-xl font-extrabold text-slate-900">Akun Anda Belum Terdaftar Sebagai Perwakilan UKM</h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Sesuai ketentuan universitas, hak akses pengelolaan sistem kemahasiswaan dibatasi hanya untuk <strong>1 orang perwakilan resmi</strong> (Ketua / Penanggung Jawab) dari masing-masing UKM pada periode aktif berjalan ({{ $activePeriod?->name ?? 'Periode Aktif' }}).
                </p>
            </div>

            <div class="pt-2 text-xs text-slate-500 leading-relaxed">
                Jika Anda adalah perwakilan resmi pengurus UKM, silakan hubungi bagian <strong>Administrator Kemahasiswaan</strong> untuk didaftarkan pada direktori perwakilan periode aktif.
            </div>
        </div>
    @endif
@else
    <div class="space-y-8">
        <!-- Upload Role Delegation Notice -->
        @if(! $isCurrentActiveRep && $hasUploadAccess)
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h4 class="text-sm font-bold text-emerald-950">Mandat Pengelolaan Berkas & Kegiatan</h4>
                    <p class="text-xs text-emerald-800 mt-0.5">
                        Anda memiliki hak akses untuk mengunggah berkas dan kegiatan (Jabatan: <strong>{{ $activeMember?->position ?? 'Pengurus' }}</strong>).
                        @if($activeMember?->upload_role_notes)
                            <span class="italic block mt-1">Catatan mandat: "{{ $activeMember->upload_role_notes }}"</span>
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(auth()->user()->canUploadDocument())
                        <a href="{{ route('mahasiswa.documents.index') }}"
                           class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <span>Upload Dokumen</span>
                        </a>
                    @endif
                    @if(auth()->user()->canUploadActivity())
                        <a href="{{ route('mahasiswa.activities.index') }}"
                           class="px-3.5 py-2 rounded-xl border border-emerald-300 hover:bg-white bg-white text-emerald-900 text-xs font-bold transition flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Upload Kegiatan</span>
                        </a>
                    @endif
                </div>
            </div>
        @elseif(! $isCurrentActiveRep && $activeMember)
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Pengurus Terdaftar (Akses Baca)</h4>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Tercatat sebagai <strong>{{ $activeMember->position ?? 'Anggota Organisasi' }}</strong> pada struktur kepengurusan {{ $ukm->name }} periode {{ $activePeriod?->name }}.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-white bg-white text-slate-700 text-xs font-bold transition">
                        <span>Lihat Proker</span>
                    </a>
                    <a href="{{ route('mahasiswa.documents.index') }}"
                       class="px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-white bg-white text-slate-700 text-xs font-bold transition">
                        <span>Lihat Dokumen</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Top UKM Banner & Actions -->
        <div class="ui-surface rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" width="80" height="80" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover ring-2 ring-emerald-600/10 shadow-sm shrink-0">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $ukm->name }}</h2>
                    <p class="text-xs text-slate-600 mt-1">
                        Dosen Pembimbing: <strong class="text-slate-900">{{ $ukm->advisor?->name ?? 'Belum Ditentukan' }}</strong>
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

        <!-- Stats Grid for UKM -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
            @if($isCurrentActiveRep)
                <div class="ui-surface ui-card-interactive rounded-3xl p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 border border-teal-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-slate-900 block tabular-nums-kpi">{{ $ukm->members->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">Pengurus Terdaftar</span>
                    </div>
                    <a href="{{ route('mahasiswa.structure.index') }}" class="ml-auto text-xs font-bold text-teal-700 hover:text-teal-900">Kelola &rarr;</a>
                </div>
            @else
                <div class="ui-surface ui-card-interactive rounded-3xl p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 border border-teal-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-slate-900 block tabular-nums-kpi">{{ $ukm->documents()->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">Dokumen Resmi UKM</span>
                    </div>
                    <a href="{{ route('mahasiswa.documents.index') }}" class="ml-auto text-xs font-bold text-teal-700 hover:text-teal-900">Upload &rarr;</a>
                </div>
            @endif

            <div class="ui-surface ui-card-interactive rounded-3xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 block tabular-nums-kpi">{{ $ukm->activities->count() }}</span>
                    <span class="text-xs text-slate-500 font-medium">Program Kerja / Kegiatan</span>
                </div>
                <a href="{{ route('mahasiswa.activities.index') }}" class="ml-auto text-xs font-bold text-emerald-700 hover:text-emerald-900">Kelola &rarr;</a>
            </div>

            <div class="ui-surface ui-card-interactive rounded-3xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-sm font-extrabold text-slate-900 block truncate">{{ $ukm->status_badge['label'] }}</span>
                    <span class="text-xs text-slate-500 font-medium">Status Terkini</span>
                </div>
            </div>
        </div>

        <!-- Audit History & Logs -->
        <div class="ui-surface rounded-3xl p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Riwayat Aktivitas &amp; Catatan Persetujuan</span>
            </h3>

            <div class="space-y-4">
                @forelse($logs as $log)
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50/90 border border-slate-200/70">
                        <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0 font-bold text-xs text-slate-700 shadow-2xs">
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
                                <p class="text-xs text-slate-600 mt-1.5 p-2.5 bg-white rounded-xl border border-slate-200/80 leading-relaxed">
                                    "{{ $log->notes }}"
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 px-4 rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                        <p class="text-xs font-bold text-slate-700">Belum ada riwayat pengajuan tercatat.</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Catatan review dosen dan validasi admin akan tampil di sini setelah profil diajukan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @if($isCurrentActiveRep)
        <!-- Modal Submission to Lecturer -->
        <div id="modal-submit-lecturer"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-submit-lecturer-title"
             onclick="if (event.target === this) this.classList.add('hidden')"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
            <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
                <h3 id="modal-submit-lecturer-title" class="text-lg font-bold text-slate-900 mb-1">Ajukan Data ke Dosen Pembimbing</h3>
                <p class="text-xs text-slate-500 mb-6">
                    Data profil dan struktur kepengurusan UKM akan dikirimkan kepada <strong>{{ $ukm->advisor?->name ?? 'Dosen Pembimbing' }}</strong> untuk ditinjau.
                </p>

                <form action="{{ route('mahasiswa.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="submission-notes-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Pengantar Pengajuan (Opsional)
                        </label>
                        <textarea id="submission-notes-input" name="submission_notes" rows="4" placeholder="Contoh: Yth. Bapak/Ibu Dosen, kami telah melengkapi susunan kepengurusan periode baru dan rancangan proker..."
                                  class="ui-control w-full text-xs p-3 rounded-xl border border-slate-300"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" onclick="document.getElementById('modal-submit-lecturer').classList.add('hidden')"
                                class="px-4 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="btn-tactile px-5 py-2.5 min-h-[42px] rounded-xl bg-gradient-to-r from-teal-700 to-emerald-800 hover:from-teal-800 hover:to-emerald-900 text-white text-xs font-bold shadow-md shadow-emerald-900/20 transition">
                            Kirimkan Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <script>
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.getElementById('modal-submit-lecturer')?.classList.add('hidden');
            }
        });
        </script>
    @endif
@endif
@endsection
