@extends('layouts.public')

@section('title', 'Beranda - 33 Unit Kegiatan Mahasiswa (UKM) Universitas Siliwangi')

@section('content')
@php
    $heroSlides = ($slides ?? collect())->isNotEmpty()
        ? $slides
        : collect([
            (object) [
                'badge' => 'Duta Kampus & Showcase Kemahasiswaan',
                'title' => 'Duta Kampus Universitas Siliwangi',
                'subtitle' => 'Representasi mahasiswa berprestasi, duta inovasi, dan penggerak 33 Unit Kegiatan Mahasiswa aktif di Universitas Siliwangi.',
                'image_url' => asset('images/hero/hero-1.jpg'),
                'cta_label' => 'Jelajahi 33 UKM',
                'cta_url' => route('ukm.index'),
            ],
            (object) [
                'badge' => 'Event Hits & Agenda Trend',
                'title' => 'Kobarkan Semangat, Ukir Prestasi Mahasiswa',
                'subtitle' => 'Ikuti rangkaian event hits bulanan, festival budaya, turnamen olahraga, dan program kerja berdampak dari ormawa.',
                'image_url' => asset('images/hero/hero-2.jpg'),
                'cta_label' => 'Lihat Event Hits',
                'cta_url' => route('events.index'),
            ],
            (object) [
                'badge' => 'Kolaborasi & Mitra UKM',
                'title' => 'Sinergi Program Kerja & Mitra Strategis',
                'subtitle' => 'Transparansi program kerja tervalidasi pembina, berita kegiatan terbaru, serta kemitraan industri & masyarakat.',
                'image_url' => asset('images/hero/hero-3.jpg'),
                'cta_label' => 'Lihat Proker UKM',
                'cta_url' => route('prokers.index'),
            ],
        ]);
@endphp

<!-- Hero Section: Customizable Showcase Slider (Duta Kampus & UKM Highlights) -->
<section class="relative min-h-[480px] sm:min-h-[540px] lg:min-h-[580px] flex items-center overflow-hidden" id="hero-slider-section">
    <!-- Background Photo Slides -->
    <div class="absolute inset-0 w-full h-full overflow-hidden z-0 bg-emerald-950">
        @foreach($heroSlides as $idx => $slide)
            <div class="photo-slide {{ $idx === 0 ? 'active opacity-100 z-10' : 'opacity-0 pointer-events-none z-0' }} absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out"
                 data-photo-index="{{ $idx }}"
                 data-slide-badge="{{ $slide->badge ?? 'Universitas Siliwangi' }}"
                 data-slide-title="{{ $slide->title }}"
                 data-slide-subtitle="{{ $slide->subtitle ?? '' }}"
                 data-slide-cta-label="{{ $slide->cta_label ?? 'Jelajahi 33 UKM' }}"
                 data-slide-cta-url="{{ $slide->cta_url ?? route('ukm.index') }}">
                <img src="{{ $slide->image_url }}"
                     alt="{{ $slide->title }}"
                     width="1920" height="1080"
                     {{ $idx === 0 ? 'fetchpriority=high' : 'loading=lazy' }}
                     class="w-full h-full object-cover">
            </div>
        @endforeach

        <!-- Scrim ensuring >4.5:1 text contrast across mobile & desktop -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#f7faf8] via-[#f7faf8]/90 sm:via-[#f7faf8]/80 to-[#f7faf8]/40 sm:to-transparent z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#f7faf8]/85 via-transparent to-transparent z-10"></div>
    </div>

    <!-- Hero Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20 lg:py-24 relative z-20 w-full">
        <div class="max-w-2xl space-y-5 sm:space-y-6">
            <span id="hero-slide-badge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-emerald-100/90 text-emerald-900 border border-emerald-300/70">
                {{ $heroSlides->first()->badge ?? 'Universitas Siliwangi · Direktorat Kemahasiswaan' }}
            </span>

            <h1 id="hero-slide-title" class="text-3xl sm:text-5xl lg:text-[3.3rem] font-black tracking-tight text-slate-900 leading-[1.12]">
                {{ $heroSlides->first()->title }}
            </h1>

            <p id="hero-slide-subtitle" class="text-sm sm:text-base lg:text-lg text-slate-700 max-w-xl leading-relaxed">
                {{ $heroSlides->first()->subtitle }}
            </p>

            <!-- Specific Product CTAs & Slider Navigation -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-2">
                <a id="hero-slide-cta" href="{{ $heroSlides->first()->cta_url ?? route('ukm.index') }}"
                   class="btn-tactile inline-flex items-center justify-center gap-2.5 px-6 py-3.5 min-h-[44px] rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white font-bold text-sm shadow-lg shadow-emerald-950/20 transition transform hover:-translate-y-0.5">
                    <span id="hero-slide-cta-label">{{ $heroSlides->first()->cta_label ?? 'Jelajahi 33 UKM' }}</span>
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('events.index') }}"
                   class="btn-tactile inline-flex items-center justify-center gap-2 px-5 py-3.5 min-h-[44px] rounded-2xl bg-white hover:bg-amber-50 text-slate-800 hover:text-emerald-950 border border-slate-300 hover:border-amber-400 font-bold text-sm shadow-xs transition">
                    <span>Event Hits Bulan Ini</span>
                </a>
                @if($heroSlides->count() > 1)
                    <div class="flex items-center gap-1.5 ml-auto sm:ml-2">
                        <button type="button" id="hero-prev-btn" aria-label="Slide sebelumnya"
                                class="w-10 h-10 rounded-xl bg-white/90 hover:bg-white border border-slate-300 text-slate-700 flex items-center justify-center shadow-xs transition">
                            &larr;
                        </button>
                        <button type="button" id="hero-next-btn" aria-label="Slide berikutnya"
                                class="w-10 h-10 rounded-xl bg-white/90 hover:bg-white border border-slate-300 text-slate-700 flex items-center justify-center shadow-xs transition">
                            &rarr;
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bottom Countdown Progress Bar -->
    <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-300/60 z-30 overflow-hidden">
        <div id="slide-progress-bar" class="h-full bg-gradient-to-r from-emerald-700 via-amber-500 to-emerald-700 w-0 transition-all duration-100 ease-linear"></div>
    </div>
</section>

<!-- Continuous Running Marquee Ticker with Pause Control (R-39) -->
<div x-data="{ tickerPaused: false }" :class="{ 'marquee-paused': tickerPaused }"
     class="bg-gradient-to-r from-[#033c20] via-[#056839] to-[#033c20] border-y border-emerald-700/40 py-2 sm:py-2.5 overflow-hidden text-xs font-bold text-white shadow-sm relative flex items-center">
    <button type="button"
            @click="tickerPaused = !tickerPaused"
            :aria-pressed="tickerPaused.toString()"
            :aria-label="tickerPaused ? 'Putar daftar berjalan UKM' : 'Jeda daftar berjalan UKM'"
            class="ml-3 sm:ml-4 mr-2 px-2.5 py-1.5 min-h-[32px] rounded-lg bg-white/15 hover:bg-white/25 border border-white/20 text-[11px] font-bold text-amber-200 shrink-0 z-10 transition">
        <span x-text="tickerPaused ? 'Putar' : 'Jeda'">Jeda</span>
    </button>

    <div class="overflow-hidden flex-1">
        <div class="animate-marquee whitespace-nowrap flex items-center gap-6">
            @php
                $tickerUkms = [
                    'Taekwondo', 'Bulutangkis', 'Karawitan', 'Bola Basket', 'Karate', 'Softball', 'SPOT',
                    'Tarung Derajat', 'Tenis Meja', 'Kaniwata', 'PMK', 'Seni Musik', 'Futsal', 'Pencak Silat',
                    'Protokol', 'Teater', 'Tinju', 'Pramuka', 'KISI', 'Tenis Lapangan', 'KIM', 'Sepak Bola',
                    'KAN', 'KSR', 'Pers', 'Panahan', 'Voli', 'Women', 'Menwa', 'Paduan Suara', 'Petanque',
                    'Kopma', 'BLM'
                ];
            @endphp

            @foreach($tickerUkms as $ukmName)
                <a href="{{ route('ukm.index', ['q' => $ukmName]) }}" class="inline-flex items-center gap-2 text-white hover:text-amber-300 transition py-1">
                    <span>UKM {{ $ukmName }}</span>
                </a>
                <span class="text-emerald-300/70" aria-hidden="true">/</span>
            @endforeach

            @foreach($tickerUkms as $ukmName)
                <a href="{{ route('ukm.index', ['q' => $ukmName]) }}" tabindex="-1" aria-hidden="true" class="inline-flex items-center gap-2 text-white hover:text-amber-300 transition py-1">
                    <span>UKM {{ $ukmName }}</span>
                </a>
                <span class="text-emerald-300/70" aria-hidden="true">/</span>
            @endforeach
        </div>
    </div>
</div>

<!-- Quick Search, Category Shortcuts & Stat Strip -->
<section class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-6 sm:my-10">
    <div class="ui-surface rounded-3xl p-4 sm:p-6 space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-center">
            <!-- Search Form -->
            <form action="{{ route('ukm.index') }}" method="GET" class="lg:col-span-6 flex items-center bg-slate-100/90 rounded-2xl p-1.5 border border-slate-200 focus-within:ring-2 focus-within:ring-emerald-600/25 focus-within:border-emerald-700 focus-within:bg-white transition">
                <label for="home-ukm-search" class="sr-only">Cari Unit Kegiatan Mahasiswa</label>
                <div class="pl-3 text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input id="home-ukm-search" type="text" name="q" placeholder="Cari UKM (misal: Teater, KSR, Futsal)..."
                       class="w-full bg-transparent border-0 px-3 py-2 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-0">
                <button type="submit" class="px-4 sm:px-5 py-2.5 min-h-[40px] bg-emerald-800 hover:bg-emerald-900 text-white rounded-xl text-xs font-bold shadow-sm transition shrink-0">
                    Cari UKM
                </button>
            </form>

            <!-- Quick Metrics -->
            <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-2 text-center">
                <div class="px-2 py-2.5 sm:py-1 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0 sm:border-r sm:border-slate-200">
                    <div class="text-xl sm:text-2xl font-black text-emerald-900 tabular-nums-kpi">{{ $stats['total_ukms'] }}</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">UKM Publik</div>
                </div>
                <div class="px-2 py-2.5 sm:py-1 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0 sm:border-r sm:border-slate-200">
                    <div class="text-xl sm:text-2xl font-black text-amber-600 tabular-nums-kpi">{{ $stats['total_categories'] }}</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Bidang Minat</div>
                </div>
                <div class="px-2 py-2.5 sm:py-1 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0 sm:border-r sm:border-slate-200">
                    <div class="text-xl sm:text-2xl font-black text-emerald-900 tabular-nums-kpi">{{ $stats['total_members'] }}</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Pengurus Aktif</div>
                </div>
                <div class="px-2 py-2.5 sm:py-1 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0">
                    <div class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums-kpi">{{ $stats['total_activities'] }}</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Agenda Kegiatan</div>
                </div>
            </div>
        </div>

        @if($categories->isNotEmpty())
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mr-1">Bidang Minat:</span>
                @foreach($categories as $cat)
                    <a href="{{ route('ukm.index', ['category' => $cat->slug]) }}"
                       class="px-3 py-1.5 rounded-xl bg-slate-100/80 hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 border border-slate-200/80 hover:border-emerald-300 text-xs font-semibold transition">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Section 2: Featured UKMs -->
<section class="py-12 sm:py-16 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 sm:mb-10 gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Direktori Kepengurusan Sah</p>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">UKM Terverifikasi Universitas Siliwangi</h2>
                <p class="text-sm text-slate-600 mt-1">Organisasi mahasiswa aktif dengan struktur dan program kerja tervalidasi.</p>
            </div>
            <a href="{{ route('ukm.index') }}"
               class="btn-tactile inline-flex items-center justify-center gap-2.5 px-6 py-3 min-h-[44px] rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white font-bold text-xs sm:text-sm shadow-md shadow-emerald-950/15 transition transform hover:-translate-y-0.5 shrink-0">
                <span>Buka Katalog Lengkap UKM</span>
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($featuredUkms as $ukm)
                <div class="ui-card-interactive bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs flex flex-col group">
                    <!-- Cover Image Banner -->
                    <div class="h-44 relative bg-emerald-950 overflow-hidden">
                        <img src="{{ $ukm->cover_url }}" alt="{{ $ukm->name }}" width="640" height="320" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>

                        <span class="absolute top-4 left-4 px-3 py-1 rounded-lg text-xs font-bold bg-white text-emerald-950 shadow-sm">
                            {{ $ukm->category->name }}
                        </span>

                        <span class="absolute top-4 right-4 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-700 text-white flex items-center gap-1 shadow-sm">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Terverifikasi
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex-1 flex flex-col -mt-8 relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-white p-1 border border-slate-200 shadow-md overflow-hidden shrink-0">
                            <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" width="64" height="64" class="w-full h-full object-cover rounded-xl">
                        </div>

                        <div class="mt-4 flex-1">
                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-800 transition">
                                <a href="{{ route('ukm.show', $ukm->slug) }}">{{ $ukm->name }}</a>
                            </h3>

                            @if($ukm->slogan)
                                <p class="text-xs font-semibold text-emerald-700 italic mt-1 line-clamp-1">
                                    "{{ $ukm->slogan }}"
                                </p>
                            @endif

                            <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                                {{ $ukm->short_description ?? 'Unit kegiatan mahasiswa resmi di lingkungan Universitas Siliwangi.' }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <div class="flex items-center gap-1.5 font-medium tabular-nums-kpi">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>{{ $ukm->members_count }} Pengurus</span>
                            </div>

                            <a href="{{ route('ukm.show', $ukm->slug) }}" class="inline-flex items-center gap-1 font-bold text-emerald-800 hover:text-emerald-950">
                                <span>Buka Profil UKM</span>
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 lg:col-span-3 text-center py-14 px-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-2">
                    <p class="text-sm font-bold text-slate-800">Belum ada UKM yang dipublikasikan pada periode aktif ini.</p>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">Profil UKM akan muncul otomatis setelah disetujui oleh Dosen Pembimbing dan Biro Kemahasiswaan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 3: Event Hits / Trend Bulan Ini -->
@php
    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $activeMonthNum = $selectedMonth ?? (int) now()->month;
@endphp
<section class="py-12 sm:py-16 bg-[#f7faf8] border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Event Hits &amp; Trend UKM</p>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">Event Hits Bulan {{ $monthNames[$activeMonthNum] ?? '' }}</h2>
                <p class="text-sm text-slate-600 mt-1">Agenda event pilihan dan paling diminati dari UKM Universitas Siliwangi berdasarkan bulan berjalan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <form action="{{ route('home') }}" method="GET" class="flex items-center gap-2">
                    <select name="month" onchange="this.form.submit()" aria-label="Filter bulan event hits"
                            class="text-xs font-bold py-2 px-3 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        @foreach($monthNames as $mNum => $mLabel)
                            <option value="{{ $mNum }}" {{ $activeMonthNum === $mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('events.index', ['month' => $activeMonthNum]) }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-800 hover:text-emerald-950 transition shrink-0">
                    <span>Semua Event Hits</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
            @forelse($trendingEvents as $act)
                <article class="ui-card-interactive bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs flex flex-col sm:flex-row group">
                    <div class="sm:w-44 h-40 sm:h-auto relative overflow-hidden bg-slate-900 shrink-0">
                        <img src="{{ $act->image_url }}" alt="{{ $act->title }}" width="320" height="240" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-lg bg-amber-400 text-slate-950 text-[10px] font-black uppercase tracking-wider shadow-xs">
                            {{ $act->is_trending_event ? 'Event Hits' : 'Agenda Bulan Ini' }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between min-w-0">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wide truncate">
                                    {{ $act->ukm?->name ?? 'UKM UNSIL' }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-amber-50 border border-amber-200 text-[11px] font-bold text-amber-900 shrink-0">
                                    {{ $act->event_date ? $act->event_date->translatedFormat('j M Y') : 'Segera' }}
                                </span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug line-clamp-2 group-hover:text-emerald-800 transition">
                                {{ $act->title }}
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $act->description ?? 'Kegiatan resmi diselenggarakan oleh unit kegiatan mahasiswa.' }}
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 flex items-center justify-between gap-2">
                            <span class="truncate flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $act->location ?? 'Kampus Universitas Siliwangi' }}
                            </span>
                            <span class="text-[11px] font-bold text-emerald-700 shrink-0">{{ $act->formatted_price }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-500">
                    Belum ada Event Hits yang dijadwalkan pada bulan ini.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 4: Program Kerja (Proker) UKM Tervalidasi (Terpisah dari Event Hits) -->
@if(($featuredProkers ?? collect())->isNotEmpty())
<section class="py-12 sm:py-16 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-teal-700">Rancangan &amp; Capaian Dampak</p>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">Program Kerja (Proker) UKM</h2>
                <p class="text-sm text-slate-600 mt-1">Program kerja resmi tervalidasi Pembina lengkap dengan klasifikasi lomba dan capaian dampaknya.</p>
            </div>
            <a href="{{ route('prokers.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-800 hover:text-emerald-950 transition shrink-0">
                <span>Jelajahi Seluruh Proker</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredProkers as $proker)
                <div class="ui-card-interactive bg-slate-50/70 rounded-2xl border border-slate-200 p-5 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $proker->isLomba() ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-sky-100 text-sky-900 border border-sky-200' }}">
                                {{ $proker->program_type_label }}
                            </span>
                            <span class="text-[10px] font-bold text-slate-500">{{ $proker->status_badge['label'] }}</span>
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900 line-clamp-2">{{ $proker->title }}</h3>
                        <p class="text-[11px] font-semibold text-emerald-800">{{ $proker->ukm?->name ?? '-' }}</p>
                        @if(!empty($proker->impact_categories))
                            <div class="flex flex-wrap gap-1 pt-1">
                                @foreach($proker->impact_categories as $imp)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ \App\Models\Activity::IMPACT_OPTIONS[$imp] ?? ucfirst($imp) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between text-[11px] text-slate-500">
                        <span>{{ $proker->event_date ? $proker->event_date->translatedFormat('j M Y') : 'Terjadwal' }}</span>
                        <a href="{{ route('ukm.show', $proker->ukm->slug) }}#kegiatan" class="font-bold text-emerald-800 hover:underline">Detail &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Section 5: News / Berita Kemahasiswaan & UKM -->
<section class="py-12 sm:py-16 bg-[#f7faf8] border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Portal Informasi &amp; Prestasi</p>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">Berita Terbaru UKM &amp; Kampus</h2>
                <p class="text-sm text-slate-600 mt-1">Liputan kegiatan, prestasi mahasiswa, pengumuman kemahasiswaan, dan kolaborasi mitra.</p>
            </div>
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-800 hover:text-emerald-950 transition shrink-0">
                <span>Baca Semua Berita</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($latestNews ?? collect() as $item)
                <article class="ui-card-interactive bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs flex flex-col group">
                    <div class="h-44 overflow-hidden bg-slate-900 relative">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-emerald-900 text-[10px] font-extrabold shadow-xs">
                            {{ $item->category }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-400">
                                {{ ($item->published_at ?? $item->created_at)->translatedFormat('j M Y') }}
                                @if($item->ukm)
                                    &bull; <span class="text-emerald-700">{{ $item->ukm->name }}</span>
                                @endif
                            </p>
                            <h3 class="text-base font-extrabold text-slate-900 mt-1.5 line-clamp-2 group-hover:text-emerald-800 transition">
                                <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                                {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}
                            </p>
                        </div>
                        <a href="{{ route('news.show', $item->slug) }}" class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-emerald-800 hover:underline inline-flex items-center gap-1">
                            <span>Baca Selengkapnya</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-500">
                    Berita kemahasiswaan terbaru akan tampil di sini setelah diterbitkan.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 6: Mitra Strategis UKM -->
@if(($featuredPartners ?? collect())->isNotEmpty())
<section class="py-10 sm:py-14 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Jejaring Kerja Sama</p>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Mitra UKM Universitas Siliwangi</h2>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($featuredPartners as $partner)
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/60 flex items-center gap-3.5">
                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-slate-900 truncate">{{ $partner->name }}</p>
                        <p class="text-[11px] font-semibold text-emerald-800 truncate">{{ $partner->partner_type }} &bull; {{ $partner->ukm?->name }}</p>
                        @if($partner->cooperation_field)
                            <p class="text-[10px] text-slate-500 truncate mt-0.5">{{ $partner->cooperation_field }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Photo Slider Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.photo-slide');
    const progressBar = document.getElementById('slide-progress-bar');

    if (!slides.length) return;

    let currentSlide = 0;
    const totalSlides = slides.length;
    const slideDuration = 5500;
    const updateInterval = 50;
    let elapsed = 0;
    let timerId = null;
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function goToSlide(index) {
        const normalized = (index + totalSlides) % totalSlides;
        slides.forEach((slide, i) => {
            if (i === normalized) {
                slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                slide.classList.add('opacity-100', 'z-10');

                const badgeEl = document.getElementById('hero-slide-badge');
                const titleEl = document.getElementById('hero-slide-title');
                const subtitleEl = document.getElementById('hero-slide-subtitle');
                const ctaEl = document.getElementById('hero-slide-cta');
                const ctaLabelEl = document.getElementById('hero-slide-cta-label');
                if (badgeEl) badgeEl.textContent = slide.dataset.slideBadge || 'Universitas Siliwangi';
                if (titleEl) titleEl.textContent = slide.dataset.slideTitle || '';
                if (subtitleEl) subtitleEl.textContent = slide.dataset.slideSubtitle || '';
                if (ctaEl && slide.dataset.slideCtaUrl) ctaEl.href = slide.dataset.slideCtaUrl;
                if (ctaLabelEl && slide.dataset.slideCtaLabel) ctaLabelEl.textContent = slide.dataset.slideCtaLabel;
            } else {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
            }
        });

        currentSlide = normalized;
        elapsed = 0;
        if (progressBar) progressBar.style.width = '0%';
    }

    document.getElementById('hero-prev-btn')?.addEventListener('click', () => goToSlide(currentSlide - 1));
    document.getElementById('hero-next-btn')?.addEventListener('click', () => goToSlide(currentSlide + 1));

    function startTimer() {
        if (timerId) clearInterval(timerId);
        if (prefersReducedMotion) return;
        timerId = setInterval(function () {
            elapsed += updateInterval;
            const pct = Math.min(100, (elapsed / slideDuration) * 100);
            if (progressBar) progressBar.style.width = pct + '%';

            if (elapsed >= slideDuration) {
                goToSlide(currentSlide + 1);
            }
        }, updateInterval);
    }

    goToSlide(0);
    startTimer();
});
</script>
@endsection
