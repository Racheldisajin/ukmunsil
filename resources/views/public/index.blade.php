@extends('layouts.public')

@section('title', 'Beranda - 33 Unit Kegiatan Mahasiswa (UKM) Universitas Siliwangi')

@section('content')
<!-- Hero Section: Full Background Slider with Prestigious Typography -->
<section class="relative min-h-[500px] sm:min-h-[560px] lg:min-h-[620px] flex items-center overflow-hidden select-none" id="hero-slider-section">
    <!-- Background Photo Slides (Full Hero Width & Height) -->
    <div class="absolute inset-0 w-full h-full overflow-hidden z-0">
        <!-- Photo 1: Arsitektur Klasik Kampus -->
        <div class="photo-slide active absolute inset-0 w-full h-full opacity-100 transition-opacity duration-1000 ease-in-out z-10" data-photo-index="0">
            <img src="{{ asset('images/hero/hero-1.jpg') }}"
                 alt="Arsitektur Megah Kampus"
                 class="w-full h-full object-cover">
        </div>

        <!-- Photo 2: Menara Ikonik Musim Gugur -->
        <div class="photo-slide absolute inset-0 w-full h-full opacity-0 pointer-events-none transition-opacity duration-1000 ease-in-out z-0" data-photo-index="1">
            <img src="{{ asset('images/hero/hero-2.jpg') }}"
                 alt="Menara Ikonik Kampus"
                 class="w-full h-full object-cover">
        </div>

        <!-- Photo 3: Panorama Landmark Kampus -->
        <div class="photo-slide absolute inset-0 w-full h-full opacity-0 pointer-events-none transition-opacity duration-1000 ease-in-out z-0" data-photo-index="2">
            <img src="{{ asset('images/hero/hero-3.jpg') }}"
                 alt="Panorama Landmark Kampus"
                 class="w-full h-full object-cover">
        </div>

        <!-- Light & Fresh Vignette Overlay (Foto Tetap Terang & Alami) -->
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/75 via-45% to-white/15 sm:to-transparent z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-white/60 via-transparent to-transparent z-10"></div>
    </div>

    <!-- Hero Content (Layered Above Background Slider) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24 relative z-20 w-full">
        <div class="max-w-3xl space-y-6">
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 leading-[1.15]">
                Kobarkan Semangat, <br>
                <span class="bg-gradient-to-r from-emerald-700 via-emerald-800 to-amber-600 bg-clip-text text-transparent">
                    Ukir Prestasi Mahasiswa Siliwangi
                </span>
            </h1>

            <p class="text-sm sm:text-base lg:text-lg text-slate-600 max-w-2xl leading-relaxed">
                Wadah eksplorasi bakat, kepemimpinan tridharma, dan pengembangan potensi diri di lingkungan Universitas Siliwangi. Temukan informasi profil kepengurusan sah dan agenda terverifikasi dari <span class="font-bold text-emerald-800">33 UKM kampus</span>.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-2">
                <a href="{{ route('ukm.index') }}"
                   class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-800 hover:from-emerald-800 hover:to-emerald-900 text-white font-bold text-sm shadow-lg shadow-emerald-900/20 transition transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Selengkapnya</span>
                </a>
                <a href="{{ route('activities.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-white/85 hover:bg-white text-slate-700 hover:text-emerald-800 border border-slate-300/80 font-bold text-sm shadow-xs backdrop-blur-sm transition">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Agenda Kegiatan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Countdown Progress Bar -->
    <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-300/60 z-30 overflow-hidden">
        <div id="slide-progress-bar" class="h-full bg-gradient-to-r from-emerald-600 via-amber-500 to-emerald-600 w-0 transition-all duration-100 ease-linear"></div>
    </div>
</section>

<!-- Continuous Running Marquee Ticker: 33 UKMs of Universitas Siliwangi (Bright Emerald UNSIL Bar) -->
<div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-emerald-800 border-y border-emerald-600/30 py-2.5 sm:py-3 overflow-hidden text-xs font-bold text-white shadow-sm">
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

        <!-- First copy of 33 UKMs -->
        @foreach($tickerUkms as $ukmName)
            <a href="{{ route('ukm.index', ['q' => $ukmName]) }}" class="inline-flex items-center gap-2 text-white hover:text-amber-300 transition">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>UKM {{ $ukmName }}</span>
            </a>
            <span class="text-emerald-300">&bull;</span>
        @endforeach

        <!-- Duplicate copy for continuous marquee loop -->
        @foreach($tickerUkms as $ukmName)
            <a href="{{ route('ukm.index', ['q' => $ukmName]) }}" class="inline-flex items-center gap-2 text-white hover:text-amber-300 transition">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>UKM {{ $ukmName }}</span>
            </a>
            <span class="text-emerald-300">&bull;</span>
        @endforeach
    </div>
</div>

<!-- Quick Search & Stat Strip: Diberikan Ruang Nyaman di Bawah Marquee (Tidak Menghalangi Slider) -->
<section class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-6 sm:my-10">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-lg p-4 sm:p-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-center">
            <!-- Search Form -->
            <form action="{{ route('ukm.index') }}" method="GET" class="lg:col-span-6 flex items-center bg-slate-100 rounded-2xl p-1.5 border border-slate-200 focus-within:ring-2 focus-within:ring-emerald-500/30 focus-within:border-emerald-500 transition">
                <div class="pl-3 text-slate-400">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="q" placeholder="Cari (misal: Teater)..."
                       class="w-full bg-transparent border-0 px-3 py-2 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-0">
                <button type="submit" class="px-4 sm:px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-700/20 transition shrink-0">
                    Cari UKM
                </button>
            </form>

            <!-- Quick Metrics -->
            <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-2 text-center">
                <div class="px-2 py-2.5 sm:py-0 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0 sm:border-r sm:border-slate-200">
                    <div class="text-xl sm:text-2xl font-black text-emerald-800">33</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Unit UKM</div>
                </div>
                <div class="px-2 py-2.5 sm:py-0 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0 sm:border-r sm:border-slate-200">
                    <div class="text-xl sm:text-2xl font-black text-amber-600">7</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Kategori</div>
                </div>
                <div class="px-2 py-2.5 sm:py-0 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0 sm:border-r sm:border-slate-200">
                    <div class="text-xl sm:text-2xl font-black text-emerald-800">{{ $stats['total_members'] }}+</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Pengurus</div>
                </div>
                <div class="px-2 py-2.5 sm:py-0 bg-slate-50 sm:bg-transparent rounded-2xl sm:rounded-none border border-slate-100 sm:border-0">
                    <div class="text-xl sm:text-2xl font-black text-slate-900">{{ $stats['total_activities'] }}</div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">Agenda</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 1: Explore Categories (Jelajahi 7 Bidang Minat & Bakat dengan Logo Ilustrasi 3D AI) -->
<section class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3.5 py-1 rounded-full border border-emerald-200">
                Bidang Peminatan
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2.5">Jelajahi Berdasarkan Minat & Bakat</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1.5">
                Temukan wadah pengembangan diri yang paling sesuai dengan passion dan aspirasi akademikmu di Universitas Siliwangi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach($categories as $cat)
                @php
                    $catImage = match($cat->slug) {
                        'olahraga-dan-bela-diri' => asset('images/categories/olahraga.jpg'),
                        'seni-dan-kebudayaan' => asset('images/categories/seni_budaya.jpg'),
                        'penalaran-dan-riset-sains' => asset('images/categories/penalaran_sains.jpg'),
                        'media-pers-dan-fotografi' => asset('images/categories/media_pers.jpg'),
                        'kepanduan-bela-negara-dan-alam' => asset('images/categories/kepanduan_alam.jpg'),
                        'kemanusiaan-dan-kerohanian' => asset('images/categories/kemanusiaan.jpg'),
                        'kewirausahaan-dan-lembaga-mahasiswa' => asset('images/categories/kewirausahaan.jpg'),
                        default => asset('images/categories/katalog_all.jpg'),
                    };
                @endphp
                <a href="{{ route('ukm.index', ['category' => $cat->slug]) }}"
                   class="p-5 rounded-3xl bg-white border border-slate-200 hover:border-emerald-500/70 hover:shadow-xl hover:-translate-y-1 transition duration-300 group flex flex-col justify-between">
                    <div>
                        <!-- AI-Generated 3D Badge Image -->
                        <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 group-hover:scale-105 transition duration-300 shrink-0 bg-slate-50">
                            <img src="{{ $catImage }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-extrabold text-slate-900 text-sm mt-4 group-hover:text-emerald-700 transition">
                            {{ $cat->name }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
                            {{ $cat->description }}
                        </p>
                    </div>
                    <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-emerald-700">
                        <span>{{ $cat->ukms_count }} UKM Terdaftar</span>
                        <span class="group-hover:translate-x-1 transition text-emerald-600 font-extrabold">&rarr;</span>
                    </div>
                </a>
            @endforeach

            <!-- All 33 Catalog Card with AI Badge -->
            <a href="{{ route('ukm.index') }}"
               class="p-5 rounded-3xl bg-gradient-to-tr from-emerald-950 via-emerald-800 to-emerald-900 text-white shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between group border border-emerald-700/50">
                <div>
                    <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-md group-hover:scale-105 transition duration-300 shrink-0 border border-emerald-500/50 bg-emerald-950">
                        <img src="{{ asset('images/categories/katalog_all.jpg') }}" alt="Katalog 33 UKM" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-extrabold text-white text-sm mt-4">
                        Katalog Lengkap (33 UKM)
                    </h3>
                    <p class="text-xs text-emerald-200/90 mt-1.5 line-clamp-2 leading-relaxed">
                        Lihat profil lengkap seluruh unit kegiatan mahasiswa Universitas Siliwangi.
                    </p>
                </div>
                <div class="mt-5 pt-3.5 border-t border-white/20 flex items-center justify-between text-xs font-bold text-amber-300">
                    <span>Lihat Seluruhnya</span>
                    <span class="group-hover:translate-x-1 transition font-extrabold">&rarr;</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Section 2: Featured UKMs Grid (Hanya 3 UKM Terverifikasi, Selebihnya Lihat Selengkapnya) -->
<section class="py-20 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/60 px-3.5 py-1 rounded-full border border-emerald-200">
                    Daftar Resmi
                </span>
                <h2 class="text-3xl font-black text-slate-900 mt-2">UKM Terverifikasi Universitas Siliwangi</h2>
                <p class="text-sm text-slate-600 mt-1">Organisasi mahasiswa aktif dengan kepengurusan sah periode 2025/2026.</p>
            </div>
            <a href="{{ route('ukm.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800 transition">
                <span>Lihat Selengkapnya</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredUkms as $ukm)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col group">
                    <!-- Cover Image Banner -->
                    <div class="h-44 relative bg-slate-800 overflow-hidden">
                        <img src="{{ $ukm->cover_url }}" alt="{{ $ukm->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>

                        <!-- Category Tag -->
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-emerald-900 shadow-sm">
                            {{ $ukm->category->name }}
                        </span>

                        <!-- Published Tag -->
                        <span class="absolute top-4 right-4 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white backdrop-blur-md flex items-center gap-1 shadow-sm">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Terverifikasi
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex-1 flex flex-col -mt-8 relative z-10">
                        <!-- Floating Logo Avatar -->
                        <div class="w-16 h-16 rounded-2xl bg-white p-1 border-2 border-white shadow-lg overflow-hidden shrink-0 ring-2 ring-emerald-500/20">
                            <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-full h-full object-cover rounded-xl">
                        </div>

                        <div class="mt-4 flex-1">
                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-700 transition">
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

                        <!-- Card Footer Info -->
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>{{ $ukm->members_count }} Pengurus</span>
                            </div>

                            <a href="{{ route('ukm.show', $ukm->slug) }}" class="inline-flex items-center gap-1 font-bold text-emerald-700 hover:text-emerald-800">
                                <span>Struktur & Profil</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-slate-200">
                    <p class="text-slate-500 font-medium">Belum ada UKM yang dipublikasikan saat ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Tombol Lihat Selengkapnya -->
        <div class="mt-12 text-center">
            <a href="{{ route('ukm.index') }}"
               class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-800 hover:from-emerald-800 hover:to-emerald-900 text-white font-bold text-sm shadow-lg shadow-emerald-900/20 transition transform hover:-translate-y-0.5">
                <span>Lihat Selengkapnya</span>
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- Section 3: Upcoming Events Section -->
@if($upcomingActivities->isNotEmpty())
<section class="py-20 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-700 bg-amber-50 px-3.5 py-1 rounded-full border border-amber-200">
                    Kalender Kampus
                </span>
                <h2 class="text-3xl font-black text-slate-900 mt-2">Agenda Kegiatan UKM Siliwangi</h2>
                <p class="text-sm text-slate-600 mt-1">Dukung dan ikuti berbagai program kerja, turnamen, dan perhelatan mahasiswa.</p>
            </div>
            <a href="{{ route('activities.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800 transition">
                <span>Lihat Seluruh Agenda</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($upcomingActivities as $act)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition group flex flex-col">
                    <div class="h-36 relative overflow-hidden bg-slate-800">
                        <img src="{{ $act->image_url }}" alt="{{ $act->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute bottom-2 left-2 px-2.5 py-1 rounded-lg bg-emerald-950/90 backdrop-blur-md text-[11px] font-bold text-emerald-200 border border-emerald-800">
                            {{ $act->event_date ? $act->event_date->translatedFormat('d M Y') : 'Segera' }}
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wide truncate">
                            {{ $act->ukm->name }}
                        </span>
                        <h4 class="font-bold text-slate-900 text-sm mt-1 line-clamp-2 group-hover:text-emerald-700 transition">
                            {{ $act->title }}
                        </h4>
                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">
                            {{ $act->description ?? 'Kegiatan resmi diselenggarakan oleh unit kegiatan mahasiswa.' }}
                        </p>
                        <div class="mt-4 pt-3 border-t border-slate-200 text-[11px] text-slate-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $act->location ?? 'Kampus Universitas Siliwangi' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- JavaScript for Pure Photo Slider (Background Slides Berputar Otomatis dengan Progress Bar) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.photo-slide');
    const progressBar = document.getElementById('slide-progress-bar');

    if (!slides.length) return;

    let currentSlide = 0;
    const totalSlides = slides.length;
    const slideDuration = 5000; // 5 detik per slide
    const updateInterval = 50;  // 50ms progress step
    let elapsed = 0;
    let timerId = null;

    function goToSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove('opacity-0', 'pointer-events-none');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0', 'pointer-events-none');
            }
        });

        currentSlide = index;
        elapsed = 0;
        if (progressBar) progressBar.style.width = '0%';
    }

    function nextSlide() {
        const next = (currentSlide + 1) % totalSlides;
        goToSlide(next);
    }

    function startTimer() {
        if (timerId) clearInterval(timerId);
        timerId = setInterval(function () {
            elapsed += updateInterval;
            const pct = Math.min(100, (elapsed / slideDuration) * 100);
            if (progressBar) progressBar.style.width = pct + '%';

            if (elapsed >= slideDuration) {
                elapsed = 0;
                if (progressBar) progressBar.style.width = '0%';
                nextSlide();
            }
        }, updateInterval);
    }

    // Start auto slide immediately
    goToSlide(0);
    startTimer();
});
</script>
@endsection
