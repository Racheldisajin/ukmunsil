@extends('layouts.dashboard')

@php
    $role = auth()->user()->role;
    $roleTitle = match($role) {
        'bendahara_univ' => 'Dashboard PIC Pelaporan Kegiatan & Audit LPJ',
        'wr_3' => 'Dashboard Eksekutif & Disposisi Dana Bantuan',
        'katim_kemahasiswaan' => 'Dashboard Supervisi & Evaluasi Kemahasiswaan',
        'operator' => 'Dashboard Operasional Kemahasiswaan',
        default => 'Dashboard Pengelola Sistem Kemahasiswaan',
    };
@endphp

@section('title', $roleTitle)
@section('header_title', $roleTitle)

@section('content')
<div class="space-y-8">

    <!-- Role Workspace Banner -->
    @php $bannerTheme = auth()->user()->getRoleVisualTheme(); @endphp
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="flex items-center -space-x-3 shrink-0 pt-0.5">
                <div class="relative z-10">
                    <img src="{{ auth()->user()->getAvatarUrl() }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-13 h-13 rounded-full object-cover ring-2 {{ $bannerTheme['ring'] }} bg-white shadow-xs">
                    <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full {{ $bannerTheme['dot'] }} ring-2 ring-white"></span>
                </div>
                <div class="w-11 h-11 rounded-full flex items-center justify-center shrink-0 ring-2 ring-white shadow-xs {{ $roleDetails['badge_class'] ?? 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                @if(auth()->user()->isBendahara())
                    <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif(auth()->user()->isWr3())
                    <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                @elseif(auth()->user()->isKatim())
                    <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                @elseif(auth()->user()->isOperator())
                    <svg class="w-6 h-6 text-cyan-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                @else
                    <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                @endif
                </div>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $roleDetails['badge_class'] ?? 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $bannerTheme['dot'] }} shrink-0"></span>
                        <span>{{ $roleDetails['short_badge'] ?? strtoupper(auth()->user()->role) }}</span>
                    </span>
                    <span class="text-xs text-slate-500">&bull; {{ auth()->user()->name }} &bull; Periode Aktif: <strong class="text-slate-700">{{ $activePeriod?->name ?? 'Semua Periode' }}</strong></span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">
                    {{ $roleDetails['title'] ?? 'Administrator Kemahasiswaan' }}
                </h1>
                <p class="text-xs text-slate-600 mt-1 max-w-2xl leading-relaxed">
                    {{ $roleDetails['permissions_summary'] ?? 'Mengelola pengawasan sistem ormawa, penetapan bantuan dana, perizinan kegiatan (SIK), dan data master kampus.' }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if(auth()->user()->isBendahara())
                <a href="{{ route('admin.funding.index') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                    <span>Audit Kuitansi &amp; LPJ</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.activities.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 transition">
                    Dokumentasi Kegiatan
                </a>
                <a href="{{ route('admin.reports.realization') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 transition">
                    Laporan Realisasi
                </a>
            @elseif(auth()->user()->isWr3())
                <a href="{{ route('admin.funding.index') }}" class="px-4 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                    <span>Disposisi Dana Bantuan</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 transition">
                    Kinerja Ormawa
                </a>
            @elseif(auth()->user()->isKatim())
                <a href="{{ route('admin.funding.index') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                    <span>Evaluasi RAB Tahap 2</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.submissions.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 transition">
                    Validasi UKM
                </a>
            @elseif(auth()->user()->isOperator())
                <a href="{{ route('admin.permits.index') }}" class="px-4 py-2.5 rounded-xl bg-cyan-700 hover:bg-cyan-800 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                    <span>Tinjau Izin SIK</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.submissions.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 transition">
                    Validasi UKM
                </a>
            @else
                <a href="{{ route('admin.submissions.index') }}" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                    <span>Validasi Pengajuan</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.funding.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 transition">
                    Dana & LPJ
                </a>
            @endif

            @if(auth()->user()->canManageUsers())
                <a href="{{ route('roles.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 transition flex items-center gap-1.5" title="Matriks 8 Peran">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Matriks 8 Peran</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Top KPI Stats Row (Role-Tailored) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        @if(auth()->user()->isBendahara())
            <div class="bg-white rounded-3xl border border-blue-200 p-5 sm:p-6 shadow-xs bg-blue-50/20">
                <span class="text-xs font-bold text-blue-900 uppercase tracking-wider block">Dana Bantuan Cair</span>
                <div class="text-xl sm:text-2xl lg:text-[26px] font-black text-blue-950 mt-1.5 whitespace-nowrap tracking-tight">
                    <span class="text-sm sm:text-base font-bold text-blue-700/80 mr-1">Rp</span>{{ number_format($stats['total_disbursed'], 0, ',', '.') }}
                </div>
                <div class="text-xs text-blue-700 mt-1 font-semibold">Tersalurkan ke UKM</div>
            </div>

            <div class="bg-white rounded-3xl border border-amber-300 p-5 sm:p-6 shadow-xs bg-amber-50/30">
                <span class="text-xs font-bold text-amber-800 uppercase tracking-wider block">Kuitansi LPJ Menunggu Audit</span>
                <div class="text-2xl sm:text-3xl font-black text-amber-700 mt-1.5 tracking-tight">{{ $stats['pending_receipts'] }}</div>
                <div class="text-xs text-amber-700 mt-1 font-semibold">Menunggu verifikasi bendahara</div>
            </div>

            <div class="bg-white rounded-3xl border border-emerald-200 p-5 sm:p-6 shadow-xs bg-emerald-50/20">
                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Kuitansi Terverifikasi</span>
                <div class="text-xl sm:text-2xl lg:text-[26px] font-black text-emerald-700 mt-1.5 whitespace-nowrap tracking-tight">
                    <span class="text-sm sm:text-base font-bold text-emerald-600/80 mr-1">Rp</span>{{ number_format($stats['total_verified_receipts'], 0, ',', '.') }}
                </div>
                <div class="text-xs text-emerald-700 mt-1 font-semibold">Kuitansi valid tersimpan</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Rasio Penyerapan Anggaran</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['absorption_rate'] }}%</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Dari pagu yang disetujui</div>
            </div>

        @elseif(auth()->user()->isWr3())
            <div class="bg-white rounded-3xl border border-purple-300 p-5 sm:p-6 shadow-xs bg-purple-50/30">
                <span class="text-xs font-bold text-purple-900 uppercase tracking-wider block">Disposisi Akhir Diperlukan</span>
                <div class="text-2xl sm:text-3xl font-black text-purple-700 mt-1.5 tracking-tight">{{ $stats['pending_wr3_proposals'] }}</div>
                <div class="text-xs text-purple-700 mt-1 font-semibold">Tahap 3 persetujuan WR 3</div>
            </div>

            <div class="bg-white rounded-3xl border border-emerald-200 p-5 sm:p-6 shadow-xs bg-emerald-50/20">
                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Total Bantuan Disahkan</span>
                <div class="text-xl sm:text-2xl lg:text-[26px] font-black text-emerald-800 mt-1.5 whitespace-nowrap tracking-tight">
                    <span class="text-sm sm:text-base font-bold text-emerald-600/80 mr-1">Rp</span>{{ number_format($stats['total_disbursed'], 0, ',', '.') }}
                </div>
                <div class="text-xs text-emerald-700 mt-1 font-semibold">Cair untuk kegiatan ormawa</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">UKM Aktif Terverifikasi</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['published_ukms'] }} <span class="text-base font-normal text-slate-400">/ {{ $stats['total_ukms'] }}</span></div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Unit kegiatan mahasiswa aktif</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Penyerapan Pagu Kampus</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['absorption_rate'] }}%</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Efektivitas anggaran ormawa</div>
            </div>

        @elseif(auth()->user()->isKatim())
            <div class="bg-white rounded-3xl border border-indigo-300 p-5 sm:p-6 shadow-xs bg-indigo-50/30">
                <span class="text-xs font-bold text-indigo-900 uppercase tracking-wider block">Evaluasi RAB Tahap 2</span>
                <div class="text-2xl sm:text-3xl font-black text-indigo-700 mt-1.5 tracking-tight">{{ $stats['pending_katim_proposals'] }}</div>
                <div class="text-xs text-indigo-700 mt-1 font-semibold">Telah disetujui Dosen Pembimbing</div>
            </div>

            <div class="bg-white rounded-3xl border border-emerald-300 p-5 sm:p-6 shadow-xs bg-emerald-50/30">
                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Validasi Profil UKM</span>
                <div class="text-2xl sm:text-3xl font-black text-emerald-700 mt-1.5 tracking-tight">{{ $stats['pending_admin_validation'] }}</div>
                <div class="text-xs text-emerald-700 mt-1 font-semibold">Siap dipublikasikan</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">UKM Tayang Publik</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['published_ukms'] }}</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Dari {{ $stats['total_ukms'] }} total terdaftar</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Dana Bantuan Tersalurkan</span>
                <div class="text-xl sm:text-2xl lg:text-[26px] font-black text-slate-900 mt-1.5 whitespace-nowrap tracking-tight">
                    <span class="text-sm sm:text-base font-bold text-slate-500 mr-1">Rp</span>{{ number_format($stats['total_disbursed'], 0, ',', '.') }}
                </div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Realisasi anggaran aktif</div>
            </div>

        @elseif(auth()->user()->isOperator())
            <div class="bg-white rounded-3xl border border-cyan-300 p-5 sm:p-6 shadow-xs bg-cyan-50/30">
                <span class="text-xs font-bold text-cyan-900 uppercase tracking-wider block">Permohonan Izin SIK</span>
                <div class="text-2xl sm:text-3xl font-black text-cyan-700 mt-1.5 tracking-tight">{{ $stats['pending_permits'] }}</div>
                <div class="text-xs text-cyan-700 mt-1 font-semibold">Menunggu tinjauan operator</div>
            </div>

            <div class="bg-white rounded-3xl border border-emerald-300 p-5 sm:p-6 shadow-xs bg-emerald-50/30">
                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Pengajuan UKM Masuk</span>
                <div class="text-2xl sm:text-3xl font-black text-emerald-700 mt-1.5 tracking-tight">{{ $stats['pending_admin_validation'] }}</div>
                <div class="text-xs text-emerald-700 mt-1 font-semibold">Siap verifikasi operator</div>
            </div>

            <div class="bg-white rounded-3xl border border-amber-200 p-5 sm:p-6 shadow-xs bg-amber-50/20">
                <span class="text-xs font-bold text-amber-800 uppercase tracking-wider block">Usulan Anggaran RAB Masuk</span>
                <div class="text-2xl sm:text-3xl font-black text-amber-600 mt-1.5 tracking-tight">{{ $stats['pending_funding'] }}</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Proposal butuh telaah</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Izin SIK Terbit</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['approved_permits'] }}</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Kegiatan internal &amp; eksternal</div>
            </div>

        @else
            <!-- Super Admin Kemahasiswaan -->
            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total UKM Terdaftar</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['total_ukms'] }}</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">{{ $stats['published_ukms'] }} Tayang &bull; {{ $stats['inactive_ukms'] }} Non-aktif</div>
            </div>

            <div class="bg-white rounded-3xl border border-emerald-300 p-5 sm:p-6 shadow-xs bg-emerald-50/30">
                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Menunggu Validasi Admin</span>
                <div class="text-2xl sm:text-3xl font-black text-emerald-700 mt-1.5 tracking-tight">{{ $stats['pending_admin_validation'] }}</div>
                <div class="text-xs text-emerald-700 mt-1 font-semibold">Telah disetujui dosen</div>
            </div>

            <div class="bg-white rounded-3xl border border-amber-200 p-5 sm:p-6 shadow-xs bg-amber-50/20">
                <span class="text-xs font-bold text-amber-800 uppercase tracking-wider block">Usulan Dana Masuk</span>
                <div class="text-2xl sm:text-3xl font-black text-amber-600 mt-1.5 tracking-tight">{{ $stats['pending_funding'] }}</div>
                <div class="text-xs text-amber-700 mt-1 font-semibold">Proposal butuh penetapan</div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Permohonan Izin SIK</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $stats['pending_permits'] }}</div>
                <div class="text-xs text-slate-500 mt-1 font-medium">Menunggu persetujuan</div>
            </div>
        @endif
    </div>

    <!-- Secondary Metrics (Users & Master Data + Financial Highlights) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Pengurus UKM</span>
            <div class="text-lg font-black text-slate-800 mt-0.5">{{ $stats['total_students'] }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Dosen Pembimbing</span>
            <div class="text-lg font-black text-slate-800 mt-0.5">{{ $stats['total_lecturers'] }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Kategori UKM</span>
            <div class="text-lg font-black text-slate-800 mt-0.5">{{ $stats['total_categories'] }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Periode Aktif</span>
            <div class="text-lg font-black text-emerald-700 mt-0.5">{{ $activePeriod?->name ?? '-' }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-amber-700 font-medium block">Usulan Dana Masuk</span>
            <div class="text-lg font-black text-amber-600 mt-0.5">{{ $stats['pending_funding'] }} Proposal</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-center shadow-xs">
            <span class="text-[11px] text-emerald-800 font-medium block">Dana Bantuan Cair</span>
            <div class="text-sm font-black text-emerald-950 mt-1 truncate">Rp {{ number_format($stats['total_disbursed'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- ROLE-TAILORED ACTIONABLE QUEUES                                           -->
    <!-- ========================================================================= -->

    @if(auth()->user()->isBendahara())
        <!-- BENDAHARA: Antrean Audit Dokumen & Kuitansi LPJ -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200 uppercase tracking-wider">
                        Verifikasi Keuangan & LPJ
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Antrean Dokumen Kuitansi & LPJ Menunggu Audit</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kuitansi pembelanjaan kegiatan yang diunggah oleh perwakilan UKM untuk laporan pertanggungjawaban dana.</p>
                </div>
                <a href="{{ route('admin.funding.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-900 transition">
                    Kelola Seluruh LPJ & Dana &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">UKM &amp; Kegiatan</th>
                            <th class="py-3.5 px-4">No. Kuitansi &amp; Deskripsi</th>
                            <th class="py-3.5 px-4">Nominal</th>
                            <th class="py-3.5 px-4">Waktu Unggah</th>
                            <th class="py-3.5 px-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($pendingReceiptsList as $receipt)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900 text-xs">{{ $receipt->fundingProposal?->ukm?->name ?? 'UKM' }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $receipt->fundingProposal?->title ?? '-' }}</p>
                                </td>
                                <td class="py-4 px-4 max-w-xs">
                                    <span class="font-semibold text-slate-800 block">{{ $receipt->receipt_number ?? 'Kuitansi Tanpa No' }}</span>
                                    <span class="text-[11px] text-slate-500 italic truncate block">{{ $receipt->description ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-black text-slate-900">
                                    Rp {{ number_format($receipt->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-slate-500 text-[11px] whitespace-nowrap">
                                    {{ $receipt->created_at ? $receipt->created_at->diffForHumans() : '-' }}
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    @if($receipt->fundingProposal)
                                        <a href="{{ route('admin.funding.show', $receipt->fundingProposal->id) }}"
                                           class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                                            <span>Audit Kuitansi</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Tidak ada kuitansi LPJ yang menunggu verifikasi saat ini. Seluruh berkas tertata rapi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BENDAHARA: Monitoring Pelaporan & Dokumentasi Pelaksanaan Kegiatan Ormawa -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs mt-6">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200 uppercase tracking-wider">
                        PIC Pelaporan Kegiatan &amp; Dokumentasi
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Monitoring Pelaporan &amp; Bukti Kegiatan Ormawa</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Memantau bukti foto kegiatan lapangan, jadwal terlaksana, dan kelengkapan berkas dokumentasi pelaporan dari seluruh ormawa.</p>
                </div>
                <a href="{{ route('admin.activities.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-900 transition flex items-center gap-1">
                    <span>Buka Galeri &amp; Dokumentasi Kegiatan</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">Ormawa &amp; Kegiatan</th>
                            <th class="py-3.5 px-4">Tanggal Pelaksanaan</th>
                            <th class="py-3.5 px-4">Bukti Dokumentasi</th>
                            <th class="py-3.5 px-4">Status Usulan/LPJ</th>
                            <th class="py-3.5 px-6 text-right">Tindakan PIC</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($recentActivitiesForAudit ?? [] as $act)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900 text-xs">{{ $act->ukm?->name ?? 'Kegiatan Ormawa' }}</p>
                                    <p class="text-[11px] text-slate-600 line-clamp-1">{{ $act->title }}</p>
                                    @if($act->location)
                                        <p class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1">
                                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>{{ $act->location }}</span>
                                        </p>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-slate-600">
                                    {{ $act->event_date ? \Carbon\Carbon::parse($act->event_date)->translatedFormat('j F Y') : '-' }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @php
                                        $photoCount = $act->photos->count();
                                    @endphp
                                    @if($photoCount > 0)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $photoCount }} Foto Terunggah</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-800 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">
                                            <span>Belum Ada Foto</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($act->latestFundingProposal)
                                        <div class="space-y-0.5">
                                            <span class="inline-block text-[10px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-blue-50 text-blue-800 border border-blue-200">
                                                Dana: Rp {{ number_format($act->latestFundingProposal->amount_approved ?: $act->latestFundingProposal->amount_requested, 0, ',', '.') }}
                                            </span>
                                            <div class="text-[10px] text-slate-500">
                                                LPJ: <strong class="{{ $act->latestFundingProposal->lpj_status === 'verified' ? 'text-emerald-700' : 'text-amber-700' }}">{{ ucfirst($act->latestFundingProposal->lpj_status ?? 'pending') }}</strong>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Mandiri (Tanpa Dana Univ)</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.activities.index', ['search' => $act->title]) }}"
                                           class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition inline-flex items-center gap-1">
                                            <span>Lihat Bukti</span>
                                        </a>
                                        @if($act->latestFundingProposal)
                                            <a href="{{ route('admin.funding.show', $act->latestFundingProposal->id) }}"
                                               class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-800 font-bold text-xs border border-blue-200 transition inline-flex items-center gap-1">
                                                <span>Audit LPJ</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Belum ada data kegiatan yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif(auth()->user()->isWr3())
        <!-- WAKIL REKTOR 3: Antrean Disposisi & Pengesahan Bantuan Dana UKM (Tahap 3 Final) -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-100 text-purple-800 border border-purple-200 uppercase tracking-wider">
                        Tahap 3 &bull; Pengesahan Eksekutif Rektorat
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Disposisi &amp; Pengesahan Bantuan Dana UKM</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Proposal anggaran yang telah disetujui Dosen Pembimbing dan Katim Kemahasiswaan, menunggu lembar disposisi Wakil Rektor 3.</p>
                </div>
                <a href="{{ route('admin.funding.index') }}" class="text-xs font-bold text-purple-700 hover:text-purple-900 transition">
                    Kelola Seluruh Usulan &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">UKM Pemohon</th>
                            <th class="py-3.5 px-4">Judul Kegiatan</th>
                            <th class="py-3.5 px-4">Nominal Rekomendasi</th>
                            <th class="py-3.5 px-4">Status Verifikasi</th>
                            <th class="py-3.5 px-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($proposalsWaitingWr3 as $prop)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900 text-xs">{{ $prop->ukm->name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $prop->ukm->category->name ?? 'Umum' }} &bull; Pengusul: {{ $prop->user->name ?? '-' }}</p>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800 max-w-xs truncate">
                                    {{ $prop->title }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-black text-purple-900">
                                    Rp {{ number_format($prop->amount_approved ?: $prop->amount_requested, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                        Rekomendasi Katim Selesai
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.funding.show', $prop) }}"
                                       class="px-3.5 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                                        <span>Beri Disposisi &amp; Sahkan</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Tidak ada proposal yang menunggu disposisi Wakil Rektor 3 saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif(auth()->user()->isKatim())
        <!-- KATIM KEMAHASISWAAN: Antrean Evaluasi Usulan RAB Tahap 2 -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200 uppercase tracking-wider">
                        Tahap 2 &bull; Evaluasi Supervisi Kemahasiswaan
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Evaluasi Usulan RAB Kemahasiswaan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Proposal bantuan dana dari UKM yang telah disetujui Pembina dan membutuhkan penelaahan kelayakan nominal oleh Katim Kemahasiswaan.</p>
                </div>
                <a href="{{ route('admin.funding.index') }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900 transition">
                    Kelola Seluruh Usulan &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">UKM Pemohon</th>
                            <th class="py-3.5 px-4">Judul Kegiatan</th>
                            <th class="py-3.5 px-4">Nominal Diajukan</th>
                            <th class="py-3.5 px-4">Status Tahapan</th>
                            <th class="py-3.5 px-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($proposalsWaitingKatim as $prop)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900 text-xs">{{ $prop->ukm->name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $prop->ukm->category->name ?? 'Umum' }} &bull; Pengusul: {{ $prop->user->name ?? '-' }}</p>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800 max-w-xs truncate">
                                    {{ $prop->title }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-black text-slate-900">
                                    Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                        Disetujui Dosen Pembimbing
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.funding.show', $prop) }}"
                                       class="px-3.5 py-2 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                                        <span>Evaluasi &amp; Rekomendasikan</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Tidak ada usulan RAB yang menunggu evaluasi Katim Kemahasiswaan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif(auth()->user()->isOperator())
        <!-- OPERATOR: Antrean Permohonan Surat Izin Kegiatan (SIK) Ormawa -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-cyan-100 text-cyan-800 border border-cyan-200 uppercase tracking-wider">
                        Operasional Perizinan Kegiatan Kampus
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Permohonan Surat Izin Kegiatan (SIK) Ormawa</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pengajuan izin kegiatan internal &amp; eksternal kampus oleh UKM yang membutuhkan verifikasi teknis dan penerbitan SIK.</p>
                </div>
                <a href="{{ route('admin.permits.index') }}" class="text-xs font-bold text-cyan-800 hover:text-cyan-950 transition">
                    Kelola Seluruh Izin SIK &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">UKM Pemohon</th>
                            <th class="py-3.5 px-4">Nama Kegiatan &amp; Tipe</th>
                            <th class="py-3.5 px-4">Waktu &amp; Lokasi</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($pendingPermits as $permit)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900 text-xs">{{ $permit->ukm->name }}</p>
                                    <p class="text-[11px] text-slate-500">Pemohon: {{ $permit->user->name ?? '-' }}</p>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800">
                                    {{ $permit->title }}
                                    <span class="block text-[11px] text-slate-500 font-normal mt-0.5">
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold {{ $permit->isInternal() ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                            {{ $permit->isInternal() ? 'Internal Kampus' : 'Eksternal Kampus' }}
                                        </span>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-slate-600">
                                    <span class="font-bold text-slate-800 block">{{ $permit->start_date ? $permit->start_date->format('d M Y') : '-' }}</span>
                                    <span class="text-[11px] text-slate-500 italic truncate block max-w-xs">{{ $permit->location ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                        Menunggu Tinjauan
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.permits.show', $permit) }}"
                                       class="px-3.5 py-2 rounded-xl bg-cyan-700 hover:bg-cyan-800 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                                        <span>Tinjau SIK</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Tidak ada permohonan izin kegiatan (SIK) yang menunggu persetujuan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Section: Validasi Pengajuan UKM (Tampil untuk Admin, Operator, & Katim) -->
    @if(auth()->user()->isAdmin() || auth()->user()->isOperator() || auth()->user()->isKatim())
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200/80 uppercase tracking-wider">
                        Tahap Akhir Publikasi UKM
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Pengajuan UKM Menunggu Validasi Biro Kemahasiswaan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">UKM di bawah ini telah disetujui Dosen Pembimbing dan siap untuk divalidasi &amp; dipublikasikan ke katalog kampus.</p>
                </div>
                <a href="{{ route('admin.submissions.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition">
                    Lihat Seluruh Antrean &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">UKM</th>
                            <th class="py-3.5 px-4">Dosen Pembimbing</th>
                            <th class="py-3.5 px-4">Rekomendasi Dosen</th>
                            <th class="py-3.5 px-4">Waktu Persetujuan</th>
                            <th class="py-3.5 px-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($pendingSubmissions as $sub)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $sub->logo_url }}" alt="{{ $sub->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                        <div>
                                            <p class="font-bold text-slate-900 text-xs">{{ $sub->name }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $sub->category->name }} &bull; Ketua: {{ $sub->leader?->name ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-800">
                                    {{ $sub->advisor?->name ?? 'Belum ditentukan' }}
                                </td>
                                <td class="py-4 px-4 max-w-xs truncate text-slate-600 italic">
                                    "{{ $sub->lecturer_notes ?? 'Disetujui dosen pembimbing.' }}"
                                </td>
                                <td class="py-4 px-4 text-slate-500 text-[11px] whitespace-nowrap">
                                    {{ $sub->reviewed_by_lecturer_at ? $sub->reviewed_by_lecturer_at->diffForHumans() : '-' }}
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.submissions.show', $sub->id) }}"
                                        class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white font-bold text-xs shadow-sm shadow-emerald-700/20 transition inline-flex items-center gap-1.5">
                                        <span>Validasi &amp; Publikasi</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Tidak ada pengajuan yang menunggu validasi admin saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Section: Usulan Bantuan Dana Menunggu Keputusan (Tampil untuk Admin & Operator) -->
    @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">
                        Keuangan &amp; Bantuan Kemahasiswaan
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1">Usulan Dana Bantuan UKM Butuh Verifikasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Proposal anggaran kegiatan dari perwakilan UKM yang menunggu penetapan nominal dan pencairan.</p>
                </div>
                <a href="{{ route('admin.funding.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition">
                    Kelola Seluruh Pengajuan Dana &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-6">UKM Pemohon</th>
                            <th class="py-3.5 px-4">Judul Kegiatan</th>
                            <th class="py-3.5 px-4">Nominal Usulan</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($pendingFundingProposals as $prop)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900 text-xs">{{ $prop->ukm->name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $prop->ukm->category->name ?? 'Umum' }} &bull; Pengusul: {{ $prop->user->name ?? '-' }}</p>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800 line-clamp-1 max-w-xs">
                                    {{ $prop->title }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-black text-slate-900">
                                    Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                        {{ $prop->status === 'reviewed_by_lecturer' ? 'Disetujui Dosen / Siap Admin' : 'Menunggu Telaah' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.funding.show', $prop) }}"
                                       class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1">
                                        <span>Audit &amp; Penetapan Dana</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                    Belum ada proposal bantuan dana yang menunggu verifikasi saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Section: Recent Audit Trail Logs -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span>Log Aktivitas Sistem Terkini</span>
        </h3>

        <div class="space-y-3">
            @forelse($recentLogs as $log)
                <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-white border border-slate-200 flex items-center justify-center font-bold text-[11px] text-slate-700 shadow-xs shrink-0">
                            {{ substr($log->user->name, 0, 2) }}
                        </span>
                        <div>
                            <p class="font-bold text-slate-900">
                                {{ $log->user->name }}
                                <span class="font-normal text-slate-500">({{ ucfirst($log->user->role) }})</span>
                                &bull; <span class="text-emerald-700 font-semibold">{{ $log->ukm->name }}</span>
                            </p>
                            <p class="text-[11px] text-slate-600 mt-0.5">
                                {{ $log->action_label }}: {{ $log->notes ? '"' . Str::limit($log->notes, 80) . '"' : '' }}
                            </p>
                        </div>
                    </div>
                    <span class="text-[11px] text-slate-400 shrink-0 ml-4 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic text-center py-4">Belum ada riwayat aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
