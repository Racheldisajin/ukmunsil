@extends('layouts.dashboard')

@section('title', 'Pemeriksaan Usulan RAB - Portal Dosen')
@section('header_title', 'Pemeriksaan Usulan Anggaran (RAB)')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Top Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('dosen.dashboard') }}" class="hover:text-emerald-700 transition flex items-center gap-1 font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-bold text-slate-800">Usulan RAB UKM</span>
        </nav>

        <a href="{{ route('dosen.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition shadow-2xs">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Pemeriksaan Rencana Anggaran Biaya (RAB)
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Sesuai SOP tata kelola ormawa, seluruh permohonan dana kegiatan dan lomba mahasiswa wajib diverifikasi serta disetujui Dosen Pembimbing sebelum diteruskan ke Bagian Kemahasiswaan & Wakil Rektor III.
                </p>
            </div>

<!-- Quick Stat Badges -->
            @php
                $activeStatus = request('status', 'all');
                if ($activeStatus === \App\Models\FundingProposal::STATUS_REVISION_REQUIRED) {
                    $activeStatus = 'revision';
                }
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 shrink-0">
                <a href="{{ route('dosen.funding.index', array_merge(request()->except(['page', 'status']), ['status' => 'all'])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[105px] transition block {{ $activeStatus === 'all' ? 'bg-slate-900 border-slate-900 text-white shadow-xs' : 'bg-slate-50 border-slate-200 hover:bg-slate-100 text-slate-900' }}">
                    <span class="text-xl font-black block {{ $activeStatus === 'all' ? 'text-white' : 'text-slate-900' }}">{{ $counts['all'] }}</span>
                    <span class="text-[11px] font-semibold {{ $activeStatus === 'all' ? 'text-slate-300' : 'text-slate-500' }}">Total Usulan</span>
                </a>
                <a href="{{ route('dosen.funding.index', array_merge(request()->except(['page', 'status']), ['status' => \App\Models\FundingProposal::STATUS_SUBMITTED])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[105px] transition block {{ $activeStatus === \App\Models\FundingProposal::STATUS_SUBMITTED ? 'bg-amber-600 border-amber-600 text-white shadow-xs' : 'bg-amber-50 border-amber-200 hover:bg-amber-100 text-amber-900' }}">
                    <span class="text-xl font-black block {{ $activeStatus === \App\Models\FundingProposal::STATUS_SUBMITTED ? 'text-white' : 'text-amber-700' }}">{{ $counts['pending'] }}</span>
                    <span class="text-[11px] font-semibold {{ $activeStatus === \App\Models\FundingProposal::STATUS_SUBMITTED ? 'text-amber-100' : 'text-amber-700' }}">Perlu Tindakan</span>
                </a>
                <a href="{{ route('dosen.funding.index', array_merge(request()->except(['page', 'status']), ['status' => 'approved'])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[105px] transition block {{ $activeStatus === 'approved' ? 'bg-emerald-700 border-emerald-700 text-white shadow-xs' : 'bg-emerald-50 border-emerald-200 hover:bg-emerald-100 text-emerald-900' }}">
                    <span class="text-xl font-black block {{ $activeStatus === 'approved' ? 'text-white' : 'text-emerald-700' }}">{{ $counts['approved'] }}</span>
                    <span class="text-[11px] font-semibold {{ $activeStatus === 'approved' ? 'text-emerald-100' : 'text-emerald-700' }}">Disetujui/Lanjut</span>
                </a>
                <a href="{{ route('dosen.funding.index', array_merge(request()->except(['page', 'status']), ['status' => 'revision'])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[105px] transition block {{ $activeStatus === 'revision' ? 'bg-rose-700 border-rose-700 text-white shadow-xs' : 'bg-rose-50 border-rose-200 hover:bg-rose-100 text-rose-900' }}">
                    <span class="text-xl font-black block {{ $activeStatus === 'revision' ? 'text-white' : 'text-rose-700' }}">{{ $counts['revision'] }}</span>
                    <span class="text-[11px] font-semibold {{ $activeStatus === 'revision' ? 'text-rose-100' : 'text-rose-700' }}">Perlu Revisi</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar Container -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <!-- Status Filter Pills -->
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 pb-4">
            @php
                $statusPills = [
                    'all' => ['label' => 'Semua Usulan RAB', 'count' => $counts['all']],
                    \App\Models\FundingProposal::STATUS_SUBMITTED => ['label' => 'Menunggu Pembina', 'count' => $counts['pending']],
                    'approved' => ['label' => 'Disetujui / Diproses', 'count' => $counts['approved']],
                    'revision' => ['label' => 'Perlu Revisi', 'count' => $counts['revision']],
                ];
            @endphp

            @foreach($statusPills as $key => $item)
                @php
                    $isActive = ($activeStatus === (string)$key);
                @endphp
                <a href="{{ route('dosen.funding.index', array_merge(request()->except(['page', 'status']), ['status' => $key])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $isActive ? 'bg-teal-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    <span>{{ $item['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold {{ $isActive ? 'bg-white/20 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                        {{ $item['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Search Row -->
        <form action="{{ route('dosen.funding.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-1">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request('period_id'))
                <input type="hidden" name="period_id" value="{{ request('period_id') }}">
            @endif

            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <span class="font-bold text-slate-800">{{ $proposals->total() }}</span> usulan anggaran
            </div>

            <div class="flex items-center gap-2">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari judul proker / nama UKM..."
                           class="w-full sm:w-72 pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500 transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                    Cari
                </button>
                @if(request('q') || (request('status') !== null && request('status') !== 'all'))
                    <a href="{{ route('dosen.funding.index', request('period_id') ? ['period_id' => request('period_id')] : []) }}" class="px-2.5 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>
    </div>

        <!-- Proposals List Container -->
    <div class="space-y-4">
        @forelse($proposals as $prop)
            @php $badge = $prop->status_badge; @endphp
            <div class="bg-white rounded-3xl border {{ $prop->status === \App\Models\FundingProposal::STATUS_SUBMITTED ? 'border-amber-300 ring-1 ring-amber-200/50' : 'border-slate-200' }} p-6 shadow-xs hover:border-teal-500/50 transition">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <!-- Proposal Details -->
                    <div class="space-y-3 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                                {{ $badge['label'] }}
                            </span>
                            <span class="text-xs font-bold text-teal-800 bg-teal-50 px-2.5 py-1 rounded-full border border-teal-200">
                                {{ $prop->ukm->name }}
                            </span>
                            @if($prop->activity)
                                @php $catBadge = $prop->activity->category_badge; @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                    {{ $catBadge['label'] }}
                                </span>
                            @endif
                            <span class="text-xs text-slate-400 font-mono">#PROP-{{ str_pad($prop->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                                {{ $prop->title }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span>Diajukan oleh: <strong class="text-slate-700">{{ $prop->user->name ?? 'Pengurus Ormawa' }}</strong></span>
                                <span>&bull;</span>
                                <span>Waktu Pengajuan: {{ $prop->created_at->format('d M Y, H:i') }} ({{ $prop->created_at->diffForHumans() }})</span>
                            </p>
                        </div>

                        @if($prop->activity)
                            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-600 flex flex-wrap items-center gap-x-4 gap-y-1">
                                <span><strong>Kegiatan Terkait:</strong> {{ $prop->activity->title }}</span>
                                <span><strong>Jadwal:</strong> {{ $prop->activity->start_date ? $prop->activity->start_date->format('d M Y') : 'Tentatif' }}</span>
                                <span><strong>Lokasi:</strong> {{ $prop->activity->location ?? '-' }}</span>
                            </div>
                        @endif

                        @if($prop->description)
                            <p class="text-xs text-slate-600 line-clamp-2">
                                {{ $prop->description }}
                            </p>
                        @endif
                    </div>

                    <!-- Nominal & Action Section -->
                    <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-4 shrink-0 pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                        <div class="text-left lg:text-right">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Nominal Diajukan</span>
                            <span class="text-xl sm:text-2xl font-black text-slate-900 block">
                                Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}
                            </span>
                            @if($prop->amount_approved)
                                <span class="text-[11px] font-semibold text-emerald-700 block mt-0.5">
                                    Disetujui: Rp {{ number_format($prop->amount_approved, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <a href="{{ route('dosen.funding.show', $prop->id) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs text-white transition shadow-sm {{ $prop->status === \App\Models\FundingProposal::STATUS_SUBMITTED ? 'bg-teal-800 hover:bg-teal-900' : 'bg-slate-800 hover:bg-slate-900' }}">
                                <span>{{ $prop->status === \App\Models\FundingProposal::STATUS_SUBMITTED ? 'Tinjau & Setujui RAB' : 'Buka Detail RAB' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak ada Usulan RAB</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Saat ini tidak ada usulan RAB yang cocok dengan kriteria filter yang Anda pilih.
                </p>
                <a href="{{ route('dosen.funding.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                    Reset Filter
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination Navigation -->
    @if($proposals->hasPages())
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-xs text-slate-500">
                    Menampilkan <span class="font-bold text-slate-800">{{ $proposals->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-800">{{ $proposals->lastItem() ?? 0 }}</span> dari total <span class="font-bold text-slate-800">{{ $proposals->total() }}</span> usulan
                </div>
                <div>
                    {{ $proposals->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

