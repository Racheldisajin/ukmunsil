@extends('layouts.dashboard')

@section('title', 'Daftar UKM Bimbingan - Portal Dosen')
@section('header_title', 'Direktori UKM Bimbingan')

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
            <span class="font-bold text-slate-800">Direktori UKM Bimbingan</span>
        </nav>

        <a href="{{ route('dosen.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition shadow-2xs">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Ringkasan Dashboard</span>
        </a>
    </div>

    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Daftar Unit Kegiatan Mahasiswa (UKM) Binaan
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Halaman khusus untuk menelusuri, memeriksa status berkas legalitas, dan memantau seluruh kegiatan UKM yang berada di bawah bimbingan Anda.
                </p>
            </div>

<!-- Quick Stat Badges -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 shrink-0">
                <a href="{{ route('dosen.ukms.index', array_merge(request()->except(['page', 'status']), ['status' => 'all'])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[100px] transition block {{ request('status', 'all') === 'all' ? 'bg-slate-900 border-slate-900 text-white shadow-xs' : 'bg-slate-50 border-slate-200 hover:bg-slate-100 text-slate-900' }}">
                    <span class="text-xl font-black block {{ request('status', 'all') === 'all' ? 'text-white' : 'text-slate-900' }}">{{ $counts['all'] }}</span>
                    <span class="text-[11px] font-semibold {{ request('status', 'all') === 'all' ? 'text-slate-300' : 'text-slate-500' }}">Total Binaan</span>
                </a>
                <a href="{{ route('dosen.ukms.index', array_merge(request()->except(['page', 'status']), ['status' => \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[100px] transition block {{ request('status') === \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER ? 'bg-amber-600 border-amber-600 text-white shadow-xs' : 'bg-amber-50 border-amber-200 hover:bg-amber-100 text-amber-900' }}">
                    <span class="text-xl font-black block {{ request('status') === \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER ? 'text-white' : 'text-amber-700' }}">{{ $counts['pending_review'] }}</span>
                    <span class="text-[11px] font-semibold {{ request('status') === \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER ? 'text-amber-100' : 'text-amber-700' }}">Perlu Tindakan</span>
                </a>
                <a href="{{ route('dosen.ukms.index', array_merge(request()->except(['page', 'status']), ['status' => \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[100px] transition block {{ request('status') === \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER ? 'bg-teal-700 border-teal-700 text-white shadow-xs' : 'bg-teal-50 border-teal-200 hover:bg-teal-100 text-teal-900' }}">
                    <span class="text-xl font-black block {{ request('status') === \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER ? 'text-white' : 'text-teal-700' }}">{{ $counts['pending_admin'] }}</span>
                    <span class="text-[11px] font-semibold {{ request('status') === \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER ? 'text-teal-100' : 'text-teal-700' }}">Menunggu Admin</span>
                </a>
                <a href="{{ route('dosen.ukms.index', array_merge(request()->except(['page', 'status']), ['status' => \App\Models\Ukm::STATUS_PUBLISHED])) }}"
                   class="p-3.5 rounded-2xl border text-center min-w-[100px] transition block {{ request('status') === \App\Models\Ukm::STATUS_PUBLISHED ? 'bg-emerald-700 border-emerald-700 text-white shadow-xs' : 'bg-emerald-50 border-emerald-200 hover:bg-emerald-100 text-emerald-900' }}">
                    <span class="text-xl font-black block {{ request('status') === \App\Models\Ukm::STATUS_PUBLISHED ? 'text-white' : 'text-emerald-700' }}">{{ $counts['published'] }}</span>
                    <span class="text-[11px] font-semibold {{ request('status') === \App\Models\Ukm::STATUS_PUBLISHED ? 'text-emerald-100' : 'text-emerald-700' }}">Aktif & Publik</span>
                </a>
            </div>
        </div>
    </div>

        <!-- Filter & Search Toolbar Container -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <!-- Status Pills -->
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 pb-4">
            @php
                $statusList = [
                    'all' => ['label' => 'Semua UKM', 'count' => $counts['all']],
                    \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER => ['label' => 'Perlu Review Dosen', 'count' => $counts['pending_review']],
                    \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER => ['label' => 'Menunggu Validasi Admin', 'count' => $counts['pending_admin']],
                    \App\Models\Ukm::STATUS_PUBLISHED => ['label' => 'Aktif & Tayang Publik', 'count' => $counts['published']],
                    \App\Models\Ukm::STATUS_REVISION_REQUIRED => ['label' => 'Perlu Revisi', 'count' => $counts['revision']],
                ];
            @endphp

            @foreach($statusList as $key => $item)
                <a href="{{ route('dosen.ukms.index', array_merge(request()->except(['page', 'status']), ['status' => $key])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status', 'all') === $key ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    <span>{{ $item['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ request('status', 'all') === $key ? 'bg-white/20 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                        {{ $item['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Filter and Search Row -->
        <form action="{{ route('dosen.ukms.index') }}" method="GET" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 pt-1">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="flex flex-col sm:flex-row items-center gap-3">
                <!-- Category Select -->
                <div class="w-full sm:w-auto">
                    <select name="category_id"
                            onchange="this.form.submit()"
                            class="w-full sm:w-56 px-3 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-slate-700 font-medium">
                        <option value="">Semua Kategori Bidang</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Active Filter Indicator -->
                <div class="text-xs text-slate-500 hidden sm:block">
                    Menampilkan <span class="font-bold text-slate-800">{{ $ukms->total() }}</span> ormawa
                </div>
            </div>

            <!-- Search Field -->
            <div class="flex items-center gap-2">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama UKM / kata kunci..."
                           class="w-full sm:w-72 pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                    Cari
                </button>
                @if(request('q') || request('category_id') || (request('status') !== null && request('status') !== 'all'))
                    <a href="{{ route('dosen.ukms.index') }}" class="px-2.5 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- UKM Directory Grid (Paginated 9 per page) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($ukms as $ukm)
            <div class="bg-white rounded-3xl border border-slate-200 p-6 flex flex-col justify-between hover:border-emerald-500/60 transition-all hover:shadow-md">
                <div>
                    <!-- Top Category & Status Badge -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $ukm->category->name }}
                        </span>
                        <x-status-badge :status="$ukm->status" />
                    </div>

                    <!-- Profile Header -->
                    <div class="flex items-start gap-3.5 mb-4">
                        <img src="{{ $ukm->logo_url }}"
                             alt="{{ $ukm->name }}"
                             class="w-14 h-14 rounded-2xl object-cover border border-slate-200 shrink-0 shadow-2xs">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug line-clamp-2">
                                {{ $ukm->name }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                                <span class="font-semibold text-slate-700">Ketua:</span>
                                <span class="truncate">{{ $ukm->leader?->name ?? 'Belum ditentukan' }}</span>
                            </p>
                        </div>
                    </div>

                    @if($ukm->slogan)
                        <div class="mb-3 px-3 py-2 bg-slate-50 rounded-xl border border-slate-100 text-xs italic text-slate-600">
                            "{{ $ukm->slogan }}"
                        </div>
                    @endif

                    <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed mb-4">
                        {{ $ukm->short_description ?? 'Unit Kegiatan Mahasiswa aktif dalam naungan bimbingan Anda.' }}
                    </p>

                    <!-- Indicators -->
                    <div class="flex items-center gap-4 text-xs text-slate-500 font-medium py-2 border-y border-slate-100 mb-4">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            {{ $ukm->members_count }} Pengurus
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $ukm->activities_count }} Kegiatan
                        </span>
                    </div>
                </div>

                <!-- Action Button -->
                <div>
                    <a href="{{ route('dosen.ukm.show', $ukm->id) }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white font-bold text-xs shadow-sm transition">
                        <span>Buka & Tinjau Profil UKM</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak ada UKM yang ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Kriteria pencarian atau status filter saat ini tidak menghasilkan data. Silakan reset filter untuk melihat seluruh UKM.
                </p>
                <a href="{{ route('dosen.ukms.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                    Reset Semua Filter
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination Navigation -->
    @if($ukms->hasPages())
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-xs text-slate-500">
                    Menampilkan <span class="font-bold text-slate-800">{{ $ukms->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-800">{{ $ukms->lastItem() ?? 0 }}</span> dari total <span class="font-bold text-slate-800">{{ $ukms->total() }}</span> ormawa
                </div>
                <div>
                    {{ $ukms->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

