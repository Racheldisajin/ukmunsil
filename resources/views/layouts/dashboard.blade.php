@extends('layouts.app')

@section('body')
@php
    $sidebarRoleDetails = auth()->user()->getStudentRoleDetails();
    $portalBadgeText = match ($sidebarRoleDetails['type'] ?? auth()->user()->role) {
        'admin' => 'Admin Kemahasiswaan',
        'operator' => 'Operator Kemahasiswaan',
        'bendahara_univ' => 'Bendahara Universitas',
        'katim_kemahasiswaan' => 'Katim Kemahasiswaan',
        'wr_3' => 'Wakil Rektor III',
        'dosen', 'pembina' => 'Dosen Pembimbing',
        default => 'Mahasiswa',
    };
@endphp

<div x-data="{
        sidebarCollapsed: false,
        mobileOpen: false,
        notifOpen: false,
        init() {
            try {
                this.sidebarCollapsed = localStorage.getItem('unsil_sidebar_collapsed') === '1';
            } catch (e) {}
            this.$watch('mobileOpen', val => {
                document.body.classList.toggle('overflow-hidden', val);
            });
        },
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            try {
                localStorage.setItem('unsil_sidebar_collapsed', this.sidebarCollapsed ? '1' : '0');
            } catch (e) {}
        }
     }"
     @keydown.escape.window="mobileOpen = false; notifOpen = false"
     class="min-h-screen flex bg-[#f7faf8] relative">

    <!-- Mobile Off-Canvas Sidebar Backdrop -->
    <div x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition-opacity ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileOpen = false"
         class="fixed inset-0 bg-slate-950/55 backdrop-blur-xs z-40 lg:hidden"
         aria-hidden="true"></div>

    <!-- Mobile Off-Canvas Sidebar Drawer -->
    <aside id="mobile-sidebar-drawer"
           x-show="mobileOpen"
           x-cloak
           x-transition:enter="transition-transform ease-out duration-250"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition-transform ease-in duration-200"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           aria-label="Navigasi Portal Mobile"
           class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white text-slate-700 z-50 flex flex-col border-r border-slate-200 shadow-2xl lg:hidden">
        <!-- Mobile Drawer Header -->
        <div class="h-16 sm:h-20 flex items-center justify-between px-5 border-b border-slate-200/80 gap-3 bg-white shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" width="36" height="36" class="w-9 h-9 object-contain shrink-0">
                <div class="min-w-0">
                    <span class="font-extrabold text-slate-900 text-xs tracking-tight block truncate">Universitas Siliwangi</span>
                    <span class="text-[10px] text-emerald-800 font-bold uppercase tracking-wider block truncate">
                        Portal {{ $portalBadgeText }}
                    </span>
                </div>
            </div>
            <button type="button" @click="mobileOpen = false" class="p-2 min-w-[40px] min-h-[40px] rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition flex items-center justify-center" aria-label="Tutup Menu Navigasi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <x-sidebar-profile-card :user="auth()->user()" :roleDetails="$sidebarRoleDetails" :compact="true" />

        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto text-xs font-semibold" aria-label="Menu Utama Mobile">
            @include('layouts.partials.dashboard-nav', ['collapsible' => false])
        </nav>
    </aside>

    <!-- Desktop Collapsible Sidebar -->
    <aside :class="sidebarCollapsed ? 'w-[78px]' : 'w-[272px]'"
           aria-label="Navigasi Portal Desktop"
           class="bg-white text-slate-700 hidden lg:flex flex-col shrink-0 border-r border-slate-200/90 shadow-xs sticky top-0 h-screen z-20 transition-[width] duration-200 ease-out">
        <!-- Brand Header + Collapse Control -->
        <div :class="sidebarCollapsed ? 'px-3 justify-center' : 'px-5 justify-between'"
             class="h-20 flex items-center border-b border-slate-200/80 gap-2.5 bg-white shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 group" x-show="!sidebarCollapsed" x-cloak>
                <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" width="38" height="38" class="w-9 h-9 object-contain shrink-0 transition-transform duration-200 group-hover:scale-105">
                <div class="min-w-0">
                    <span class="font-extrabold text-slate-900 text-sm tracking-tight group-hover:text-emerald-800 transition block truncate">
                        Universitas Siliwangi
                    </span>
                    <span class="text-[10px] text-emerald-800 font-bold uppercase tracking-wider block truncate">
                        Portal {{ $portalBadgeText }}
                    </span>
                </div>
            </a>

            <button type="button"
                    @click="toggleSidebar()"
                    :aria-label="sidebarCollapsed ? 'Perluas Sidebar Navigasi' : 'Perkecil Sidebar Navigasi'"
                    :title="sidebarCollapsed ? 'Perluas Sidebar' : 'Perkecil Sidebar'"
                    class="w-9 h-9 rounded-xl border border-slate-200/80 bg-slate-50 hover:bg-emerald-50 text-slate-500 hover:text-emerald-800 flex items-center justify-center transition shrink-0">
                <svg class="w-4 h-4 transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <x-sidebar-profile-card :user="auth()->user()" :roleDetails="$sidebarRoleDetails" :collapsible="true" />

        <nav class="flex-1 px-2.5 py-2 space-y-1 overflow-y-auto text-xs font-semibold" aria-label="Menu Utama Desktop">
            @include('layouts.partials.dashboard-nav', ['collapsible' => true])
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 sm:h-20 bg-white/95 backdrop-blur-sm border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <button type="button"
                        @click="mobileOpen = true"
                        :aria-expanded="mobileOpen.toString()"
                        aria-controls="mobile-sidebar-drawer"
                        class="lg:hidden inline-flex items-center gap-1.5 px-2.5 py-2 min-h-[44px] rounded-xl text-slate-700 hover:bg-slate-100 hover:text-emerald-800 border border-slate-200 transition shrink-0"
                        aria-label="Buka Menu Navigasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="text-xs font-bold">Menu</span>
                </button>

                <h1 class="text-sm sm:text-base lg:text-lg font-extrabold text-slate-900 tracking-tight truncate min-w-0">
                    @yield('header_title', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @php
                    $unreadCount = auth()->user()->unreadNotificationsCount();
                    $topNotifications = auth()->user()->appNotifications()->take(5)->get();
                @endphp
                <div class="relative" @click.outside="notifOpen = false">
                    <button type="button"
                            @click="notifOpen = !notifOpen"
                            :aria-expanded="notifOpen.toString()"
                            class="relative p-2.5 min-w-[44px] min-h-[44px] rounded-xl text-slate-600 hover:text-emerald-800 hover:bg-emerald-50/70 border border-slate-200 transition flex items-center justify-center"
                            aria-label="Notifikasi Sistem">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-rose-600 text-white text-[10px] font-black flex items-center justify-center ring-2 ring-white tabular-nums-kpi">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Notification Dropdown -->
                    <div x-show="notifOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-slate-200 shadow-2xl z-50 overflow-hidden origin-top-right">
                        <div class="p-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-2 font-bold text-xs text-slate-900">
                                <span>Notifikasi Sistem</span>
                                @if($unreadCount > 0)
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-rose-100 text-rose-800">{{ $unreadCount }} baru</span>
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
                                <div class="p-3.5 transition {{ ! $topNotif->is_read ? 'bg-emerald-50/45' : 'hover:bg-slate-50' }}">
                                    <div class="min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-bold text-slate-900 text-xs truncate {{ ! $topNotif->is_read ? 'text-emerald-950 font-black' : '' }}">{{ $topNotif->title }}</p>
                                            @if(! $topNotif->is_read)
                                                <span class="px-1.5 py-0.5 rounded-md text-[9px] font-black bg-emerald-700 text-white uppercase tracking-wider shrink-0">
                                                    Baru
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-slate-600 mt-1 line-clamp-2 leading-relaxed">{{ $topNotif->message }}</p>
                                        <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400">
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
                            @empty
                                <div class="p-7 text-center text-slate-500 text-xs space-y-1">
                                    <p class="font-bold text-slate-700">Kotak masuk notifikasi kosong</p>
                                    <p class="text-[11px] text-slate-400">Pembaruan status pengajuan, SIK, dan laporan akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="p-2.5 bg-slate-50 border-t border-slate-200 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-emerald-800 hover:text-emerald-950 hover:underline">
                                Lihat Semua Notifikasi &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Web Portal Link -->
                <a href="{{ route('home') }}" class="px-3 sm:px-4 py-2 min-h-[44px] rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-emerald-50/70 hover:text-emerald-900 hover:border-emerald-200 transition inline-flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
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
@endsection
