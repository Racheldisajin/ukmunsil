@php
    $collapsible = $collapsible ?? false;
    $user = auth()->user();

    $navLinkBase = 'flex items-center rounded-xl py-2.5 transition-all duration-150 group relative min-h-[40px]';
    $navActive = 'bg-emerald-50 text-emerald-950 font-bold ring-1 ring-emerald-600/20 shadow-2xs';
    $navIdle = 'text-slate-600 hover:bg-emerald-50/70 hover:text-emerald-950';
    $iconActive = 'text-emerald-700';
    $iconIdle = 'text-slate-400 group-hover:text-emerald-700';

    $layoutClass = $collapsible
        ? ''
        : 'px-3.5 gap-3 justify-between';
@endphp

@if($user->isBendahara())
    <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span>PIC Pelaporan Kegiatan &amp; Realisasi</span>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       title="Dashboard PIC Pelaporan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dashboard PIC Pelaporan</span>
    </a>

    @php
        $pendingBendaharaCount = \App\Models\FundingReceipt::where('status', \App\Models\FundingReceipt::STATUS_PENDING)->count();
    @endphp
    <a href="{{ route('admin.funding.index') }}"
       title="Bendahara (Khusus) & Audit LPJ"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.funding.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Audit LPJ &amp; SPJ Kegiatan</span>
        </div>
        @if($pendingBendaharaCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingBendaharaCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.activities.index') }}"
       title="Bukti & Dokumentasi Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.activities.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.activities.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Bukti &amp; Dokumentasi Kegiatan</span>
    </a>

    <a href="{{ route('admin.reports.realization') }}"
       title="Laporan Realisasi & Anggaran"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.reports.realization*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.reports.realization*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Laporan Realisasi &amp; Anggaran</span>
    </a>

    <a href="{{ route('admin.reports.index') }}"
       title="Rekap Kinerja Pelaporan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Rekap Kinerja Pelaporan</span>
    </a>

    <a href="{{ route('admin.documents.index') }}"
       title="Arsip Dokumen Ormawa"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.documents.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.documents.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Arsip Dokumen Ormawa</span>
    </a>

@elseif($user->isWr3())
    <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span>Menu Eksekutif Rektorat (WR 3)</span>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       title="Dashboard Eksekutif"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dashboard Eksekutif</span>
    </a>

    @php
        $pendingWr3SubmissionCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
        $pendingWr3FundingCount = \App\Models\FundingProposal::where('status', \App\Models\FundingProposal::STATUS_APPROVED_BY_KATIM)->count();
        $pendingWr3PermitCount = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
    @endphp

    <a href="{{ route('admin.monitoring') }}"
       title="Monitoring Detail WR 3"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.monitoring') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.monitoring') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Monitoring Detail WR 3</span>
    </a>

    <a href="{{ route('admin.submissions.index') }}"
       title="Validasi Pengajuan UKM"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.submissions.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.submissions.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Validasi Pengajuan UKM</span>
        </div>
        @if($pendingWr3SubmissionCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingWr3SubmissionCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.funding.index') }}"
       title="Disposisi Dana Bantuan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.funding.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Disposisi Dana Bantuan</span>
        </div>
        @if($pendingWr3FundingCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingWr3FundingCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.permits.index') }}"
       title="Validasi SIK Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Validasi SIK Kegiatan</span>
        </div>
        @if($pendingWr3PermitCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingWr3PermitCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
       title="Surat Balasan SIK"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'ml-4 px-3.5 gap-2.5'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'ml-4 px-3.5 gap-2.5' }} {{ (request()->routeIs('admin.permits.*') && request('letter_status') === 'pending') ? $navActive : 'text-slate-500 hover:bg-slate-100 hover:text-emerald-900' }}">
        <svg class="w-3.5 h-3.5 shrink-0 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Surat Balasan SIK</span>
    </a>

    <a href="{{ route('admin.reports.realization') }}"
       title="Laporan Realisasi Akhir Tahun"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.reports.realization*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.reports.realization*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Laporan Realisasi Akhir Tahun</span>
    </a>

    <a href="{{ route('admin.reports.index') }}"
       title="Laporan Kinerja Ormawa"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Laporan Kinerja Ormawa</span>
    </a>

    <a href="{{ route('admin.activities.index') }}"
       title="Galeri & Foto Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.activities.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.activities.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Galeri &amp; Foto Kegiatan</span>
    </a>

    <a href="{{ route('admin.documents.index') }}"
       title="Arsip Dokumen Ormawa"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.documents.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.documents.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Arsip Dokumen Ormawa</span>
    </a>

    <a href="{{ route('admin.ukms.index') }}"
       title="Direktori & Monitoring UKM"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.ukms.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.ukms.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Direktori &amp; Monitoring UKM</span>
    </a>

@elseif($user->isKatim())
    <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span>Menu Katim Kemahasiswaan</span>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       title="Dashboard Supervisi"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dashboard Supervisi</span>
    </a>

    @php
        $pendingKatimCount = \App\Models\FundingProposal::where('status', \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER)->count();
        $pendingAdminCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
        $pendingPermitKatim = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
    @endphp

    <a href="{{ route('admin.funding.index') }}"
       title="Evaluasi Usulan RAB"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.funding.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Evaluasi Usulan RAB</span>
        </div>
        @if($pendingKatimCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingKatimCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.monitoring') }}"
       title="Monitoring Detail WR 3"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.monitoring') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.monitoring') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Monitoring Detail WR 3</span>
    </a>

    <a href="{{ route('admin.submissions.index') }}"
       title="Validasi Pengajuan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.submissions.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.submissions.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Validasi Pengajuan</span>
        </div>
        @if($pendingAdminCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingAdminCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.reports.index') }}"
       title="Rekap & Kinerja Ormawa"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Rekap &amp; Kinerja Ormawa</span>
    </a>

    <a href="{{ route('admin.reports.realization') }}"
       title="Laporan Realisasi Akhir Tahun"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.reports.realization*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.reports.realization*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Laporan Realisasi Akhir Tahun</span>
    </a>

    <a href="{{ route('admin.activities.index') }}"
       title="Galeri & Foto Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.activities.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.activities.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Galeri &amp; Foto Kegiatan</span>
    </a>

    <a href="{{ route('admin.documents.index') }}"
       title="Arsip Dokumen Ormawa"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.documents.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.documents.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Arsip Dokumen Ormawa</span>
    </a>

    <a href="{{ route('admin.ukms.index') }}"
       title="Direktori UKM Kampus"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.ukms.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.ukms.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Direktori UKM Kampus</span>
    </a>

    <a href="{{ route('admin.permits.index') }}"
       title="Manajemen SIK Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Manajemen SIK Kegiatan</span>
        </div>
        @if($pendingPermitKatim > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingPermitKatim }}</span>
        @endif
    </a>

    <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
       title="Surat Balasan SIK"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'ml-4 px-3.5 gap-2.5'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'ml-4 px-3.5 gap-2.5' }} {{ (request()->routeIs('admin.permits.*') && request('letter_status') === 'pending') ? $navActive : 'text-slate-500 hover:bg-slate-100 hover:text-emerald-900' }}">
        <svg class="w-3.5 h-3.5 shrink-0 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Surat Balasan SIK</span>
    </a>

    <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span>Data Master</span>
        <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100 px-1.5 py-0.5 rounded">Read-Only</span>
    </div>

    <a href="{{ route('admin.categories.index') }}"
       title="Kategori UKM"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.categories.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.categories.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Kategori UKM</span>
    </a>

    <a href="{{ route('admin.periods.index') }}"
       title="Periode Kepengurusan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.periods.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.periods.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Periode Kepengurusan</span>
    </a>

@elseif($user->isAdmin() || $user->isOperator())
    @php
        $pendingAdminCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER)->count();
        $pendingFundingCount = \App\Models\FundingProposal::whereIn('status', [
            \App\Models\FundingProposal::STATUS_REVIEWED_BY_LECTURER,
            \App\Models\FundingProposal::STATUS_SUBMITTED,
        ])->count();
        $pendingPermitCount = \App\Models\ActivityPermit::where('status', \App\Models\ActivityPermit::STATUS_PENDING)->count();
    @endphp
    <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span>{{ $user->role === 'operator' ? 'Menu Operator Kemahasiswaan' : 'Menu Super Admin Kemahasiswaan' }}</span>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       title="Dashboard {{ $user->role === 'operator' ? 'Operasional' : 'Utama' }}"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dashboard {{ $user->role === 'operator' ? 'Operasional' : 'Utama' }}</span>
    </a>

    <a href="{{ route('admin.monitoring') }}"
       title="Monitoring Detail WR 3"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.monitoring') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.monitoring') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Monitoring Detail WR 3</span>
    </a>

    <a href="{{ route('admin.submissions.index') }}"
       title="Validasi Pengajuan UKM"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.submissions.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.submissions.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Validasi Pengajuan UKM</span>
        </div>
        @if($pendingAdminCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingAdminCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.funding.index') }}"
       title="Dana & LPJ UKM"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('admin.funding.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dana &amp; LPJ UKM</span>
        </div>
        @if($pendingFundingCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingFundingCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.reports.index') }}"
       title="Rekap & Kinerja"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.print')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Rekap &amp; Kinerja</span>
    </a>

    <a href="{{ route('admin.reports.realization') }}"
       title="Rekap Realisasi Akhir Tahun"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.reports.realization*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.reports.realization*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Rekap Realisasi Akhir Tahun</span>
    </a>

    <a href="{{ route('admin.activities.index') }}"
       title="Galeri & Foto Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.activities.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.activities.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Galeri &amp; Foto Kegiatan</span>
    </a>

    <a href="{{ route('admin.documents.index') }}"
       title="Arsip Dokumen Ormawa"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.documents.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.documents.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Arsip Dokumen Ormawa</span>
    </a>

    <a href="{{ route('admin.ukms.index') }}"
       title="Kelola Data UKM"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.ukms.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.ukms.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Kelola Data UKM</span>
    </a>

    <a href="{{ route('admin.permits.index') }}"
       title="Manajemen SIK Kegiatan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('admin.permits.*') && !request('letter_status')) ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Manajemen SIK Kegiatan</span>
        </div>
        @if($pendingPermitCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingPermitCount }}</span>
        @endif
    </a>

    <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
       title="Surat Balasan SIK"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'ml-4 px-3.5 gap-2.5'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'ml-4 px-3.5 gap-2.5' }} {{ (request()->routeIs('admin.permits.*') && request('letter_status') === 'pending') ? $navActive : 'text-slate-500 hover:bg-slate-100 hover:text-emerald-900' }}">
        <svg class="w-3.5 h-3.5 shrink-0 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Surat Balasan SIK</span>
    </a>

    @if($user->canManageMasterData())
        <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 truncate"
             @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
            <span>Portal Publik &amp; Berita</span>
        </div>

        <a href="{{ route('admin.slides.index') }}"
           title="Slide Halaman Utama"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.slides.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.slides.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Slide Halaman Utama</span>
        </a>

        <a href="{{ route('admin.news.index') }}"
           title="Berita Portal (News)"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.news.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.news.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Berita Portal (News)</span>
        </a>

        <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 truncate"
             @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
            <span>Data Master &amp; Sistem</span>
        </div>

        <a href="{{ route('admin.categories.index') }}"
           title="Kategori UKM"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.categories.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.categories.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Kategori UKM</span>
        </a>

        <a href="{{ route('admin.periods.index') }}"
           title="Periode Kepengurusan"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.periods.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.periods.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Periode Kepengurusan</span>
        </a>

        @if($user->canManageUsers())
            <a href="{{ route('admin.users.index') }}"
               title="Manajemen Pengguna"
               @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
               class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Manajemen Pengguna</span>
            </a>

            <a href="{{ route('roles.index') }}"
               title="Rekapan Peran & Akses"
               @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
               class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('roles.*') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('roles.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Rekapan Peran &amp; Akses</span>
            </a>
        @endif
    @endif

@elseif($user->isLecturer())
    @php
        $activePeriodBadge = \App\Models\Period::getActivePeriod();
        $dosenGuidedCount = \App\Models\Ukm::where(function($q) use ($user) {
            $q->whereHas('advisors', fn($aq) => $aq->where('users.id', $user->id))
              ->orWhere('advisor_id', $user->id);
        })->count();

        $dosenPendingReviewCount = \App\Models\Ukm::where('status', \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER)
            ->where(function($q) use ($user) {
                $q->whereHas('advisors', fn($aq) => $aq->where('users.id', $user->id))
                  ->orWhere('advisor_id', $user->id);
            })->count();

        $dosenPendingProposalCount = \App\Models\FundingProposal::where('status', \App\Models\FundingProposal::STATUS_SUBMITTED)
            ->whereHas('ukm', function($uq) use ($user) {
                $uq->where(function($q) use ($user) {
                    $q->whereHas('advisors', fn($aq) => $aq->where('users.id', $user->id))
                      ->orWhere('advisor_id', $user->id);
                });
            })->count();
    @endphp
    <div class="px-3 pt-2.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between gap-2"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span class="truncate">Menu Pembimbing</span>
        @if($activePeriodBadge)
            <span class="text-[9px] font-bold text-amber-900 bg-amber-100 border border-amber-300 px-1.5 py-0.5 rounded shrink-0">{{ $activePeriodBadge->name }}</span>
        @endif
    </div>

    <a href="{{ route('dosen.dashboard') }}"
       title="Dashboard Bimbingan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('dosen.dashboard') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dashboard Bimbingan</span>
    </a>

    <a href="{{ route('dosen.ukms.index') }}"
       title="Daftar UKM Bimbingan"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('dosen.ukms.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.ukms.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Daftar UKM Bimbingan</span>
        </div>
        @if($dosenPendingReviewCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300 shrink-0 tabular-nums-kpi">{{ $dosenPendingReviewCount }}</span>
        @else
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-bold text-slate-500 bg-slate-100 shrink-0 tabular-nums-kpi">{{ $dosenGuidedCount }}</span>
        @endif
    </a>

    <a href="{{ route('dosen.funding.index') }}"
       title="Pemeriksaan Usulan RAB"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('dosen.funding.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Pemeriksaan Usulan RAB</span>
        </div>
        @if($dosenPendingProposalCount > 0)
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-teal-100 text-teal-900 border border-teal-300 shrink-0 tabular-nums-kpi">{{ $dosenPendingProposalCount }}</span>
        @endif
    </a>

    <a href="{{ route('dosen.prokers.index') }}"
       title="Perancangan & Evaluasi Proker"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('dosen.prokers.*') ? $navActive : $navIdle }}">
        <div class="flex items-center gap-3 min-w-0">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.prokers.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Rancangan &amp; Evaluasi Proker</span>
        </div>
    </a>

    @if(config('services.rectorate_va.enabled'))
        <a href="{{ route('dosen.virtual-accounts.index') }}"
           title="Virtual Account Rektorat"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('dosen.virtual-accounts.*') ? $navActive : $navIdle }}">
            <div class="flex items-center gap-3 min-w-0">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.virtual-accounts.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Virtual Account Rektorat</span>
            </div>
        </a>
    @endif

@else
    <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center justify-between gap-2"
         @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
        <span class="truncate">
            @if($user->isCurrentPeriodRepresentative())
                Pengurus UKM
            @elseif($user->hasUploadAccess())
                Pengurus (Mandat Upload)
            @else
                Portal Mahasiswa
            @endif
        </span>
        @if($user->isCurrentPeriodRepresentative())
            <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-teal-100 text-teal-800 border border-teal-200 shrink-0">Ketua UKM</span>
        @elseif($user->hasUploadAccess())
            <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">Izin Upload</span>
        @endif
    </div>

    <a href="{{ route('mahasiswa.dashboard') }}"
       title="Status & Dashboard"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.dashboard') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Status &amp; Dashboard</span>
    </a>

    <a href="{{ route('mahasiswa.permits.index') }}"
       title="Pengajuan Izin Kegiatan (SIK)"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.permits.*') ? $navActive : $navIdle }}">
        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.permits.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Pengajuan Izin Kegiatan (SIK)</span>
    </a>

    <a href="{{ route('sik.verify') }}"
       title="Verifikasi Keabsahan SIK"
       @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'ml-4 px-3.5 gap-2.5'" @endif
       class="{{ $navLinkBase }} {{ $collapsible ? '' : 'ml-4 px-3.5 gap-2.5' }} {{ request()->routeIs('sik.*') ? $navActive : 'text-slate-500 hover:text-emerald-900 hover:bg-emerald-50/60' }}">
        <svg class="w-3.5 h-3.5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Verifikasi Keabsahan SIK</span>
    </a>

    @if($user->isCurrentPeriodRepresentative())
        <a href="{{ route('mahasiswa.profile.edit') }}"
           title="Edit Profil UKM"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.profile.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.profile.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Edit Profil UKM</span>
        </a>

        <a href="{{ route('mahasiswa.structure.index') }}"
           title="Struktur & Hak Akses"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.structure.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.structure.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Struktur &amp; Hak Akses</span>
        </a>

        <a href="{{ route('mahasiswa.accounts.index') }}"
           title="Akun Anggota & Pengurus"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.accounts.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.accounts.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Akun Anggota &amp; Pengurus</span>
        </a>

        @php
            $pendingApplicantsCount = $user->activeRepresentedUkm()?->applicants()->where('status', 'pending')->count() ?? 0;
        @endphp
        <a href="{{ route('mahasiswa.applicants.index') }}"
           title="Pendaftar Baru (Oprec)"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 justify-between gap-2'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 justify-between gap-2' }} {{ request()->routeIs('mahasiswa.applicants.*') ? $navActive : $navIdle }}">
            <div class="flex items-center gap-3 min-w-0">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.applicants.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Pendaftar Baru (Oprec)</span>
            </div>
            @if($pendingApplicantsCount > 0)
                <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200 shrink-0 tabular-nums-kpi">{{ $pendingApplicantsCount }}</span>
            @endif
        </a>

        <a href="{{ route('mahasiswa.activities.index') }}"
           title="Program Kerja & Kegiatan"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.activities.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.activities.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Program Kerja &amp; Kegiatan</span>
        </a>

        <a href="{{ route('mahasiswa.documents.index') }}"
           title="Dokumen Resmi UKM"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.documents.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.documents.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Dokumen Resmi UKM</span>
        </a>

        <a href="{{ route('mahasiswa.partners.index') }}"
           title="Mitra UKM"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.partners.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.partners.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Mitra UKM</span>
        </a>

        <a href="{{ route('mahasiswa.funding.index') }}"
           title="Pengajuan Dana & LPJ"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.funding.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Pengajuan Dana &amp; LPJ</span>
        </a>

        <a href="{{ route('mahasiswa.finance.index') }}"
           title="Bendahara (Khusus)"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.finance.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.finance.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Bendahara (Khusus)</span>
        </a>
    @elseif($user->accessibleUkm())
        <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-teal-700 truncate"
             @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
            <span>{{ $user->hasUploadAccess() ? 'Role: Mandat Pengurus' : 'Akses: Anggota Terdaftar' }}</span>
        </div>

        <a href="{{ route('mahasiswa.activities.index') }}"
           title="{{ $user->canUploadActivity() ? 'Upload Kegiatan & Acara' : 'Program Kerja & Kegiatan' }}"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.activities.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.activities.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>{{ $user->canUploadActivity() ? 'Upload Kegiatan & Acara' : 'Program Kerja & Kegiatan' }}</span>
        </a>

        <a href="{{ route('mahasiswa.documents.index') }}"
           title="{{ $user->canUploadDocument() ? 'Upload Dokumen Resmi' : 'Dokumen Resmi UKM' }}"
           @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
           class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.documents.*') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.documents.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>{{ $user->canUploadDocument() ? 'Upload Dokumen Resmi' : 'Dokumen Resmi UKM' }}</span>
        </a>

        @if($user->hasUploadAccess())
            <a href="{{ route('mahasiswa.partners.index') }}"
               title="Mitra UKM"
               @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
               class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.partners.*') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.partners.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Mitra UKM</span>
            </a>

            <a href="{{ route('mahasiswa.funding.index') }}"
               title="LPJ & Kuitansi UKM"
               @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
               class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('mahasiswa.funding.*') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.funding.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>LPJ &amp; Kuitansi UKM</span>
            </a>
        @endif
    @endif
@endif

<div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 truncate"
     @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
    <span>Akun Saya</span>
</div>

<a href="{{ route('account.edit') }}"
   title="Pengaturan Biodata"
   @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
   class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} {{ request()->routeIs('account.*') ? $navActive : $navIdle }}">
    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('account.*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
    <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Pengaturan Biodata</span>
</a>

<div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 truncate"
     @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>
    <span>Tautan Luar</span>
</div>

<a href="{{ route('home') }}"
   title="Lihat Web Publik"
   @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2.5' : 'px-3.5 gap-3'" @endif
   class="{{ $navLinkBase }} {{ $collapsible ? '' : 'px-3.5 gap-3' }} text-slate-500 hover:bg-slate-100 hover:text-emerald-900">
    <svg class="w-4 h-4 shrink-0 text-slate-400 group-hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
    <span class="truncate" @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Lihat Web Publik</span>
</a>

<div class="pt-4 mt-3 pb-3 border-t border-slate-200/80">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
                title="Keluar Sistem"
                @if($collapsible) :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-center px-3 gap-2'" @endif
                class="w-full flex items-center {{ $collapsible ? '' : 'justify-center gap-2 px-3' }} py-2.5 rounded-xl text-xs font-bold text-rose-700 hover:bg-rose-50 hover:text-rose-800 border border-rose-200 transition">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            <span @if($collapsible) x-show="!sidebarCollapsed" x-cloak @endif>Keluar Sistem</span>
        </button>
    </form>
</div>
