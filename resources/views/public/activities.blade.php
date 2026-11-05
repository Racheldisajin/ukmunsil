@extends('layouts.public')

@section('title', 'Event & Agenda Mahasiswa - Universitas Siliwangi')

@section('content')
<div class="bg-gradient-to-r from-[#022815] via-[#033c20] to-[#022815] text-white py-10 sm:py-14 border-b border-emerald-900/40 relative overflow-hidden">
    <div class="absolute -top-24 right-10 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 left-10 w-96 h-96 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-400/20 inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Portal Event Mahasiswa
            </span>
            <h1 class="text-2xl sm:text-4xl font-black mt-3 text-white tracking-tight">Event & Kegiatan Kampus</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-2 leading-relaxed">
                Jelajahi seluruh agenda resmi UKM Universitas Siliwangi. Temukan workshop, kompetisi, konser, serta seminar dalam 2 kategori: <strong>Gratis</strong> dan <strong>Berbayar (HTM bayar di tempat)</strong>.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <!-- Filter Bar: Event Categories & Status -->
    <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 lg:p-7 mb-8 sm:mb-10 shadow-xs space-y-5">
        <!-- 1. Kategori Event: Semua, Gratis, Berbayar (Hero Tabs) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Semua Event Tab -->
            <a href="{{ route('events.index', array_filter(array_merge(request()->except('page', 'pricing', 'type', 'category')))) }}"
               class="p-4 rounded-2xl border transition flex items-center justify-between {{ ($pricing === 'all' || !$pricing) ? 'bg-gradient-to-r from-emerald-800 to-emerald-900 text-white border-emerald-900 shadow-md shadow-emerald-950/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200/80' }}">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ ($pricing === 'all' || !$pricing) ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs sm:text-sm font-bold">Semua Event</div>
                        <div class="text-[11px] {{ ($pricing === 'all' || !$pricing) ? 'text-emerald-200' : 'text-slate-500' }}">Seluruh agenda kampus</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ ($pricing === 'all' || !$pricing) ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $totalEventsCount }}
                </span>
            </a>

            <!-- Event Gratis Tab -->
            <a href="{{ route('events.index', array_filter(array_merge(request()->except('page'), ['pricing' => 'gratis']))) }}"
               class="p-4 rounded-2xl border transition flex items-center justify-between {{ ($pricing === 'gratis') ? 'bg-gradient-to-r from-emerald-700 to-emerald-800 text-white border-emerald-800 shadow-md shadow-emerald-950/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200/80' }}">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ ($pricing === 'gratis') ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-700' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs sm:text-sm font-bold flex items-center gap-1.5">
                            <span>Event Gratis</span>
                            <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase {{ ($pricing === 'gratis') ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-800' }}">Free</span>
                        </div>
                        <div class="text-[11px] {{ ($pricing === 'gratis') ? 'text-emerald-200' : 'text-slate-500' }}">Tanpa biaya tiket</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ ($pricing === 'gratis') ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $freeEventsCount }}
                </span>
            </a>

            <!-- Event Berbayar Tab -->
            <a href="{{ route('events.index', array_filter(array_merge(request()->except('page'), ['pricing' => 'berbayar']))) }}"
               class="p-4 rounded-2xl border transition flex items-center justify-between {{ ($pricing === 'berbayar') ? 'bg-gradient-to-r from-amber-600 to-amber-700 text-white border-amber-700 shadow-md shadow-amber-950/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200/80' }}">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ ($pricing === 'berbayar') ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs sm:text-sm font-bold flex items-center gap-1.5">
                            <span>Event Berbayar</span>
                            <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase {{ ($pricing === 'berbayar') ? 'bg-white/25 text-white' : 'bg-amber-100 text-amber-900' }}">HTM</span>
                        </div>
                        <div class="text-[11px] {{ ($pricing === 'berbayar') ? 'text-amber-100' : 'text-slate-500' }}">Pemberitahuan HTM, bayar di tempat (OTS)</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ ($pricing === 'berbayar') ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $paidEventsCount }}
                </span>
            </a>
        </div>

        <!-- 2. Search & Status Filter Row -->
        <div class="pt-2 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 sm:gap-4">
            <form action="{{ route('events.index') }}" method="GET" class="w-full md:max-w-md relative flex items-center">
                @if($pricing !== 'all')
                    <input type="hidden" name="pricing" value="{{ $pricing }}">
                @endif
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                <div class="absolute left-3.5 sm:left-4 pointer-events-none text-emerald-600">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul event, workshop, lokasi..."
                       class="w-full pl-10 sm:pl-12 pr-24 sm:pr-28 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                <div class="absolute right-2 flex items-center gap-1.5">
                    @if(request('q'))
                        <a href="{{ route('events.index', request()->except('q', 'page')) }}" class="px-2 sm:px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 text-[11px] sm:text-xs font-semibold transition" title="Hapus Pencarian">
                            &times; Hapus
                        </a>
                    @endif
                    <button type="submit" class="px-3 sm:px-4 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-xs transition">
                        Cari
                    </button>
                </div>
            </form>

            <div class="text-xs font-semibold text-slate-600 flex items-center justify-between sm:justify-start gap-2 bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-200/80">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span>Ditemukan <strong>{{ $activities->total() }}</strong> agenda</span>
                </div>
            </div>
        </div>

        <!-- 3. Status Badges Filters (Semua, Akan Datang, Berlangsung, Selesai) -->
        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-1.5 sm:gap-2 text-xs font-bold">
            <span class="text-slate-400 font-semibold mr-1 text-[11px]">Status:</span>
            <a href="{{ route('events.index', request()->except('status', 'page')) }}"
               class="px-3 py-1.5 rounded-xl transition text-xs {{ !request('status') ? 'bg-emerald-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80' }}">
                Semua Jadwal
            </a>
            <a href="{{ route('events.index', array_merge(request()->except('page'), ['status' => 'upcoming'])) }}"
               class="px-3 py-1.5 rounded-xl transition text-xs {{ request('status') === 'upcoming' ? 'bg-emerald-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80' }}">
                Akan Datang
            </a>
            <a href="{{ route('events.index', array_merge(request()->except('page'), ['status' => 'ongoing'])) }}"
               class="px-3 py-1.5 rounded-xl transition text-xs {{ request('status') === 'ongoing' ? 'bg-emerald-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80' }}">
                Sedang Berlangsung
            </a>
            <a href="{{ route('events.index', array_merge(request()->except('page'), ['status' => 'completed'])) }}"
               class="px-3 py-1.5 rounded-xl transition text-xs {{ request('status') === 'completed' ? 'bg-emerald-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80' }}">
                Selesai Terlaksana
            </a>
        </div>
    </div>

    <!-- Activities Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse($activities as $act)
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition duration-300 flex flex-col group">
                <!-- Image Header with Price & Status Badges -->
                <div class="h-52 max-h-52 shrink-0 relative overflow-hidden bg-slate-900" style="height: 13rem;">
                    <img src="{{ $act->image_url }}" alt="{{ $act->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                    <!-- Gradient Overlay on top for badge contrast -->
                    <div class="absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-slate-950/70 via-slate-950/20 to-transparent pointer-events-none"></div>

                    <!-- Category Price Badge (Top Left) -->
                    <div class="absolute top-3.5 left-3.5 flex flex-col gap-1 items-start">
                        @if($act->isPaid())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black bg-amber-400 text-slate-950 shadow-md border border-amber-300">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                <span>HTM {{ $act->formatted_price }}</span>
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-slate-950/80 backdrop-blur-md text-amber-300 border border-amber-400/30">
                                Bayar di Tempat (OTS)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black bg-emerald-600 text-white shadow-md border border-emerald-400/30">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>GRATIS</span>
                            </span>
                        @endif
                    </div>

                    <!-- Status Badge (Top Right) -->
                    <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-xl text-[11px] font-bold {{ $act->status_badge['bg'] }} {{ $act->status_badge['text'] }} shadow-xs border border-white/20">
                        {{ $act->status_badge['label'] }}
                    </span>

                    <!-- Event Date Badge (Bottom Left) -->
                    <div class="absolute bottom-3.5 left-3.5 px-3 py-1.5 rounded-xl bg-slate-950/80 backdrop-blur-md text-xs font-bold text-white flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ $act->event_date ? $act->event_date->translatedFormat('j F Y') : 'Jadwal Segera' }}</span>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <!-- UKM Organizer Tag -->
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('ukm.show', $act->ukm->slug) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 uppercase tracking-wide block truncate">
                                {{ $act->ukm->name }}
                            </a>
                            <span class="text-[10px] font-semibold text-slate-400 shrink-0">
                                {{ $act->ukm->category?->name ?? 'UKM' }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-base font-bold text-slate-900 mt-2 line-clamp-2 leading-snug group-hover:text-emerald-800 transition">
                            {{ $act->title }}
                        </h3>

                        <!-- Proker Category Badge -->
                        @php $catBadge = $act->category_badge; @endphp
                        <div class="mt-1.5 flex items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $catBadge['dot'] }}"></span>
                                <span>{{ $catBadge['label'] }}</span>
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                            {{ $act->description ?? 'Kegiatan resmi mahasiswa universitas.' }}
                        </p>

                        <!-- Event Notification (HTM OTS vs Free Entry) -->
                        @if($act->isPaid())
                            <div class="mt-3 p-2.5 rounded-2xl bg-amber-50/90 border border-amber-200/90 flex items-start gap-2 text-[11px] text-amber-950">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div class="leading-tight">
                                    <span class="font-bold">Pemberitahuan HTM:</span> Tiket masuk <strong class="text-amber-900">{{ $act->formatted_price }}</strong> dibayarkan langsung di lokasi acara saat hadir (On The Spot).
                                </div>
                            </div>
                        @else
                            <div class="mt-3 p-2.5 rounded-2xl bg-emerald-50/80 border border-emerald-100 flex items-start gap-2 text-[11px] text-emerald-950">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div class="leading-tight">
                                    <span class="font-bold">Free Entry:</span> Bebas biaya masuk untuk seluruh mahasiswa. Hadir langsung di lokasi sesuai jadwal.
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <!-- Location Info -->
                        <div class="flex items-center gap-1.5 text-xs text-slate-500 truncate">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $act->location ?? 'Kampus Utama UNSIL' }}</span>
                        </div>

                        <!-- Link to UKM Profile (No RSVP button) -->
                        <a href="{{ route('ukm.show', $act->ukm->slug) }}#kegiatan" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 shrink-0 group/link">
                            <span>Profil UKM</span>
                            <span class="group-hover/link:translate-x-0.5 transition-transform">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-slate-200 p-8 shadow-xs">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4 border border-emerald-100">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">Tidak ada event yang ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    @if($pricing === 'gratis')
                        Belum ada event gratis yang cocok dengan kata kunci atau filter status yang dipilih.
                    @elseif($pricing === 'berbayar')
                        Belum ada event berbayar yang cocok dengan kata kunci atau filter status yang dipilih.
                    @else
                        Belum ada agenda kegiatan yang terdaftar untuk pencarian ini.
                    @endif
                </p>
                <div class="mt-5">
                    <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-xs">
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $activities->links() }}
    </div>
</div>
@endsection
