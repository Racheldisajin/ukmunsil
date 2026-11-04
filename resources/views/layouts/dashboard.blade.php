@extends('layouts.app')

@section('body')
@php
    $sidebarRoleDetails = auth()->user()->getStudentRoleDetails();
@endphp
<div class="min-h-screen flex bg-slate-50 relative">

    <!-- ========================================================================= -->
    <!-- MOBILE OFF-CANVAS SIDEBAR DRAWER & BACKDROP                               -->
    <!-- ========================================================================= -->
    <div id="mobile-sidebar-backdrop"
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 lg:hidden hidden transition-opacity duration-300 opacity-0"
         onclick="closeMobileSidebar()"></div>

    <aside id="mobile-sidebar-drawer"
           class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white text-slate-700 z-50 flex flex-col border-r border-slate-200 shadow-2xl lg:hidden transform -translate-x-full transition-transform duration-300 ease-in-out">
        <!-- Mobile Drawer Header -->
        <div class="h-16 sm:h-20 flex items-center justify-between px-5 border-b border-slate-200 gap-3 bg-white">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" class="w-9 h-9 object-contain shrink-0 drop-shadow-xs">
                <div class="min-w-0">
                    <span class="font-extrabold text-slate-900 text-xs tracking-tight block truncate">Universitas Siliwangi</span>
                    <span class="text-[10px] text-emerald-800 font-bold uppercase tracking-wider block truncate flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Portal {{ $sidebarRoleDetails['short_badge'] }}
                    </span>
                </div>
            </div>
            <!-- Close Button -->
            <button type="button" onclick="closeMobileSidebar()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition" aria-label="Tutup Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <!-- User Quick Card in Mobile Drawer -->
        <div class="p-3 mx-3 my-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=059669&color=fff' }}"
                 alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-xl object-cover ring-2 ring-emerald-600/30 shadow-xs shrink-0">
            <div class="min-w-0 flex-1">
                <p class="text-xs font-extrabold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-slate-500 font-medium truncate">{{ auth()->user()->nip_nim ?? auth()->user()->email }}</p>
                <div class="mt-1 flex items-center gap-1">
                    <span class="inline-flex items-center gap-1 text-[9px] font-bold px-1.5 py-0.5 rounded-md border {{ $sidebarRoleDetails['badge_classes'] }} truncate">
                        <span class="w-1 h-1 rounded-full {{ $sidebarRoleDetails['dot_class'] }} shrink-0"></span>
                        <span class="truncate">{{ $sidebarRoleDetails['short_badge'] }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Links -->
        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto text-xs font-semibold">
            @if(auth()->user()->isBendahara())
                <div class="px-3 pt-2 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-blue-700 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    <span>PIC Pelaporan Kegiatan &amp; Realisasi</span>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard PIC Pelaporan</span>
                </a>

                @php
                    $pendingBendaharaCount = \App\Models\FundingReceipt::where('status', \App\Models\FundingReceipt::STATUS_PENDING)->count();
                @endphp
                <a href="{{ route('admin.funding.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Audit LPJ &amp; SPJ Kegiatan</span>
                    </div>
                    @if($pendingBendaharaCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.funding.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingBendaharaCount }} Kuitansi</span>
                    @endif
                </a>

                <a href="{{ route('admin.activities.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Bukti &amp; Dokumentasi Kegiatan</span>
                </a>

                <a href="{{ route('admin.reports.realization') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.reports.realization*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.realization*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Laporan Realisasi &amp; Anggaran</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Rekap Kinerja Pelaporan</span>
                </a>

                <a href="{{ route('admin.documents.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Arsip Dokumen Ormawa</span>
                </a>

            @elseif(auth()->user()->isWr3())
                <div class="px-3 pt-2 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-purple-700 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                    <span>Menu Eksekutif Rektorat (WR 3)</span>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Eksekutif</span>
                </a>

                @php
                    $pendingWr3SubmissionCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
                    $pendingWr3FundingCount = \App\Models\FundingProposal::where('status', \App\Models\FundingProposal::STATUS_APPROVED_BY_KATIM)->count();
                    $pendingWr3PermitCount = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
                @endphp

                <a href="{{ route('admin.submissions.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.submissions.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.submissions.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Validasi Pengajuan UKM</span>
                    </div>
                    @if($pendingWr3SubmissionCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.submissions.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingWr3SubmissionCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.funding.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Disposisi Dana Bantuan</span>
                    </div>
                    @if($pendingWr3FundingCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.funding.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingWr3FundingCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.permits.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Validasi SIK Kegiatan</span>
                    </div>
                    @if($pendingWr3PermitCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.permits.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingWr3PermitCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
                   class="flex items-center justify-between px-3 py-1.5 ml-4 rounded-xl text-xs transition group {{ (request()->routeIs('admin.permits.*') && request('letter_status') === 'pending') ? 'bg-indigo-100 text-indigo-900 font-bold' : 'hover:bg-slate-100 text-slate-600' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                        <span>Surat Balasan SIK</span>
                    </div>
                </a>

                <a href="{{ route('admin.reports.realization') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.reports.realization*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.realization*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Laporan Realisasi Akhir Tahun</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Laporan Kinerja Ormawa</span>
                </a>

                <a href="{{ route('admin.activities.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galeri &amp; Foto Kegiatan</span>
                </a>

                <a href="{{ route('admin.documents.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Arsip Dokumen Ormawa</span>
                </a>

                <a href="{{ route('admin.ukms.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.ukms.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.ukms.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Direktori &amp; Monitoring UKM</span>
                </a>

            @elseif(auth()->user()->isKatim())
                <div class="px-3 pt-2 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-indigo-700 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                    <span>Menu Katim Kemahasiswaan</span>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Supervisi</span>
                </a>

                @php
                    $pendingKatimCount = \App\Models\FundingProposal::where('status', \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER)->count();
                    $pendingAdminCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
                @endphp
                <a href="{{ route('admin.funding.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Evaluasi Usulan RAB</span>
                    </div>
                    @if($pendingKatimCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.funding.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingKatimCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.submissions.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.submissions.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.submissions.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Validasi Pengajuan</span>
                    </div>
                    @if($pendingAdminCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.submissions.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingAdminCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Rekap &amp; Kinerja Ormawa</span>
                </a>

                <a href="{{ route('admin.reports.realization') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.reports.realization*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.realization*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Laporan Realisasi Akhir Tahun</span>
                </a>

                <a href="{{ route('admin.activities.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galeri &amp; Foto Kegiatan</span>
                </a>

                <a href="{{ route('admin.documents.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Arsip Dokumen Ormawa</span>
                </a>

                <a href="{{ route('admin.ukms.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.ukms.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.ukms.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Direktori UKM Kampus</span>
                </a>

                @php
                    $pendingPermitKatim = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
                @endphp
                <a href="{{ route('admin.permits.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Manajemen SIK Kegiatan</span>
                    </div>
                    @if($pendingPermitKatim > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.permits.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingPermitKatim }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
                   class="flex items-center justify-between px-3 py-1.5 ml-4 rounded-xl text-xs transition group {{ (request()->routeIs('admin.permits.*') && request('letter_status') === 'pending') ? 'bg-indigo-100 text-indigo-900 font-bold' : 'hover:bg-slate-100 text-slate-600' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                        <span>Surat Balasan SIK</span>
                    </div>
                </a>

                <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Data Master</span>
                    </div>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest bg-slate-100 px-1.5 py-0.5 rounded">Read-Only</span>
                </div>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.categories.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Kategori UKM</span>
                </a>
                <a href="{{ route('admin.periods.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.periods.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.periods.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Periode Kepengurusan</span>
                </a>

            @elseif(auth()->user()->isAdmin() || auth()->user()->isOperator())
                <!-- Admin & Operator Kemahasiswaan -->
                @php
                    $pendingAdminCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
                    $pendingFundingCount = \App\Models\FundingProposal::whereIn('status', [
                        \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                        \App\Models\FundingProposal::STATUS_SUBMITTED,
                    ])->count();
                    $pendingPermitCount = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
                @endphp
                <div class="px-3 pt-2 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->role === 'operator' ? 'bg-cyan-600' : 'bg-emerald-600' }}"></span>
                    <span>{{ auth()->user()->role === 'operator' ? 'Menu Operator Kemahasiswaan' : 'Menu Super Admin Kemahasiswaan' }}</span>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard {{ auth()->user()->role === 'operator' ? 'Operasional' : 'Utama' }}</span>
                </a>

                <a href="{{ route('admin.submissions.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.submissions.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.submissions.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Validasi Pengajuan UKM</span>
                    </div>
                    @if($pendingAdminCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.submissions.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingAdminCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.funding.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Dana &amp; LPJ UKM</span>
                    </div>
                    @if($pendingFundingCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.funding.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingFundingCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Rekap &amp; Kinerja</span>
                </a>

                <a href="{{ route('admin.reports.realization') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.reports.realization*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.realization*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Rekap Realisasi Akhir Tahun</span>
                </a>

                <a href="{{ route('admin.activities.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galeri &amp; Foto Kegiatan</span>
                </a>

                <a href="{{ route('admin.documents.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Arsip Dokumen Ormawa</span>
                </a>

                <a href="{{ route('admin.ukms.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.ukms.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.ukms.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Kelola Data UKM</span>
                </a>

                <a href="{{ route('admin.permits.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Manajemen SIK Kegiatan</span>
                    </div>
                    @if($pendingPermitCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.permits.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingPermitCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
                   class="flex items-center justify-between px-3 py-1.5 ml-4 rounded-xl text-xs transition group {{ (request()->routeIs('admin.permits.*') && request('letter_status') === 'pending') ? 'bg-indigo-100 text-indigo-900 font-bold' : 'hover:bg-slate-100 text-slate-600' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                        <span>Surat Balasan SIK</span>
                    </div>
                </a>

                @if(auth()->user()->canManageMasterData())
                    <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Data Master &amp; Sistem</span>
                    </div>
                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.categories.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Kategori UKM</span>
                    </a>

                    <a href="{{ route('admin.periods.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.periods.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.periods.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Periode Kepengurusan</span>
                    </a>

                    @if(auth()->user()->canManageUsers())
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.users.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Manajemen Pengguna</span>
                        </a>

                        <a href="{{ route('roles.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('roles.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                            <svg class="w-4 h-4 {{ request()->routeIs('roles.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Rekapan Peran &amp; Akses</span>
                        </a>
                    @endif
                @endif

            @elseif(auth()->user()->isLecturer())
                <div class="px-3 pt-2 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Menu Pembimbing</span>
                    </div>
                    @php
                        $activePeriodBadge = \App\Models\Period::getActivePeriod();
                    @endphp
                    @if($activePeriodBadge)
                        <span class="text-[9px] font-bold text-amber-800 bg-amber-100 border border-amber-300 px-1.5 py-0.5 rounded">{{ $activePeriodBadge->name }}</span>
                    @endif
                </div>
                <a href="{{ route('dosen.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('dosen.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('dosen.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Bimbingan</span>
                </a>

                @php
                    $dosenGuidedCount = \App\Models\Ukm::where(function($q) {
                        $q->whereHas('advisors', fn($aq) => $aq->where('users.id', auth()->id()))
                          ->orWhere('advisor_id', auth()->id());
                    })->count();

                    $dosenPendingReviewCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER)
                        ->where(function($q) {
                            $q->whereHas('advisors', fn($aq) => $aq->where('users.id', auth()->id()))
                              ->orWhere('advisor_id', auth()->id());
                        })->count();

                    $dosenPendingProposalCount = \App\Models\FundingProposal::where('status', \App\Models\FundingProposal::STATUS_SUBMITTED)
                        ->whereHas('ukm', function($uq) {
                            $uq->where(function($q) {
                                $q->whereHas('advisors', fn($aq) => $aq->where('users.id', auth()->id()))
                                  ->orWhere('advisor_id', auth()->id());
                            });
                        })->count();
                @endphp

                <a href="{{ route('dosen.ukms.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('dosen.ukms.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('dosen.ukms.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Daftar UKM Bimbingan</span>
                    </div>
                    @if($dosenPendingReviewCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">{{ $dosenPendingReviewCount }}</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold text-slate-400 bg-slate-100">{{ $dosenGuidedCount }}</span>
                    @endif
                </a>

                <a href="{{ route('dosen.funding.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('dosen.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('dosen.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Pemeriksaan Usulan RAB</span>
                    </div>
                    @if($dosenPendingProposalCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-teal-100 text-teal-900 border border-teal-300">{{ $dosenPendingProposalCount }}</span>
                    @endif
                </a>

            @else
                <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ $sidebarRoleDetails['dot_class'] }}"></span>
                        <span>
                            @if(auth()->user()->isCurrentPeriodRepresentative())
                                Perwakilan Resmi UKM
                            @elseif(auth()->user()->hasUploadAccess())
                                Pengurus (Mandat Upload)
                            @else
                                Portal Mahasiswa
                            @endif
                        </span>
                    </div>
                    @if(auth()->user()->isCurrentPeriodRepresentative())
                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-teal-100 text-teal-800 border border-teal-200">Ketua UKM</span>
                    @elseif(auth()->user()->hasUploadAccess())
                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800 border border-indigo-200">Izin Upload</span>
                    @endif
                </div>
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Status & Dashboard</span>
                </a>

                <!-- Pengajuan Izin Kegiatan (SIK) - Tersedia untuk Seluruh Mahasiswa -->
                <a href="{{ route('mahasiswa.permits.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.permits.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.permits.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Pengajuan Izin Kegiatan (SIK)</span>
                </a>

                @if(auth()->user()->isCurrentPeriodRepresentative())
                    <a href="{{ route('mahasiswa.profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.profile.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.profile.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit Profil UKM</span>
                    </a>

                    <a href="{{ route('mahasiswa.structure.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.structure.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.structure.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Struktur & Hak Akses</span>
                    </a>

                    @php
                        $mobilePendingApplicants = auth()->user()->activeRepresentedUkm()?->applicants()->where('status', 'pending')->count() ?? 0;
                    @endphp
                    <a href="{{ route('mahasiswa.applicants.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.applicants.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.applicants.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            <span>Pendaftar Baru (Oprec)</span>
                        </div>
                        @if($mobilePendingApplicants > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('mahasiswa.applicants.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $mobilePendingApplicants }}</span>
                        @endif
                    </a>

                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Program Kerja & Kegiatan</span>
                    </a>

                    <a href="{{ route('mahasiswa.documents.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Dokumen Resmi UKM</span>
                    </a>

                    <a href="{{ route('mahasiswa.funding.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Pengajuan Dana & LPJ</span>
                    </a>

                    <a href="{{ route('mahasiswa.finance.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.finance.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.finance.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Kas & Iuran Internal</span>
                    </a>
                @elseif(auth()->user()->accessibleUkm())
                    <!-- Dedicated menu for members & delegated uploaders -->
                    <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-teal-700 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->hasUploadAccess() ? 'bg-indigo-500' : 'bg-teal-500' }}"></span>
                        <span>{{ auth()->user()->hasUploadAccess() ? 'Role: Mandat Pengurus' : 'Akses: Anggota Terdaftar' }}</span>
                    </div>

                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ auth()->user()->canUploadActivity() ? 'Upload Kegiatan & Acara' : 'Program Kerja & Kegiatan' }}</span>
                    </a>

                    <a href="{{ route('mahasiswa.documents.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>{{ auth()->user()->canUploadDocument() ? 'Upload Dokumen Resmi' : 'Dokumen Resmi UKM' }}</span>
                    </a>

                    @if(auth()->user()->hasUploadAccess())
                        <a href="{{ route('mahasiswa.funding.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition group {{ request()->routeIs('mahasiswa.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                            <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>LPJ & Kuitansi UKM</span>
                        </a>
                    @endif
                @endif
            @endif

            <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Tautan Luar</div>
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-emerald-900 transition group">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat Web Publik</span>
            </a>
        </nav>

        <!-- Mobile Drawer Logout -->
        <div class="p-4 border-t border-slate-200 bg-white">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 hover:text-rose-700 border border-rose-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ========================================================================= -->
    <!-- DESKTOP SIDEBAR (VISIBLE ONLY ON LG SCREENS)                              -->
    <!-- Clean, light academic aesthetic matching landing page                     -->
    <!-- ========================================================================= -->
    <aside class="w-64 bg-white text-slate-700 hidden lg:flex flex-col shrink-0 border-r border-slate-200 shadow-xs">
        <!-- Brand Header -->
        <div class="h-20 flex items-center px-6 border-b border-slate-200 gap-3 bg-white">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" class="w-10 h-10 object-contain shrink-0 drop-shadow-xs">
            <div class="min-w-0">
                <a href="{{ route('home') }}" class="font-extrabold text-slate-900 text-sm tracking-tight hover:text-emerald-800 transition block truncate">
                    Universitas Siliwangi
                </a>
                <span class="text-[11px] text-emerald-800 font-bold uppercase tracking-wider block truncate flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Portal {{ $sidebarRoleDetails['short_badge'] }}
                </span>
            </div>
        </div>

        <!-- User Quick Card in Sidebar -->
        <div class="p-3 mx-3 my-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=059669&color=fff' }}"
                 alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-xl object-cover ring-2 ring-emerald-600/30 shadow-xs shrink-0">
            <div class="min-w-0 flex-1">
                <p class="text-xs font-extrabold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-slate-500 font-medium truncate">{{ auth()->user()->nip_nim ?? auth()->user()->email }}</p>
                <div class="mt-1 flex items-center gap-1">
                    <span class="inline-flex items-center gap-1 text-[9px] font-bold px-1.5 py-0.5 rounded-md border {{ $sidebarRoleDetails['badge_classes'] }} truncate">
                        <span class="w-1 h-1 rounded-full {{ $sidebarRoleDetails['dot_class'] }} shrink-0"></span>
                        <span class="truncate">{{ $sidebarRoleDetails['title'] }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto text-xs font-semibold">
            @if(auth()->user()->isAdmin() || auth()->user()->isUniversityStaff())
                <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->isBendahara() ? 'bg-blue-600' : 'bg-emerald-600' }}"></span>
                    <span>
                        @if(auth()->user()->isBendahara())
                            PIC Pelaporan Kegiatan &amp; Realisasi
                        @elseif(auth()->user()->isWr3())
                            Menu Eksekutif Rektorat (WR 3)
                        @elseif(auth()->user()->isKatim())
                            Menu Supervisi Kemahasiswaan
                        @elseif(auth()->user()->isOperator())
                            Menu Operator Kemahasiswaan
                        @else
                            Menu Utama Admin
                        @endif
                    </span>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>{{ auth()->user()->isBendahara() ? 'Dashboard PIC Pelaporan' : 'Dashboard' }}</span>
                </a>

                @if(auth()->user()->isAdmin() || auth()->user()->isOperator() || auth()->user()->isKatim() || auth()->user()->isWr3())
                    @php
                        $pendingAdminCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
                    @endphp
                    <a href="{{ route('admin.submissions.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.submissions.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.submissions.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Validasi Pengajuan</span>
                        </div>
                        @if($pendingAdminCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.submissions.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingAdminCount }}</span>
                        @endif
                    </a>
                @endif

                @php
                    $pendingFundingDesktopCount = \App\Models\FundingProposal::whereIn('status', [
                        \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER,
                        \App\Models\FundingProposal::STATUS_SUBMITTED,
                    ])->count();
                @endphp
                <a href="{{ route('admin.funding.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ auth()->user()->isBendahara() ? 'Audit LPJ & SPJ Kegiatan' : 'Dana & LPJ UKM' }}</span>
                    </div>
                    @if($pendingFundingDesktopCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.funding.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingFundingDesktopCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.activities.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ auth()->user()->isBendahara() ? 'Bukti & Dokumentasi Kegiatan' : 'Galeri & Foto Kegiatan' }}</span>
                </a>

                <a href="{{ route('admin.reports.realization') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.reports.realization*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.realization*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>{{ auth()->user()->isBendahara() ? 'Laporan Realisasi & Anggaran' : 'Rekap Realisasi Akhir Tahun' }}</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ auth()->user()->isBendahara() ? 'Rekap Kinerja Pelaporan' : 'Rekap & Kinerja' }}</span>
                </a>

                <a href="{{ route('admin.documents.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Arsip Dokumen Ormawa</span>
                </a>

                @if(!auth()->user()->isBendahara())
                    <a href="{{ route('admin.ukms.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.ukms.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.ukms.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Kelola Data UKM</span>
                    </a>

                    @php
                        $pendingPermitDesktopCount = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
                    @endphp
                    <a href="{{ route('admin.permits.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.permits.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.permits.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Manajemen SIK Kegiatan</span>
                        </div>
                        @if($pendingPermitDesktopCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.permits.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $pendingPermitDesktopCount }}</span>
                        @endif
                    </a>
                @endif

                @if(auth()->user()->canManageMasterData() || auth()->user()->isKatim())
                    <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            <span>Data Master & Akun</span>
                        </div>
                        @if(auth()->user()->isKatim())
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest bg-slate-100 px-1.5 py-0.5 rounded">Read-Only</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.categories.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Kategori UKM</span>
                    </a>

                    <a href="{{ route('admin.periods.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.periods.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.periods.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Periode Kepengurusan</span>
                    </a>

                    @if(auth()->user()->canManageUsers())
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.users.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Manajemen Pengguna</span>
                        </a>

                        <a href="{{ route('roles.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('roles.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                            <svg class="w-4 h-4 {{ request()->routeIs('roles.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Rekapan Peran &amp; Akses</span>
                        </a>
                    @endif
                @endif

            @elseif(auth()->user()->isLecturer())
                <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Menu Pembimbing</span>
                    </div>
                    @php
                        $activePeriodBadgeDesktop = \App\Models\Period::getActivePeriod();
                    @endphp
                    @if($activePeriodBadgeDesktop)
                        <span class="text-[9px] font-bold text-amber-800 bg-amber-100 border border-amber-300 px-1.5 py-0.5 rounded">{{ $activePeriodBadgeDesktop->name }}</span>
                    @endif
                </div>
                <a href="{{ route('dosen.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('dosen.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('dosen.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Bimbingan</span>
                </a>

                <a href="{{ route('dosen.ukms.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('dosen.ukms.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('dosen.ukms.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Daftar UKM Bimbingan</span>
                    </div>
                    @if(isset($dosenPendingReviewCount) && $dosenPendingReviewCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">{{ $dosenPendingReviewCount }}</span>
                    @endif
                </a>

                <a href="{{ route('dosen.funding.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('dosen.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('dosen.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Pemeriksaan Usulan RAB</span>
                    </div>
                    @if(isset($dosenPendingProposalCount) && $dosenPendingProposalCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-teal-100 text-teal-900 border border-teal-300">{{ $dosenPendingProposalCount }}</span>
                    @endif
                </a>

            @else
                <!-- Mahasiswa Menu -->
                <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ $sidebarRoleDetails['dot_class'] }}"></span>
                        <span>
                            @if(auth()->user()->isCurrentPeriodRepresentative())
                                Perwakilan Resmi UKM
                            @elseif(auth()->user()->hasUploadAccess())
                                Pengurus (Mandat Upload)
                            @else
                                Portal Mahasiswa
                            @endif
                        </span>
                    </div>
                    @if(auth()->user()->isCurrentPeriodRepresentative())
                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-teal-100 text-teal-800 border border-teal-200">Ketua UKM</span>
                    @elseif(auth()->user()->hasUploadAccess())
                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800 border border-indigo-200">Izin Upload</span>
                    @endif
                </div>
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.dashboard') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Status & Dashboard</span>
                </a>

                <!-- Pengajuan Izin Kegiatan (SIK) - Tersedia untuk Seluruh Mahasiswa -->
                <a href="{{ route('mahasiswa.permits.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.permits.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.permits.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Pengajuan Izin Kegiatan (SIK)</span>
                </a>

                @if(auth()->user()->isCurrentPeriodRepresentative())
                    <a href="{{ route('mahasiswa.profile.edit') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.profile.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.profile.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit Profil UKM</span>
                    </a>

                    <a href="{{ route('mahasiswa.structure.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.structure.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.structure.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Struktur & Hak Akses</span>
                    </a>

                    @php
                        $desktopPendingApplicants = auth()->user()->activeRepresentedUkm()?->applicants()->where('status', 'pending')->count() ?? 0;
                    @endphp
                    <a href="{{ route('mahasiswa.applicants.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.applicants.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.applicants.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            <span>Pendaftar Baru (Oprec)</span>
                        </div>
                        @if($desktopPendingApplicants > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('mahasiswa.applicants.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">{{ $desktopPendingApplicants }}</span>
                        @endif
                    </a>

                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Program Kerja & Kegiatan</span>
                    </a>

                    <a href="{{ route('mahasiswa.documents.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Dokumen Resmi UKM</span>
                    </a>

                    <a href="{{ route('mahasiswa.funding.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Pengajuan Dana & LPJ</span>
                    </a>

                    <a href="{{ route('mahasiswa.finance.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.finance.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.finance.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Kas & Iuran Internal</span>
                    </a>
                @elseif(auth()->user()->accessibleUkm())
                    <!-- Dedicated menu for members & delegated uploaders -->
                    <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-teal-700 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->hasUploadAccess() ? 'bg-indigo-500' : 'bg-teal-500' }}"></span>
                        <span>{{ auth()->user()->hasUploadAccess() ? 'Role: Mandat Pengurus' : 'Akses: Anggota Terdaftar' }}</span>
                    </div>

                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.activities.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.activities.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ auth()->user()->canUploadActivity() ? 'Upload Kegiatan & Acara' : 'Program Kerja & Kegiatan' }}</span>
                    </a>

                    <a href="{{ route('mahasiswa.documents.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.documents.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.documents.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>{{ auth()->user()->canUploadDocument() ? 'Upload Dokumen Resmi' : 'Dokumen Resmi UKM' }}</span>
                    </a>

                    @if(auth()->user()->hasUploadAccess())
                        <a href="{{ route('mahasiswa.funding.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group {{ request()->routeIs('mahasiswa.funding.*') ? 'bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white shadow-md shadow-emerald-950/20 font-bold' : 'hover:bg-emerald-50 hover:text-emerald-950 text-slate-600' }}">
                            <svg class="w-4 h-4 {{ request()->routeIs('mahasiswa.funding.*') ? 'text-amber-300' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>LPJ & Kuitansi UKM</span>
                        </a>
                    @endif
                @endif
            @endif

            <div class="px-3 pt-5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Tautan Luar</div>
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-emerald-900 transition group">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat Web Publik</span>
            </a>
        </nav>

        <!-- Sidebar Footer & Logout -->
        <div class="p-4 border-t border-slate-200 bg-white">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 hover:text-rose-700 border border-rose-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ========================================================================= -->
    <!-- MAIN CONTENT AREA                                                         -->
    <!-- ========================================================================= -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Topbar -->
        <header class="h-16 sm:h-20 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            <!-- Left: Mobile Menu Toggle & Title -->
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <!-- Mobile Hamburger Button -->
                <button type="button"
                        onclick="openMobileSidebar()"
                        class="lg:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100 hover:text-emerald-700 border border-slate-200 transition shrink-0"
                        aria-label="Buka Menu Navigasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <!-- Role Badge -->
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] sm:text-xs font-bold shrink-0 border {{ $sidebarRoleDetails['badge_classes'] }}"
                      title="{{ $sidebarRoleDetails['title'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $sidebarRoleDetails['dot_class'] }}"></span>
                    <span class="hidden sm:inline">Role: </span>
                    <span class="truncate max-w-[180px] sm:max-w-[280px]">
                        @if(auth()->user()->isStudent())
                            {{ $sidebarRoleDetails['short_badge'] }}
                            @if(!empty($sidebarRoleDetails['ukm_name']))
                                &bull; {{ $sidebarRoleDetails['ukm_name'] }}
                            @endif
                        @else
                            {{ $sidebarRoleDetails['short_badge'] }}
                        @endif
                    </span>
                </span>
                
                <span class="text-sm font-medium text-slate-300 hidden md:inline">&bull;</span>
                
                <!-- Page Title -->
                <h1 class="text-sm sm:text-base lg:text-lg font-extrabold text-slate-900 truncate min-w-0">
                    @yield('header_title', 'Dashboard')
                </h1>
            </div>

            <!-- Right: Notifications, Quick Demo Switcher & Web Link -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <!-- Notification Bell with Dropdown -->
                @php
                    $unreadCount = auth()->user()->unreadNotificationsCount();
                    $topNotifications = auth()->user()->appNotifications()->take(5)->get();
                @endphp
                <div class="relative" id="notification-dropdown-container">
                    <button type="button"
                            onclick="toggleNotificationDropdown()"
                            class="relative p-2 rounded-xl text-slate-600 hover:text-emerald-800 hover:bg-slate-100 border border-slate-200 transition"
                            aria-label="Notifikasi Sistem">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] font-black flex items-center justify-center ring-2 ring-white animate-pulse">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="notification-dropdown-menu"
                         class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-slate-200 shadow-xl z-50 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
                        <div class="p-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-1.5 font-bold text-xs text-slate-900">
                                <span>Notifikasi Sistem</span>
                                @if($unreadCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-700">{{ $unreadCount }} baru</span>
                                @endif
                            </div>
                            @if($unreadCount > 0)
                                <form action="{{ route('notifications.read-all') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-semibold text-emerald-700 hover:text-emerald-900 hover:underline">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100 text-xs">
                            @forelse($topNotifications as $topNotif)
                                <div class="p-3 transition {{ ! $topNotif->is_read ? 'bg-emerald-50/50' : 'hover:bg-slate-50' }}">
                                    <div class="flex items-start gap-2.5">
                                        <div class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ ! $topNotif->is_read ? 'bg-emerald-600' : 'bg-transparent' }}"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-bold text-slate-900 text-xs truncate">{{ $topNotif->title }}</p>
                                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2 leading-relaxed">{{ $topNotif->message }}</p>
                                            <div class="mt-1.5 flex items-center justify-between text-[10px] text-slate-400">
                                                <span>{{ $topNotif->created_at->diffForHumans() }}</span>
                                                @if($topNotif->url)
                                                    <form action="{{ route('notifications.read', $topNotif->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-emerald-700 font-bold hover:underline">Buka &rarr;</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-slate-400 text-xs">
                                    Belum ada notifikasi baru.
                                </div>
                            @endforelse
                        </div>

                        <div class="p-2.5 bg-slate-50 border-t border-slate-200 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-emerald-800 hover:text-emerald-950">
                                Lihat Semua Notifikasi &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 1-Click Role Switcher & Roles Overview (Clean White Theme) -->
                <div class="hidden xl:flex items-center gap-1.5 p-1 bg-white rounded-xl text-xs font-medium border border-slate-200 shadow-2xs">
                    <a href="{{ route('roles.index') }}"
                       class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold flex items-center gap-1 transition"
                       title="Buka Halaman Rekapan Seluruh 8 Peran">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>8 Peran Sistem</span>
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('quick-login', 'admin') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->role === 'admin' ? 'bg-emerald-700 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition">Admin</a>
                    <a href="{{ route('quick-login', 'operator') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->role === 'operator' ? 'bg-cyan-700 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition">Operator</a>
                    <a href="{{ route('quick-login', 'katim') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->role === 'katim_kemahasiswaan' ? 'bg-indigo-700 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition">Katim</a>
                    <a href="{{ route('quick-login', 'wr3') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->role === 'wr_3' ? 'bg-purple-700 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition">WR 3</a>
                    <a href="{{ route('quick-login', 'bendahara') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->role === 'bendahara_univ' ? 'bg-blue-700 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition" title="Bendahara Universitas (PIC Pelaporan Kegiatan)">Bendahara (PIC Laporan)</a>
                    <a href="{{ route('quick-login', 'dosen') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->isLecturer() ? 'bg-amber-600 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition">Dosen</a>
                    <a href="{{ route('quick-login', 'mahasiswa') }}" class="px-2 py-1 rounded-lg {{ auth()->user()->isStudent() ? 'bg-teal-700 text-white font-bold shadow-xs' : 'hover:bg-slate-50 text-slate-600' }} transition">Mahasiswa</a>
                </div>

                <!-- Web Portal Link (Clean White) -->
                <a href="{{ route('home') }}" class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 transition inline-flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span class="hidden sm:inline">Portal Publik</span>
                </a>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">
            @yield('content')
        </main>
    </div>
</div>

<script>
    function openMobileSidebar() {
        const backdrop = document.getElementById('mobile-sidebar-backdrop');
        const drawer = document.getElementById('mobile-sidebar-drawer');
        if (!backdrop || !drawer) return;

        backdrop.classList.remove('hidden');
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
            drawer.classList.remove('-translate-x-full');
            drawer.classList.add('translate-x-0');
        }, 10);
        document.body.classList.add('overflow-hidden');
    }

    function closeMobileSidebar() {
        const backdrop = document.getElementById('mobile-sidebar-backdrop');
        const drawer = document.getElementById('mobile-sidebar-drawer');
        if (!backdrop || !drawer) return;

        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        drawer.classList.remove('translate-x-0');
        drawer.classList.add('-translate-x-full');

        setTimeout(() => {
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }, 300);
    }

    function toggleNotificationDropdown() {
        const menu = document.getElementById('notification-dropdown-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    document.addEventListener('click', function(e) {
        const container = document.getElementById('notification-dropdown-container');
        const menu = document.getElementById('notification-dropdown-menu');
        if (container && menu && !container.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMobileSidebar();
            const menu = document.getElementById('notification-dropdown-menu');
            if (menu) menu.classList.add('hidden');
        }
    });
</script>
@endsection
