@extends('layouts.dashboard')

@section('title', 'Galeri & Dokumentasi Kegiatan Mahasiswa - Panel Pengawasan')
@section('header_title', 'Galeri & Dokumentasi Kegiatan Mahasiswa')

@section('content')
<div class="space-y-6">

    <!-- Flash Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-black text-sm">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-black text-sm">&times;</button>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold space-y-1 shadow-2xs">
            @foreach($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Top Header Banner & Stats -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs relative overflow-hidden">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 relative z-10">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                        Monitoring Dokumentasi Kampus
                    </span>
                    <span class="text-xs text-slate-400">&bull; Seluruh Ormawa</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-1 tracking-tight">
                    Galeri & Dokumentasi Kegiatan Ormawa / UKM
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Pengawasan publikasi program kerja, poster resmi acara, dan berkas dokumentasi foto kegiatan yang diunggah oleh pengurus organisasi mahasiswa di Universitas Siliwangi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.activities.index', ['has_photos' => 'no']) }}"
                   class="px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Filter Belum Unggah Foto</span>
                </a>

                <a href="{{ route('events.index') }}" target="_blank"
                   class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Lihat di Portal Publik</span>
                </a>
            </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mt-6 pt-6 border-t border-slate-100">
            <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Agenda</span>
                    <span class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <p class="text-xl sm:text-2xl font-black text-slate-900 mt-2">{{ number_format($totalActivities) }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Program kerja terdaftar</p>
            </div>

            <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Ada Dokumentasi</span>
                    <span class="w-7 h-7 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-xl sm:text-2xl font-black text-teal-700 mt-2">{{ number_format($activitiesWithPhotos) }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ $totalActivities > 0 ? round(($activitiesWithPhotos / $totalActivities) * 100) : 0 }}% dari seluruh agenda</p>
            </div>

            <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Foto Terunggah</span>
                    <span class="w-7 h-7 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <p class="text-xl sm:text-2xl font-black text-amber-900 mt-2">{{ number_format($totalPhotos) }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Dokumentasi tersimpan</p>
            </div>

            <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">UKM Aktif Foto</span>
                    <span class="w-7 h-7 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                </div>
                <p class="text-xl sm:text-2xl font-black text-indigo-700 mt-2">{{ number_format($activeUkmsWithPhotos) }} / {{ $ukms->count() }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Ormawa mempublikasikan foto</p>
            </div>
        </div>
    </div>

    <!-- Filter & Search Panel -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
        <form method="GET" action="{{ route('admin.activities.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Search Input -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Cari Kegiatan / UKM</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul kegiatan, UKM, lokasi..."
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-xs">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <!-- UKM Filter -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Pilih UKM</label>
                    <select name="ukm_id" class="w-full py-2.5 px-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-xs bg-white">
                        <option value="">-- Semua UKM ({{ $ukms->count() }}) --</option>
                        @foreach($ukms as $u)
                            <option value="{{ $u->id }}" {{ request('ukm_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Kategori Proker</label>
                    <select name="category" class="w-full py-2.5 px-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-xs bg-white">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($categories as $catKey => $catLabel)
                            <option value="{{ $catKey }}" {{ request('category') == $catKey ? 'selected' : '' }}>
                                {{ $catLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Photos Presence Filter -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Status Dokumentasi</label>
                    <select name="has_photos" class="w-full py-2.5 px-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-xs bg-white">
                        <option value="">-- Semua Status Foto --</option>
                        <option value="yes" {{ request('has_photos') === 'yes' ? 'selected' : '' }}>📸 Ada Dokumentasi Foto</option>
                        <option value="no" {{ request('has_photos') === 'no' ? 'selected' : '' }}>⏳ Belum Ada Foto</option>
                    </select>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                <span class="text-slate-500 text-[11px]">
                    Menampilkan <strong>{{ $activities->total() }}</strong> kegiatan yang sesuai
                </span>
                <div class="flex items-center gap-2">
                    @if(request()->hasAny(['search', 'ukm_id', 'category', 'status', 'has_photos']))
                        <a href="{{ route('admin.activities.index') }}"
                           class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold transition">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Activity Cards Grid -->
    @if($activities->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($activities as $act)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col group">
                    <!-- Poster Image Header -->
                    <div class="h-44 relative bg-slate-900 overflow-hidden shrink-0">
                        <img src="{{ $act->image_url }}" alt="{{ $act->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/30"></div>

                        <!-- Top Badges -->
                        <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $act->status_badge['bg'] }} {{ $act->status_badge['text'] }} shadow-xs">
                                {{ $act->status_badge['label'] }}
                            </span>

                            @if($act->photos->count() > 0)
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-600/90 backdrop-blur-md text-white text-[10px] font-extrabold flex items-center gap-1 shadow-xs border border-white/20">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $act->photos->count() }} Dokumentasi</span>
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-lg bg-slate-950/70 text-slate-300 text-[10px] font-medium">
                                    Belum ada foto
                                </span>
                            @endif
                        </div>

                        <!-- Bottom Date & UKM Badge -->
                        <div class="absolute bottom-3 inset-x-3 flex items-end justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[10px] font-black text-amber-300 uppercase tracking-wider block truncate">
                                    {{ $act->ukm?->name ?? 'UKM Universitas' }}
                                </span>
                                <p class="text-xs font-bold text-white flex items-center gap-1 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $act->event_date ? $act->event_date->translatedFormat('d M Y') : 'Jadwal Segera' }}</span>
                                </p>
                            </div>

                            @php $catBadge = $act->category_badge; @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-bold border shrink-0 {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                {{ $catBadge['label'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2" title="{{ $act->title }}">
                                {{ $act->title }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                {{ $act->description ?? 'Tidak ada ringkasan deskripsi kegiatan.' }}
                            </p>
                        </div>

                        <!-- Lokasi & Info Tiket -->
                        <div class="flex items-center justify-between text-xs text-slate-500 pt-3 border-t border-slate-100">
                            <div class="flex items-center gap-1.5 truncate">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="truncate">{{ $act->location ?? 'Kampus Utama' }}</span>
                            </div>
                            <span class="font-bold shrink-0 {{ $act->isPaid() ? 'text-amber-800' : 'text-emerald-700' }}">
                                {{ $act->isPaid() ? $act->formatted_price : 'Free' }}
                            </span>
                        </div>

                        <!-- Documentation Photos Action & Preview Section -->
                        @if($act->photos->count() > 0)
                            <div class="space-y-2 pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-slate-700">Foto Dokumentasi Tersimpan:</span>
                                    <span class="text-emerald-700 font-bold">{{ $act->photos->count() }} Foto</span>
                                </div>

                                <div class="grid grid-cols-4 gap-1.5">
                                    @foreach($act->photos->take(4) as $index => $photo)
                                        <button type="button"
                                                onclick="openAdminLightbox({{ json_encode($act) }}, {{ json_encode($act->photos) }}, {{ $index }})"
                                                class="aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100 relative group/thumb cursor-pointer hover:ring-2 hover:ring-emerald-500 transition">
                                            <img src="{{ $photo->photo_url }}" alt="Dokumentasi" class="w-full h-full object-cover">
                                            @if($index === 3 && $act->photos->count() > 4)
                                                <div class="absolute inset-0 bg-slate-950/70 text-white font-bold text-xs flex items-center justify-center">
                                                    +{{ $act->photos->count() - 4 }}
                                                </div>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <button type="button"
                                            onclick="openAdminLightbox({{ json_encode($act) }}, {{ json_encode($act->photos) }}, 0)"
                                            class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Galeri</span>
                                    </button>

                                    <a href="{{ route('admin.activities.show', $act->id) }}"
                                       class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                                        <span>Inspeksi Detail Unggahan</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @else
                            <!-- Empty Documentation State with Clear Inspection Button -->
                            <div class="space-y-3">
                                <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200 text-center space-y-1">
                                    <div class="flex items-center justify-center gap-1.5 text-amber-800 font-bold text-xs">
                                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        <span>Belum Ada Foto Dokumentasi</span>
                                    </div>
                                    <p class="text-[11px] text-amber-700">Pengurus ormawa belum mengunggah berkas foto.</p>
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-slate-400 font-medium">Monitoring Agenda</span>
                                    <a href="{{ route('admin.activities.show', $act->id) }}"
                                       class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                                        <span>Lihat Detail Unggahan</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $activities->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-xs">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Tidak ada kegiatan yang ditemukan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Silakan sesuaikan kriteria pencarian atau reset filter untuk menampilkan kembali seluruh kegiatan ormawa.
            </p>
            <div class="mt-4">
                <a href="{{ route('admin.activities.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition inline-block">
                    Reset Filter Pencarian
                </a>
            </div>
        </div>
    @endif
</div>

<!-- ========================================================================= -->
<!-- MODAL UNGGAH FOTO DOKUMENTASI UKM (FAST & EASY MULTI-PHOTO UPLOAD)        -->
<!-- ========================================================================= -->
<div id="admin-upload-modal" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
    <div class="relative w-full max-w-2xl bg-white rounded-3xl border border-slate-200 shadow-2xl p-6 sm:p-7 overflow-hidden my-auto">
        <!-- Header Modal -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 uppercase tracking-wider inline-block">
                    Portal Dokumentasi Kampus
                </span>
                <h3 class="text-lg font-extrabold text-slate-900 mt-1">
                    Unggah Foto Dokumentasi Kegiatan UKM
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Foto yang diunggah akan otomatis terhubung ke monitoring kemahasiswaan dan galeri publik.
                </p>
            </div>

            <button type="button" onclick="closeAdminUploadModal()" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Form Upload -->
        <form id="admin-upload-form" method="POST" action="" enctype="multipart/form-data" class="space-y-4 pt-4" onsubmit="return validateUploadForm()">
            @csrf

            <!-- Selection Section: Pick UKM & Activity (shown if opened from Top Banner) -->
            <div id="upload-picker-section" class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Pilih Ormawa / UKM <span class="text-rose-500">*</span>
                    </label>
                    <select id="modal-select-ukm" onchange="onUkmPickerChange(this.value)" class="w-full py-2 px-3 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-medium">
                        <option value="">-- Pilih UKM --</option>
                        @foreach($ukms as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Pilih Agenda / Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <select id="modal-select-activity" onchange="onActivityPickerChange(this.value)" class="w-full py-2 px-3 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-medium">
                        <option value="">-- Pilih Kegiatan --</option>
                    </select>
                </div>
            </div>

            <!-- Pre-Selected Info Box (shown if opened directly from an Activity Card) -->
            <div id="upload-preselected-info" class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200 hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <span id="preselected-ukm-name" class="text-[11px] font-extrabold text-emerald-800 uppercase tracking-wider block">UKM</span>
                        <h4 id="preselected-act-title" class="text-sm font-bold text-slate-900 mt-0.5 leading-snug">Judul Kegiatan</h4>
                    </div>
                    <button type="button" onclick="switchToChangeActivity()" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 underline">
                        Ganti Kegiatan
                    </button>
                </div>
            </div>

            <!-- Drag & Drop Upload Zone -->
            <div>
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Pilih Berkas Foto Dokumentasi <span class="text-rose-500">*</span>
                </label>

                <div id="drag-drop-area"
                     onclick="document.getElementById('modal-photos-input').click()"
                     class="border-2 border-dashed border-slate-300 hover:border-emerald-500 hover:bg-emerald-50/20 rounded-2xl p-6 text-center cursor-pointer transition flex flex-col items-center justify-center space-y-2 group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 group-hover:bg-emerald-200 text-emerald-700 flex items-center justify-center transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-800">
                            Klik di sini untuk memilih foto, atau seret & jatuhkan berkas ke area ini
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Mendukung JPG, PNG, WebP (Bisa pilih hingga 10 foto sekaligus, maks 5MB per berkas)
                        </p>
                    </div>
                </div>

                <input type="file" id="modal-photos-input" name="photos[]" multiple accept="image/jpeg,image/png,image/webp,image/jpg" class="hidden" onchange="handleFileSelect(this)">
            </div>

            <!-- Live Image Previews Grid -->
            <div id="preview-section" class="space-y-1.5 hidden">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-slate-700">Foto Siap Diunggah:</span>
                    <span id="preview-count-label" class="text-emerald-700 font-bold">0 Foto Dipilih</span>
                </div>
                <div id="preview-grid" class="grid grid-cols-4 sm:grid-cols-5 gap-2 max-h-48 overflow-y-auto p-2 bg-slate-50 rounded-2xl border border-slate-200">
                    <!-- Injected via JavaScript -->
                </div>
            </div>

            <!-- Optional Caption -->
            <div>
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Keterangan Tambahan / Catatan Foto (Opsional)
                </label>
                <input type="text" name="caption" placeholder="Contoh: Suasana kejuaraan, foto bersama penerima medali, atau seremoni pembukaan"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
            </div>

            <!-- Footer Actions -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                <button type="button" onclick="closeAdminUploadModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                    Batal
                </button>

                <button type="submit" id="btn-submit-upload"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/30 transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Simpan & Publikasikan Dokumentasi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- LIGHTBOX MODAL VIEWER RESOLUSI PENUH                                      -->
<!-- ========================================================================= -->
<div id="admin-lightbox-modal" class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md hidden flex items-center justify-center p-3 sm:p-6 select-none">
    <div class="relative w-full max-w-5xl h-[92vh] flex flex-col bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-2xl">
        <!-- Lightbox Top Bar -->
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between text-white shrink-0 bg-slate-900/90">
            <div class="min-w-0 pr-4">
                <div class="flex items-center gap-2">
                    <span id="lb-ukm-name" class="text-xs font-black text-amber-400 uppercase tracking-wider truncate">UKM</span>
                    <span class="text-slate-500 text-xs">&bull;</span>
                    <span id="lb-counter" class="text-xs text-slate-300 font-medium">Foto 1 dari 1</span>
                </div>
                <h3 id="lb-activity-title" class="text-sm sm:text-base font-bold text-white truncate mt-0.5">Judul Kegiatan</h3>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <!-- Download Button -->
                <a id="lb-download-btn" href="#" target="_blank" download
                   class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold transition flex items-center gap-1.5 border border-slate-700"
                   title="Unduh Berkas Foto Asli">
                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span class="hidden sm:inline">Unduh Foto</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <!-- Admin Delete Photo Form -->
                    <form id="lb-delete-form" method="POST" action="" onsubmit="return confirm('Hapus foto ini secara permanen dari basis data?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-xl bg-rose-600/80 hover:bg-rose-600 text-white text-xs font-bold transition border border-rose-500/50" title="Hapus Foto (Admin Only)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                @endif

                <!-- Close Button -->
                <button type="button" onclick="closeAdminLightbox()"
                        class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition" title="Tutup (Esc)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Lightbox Main Stage Image Viewer -->
        <div class="flex-1 relative flex items-center justify-center p-4 bg-slate-950 overflow-hidden">
            <!-- Nav Prev -->
            <button type="button" onclick="navigateAdminLightbox(-1)" id="lb-prev-btn"
                    class="absolute left-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white transition border border-slate-700/80 shadow-lg cursor-pointer z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <!-- Main High-Res Image -->
            <img id="lb-main-image" src="" alt="Dokumentasi Resolusi Penuh"
                 class="max-h-full max-w-full object-contain rounded-xl shadow-2xl transition-all duration-200">

            <!-- Nav Next -->
            <button type="button" onclick="navigateAdminLightbox(1)" id="lb-next-btn"
                    class="absolute right-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white transition border border-slate-700/80 shadow-lg cursor-pointer z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        <!-- Lightbox Bottom Caption Bar & Thumbnails Strip -->
        <div class="p-4 border-t border-slate-800 bg-slate-900 shrink-0 space-y-2">
            <p id="lb-caption" class="text-xs text-slate-300 text-center font-medium leading-relaxed italic">
                - Tidak ada keterangan tambahan -
            </p>

            <div id="lb-strip" class="flex items-center justify-center gap-2 overflow-x-auto py-1 max-w-xl mx-auto">
                <!-- Thumbnail Strip Injected via JS -->
            </div>
        </div>
    </div>
</div>

<script>
    // All activities list for the dynamic UKM -> Activity selector
    const allPickerActivities = @json($allActivitiesForPicker);

    let selectedFilesArray = [];
    let currentUploadActivityId = null;

    // --- UPLOAD MODAL CONTROLLERS ---
    function openUploadModalForAnyUkm() {
        currentUploadActivityId = null;
        document.getElementById('upload-picker-section').classList.remove('hidden');
        document.getElementById('upload-preselected-info').classList.add('hidden');
        document.getElementById('modal-select-ukm').value = '';
        document.getElementById('modal-select-activity').innerHTML = '<option value="">-- Pilih UKM Terlebih Dahulu --</option>';
        document.getElementById('admin-upload-form').action = '';

        resetUploadFiles();
        document.getElementById('admin-upload-modal').classList.remove('hidden');
    }

    function openUploadModalForActivity(act, ukmName) {
        currentUploadActivityId = act.id;
        document.getElementById('upload-picker-section').classList.add('hidden');
        document.getElementById('upload-preselected-info').classList.remove('hidden');

        document.getElementById('preselected-ukm-name').textContent = ukmName || act.ukm?.name || 'Ormawa Kampus';
        document.getElementById('preselected-act-title').textContent = act.title;

        document.getElementById('admin-upload-form').action = `/admin/activities/${act.id}/photos`;

        resetUploadFiles();
        document.getElementById('admin-upload-modal').classList.remove('hidden');
    }

    function switchToChangeActivity() {
        document.getElementById('upload-picker-section').classList.remove('hidden');
        document.getElementById('upload-preselected-info').classList.add('hidden');
    }

    function closeAdminUploadModal() {
        document.getElementById('admin-upload-modal').classList.add('hidden');
        resetUploadFiles();
    }

    function onUkmPickerChange(ukmId) {
        const actSelect = document.getElementById('modal-select-activity');
        actSelect.innerHTML = '<option value="">-- Pilih Kegiatan --</option>';

        if (!ukmId) return;

        const filtered = allPickerActivities.filter(a => a.ukm_id == ukmId);
        if (filtered.length === 0) {
            actSelect.innerHTML = '<option value="">(Tidak ada kegiatan terdaftar untuk UKM ini)</option>';
            return;
        }

        filtered.forEach(a => {
            const opt = document.createElement('option');
            opt.value = a.id;
            opt.textContent = `${a.title} (${a.category || 'umum'})`;
            actSelect.appendChild(opt);
        });
    }

    function onActivityPickerChange(actId) {
        currentUploadActivityId = actId;
        if (actId) {
            document.getElementById('admin-upload-form').action = `/admin/activities/${actId}/photos`;
        } else {
            document.getElementById('admin-upload-form').action = '';
        }
    }

    function resetUploadFiles() {
        selectedFilesArray = [];
        const fileInput = document.getElementById('modal-photos-input');
        if (fileInput) fileInput.value = '';
        renderFilePreviews();
    }

    function handleFileSelect(input) {
        if (input.files && input.files.length > 0) {
            Array.from(input.files).forEach(f => {
                if (f.type.startsWith('image/') && selectedFilesArray.length < 10) {
                    selectedFilesArray.push(f);
                }
            });
            syncFilesToInput();
            renderFilePreviews();
        }
    }

    function removeSelectedFile(index) {
        selectedFilesArray.splice(index, 1);
        syncFilesToInput();
        renderFilePreviews();
    }

    function syncFilesToInput() {
        const dt = new DataTransfer();
        selectedFilesArray.forEach(file => dt.items.add(file));
        document.getElementById('modal-photos-input').files = dt.files;
    }

    function renderFilePreviews() {
        const container = document.getElementById('preview-section');
        const grid = document.getElementById('preview-grid');
        const label = document.getElementById('preview-count-label');

        if (selectedFilesArray.length === 0) {
            container.classList.add('hidden');
            grid.innerHTML = '';
            return;
        }

        container.classList.remove('hidden');
        label.textContent = `${selectedFilesArray.length} Foto Dipilih`;
        grid.innerHTML = '';

        selectedFilesArray.forEach((file, idx) => {
            const card = document.createElement('div');
            card.className = 'relative aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100 group';

            const img = document.createElement('img');
            img.className = 'w-full h-full object-cover';
            img.src = URL.createObjectURL(file);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.onclick = (e) => {
                e.stopPropagation();
                removeSelectedFile(idx);
            };
            removeBtn.className = 'absolute top-1 right-1 w-5 h-5 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-bold shadow-sm hover:bg-rose-700 transition cursor-pointer';
            removeBtn.innerHTML = '&times;';

            card.appendChild(img);
            card.appendChild(removeBtn);
            grid.appendChild(card);
        });
    }

    // Drag and Drop Event Handlers
    const dropArea = document.getElementById('drag-drop-area');
    if (dropArea) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropArea.classList.add('border-emerald-500', 'bg-emerald-50/40');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropArea.classList.remove('border-emerald-500', 'bg-emerald-50/40');
            }, false);
        });

        dropArea.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                Array.from(files).forEach(f => {
                    if (f.type.startsWith('image/') && selectedFilesArray.length < 10) {
                        selectedFilesArray.push(f);
                    }
                });
                syncFilesToInput();
                renderFilePreviews();
            }
        }, false);
    }

    function validateUploadForm() {
        const formAction = document.getElementById('admin-upload-form').action;
        if (!formAction || formAction.endsWith('/activities//photos') || !currentUploadActivityId) {
            alert('Silakan tentukan kegiatan / program kerja terlebih dahulu.');
            return false;
        }

        if (selectedFilesArray.length === 0) {
            alert('Silakan pilih minimal satu berkas foto dokumentasi.');
            return false;
        }

        return true;
    }

    // --- LIGHTBOX CONTROLLERS ---
    let currentLbActivity = null;
    let currentLbPhotos = [];
    let currentLbIndex = 0;

    function openAdminLightbox(activity, photos, startIndex = 0) {
        currentLbActivity = activity;
        currentLbPhotos = Array.isArray(photos) ? photos : [];
        currentLbIndex = startIndex;

        if (currentLbPhotos.length === 0) return;

        renderAdminLightbox();
        document.getElementById('admin-lightbox-modal').classList.remove('hidden');
        document.addEventListener('keydown', handleLightboxKeys);
    }

    function closeAdminLightbox() {
        document.getElementById('admin-lightbox-modal').classList.add('hidden');
        document.removeEventListener('keydown', handleLightboxKeys);
    }

    function navigateAdminLightbox(direction) {
        if (currentLbPhotos.length <= 1) return;
        currentLbIndex = (currentLbIndex + direction + currentLbPhotos.length) % currentLbPhotos.length;
        renderAdminLightbox();
    }

    function renderAdminLightbox() {
        const photo = currentLbPhotos[currentLbIndex];
        if (!photo) return;

        const photoUrl = photo.photo_path.startsWith('http') ? photo.photo_path : `/storage/${photo.photo_path}`;

        document.getElementById('lb-main-image').src = photoUrl;
        document.getElementById('lb-ukm-name').textContent = currentLbActivity?.ukm?.name || 'Ormawa Kampus';
        document.getElementById('lb-activity-title').textContent = currentLbActivity?.title || 'Kegiatan';
        document.getElementById('lb-counter').textContent = `Foto ${currentLbIndex + 1} dari ${currentLbPhotos.length}`;
        document.getElementById('lb-caption').textContent = photo.caption ? `"${photo.caption}"` : '- Dokumentasi Resmi Acara -';

        // Update download button
        const downloadBtn = document.getElementById('lb-download-btn');
        downloadBtn.href = `/admin/activities/photos/${photo.id}/download`;

        // Update delete form if admin
        const deleteForm = document.getElementById('lb-delete-form');
        if (deleteForm && currentLbActivity) {
            deleteForm.action = `/admin/activities/${currentLbActivity.id}/photos/${photo.id}`;
        }

        // Toggle nav buttons visibility if only 1 photo
        const prevBtn = document.getElementById('lb-prev-btn');
        const nextBtn = document.getElementById('lb-next-btn');
        if (currentLbPhotos.length <= 1) {
            prevBtn.classList.add('hidden');
            nextBtn.classList.add('hidden');
        } else {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.remove('hidden');
        }

        // Render mini-strip
        const strip = document.getElementById('lb-strip');
        strip.innerHTML = '';
        currentLbPhotos.forEach((p, idx) => {
            const pUrl = p.photo_path.startsWith('http') ? p.photo_path : `/storage/${p.photo_path}`;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.onclick = () => {
                currentLbIndex = idx;
                renderAdminLightbox();
            };
            btn.className = `w-10 h-10 rounded-lg overflow-hidden shrink-0 border-2 transition ${idx === currentLbIndex ? 'border-emerald-400 ring-2 ring-emerald-400/40 opacity-100 scale-105' : 'border-slate-700 opacity-50 hover:opacity-100'}`;
            btn.innerHTML = `<img src="${pUrl}" class="w-full h-full object-cover">`;
            strip.appendChild(btn);
        });
    }

    function handleLightboxKeys(e) {
        if (e.key === 'Escape') {
            closeAdminLightbox();
        } else if (e.key === 'ArrowLeft') {
            navigateAdminLightbox(-1);
        } else if (e.key === 'ArrowRight') {
            navigateAdminLightbox(1);
        }
    }
</script>
@endsection
