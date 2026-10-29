@extends('layouts.app')

@section('body')
<div class="min-h-screen flex flex-col bg-slate-50 text-slate-800">
    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs transition duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0 min-w-0">
                    <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" class="w-10 h-10 sm:w-12 sm:h-12 object-contain drop-shadow-sm group-hover:scale-105 transition duration-200 shrink-0">
                    <div class="min-w-0">
                        <span class="text-base sm:text-xl font-extrabold tracking-tight text-emerald-950 block truncate">Universitas Siliwangi</span>
                        <span class="text-[10px] sm:text-xs text-emerald-800 font-semibold flex items-center gap-1.5 truncate">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                            <span class="truncate">Portal Profil & Organisasi UKM</span>
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-5 lg:gap-8 text-sm font-semibold">
                    <a href="{{ route('home') }}" id="nav-link-home"
                       class="relative py-1 transition {{ request()->routeIs('home') ? 'text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-800' }}">
                        <span>Beranda</span>
                        <span id="nav-indicator-home" class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-600 to-amber-500 rounded-full {{ request()->routeIs('home') ? '' : 'hidden' }}"></span>
                    </a>
                    <a href="{{ route('ukm.index') }}" id="nav-link-ukm"
                       class="relative py-1 transition {{ request()->routeIs('ukm.*') ? 'text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-800' }}">
                        <span>UKM</span>
                        @if(request()->routeIs('ukm.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-600 to-amber-500 rounded-full"></span>
                        @endif
                    </a>
                    <!-- Event Kampus (Direct Link, No Popup/Dropdown) -->
                    <a href="{{ route('events.index') }}" id="nav-link-activities"
                       class="relative py-1 transition {{ (request()->routeIs('activities.*') || request()->routeIs('events.*')) ? 'text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-800' }}">
                        <span>Event Kampus</span>
                        @if(request()->routeIs('activities.*') || request()->routeIs('events.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-600 to-amber-500 rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('facilities.index') }}" id="nav-link-facilities"
                       class="relative py-1 transition {{ request()->routeIs('facilities.*') ? 'text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-800' }}">
                        <span>Fasilitas & Sarpras</span>
                        @if(request()->routeIs('facilities.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-600 to-amber-500 rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('oprec.index') }}" id="nav-link-oprec"
                       class="relative py-1 transition {{ request()->routeIs('oprec.*') ? 'text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-800' }}">
                        <span class="inline-flex items-center gap-1.5">
                            <span>Oprec UKM</span>
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        </span>
                        @if(request()->routeIs('oprec.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-600 to-amber-500 rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('home') }}#kontak-layanan" id="nav-link-kontak"
                       class="relative py-1 transition text-slate-600 hover:text-emerald-800">
                        <span>Kontak & Layanan</span>
                        <span id="nav-indicator-kontak" class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-600 to-amber-500 rounded-full hidden"></span>
                    </a>
                </nav>

                <!-- Auth Action Button (Desktop) & Mobile Hamburger Button -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <div class="hidden sm:flex items-center gap-3">
                        @auth
                            @php
                                $dashboardRoute = match(auth()->user()->role) {
                                    'admin' => route('admin.dashboard'),
                                    'dosen' => route('dosen.dashboard'),
                                    default => route('mahasiswa.dashboard'),
                                };
                            @endphp
                            <a href="{{ $dashboardRoute }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white text-xs sm:text-sm font-semibold shadow-md shadow-emerald-950/20 transition">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                <span>Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white text-sm font-bold shadow-md shadow-emerald-900/25 transition transform hover:-translate-y-0.5">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                <span>Masuk Portal</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile Menu Hamburger Button -->
                    <button type="button" id="mobile-menu-btn"
                            class="md:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100 hover:text-emerald-700 border border-slate-200 transition focus:outline-none"
                            aria-label="Buka Menu Navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="hamburger-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="close-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer Menu: Smooth, Elevated & Beautiful -->
            <div id="mobile-menu" class="hidden md:hidden py-3 border-t border-slate-200/80 space-y-1">
                <a href="{{ route('home') }}" id="mobile-nav-link-home" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs font-bold' : 'text-slate-700 hover:bg-slate-50 font-semibold' }}">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('ukm.index') }}" id="mobile-nav-link-ukm" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('ukm.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>UKM</span>
                </a>
                <!-- Mobile Event Link (Direct, No Sub-menu) -->
                <a href="{{ route('events.index') }}" id="mobile-nav-link-events" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ (request()->routeIs('activities.*') || request()->routeIs('events.*')) ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Event Kampus</span>
                </a>
                <a href="{{ route('facilities.index') }}" id="mobile-nav-link-facilities" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('facilities.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Fasilitas & Sarpras</span>
                </a>
                <a href="{{ route('oprec.index') }}" id="mobile-nav-link-oprec" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('oprec.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>Oprec UKM (Pendaftaran Baru)</span>
                </a>
                <a href="{{ route('home') }}#kontak-layanan" id="mobile-nav-link-kontak" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-700 hover:bg-slate-50">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>Kontak & Layanan</span>
                </a>

                <div class="pt-3 border-t border-slate-200">
                    @auth
                        @php
                            $dashboardRoute = match(auth()->user()->role) {
                                'admin' => route('admin.dashboard'),
                                'dosen' => route('dosen.dashboard'),
                                default => route('mahasiswa.dashboard'),
                            };
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-900 text-white text-sm font-bold shadow-md shadow-emerald-950/20">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span>Dashboard ({{ ucfirst(auth()->user()->role) }})</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white text-sm font-bold shadow-md shadow-emerald-900/25">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            <span>Masuk ke Portal UKM</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Public Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Public Footer: Official UNSIL Forest Emerald -->
    <footer id="kontak-layanan" class="scroll-mt-20 bg-gradient-to-b from-[#056839] via-[#045930] to-[#034424] text-white border-t-4 border-amber-400 relative overflow-hidden shadow-2xl">
        <!-- Subtle Ambient Background Glows in Emerald & Warm Gold -->
        <div class="absolute -top-24 right-1/4 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-1/4 w-96 h-96 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-start">
                <!-- Col 1: Brand & Identity -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" class="w-11 h-11 sm:w-12 sm:h-12 object-contain shrink-0 drop-shadow-sm">
                        <div>
                            <span class="text-lg sm:text-xl font-bold text-white tracking-tight block">Universitas Siliwangi</span>
                            <span class="text-xs text-amber-300 font-medium block">Portal Profil & Informasi UKM Kampus</span>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed max-w-md">
                        Pusat direktori profil resmi, struktur organisasi, dan program kerja Unit Kegiatan Mahasiswa (UKM) Universitas Siliwangi.
                    </p>
                </div>

                <!-- Col 2: Kontak & Layanan Kampus -->
                <div class="space-y-2.5 text-xs sm:text-sm text-emerald-100/85">
                    <h3 class="text-xs font-bold text-amber-300 uppercase tracking-wider mb-2 flex items-center gap-2">
                        <span class="w-1.5 h-3 bg-amber-400 rounded-full"></span>
                        Biro Kemahasiswaan & Layanan Kampus
                    </h3>
                    <p class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Gedung Rektorat Lt. 1, Jl. Siliwangi No. 24, Tasikmalaya 46115</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:kemahasiswaan@unsil.ac.id" class="hover:text-amber-200 hover:underline transition">kemahasiswaan@unsil.ac.id</a>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        <a href="https://unsil.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-amber-200 hover:underline transition">unsil.ac.id</a>
                    </p>
                    <p class="flex items-center gap-2.5 pt-1 text-emerald-200/90 text-xs">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Jam Layanan: Senin &ndash; Jumat, 08.00 &ndash; 16.00 WIB</span>
                    </p>
                </div>
            </div>

            <!-- Bottom Sub-Footer -->
            <div class="mt-8 pt-6 border-t border-emerald-800/60 flex items-center justify-center text-center text-xs text-emerald-200/70">
                <p>&copy; {{ date('Y') }} <strong>Universitas Siliwangi</strong>. Seluruh Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Mobile Drawer Toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', function () {
                const isHidden = mobileMenu.classList.contains('hidden');
                if (isHidden) {
                    mobileMenu.classList.remove('hidden');
                    hamburgerIcon?.classList.add('hidden');
                    closeIcon?.classList.remove('hidden');
                } else {
                    mobileMenu.classList.add('hidden');
                    hamburgerIcon?.classList.remove('hidden');
                    closeIcon?.classList.add('hidden');
                }
            });
        }

        // Active State Synchronization between Beranda & Kontak Layanan
        const isHome = {{ request()->routeIs('home') ? 'true' : 'false' }};
        const navLinkHome = document.getElementById('nav-link-home');
        const navIndicatorHome = document.getElementById('nav-indicator-home');
        const navLinkKontak = document.getElementById('nav-link-kontak');
        const navIndicatorKontak = document.getElementById('nav-indicator-kontak');

        const mobileLinkHome = document.getElementById('mobile-nav-link-home');
        const mobileLinkKontak = document.getElementById('mobile-nav-link-kontak');

        function setKontakActive() {
            // Desktop
            if (navLinkHome) {
                navLinkHome.classList.remove('text-emerald-800', 'font-bold');
                navLinkHome.classList.add('text-slate-600');
            }
            if (navIndicatorHome) navIndicatorHome.classList.add('hidden');

            if (navLinkKontak) {
                navLinkKontak.classList.remove('text-slate-600');
                navLinkKontak.classList.add('text-emerald-800', 'font-bold');
            }
            if (navIndicatorKontak) navIndicatorKontak.classList.remove('hidden');

            // Mobile
            if (mobileLinkHome) {
                mobileLinkHome.classList.remove('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200/70', 'shadow-2xs', 'font-bold');
                mobileLinkHome.classList.add('text-slate-700', 'hover:bg-slate-50', 'font-semibold');
            }
            if (mobileLinkKontak) {
                mobileLinkKontak.classList.remove('text-slate-700', 'hover:bg-slate-50', 'font-semibold');
                mobileLinkKontak.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200/70', 'shadow-2xs', 'font-bold');
            }
        }

        function setHomeActive() {
            if (!isHome) return;
            // Desktop
            if (navLinkHome) {
                navLinkHome.classList.remove('text-slate-600');
                navLinkHome.classList.add('text-emerald-800', 'font-bold');
            }
            if (navIndicatorHome) navIndicatorHome.classList.remove('hidden');

            if (navLinkKontak) {
                navLinkKontak.classList.remove('text-emerald-800', 'font-bold');
                navLinkKontak.classList.add('text-slate-600');
            }
            if (navIndicatorKontak) navIndicatorKontak.classList.add('hidden');

            // Mobile
            if (mobileLinkHome) {
                mobileLinkHome.classList.remove('text-slate-700', 'hover:bg-slate-50', 'font-semibold');
                mobileLinkHome.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200/70', 'shadow-2xs', 'font-bold');
            }
            if (mobileLinkKontak) {
                mobileLinkKontak.classList.remove('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200/70', 'shadow-2xs', 'font-bold');
                mobileLinkKontak.classList.add('text-slate-700', 'hover:bg-slate-50', 'font-semibold');
            }
        }

        // Check hash upon page load
        if (window.location.hash === '#kontak-layanan') {
            setKontakActive();
        }

        window.addEventListener('hashchange', function () {
            if (window.location.hash === '#kontak-layanan') {
                setKontakActive();
            } else if (isHome && !window.location.hash) {
                setHomeActive();
            }
        });

        // Click Handler for Kontak & Layanan
        const onKontakClick = function (e) {
            if (isHome) {
                e.preventDefault();
                setKontakActive();
                const section = document.getElementById('kontak-layanan');
                if (section) {
                    section.scrollIntoView({ behavior: 'smooth' });
                    history.pushState(null, null, '#kontak-layanan');
                }
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    hamburgerIcon?.classList.remove('hidden');
                    closeIcon?.classList.add('hidden');
                }
            } else {
                setKontakActive();
            }
        };

        navLinkKontak?.addEventListener('click', onKontakClick);
        mobileLinkKontak?.addEventListener('click', onKontakClick);

        // Click Handler for Beranda
        const onHomeClick = function (e) {
            if (isHome) {
                e.preventDefault();
                setHomeActive();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                history.pushState(null, null, window.location.pathname);
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    hamburgerIcon?.classList.remove('hidden');
                    closeIcon?.classList.add('hidden');
                }
            }
        };

        navLinkHome?.addEventListener('click', onHomeClick);
        mobileLinkHome?.addEventListener('click', onHomeClick);

        // Scroll spy on Home page
        if (isHome) {
            const footerEl = document.getElementById('kontak-layanan');
            if (footerEl) {
                window.addEventListener('scroll', function () {
                    const rect = footerEl.getBoundingClientRect();
                    if (rect.top <= window.innerHeight * 0.65) {
                        setKontakActive();
                    } else if (window.scrollY < 300) {
                        setHomeActive();
                    }
                }, { passive: true });
            }
        }
    });
</script>
@endsection
