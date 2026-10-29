@extends('layouts.dashboard')

@section('title', 'Detail Unggahan & Dokumentasi: ' . $activity->title)
@section('header_title', 'Inspeksi Berkas & Dokumentasi Ormawa')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">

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

    <!-- Top Navigation Bar & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('admin.activities.index') }}" class="hover:text-emerald-700 transition flex items-center gap-1 font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Monitoring Dokumentasi</span>
            </a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-bold text-slate-800 truncate max-w-xs sm:max-w-md">Detail Unggahan #{{ $activity->id }}</span>
        </nav>

        <div class="flex items-center gap-2">
            @if($activity->photos->isEmpty() && $activity->ukm?->leader_id)
                <form action="{{ route('admin.activities.remind', $activity->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-300 rounded-xl transition shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span>Ingatkan UKM Unggah Foto</span>
                    </button>
                </form>
            @endif

            <a href="{{ route('ukm.show', $activity->ukm->slug) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Buka Profil Publik UKM</span>
            </a>

            <a href="{{ route('admin.activities.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Header Activity Profile Banner -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs relative overflow-hidden">
        <div class="flex flex-col lg:flex-row items-start justify-between gap-6 relative z-10">
            <div class="flex items-start gap-4 flex-1">
                <img src="{{ $activity->ukm->logo_url }}" alt="{{ $activity->ukm->name }}"
                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-slate-200 shrink-0 shadow-xs">
                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $activity->ukm->name }}
                        </span>
                        @php $catBadge = $activity->category_badge; @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                            {{ $catBadge['label'] }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-bold {{ $activity->status_badge['bg'] }} {{ $activity->status_badge['text'] }}">
                            {{ $activity->status_badge['label'] }}
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 leading-snug">
                        {{ $activity->title }}
                    </h1>

                    <p class="text-xs text-slate-500 flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span>Ketua Ormawa: <strong class="text-slate-800">{{ $activity->ukm->leader?->name ?? 'Belum terdaftar' }}</strong></span>
                        @if($activity->ukm->leader?->email)
                            <span>&bull; {{ $activity->ukm->leader->email }}</span>
                        @endif
                        <span>&bull; Terdaftar: {{ $activity->created_at->format('d M Y, H:i') }}</span>
                    </p>
                </div>
            </div>

            <!-- Upload More Photos Shortcut -->
            <button type="button" onclick="document.getElementById('upload-modal-show-page').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-2 shadow-sm shadow-emerald-600/30 cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Tambah Foto Dokumentasi</span>
            </button>
        </div>

        <!-- 3 Pilar Ringkasan Berkas yang Diunggah -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-100">
            <!-- Pilar 1: Poster Kegiatan -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Poster Resmi Acara</span>
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <p class="text-base font-extrabold text-slate-900 mt-2">
                    {{ $activity->image ? 'Berkas Kustom Diunggah' : 'Banner Visual Default' }}
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">Tampil pada banner kartu & portal publik</p>
            </div>

            <!-- Pilar 2: Galeri Foto Dokumentasi -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Galeri Foto Kegiatan</span>
                    <span class="w-6 h-6 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </span>
                </div>
                <p class="text-base font-extrabold {{ $activity->photos->count() > 0 ? 'text-teal-700' : 'text-amber-700' }} mt-2">
                    {{ $activity->photos->count() }} Foto Dokumentasi
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    {{ $activity->photos->count() > 0 ? 'Diunggah & diverifikasi oleh pengurus' : 'Menunggu pengunggahan oleh UKM' }}
                </p>
            </div>

            <!-- Pilar 3: Proposal Dana & LPJ -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Usulan Anggaran / LPJ</span>
                    <span class="w-6 h-6 rounded-lg bg-indigo-100 text-indigo-800 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                </div>
                <p class="text-base font-extrabold text-slate-900 mt-2">
                    @if($activity->latestFundingProposal)
                        Rp {{ number_format($activity->latestFundingProposal->amount_requested, 0, ',', '.') }}
                    @else
                        Dana Mandiri / Internal
                    @endif
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    @if($activity->latestFundingProposal)
                        {{ $activity->latestFundingProposal->status_badge['label'] ?? 'Proposal Terdaftar' }}
                    @else
                        Tanpa permohonan dana kampus
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content 2-Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column (2 Cols): Seluruh Foto Dokumentasi & Galeri -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Card: Foto-Foto Dokumentasi yang Diunggah UKM -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Seluruh Foto Dokumentasi yang Diunggah</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Menampilkan seluruh dokumentasi riil kegiatan yang diarsipkan oleh ormawa {{ $activity->ukm->name }}.
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $activity->photos->count() > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                        {{ $activity->photos->count() }} Berkas Foto Tersimpan
                    </span>
                </div>

                @if($activity->photos->count() > 0)
                    <!-- Photo Grid with Detailed Caption & Metadata -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($activity->photos as $idx => $photo)
                            <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-emerald-400 transition group">
                                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                                    <img src="{{ $photo->photo_url }}" alt="Dokumentasi {{ $idx + 1 }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-black/20"></div>

                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-lg bg-black/60 backdrop-blur-md text-white text-[10px] font-mono font-bold">
                                        Foto #{{ $idx + 1 }}
                                    </span>

                                    <!-- Quick Zoom Button -->
                                    <button type="button" onclick="openLightboxFromIndex({{ $idx }})"
                                            class="absolute bottom-2 right-2 p-1.5 rounded-lg bg-white/90 hover:bg-white text-slate-800 text-xs font-bold transition shadow-xs flex items-center gap-1 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        <span>Perbesar</span>
                                    </button>
                                </div>

                                <div class="p-3.5 space-y-2 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800 leading-snug">
                                            {{ $photo->caption ? $photo->caption : 'Dokumentasi Resmi Kegiatan ' . $activity->ukm->name }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 mt-1">
                                            Waktu unggah: {{ $photo->created_at ? $photo->created_at->translatedFormat('d M Y, H:i') : 'Tersimpan di sistem' }}
                                        </p>
                                    </div>

                                    <div class="pt-2 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                        @if($photo->photo_path && !str_starts_with($photo->photo_path, 'http'))
                                            <a href="{{ route('admin.activities.photos.download', $photo->id) }}"
                                               class="font-bold text-emerald-700 hover:text-emerald-900 transition flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Unduh Asli</span>
                                            </a>
                                        @else
                                            <span class="text-[10px] text-slate-400 italic">Penyimpanan Cloud</span>
                                        @endif

                                        @if(auth()->user()->isAdmin())
                                            <form action="{{ route('admin.activities.photos.destroy', [$activity->id, $photo->id]) }}" method="POST"
                                                  onsubmit="return confirm('Hapus foto ini dari dokumentasi kegiatan?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs transition" title="Hapus Foto">
                                                    Hapus Foto
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State with Clear Reminder Action -->
                    <div class="py-12 px-6 rounded-2xl bg-amber-50/50 border border-dashed border-amber-300 text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-amber-900">Belum Ada Foto Dokumentasi yang Diunggah</h3>
                            <p class="text-xs text-amber-700 mt-1 max-w-md mx-auto leading-relaxed">
                                Pengurus {{ $activity->ukm->name }} belum mengirimkan foto dokumentasi untuk kegiatan ini. Anda dapat mengirimkan notifikasi pengingat resmi ke pengurus ormawa.
                            </p>
                        </div>

                        @if($activity->ukm?->leader_id)
                            <form action="{{ route('admin.activities.remind', $activity->id) }}" method="POST" class="inline-block mt-2">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white font-bold text-xs transition shadow-xs flex items-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    <span>Kirim Pengingat Unggah Dokumentasi ke Ketua UKM</span>
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Card: Deskripsi & Informasi Program Kerja -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Deskripsi & Uraian Kegiatan</span>
                </h3>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs sm:text-sm text-slate-700 leading-relaxed space-y-2 whitespace-pre-line">
                    {{ $activity->description ?? 'Tidak ada uraian deskripsi tambahan yang dicantumkan oleh pengurus ormawa.' }}
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Waktu Pelaksanaan</span>
                        <span class="font-extrabold text-slate-900 mt-0.5 block">
                            {{ $activity->event_date ? $activity->event_date->translatedFormat('l, d F Y') : 'Jadwal Segera' }}
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Lokasi / Tempat</span>
                        <span class="font-extrabold text-slate-900 mt-0.5 block truncate" title="{{ $activity->location }}">
                            {{ $activity->location ?? 'Kampus Utama Universitas Siliwangi' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column (1 Col): Poster & Berkas Terkait -->
        <div class="space-y-6">

            <!-- Card: Poster Resmi Kegiatan yang Diunggah -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Poster / Banner Acara</span>
                    </h3>
                    <span class="text-[11px] font-bold {{ $activity->image ? 'text-emerald-700' : 'text-slate-400' }}">
                        {{ $activity->image ? 'File Kustom' : 'Default' }}
                    </span>
                </div>

                <div class="aspect-4/3 rounded-2xl overflow-hidden bg-slate-900 relative group border border-slate-200">
                    <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                    <div class="absolute bottom-3 inset-x-3 flex items-center justify-between">
                        <a href="{{ $activity->image_url }}" target="_blank"
                           class="px-3 py-1.5 rounded-xl bg-white/90 hover:bg-white text-slate-800 text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Buka Ukuran Penuh</span>
                        </a>
                    </div>
                </div>

                <div class="text-xs text-slate-500 space-y-1 pt-1">
                    <div class="flex items-center justify-between">
                        <span>Biaya / HTM:</span>
                        <strong class="{{ $activity->isPaid() ? 'text-amber-800' : 'text-emerald-700' }}">
                            {{ $activity->isPaid() ? $activity->formatted_price : 'Gratis (Free Entry)' }}
                        </strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Periode Akademik:</span>
                        <strong class="text-slate-700">{{ $activity->period?->name ?? 'Aktif' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Card: Keterkaitan Proposal Dana RAB & LPJ -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Keterkaitan Proposal & LPJ</span>
                    </h3>
                </div>

                @if($activity->latestFundingProposal)
                    @php $prop = $activity->latestFundingProposal; @endphp
                    <div class="space-y-3 text-xs">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Judul Usulan RAB:</span>
                            <h4 class="font-extrabold text-slate-900 mt-0.5 leading-snug">{{ $prop->title }}</h4>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Nominal Diajukan:</span>
                                <strong class="text-slate-900">Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}</strong>
                            </div>
                            @if($prop->amount_approved)
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Nominal Disetujui:</span>
                                    <strong class="text-emerald-700">Rp {{ number_format($prop->amount_approved, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                            @if($prop->realized_amount)
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Realisasi LPJ:</span>
                                    <strong class="text-indigo-700">Rp {{ number_format($prop->realized_amount, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status Proposal:</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $prop->status_badge['bg'] }} {{ $prop->status_badge['text'] }} {{ $prop->status_badge['border'] }}">
                                {{ $prop->status_badge['label'] }}
                            </span>
                        </div>

                        <div class="pt-2 border-t border-slate-100 space-y-1.5">
                            @if($prop->proposal_file_url)
                                <a href="{{ $prop->proposal_file_url }}" target="_blank"
                                   class="w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition flex items-center justify-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Unduh Berkas Proposal & RAB</span>
                                </a>
                            @endif

                            @if($prop->lpj_file_url)
                                <a href="{{ $prop->lpj_file_url }}" target="_blank"
                                   class="w-full py-2 px-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-xs font-bold transition flex items-center justify-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Unduh Berkas LPJ Selesai</span>
                                </a>
                            @endif

                            <a href="{{ route('admin.funding.index', ['search' => $prop->title]) }}"
                               class="text-xs text-center block text-emerald-700 hover:text-emerald-900 font-bold pt-1">
                                Buka Rekap Usulan di Modul Keuangan &rarr;
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center text-xs text-slate-500 space-y-1">
                        <p class="font-bold text-slate-700">Didanai Mandiri / Kas Ormawa</p>
                        <p class="text-[11px] text-slate-400">Kegiatan ini diselenggarakan tanpa pengajuan dana bantuan universitas.</p>
                    </div>
                @endif
            </div>

            <!-- Card: Data Narahubung Ormawa -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Pengurus Penanggung Jawab</span>
                </h3>

                <div class="text-xs space-y-2">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Ketua UKM:</span>
                        <strong class="text-slate-800 text-sm">{{ $activity->ukm->leader?->name ?? 'Belum ditentukan' }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">NIM:</span>
                        <span class="text-slate-700 font-mono">{{ $activity->ukm->leader?->nip_nim ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Email Narahubung:</span>
                        <span class="text-slate-700">{{ $activity->ukm->leader?->email ?? $activity->ukm->email ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Sekretariat UKM:</span>
                        <span class="text-slate-700">{{ $activity->ukm->room_location ?? 'Gedung PKM' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL TAMBAH FOTO DOKUMENTASI (CADANGAN)                                 -->
<!-- ========================================================================= -->
<div id="upload-modal-show-page" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
    <div class="relative w-full max-w-xl bg-white rounded-3xl border border-slate-200 shadow-2xl p-6 overflow-hidden my-auto">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Tambah Foto Dokumentasi Kegiatan</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $activity->title }} ({{ $activity->ukm->name }})</p>
            </div>
            <button type="button" onclick="document.getElementById('upload-modal-show-page').classList.add('hidden')" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.activities.photos.store', $activity->id) }}" enctype="multipart/form-data" class="space-y-4 pt-4">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Pilih Berkas Foto</label>
                <input type="file" name="photos[]" multiple accept="image/*" required
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                <p class="text-[10px] text-slate-400 mt-1">Maksimal 10 foto (JPG, PNG, WebP), maksimal 5MB per file.</p>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan / Caption (Opsional)</label>
                <input type="text" name="caption" placeholder="Contoh: Suasana kejuaraan atau penyerahan piala"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('upload-modal-show-page').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition">
                    Simpan Foto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- LIGHTBOX MODAL RESOLUSI PENUH                                             -->
<!-- ========================================================================= -->
<div id="show-lightbox-modal" class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md hidden flex items-center justify-center p-3 sm:p-6 select-none">
    <div class="relative w-full max-w-5xl h-[90vh] flex flex-col bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-2xl">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between text-white shrink-0 bg-slate-900/90">
            <div>
                <span id="slb-counter" class="text-xs text-slate-400 font-medium">Foto 1 dari 1</span>
                <h3 class="text-sm font-bold text-white truncate">{{ $activity->title }}</h3>
            </div>
            <button type="button" onclick="closeShowLightbox()" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="flex-1 relative flex items-center justify-center p-4 bg-slate-950 overflow-hidden">
            <button type="button" onclick="navShowLightbox(-1)" id="slb-prev-btn"
                    class="absolute left-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white transition border border-slate-700/80 shadow-lg cursor-pointer z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <img id="slb-image" src="" alt="Resolusi Penuh" class="max-h-full max-w-full object-contain rounded-xl shadow-2xl">

            <button type="button" onclick="navShowLightbox(1)" id="slb-next-btn"
                    class="absolute right-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white transition border border-slate-700/80 shadow-lg cursor-pointer z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        <div class="p-4 border-t border-slate-800 bg-slate-900 shrink-0 text-center">
            <p id="slb-caption" class="text-xs text-slate-300 italic">-</p>
        </div>
    </div>
</div>

<script>
    const allPhotos = @json($activity->photos);
    let slbIndex = 0;

    function openLightboxFromIndex(idx) {
        if (!allPhotos || allPhotos.length === 0) return;
        slbIndex = idx;
        renderSlb();
        document.getElementById('show-lightbox-modal').classList.remove('hidden');
    }

    function closeShowLightbox() {
        document.getElementById('show-lightbox-modal').classList.add('hidden');
    }

    function navShowLightbox(dir) {
        if (!allPhotos || allPhotos.length <= 1) return;
        slbIndex = (slbIndex + dir + allPhotos.length) % allPhotos.length;
        renderSlb();
    }

    function renderSlb() {
        const photo = allPhotos[slbIndex];
        if (!photo) return;
        const url = photo.photo_path.startsWith('http') ? photo.photo_path : `/storage/${photo.photo_path}`;
        document.getElementById('slb-image').src = url;
        document.getElementById('slb-counter').textContent = `Foto ${slbIndex + 1} dari ${allPhotos.length}`;
        document.getElementById('slb-caption').textContent = photo.caption ? `"${photo.caption}"` : '- Dokumentasi Resmi Acara -';

        const prevBtn = document.getElementById('slb-prev-btn');
        const nextBtn = document.getElementById('slb-next-btn');
        if (allPhotos.length <= 1) {
            prevBtn.classList.add('hidden');
            nextBtn.classList.add('hidden');
        } else {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.remove('hidden');
        }
    }
</script>
@endsection
