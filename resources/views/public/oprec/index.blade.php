@extends('layouts.public')

@section('title', 'Pusat Open Recruitment UKM - Universitas Siliwangi')

@section('content')
<div class="pb-24">

    <!-- Hero Banner: Luas, Elegan, dan Nyaman -->
    <section class="relative bg-gradient-to-br from-[#022815] via-[#033c20] to-[#022815] pt-16 sm:pt-20 pb-20 sm:pb-24 text-white overflow-hidden border-b border-emerald-900/50">
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none"></div>
        <div class="absolute -right-24 -bottom-24 w-96 h-96 bg-amber-400/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-24 -top-24 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-400/20 text-amber-300 border border-amber-300/30 mb-5 backdrop-blur-xs">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                Portal Rekrutmen Terpadu Ormawa
            </span>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white max-w-4xl mx-auto leading-tight">
                Temukan Minat, Bakat, & Organisasi Terbaikmu
            </h1>
            <p class="text-sm sm:text-base text-emerald-100/90 mt-4 sm:mt-5 max-w-2xl mx-auto leading-relaxed">
                Pendaftaran Unit Kegiatan Mahasiswa (UKM) Universitas Siliwangi kini terpusat dan transparan. Daftarkan dirimu dan pantau proses seleksinya secara langsung.
            </p>

            <!-- Search Status Pill / Box -->
            <div class="mt-8 sm:mt-10 max-w-xl mx-auto bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 shadow-xl">
                <form action="{{ route('oprec.check-status') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-2">
                    <div class="relative w-full">
                        <input type="text" name="nim" required placeholder="Sudah mendaftar? Masukkan NIM Anda untuk cek status..."
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white text-slate-800 text-xs sm:text-sm font-semibold placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-amber-400 shadow-inner">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 text-xs sm:text-sm font-extrabold shadow-md transition shrink-0 flex items-center justify-center gap-1.5 cursor-pointer">
                        <span>Cek Status</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Main Content Section: Luas, Lega, Tidak Mepet -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 sm:-mt-12 relative z-20 space-y-8 sm:space-y-10">

        <!-- Stats Overview Cards: Lega dengan Padding Penuh dan Shadow Elegan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-lg shadow-slate-900/5 hover:shadow-xl transition flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center font-bold text-xl shrink-0 shadow-xs">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">UKM Membuka Pendaftaran</span>
                    <span class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 block">{{ $stats['total_open'] }} Ormawa</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-lg shadow-slate-900/5 hover:shadow-xl transition flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center font-bold text-xl shrink-0 shadow-xs">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Mahasiswa Mendaftar</span>
                    <span class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 block">{{ number_format($stats['total_applicants']) }} Berkas</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-lg shadow-slate-900/5 hover:shadow-xl transition flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-700 border border-teal-200/80 flex items-center justify-center font-bold text-xl shrink-0 shadow-xs">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Kader Baru Diterima</span>
                    <span class="text-2xl sm:text-3xl font-black text-teal-700 mt-1 block">{{ number_format($stats['total_accepted']) }} Mahasiswa</span>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar: 2 Baris Nyaman, Wrap Alami, Bebas Terpotong -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 lg:p-7 shadow-xs space-y-5">
            <!-- Baris 1: Pencarian & Info Status -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                <form action="{{ route('oprec.index') }}" method="GET" class="w-full md:max-w-lg relative flex items-center">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="absolute left-4 pointer-events-none text-emerald-600">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama UKM atau tema pendaftaran..."
                           class="w-full pl-11 sm:pl-12 pr-24 sm:pr-28 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                    <div class="absolute right-2 flex items-center gap-1.5">
                        @if(request('q'))
                            <a href="{{ route('oprec.index', request()->except('q')) }}" class="px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold transition" title="Hapus Pencarian">
                                &times;
                            </a>
                        @endif
                        <button type="submit" class="px-4 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-xs transition">
                            Cari
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-3">
                    <div class="text-xs font-semibold text-slate-600 bg-slate-50 px-4 py-2.5 rounded-2xl border border-slate-200/80 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                        <span>Menampilkan <strong>{{ $recruitingUkms->total() }}</strong> UKM Buka Pendaftaran</span>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Chips Kategori (Wrap Nyaman, Tidak Pernah Terpotong / Lepas Scrollbar) -->
            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('oprec.index', request()->only('q')) }}"
                   class="px-4 py-2.5 rounded-xl font-bold transition text-xs {{ !request('kategori') ? 'bg-emerald-700 text-white shadow-md shadow-emerald-700/20' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 font-medium' }}">
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('oprec.index', array_merge(request()->query(), ['kategori' => $cat->slug])) }}"
                       class="px-4 py-2.5 rounded-xl transition text-xs {{ request('kategori') === $cat->slug ? 'bg-emerald-700 text-white font-bold shadow-md shadow-emerald-700/20' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 font-medium' }}">
                        {{ $cat->name }} <span class="opacity-75">({{ $cat->ukms_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- UKM Oprec Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($recruitingUkms as $ukm)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Header Banner & Category -->
                        <div class="p-6 pb-5 border-b border-slate-100 relative bg-gradient-to-br from-slate-50 to-white">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-200 shadow-2xs">
                                    {{ $ukm->category->name }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-950 border border-amber-300 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Buka Pendaftaran
                                </span>
                            </div>

                            <div class="flex items-center gap-4">
                                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-slate-100 shadow-sm shrink-0">
                                <div class="min-w-0">
                                    <h3 class="font-extrabold text-slate-900 text-base group-hover:text-emerald-800 transition leading-snug line-clamp-1" title="{{ $ukm->name }}">
                                        {{ $ukm->name }}
                                    </h3>
                                    <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">
                                        {{ $ukm->slogan ?: $ukm->short_description }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Body Content -->
                        <div class="p-6 space-y-4 text-xs">
                            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-1.5">
                                <span class="text-[10px] font-bold text-amber-900 uppercase tracking-wider block">Tema Rekrutmen:</span>
                                <p class="font-extrabold text-slate-900 text-xs sm:text-sm">
                                    {{ $ukm->recruitment_title ?: 'Open Recruitment Anggota Baru' }}
                                </p>
                                @if($ukm->recruitment_end_date)
                                    <p class="text-xs text-slate-600 flex items-center gap-1.5 pt-1">
                                        <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Batas Pendaftaran: <strong>{{ $ukm->recruitment_end_date->translatedFormat('d M Y') }}</strong></span>
                                    </p>
                                @endif
                            </div>

                            @if($ukm->recruitment_requirements)
                                <div class="space-y-1">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Persyaratan Singkat:</span>
                                    <p class="text-slate-600 line-clamp-2 leading-relaxed">
                                        {{ $ukm->recruitment_requirements }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Action -->
                    <div class="p-6 pt-0 border-t border-slate-100 flex items-center justify-between gap-3 mt-4">
                        <span class="text-xs text-slate-500 font-medium">
                            <strong>{{ $ukm->applicants_count ?? 0 }}</strong> Mahasiswa Mendaftar
                        </span>
                        <a href="{{ route('oprec.show', $ukm->slug) }}"
                           class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-sm shadow-emerald-700/20 flex items-center gap-2">
                            <span>Daftar Sekarang</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200 p-8 space-y-3">
                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Belum Ada UKM yang Membuka Rekrutmen</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Saat ini belum ada gelombang rekrutmen terbuka untuk kategori yang Anda pilih. Silakan cek kembali secara berkala atau pantau informasi resmi kampus.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $recruitingUkms->links() }}
        </div>

    </div>
</div>
@endsection
