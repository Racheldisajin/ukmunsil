@extends('layouts.public')

@section('title', $ukm->name . ' - Profil & Struktur Organisasi')

@section('content')
<!-- Preview Banner if not Published yet (for logged in reviewer/leader) -->
@if(! $ukm->isPublished())
    <div class="bg-amber-500 text-slate-950 px-4 py-2.5 text-xs font-bold text-center flex items-center justify-center gap-2 shadow-inner">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        <span>MODE PRATINJAU: Profil UKM ini berstatus <strong>{{ $ukm->status_badge['label'] }}</strong> dan belum ditampilkan kepada pengunjung umum.</span>
        @auth
            @if(auth()->user()->isLecturer() && $ukm->advisor_id === auth()->id() && $ukm->isPendingLecturer())
                <a href="{{ route('dosen.ukm.show', $ukm->id) }}" class="underline hover:text-white font-extrabold ml-2">Buka Halaman Review Dosen &rarr;</a>
            @elseif(auth()->user()->isAdmin() && $ukm->isPendingAdmin())
                <a href="{{ route('admin.submissions.show', $ukm->id) }}" class="underline hover:text-white font-extrabold ml-2">Buka Halaman Validasi Admin &rarr;</a>
            @endif
        @endauth
    </div>
@endif

<!-- UKM Hero Cover -->
<section class="relative bg-slate-900 h-56 sm:h-80 md:h-96 overflow-hidden">
    <img src="{{ $ukm->cover_url }}" alt="{{ $ukm->name }}" class="w-full h-full object-cover opacity-60">
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
</section>

<!-- UKM Header Profile Bar -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-24 md:-mt-28 relative z-20 pb-8">
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 p-5 sm:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <!-- Left: Logo & Info -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
                <div class="w-20 h-20 sm:w-28 sm:h-28 rounded-2xl bg-white p-1.5 sm:p-2 border-2 border-slate-100 shadow-xl overflow-hidden shrink-0">
                    <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-full h-full object-cover rounded-xl">
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[11px] sm:text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $ukm->category->name }}
                        </span>
                        <x-status-badge :status="$ukm->status" />
                        @if($activePeriod)
                            <span class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-[11px] sm:text-xs font-medium bg-slate-100 text-slate-600">
                                Periode: {{ $activePeriod->name }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ $ukm->name }}
                    </h1>
                    @if($ukm->slogan)
                        <p class="text-xs sm:text-sm font-semibold text-emerald-700 italic mt-1">
                            "{{ $ukm->slogan }}"
                        </p>
                    @endif
                </div>
            </div>

            <!-- Right: Contacts & Actions -->
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                @if($ukm->instagram)
                    <a href="https://instagram.com/{{ ltrim($ukm->instagram, '@') }}" target="_blank"
                       class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl border border-slate-200 hover:border-pink-500 hover:text-pink-600 text-slate-700 text-xs font-semibold transition flex items-center gap-1.5 sm:gap-2">
                        <svg class="w-4 h-4 text-pink-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        <span>Instagram</span>
                    </a>
                @endif

                @if($ukm->email)
                    <a href="mailto:{{ $ukm->email }}"
                       class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl border border-slate-200 hover:border-emerald-600 hover:text-emerald-700 text-slate-700 text-xs font-semibold transition flex items-center gap-1.5 sm:gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Kirim Email</span>
                    </a>
                @endif

                @if($ukm->website)
                    <a href="{{ $ukm->website }}" target="_blank"
                       class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition flex items-center gap-1.5 sm:gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Website</span>
                    </a>
                @endif

                <!-- Open Recruitment Button -->
                <button type="button" onclick="document.getElementById('modal-register-member').classList.remove('hidden')"
                        class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 via-teal-700 to-emerald-800 hover:from-emerald-700 hover:to-teal-900 text-white text-xs sm:text-sm font-bold shadow-md shadow-emerald-700/25 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>Daftar Jadi Calon Anggota</span>
                </button>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="mt-6 sm:mt-8 pt-4 border-t border-slate-100 flex items-center gap-4 sm:gap-8 overflow-x-auto text-xs sm:text-sm font-bold no-scrollbar">
            <a href="#profil" class="text-emerald-700 border-b-2 border-emerald-600 pb-2 shrink-0">Profil & Visi Misi</a>
            <a href="#struktur-organisasi" class="text-slate-600 hover:text-emerald-700 border-b-2 border-transparent hover:border-emerald-600 pb-2 shrink-0 transition">Struktur Organisasi</a>
            <a href="#kegiatan" class="text-slate-600 hover:text-emerald-700 border-b-2 border-transparent hover:border-emerald-600 pb-2 shrink-0 transition">Agenda & Kegiatan ({{ $activities->count() }})</a>
        </div>
    </div>
</section>

<!-- Content Sections Container -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 space-y-16">

    <!-- Section 1: Profil, Visi, Misi, Sejarah -->
    <section id="profil" class="grid grid-cols-1 lg:grid-cols-3 gap-8 scroll-mt-24">
        <!-- Main Description & Vision Mission -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Tentang -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs">
                <h2 class="text-xl font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-2.5 h-6 rounded-full bg-emerald-600"></span>
                    <span>Tentang {{ $ukm->name }}</span>
                </h2>
                <div class="prose prose-slate text-sm text-slate-700 leading-relaxed max-w-none">
                    <p>{{ $ukm->description ?? $ukm->short_description ?? 'Unit kegiatan mahasiswa resmi di lingkungan universitas.' }}</p>
                </div>

                @if($ukm->history)
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <h3 class="text-base font-bold text-slate-900 mb-3">Sejarah Singkat</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $ukm->history }}</p>
                    </div>
                @endif
            </div>

            <!-- Visi & Misi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <span class="w-2.5 h-6 rounded-full bg-amber-500"></span>
                        <span>Visi</span>
                    </h2>
                    <blockquote class="p-4 bg-emerald-50/70 border-l-4 border-emerald-600 rounded-r-2xl text-sm font-medium text-slate-800 italic leading-relaxed">
                        {{ $ukm->vision ?? 'Menjadi unit kegiatan mahasiswa unggul dan berdaya saing tinggi.' }}
                    </blockquote>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <span class="w-2.5 h-6 rounded-full bg-emerald-600"></span>
                        <span>Misi</span>
                    </h2>
                    <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line pl-2">
                        {{ $ukm->mission ?? "1. Mengembangkan potensi dan keterampilan anggota secara berkala.\n2. Berpartisipasi aktif dalam kegiatan akademik dan non-akademik kampus." }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info: Pembimbing, Sekretariat, Kontak -->
        <div class="space-y-6">
            <!-- Dosen Pembimbing Card -->
            @php
                $advisors = $ukm->advisors->isNotEmpty() ? $ukm->advisors : ($ukm->advisor ? collect([$ukm->advisor]) : collect());
            @endphp
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dosen Pembina / Pembimbing</h3>
                    @if($advisors->count() > 1)
                        <span class="text-[10px] font-bold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full">
                            {{ $advisors->count() }} Pembina
                        </span>
                    @endif
                </div>
                @if($advisors->isNotEmpty())
                    <div class="space-y-3.5 divide-y divide-slate-100">
                        @foreach($advisors as $adv)
                            <div class="flex items-center gap-3.5 {{ ! $loop->first ? 'pt-3.5' : '' }}">
                                <img src="{{ $adv->getAvatarUrl() }}"
                                     alt="{{ $adv->name }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-emerald-500/35 ring-offset-2 shadow-xs shrink-0">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-slate-900 text-sm leading-snug truncate">{{ $adv->name }}</h4>
                                    <p class="text-xs text-slate-500 mt-0.5">NIP: {{ $adv->nip_nim ?? '-' }}</p>
                                    <p class="text-[11px] text-emerald-800 font-semibold bg-emerald-50 border border-emerald-200/70 px-2.5 py-0.5 rounded-full inline-block mt-1">
                                        {{ $adv->department ?? 'Dosen Universitas' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500 italic">Dosen pembimbing belum ditetapkan oleh admin.</p>
                @endif
            </div>

            <!-- Sekretariat & Lokasi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sekretariat & Operasional</h3>

                <div class="flex items-start gap-3 text-xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <div>
                        <span class="font-bold text-slate-800 block">Ruang Sekretariat:</span>
                        <span class="text-slate-600">{{ $ukm->room_location ?? 'Gedung Pusat Kegiatan Mahasiswa (PKM)' }}</span>
                    </div>
                </div>

                @if($ukm->phone)
                <div class="flex items-start gap-3 text-xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <div>
                        <span class="font-bold text-slate-800 block">Telepon / WhatsApp:</span>
                        <span class="text-slate-600">{{ $ukm->phone }}</span>
                    </div>
                </div>
                @endif

                @if($ukm->leader)
                <div class="flex items-start gap-3 text-xs pt-2 border-t border-slate-100">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <div>
                        <span class="font-bold text-slate-800 block">Ketua Mahasiswa (Penanggung Jawab):</span>
                        <span class="text-slate-700 font-medium">{{ $ukm->leader->name }}</span>
                        <span class="text-slate-400 block font-normal">NIM: {{ $ukm->leader->nip_nim ?? '-' }}</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Event Hits UKM Berdasarkan Bulan (Menggantikan Container Hijau Open Recruitment) -->
            @php
                $monthNames = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                ];
                $activeMonthNum = $selectedMonth ?? (int) now()->month;
            @endphp
            <div class="bg-white rounded-3xl border border-emerald-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-200 mb-1">
                            Event Hits UKM
                        </span>
                        <h3 class="text-base font-extrabold text-slate-900">Agenda Hits Bulan {{ $monthNames[$activeMonthNum] ?? '' }}</h3>
                    </div>
                    <form action="{{ route('ukm.show', $ukm->slug) }}" method="GET">
                        <select name="month" onchange="this.form.submit()" aria-label="Pilih bulan agenda UKM"
                                class="text-[11px] font-bold py-1.5 px-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            @foreach($monthNames as $mNum => $mLabel)
                                <option value="{{ $mNum }}" {{ $activeMonthNum === $mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="space-y-2.5">
                    @forelse($monthlyEvents ?? collect() as $mEvent)
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-extrabold text-emerald-800 uppercase">
                                    {{ $mEvent->event_date ? $mEvent->event_date->translatedFormat('j M Y') : 'Bulan Ini' }}
                                </span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-200">
                                    {{ $mEvent->formatted_price }}
                                </span>
                            </div>
                            <p class="text-xs font-bold text-slate-900 line-clamp-1">{{ $mEvent->title }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $mEvent->location ?? 'Kampus UNSIL' }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 italic py-2">
                            Belum ada event hits pada bulan {{ $monthNames[$activeMonthNum] ?? 'ini' }}.
                        </p>
                    @endforelse
                </div>

                <a href="{{ route('events.index', ['month' => $activeMonthNum]) }}"
                   class="w-full py-2.5 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-2xs">
                    <span>Jelajahi Event Hits Kampus</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Section 2: Struktur Organisasi (Visual Hierarchy Tree) -->
    <section id="struktur-organisasi" class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-xs scroll-mt-24">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3.5 py-1 rounded-full border border-emerald-200">
                Struktur Kepengurusan Sah
            </span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Bagan Struktur Organisasi UKM</h2>
            <p class="text-sm text-slate-500 mt-1">
                Susunan pengurus periode aktif {{ $activePeriod?->name ?? date('Y') }} yang disetujui Dosen Pembimbing dan divalidasi Kemahasiswaan.
            </p>
        </div>

        <!-- 1. Tier 0: Pembina Dosen (Top of Hierarchy) -->
        @if($advisors->isNotEmpty())
            <div class="flex flex-col items-center mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-700 mb-2">
                    Pembina / Dosen Pembimbing {{ $advisors->count() > 1 ? "({$advisors->count()} Dosen)" : '' }}
                </span>
                <div class="flex flex-wrap items-center justify-center gap-4 max-w-4xl w-full">
                    @foreach($advisors as $adv)
                        <div class="bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-300 rounded-3xl p-5 shadow-sm max-w-sm w-full flex items-center gap-4">
                            <img src="{{ $adv->getAvatarUrl() }}"
                                 alt="{{ $adv->name }}" class="w-16 h-16 rounded-full object-cover ring-2 ring-amber-400 ring-offset-2 ring-offset-amber-50 shrink-0 shadow-xs">
                            <div class="min-w-0">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-200 text-amber-900 block w-max mb-1">Dosen Pembimbing</span>
                                <h4 class="font-bold text-slate-900 text-sm truncate">{{ $adv->name }}</h4>
                                <p class="text-xs text-slate-500">NIP: {{ $adv->nip_nim ?? '-' }}</p>
                                <p class="text-xs text-slate-600 mt-0.5 truncate">{{ $adv->department ?? 'Universitas' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Connector Line -->
                <div class="w-0.5 h-10 bg-slate-300 my-1"></div>
            </div>
        @endif

        <!-- 2. Tier 1 & 2: BPH Pimpinan (Ketua, Wakil, Sekretaris, Bendahara) -->
        <div class="mb-14">
            <div class="text-center mb-6">
                <span class="px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-200">
                    Badan Pengurus Harian (BPH Utama)
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-5xl mx-auto">
                @forelse($structure['pimpinan'] as $leader)
                    <div class="bg-slate-50 hover:bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition text-center flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full overflow-hidden bg-slate-200 mb-4 ring-2 ring-emerald-500/35 ring-offset-2 shadow-xs">
                            <img src="{{ $leader->photo_url }}" alt="{{ $leader->name }}" class="w-full h-full object-cover">
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200 mb-2">
                            {{ $leader->position }}
                        </span>
                        <h4 class="font-bold text-slate-900 text-sm line-clamp-1">{{ $leader->name }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">NIM: {{ $leader->nim ?? '-' }}</p>

                        @if($leader->instagram || $leader->linkedin)
                            <div class="mt-4 pt-3 border-t border-slate-200/80 flex items-center justify-center gap-3 text-xs text-slate-400">
                                @if($leader->instagram)
                                    <a href="https://instagram.com/{{ ltrim($leader->instagram, '@') }}" target="_blank" class="hover:text-pink-600 transition">IG</a>
                                @endif
                                @if($leader->linkedin)
                                    <a href="{{ $leader->linkedin }}" target="_blank" class="hover:text-blue-600 transition">LinkedIn</a>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-4 text-center py-6 text-slate-500 text-xs italic">
                        Belum ada data pimpinan BPH yang diisi.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 3. Tier 3: Divisi-Divisi & Anggota -->
        @if($structure['divisi']->isNotEmpty())
            <div class="mt-12 pt-8 border-t border-slate-200">
                <div class="text-center mb-8">
                    <span class="px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-slate-100 text-slate-800 border border-slate-200">
                        Divisi & Departemen Operasional
                    </span>
                </div>

                <div class="space-y-10">
                    @foreach($structure['divisi'] as $divName => $deptMembers)
                        <div class="bg-slate-50/70 rounded-3xl border border-slate-200/80 p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="w-2.5 h-6 rounded-full bg-teal-600"></span>
                                <h3 class="text-base font-bold text-slate-900">{{ $divName }}</h3>
                                <span class="text-xs text-slate-500 font-medium">({{ $deptMembers->count() }} Anggota)</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($deptMembers as $member)
                                    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex items-center gap-3 hover:border-emerald-300 hover:shadow-md transition">
                                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-12 h-12 rounded-full object-cover shrink-0 ring-2 ring-teal-500/20 ring-offset-1 shadow-2xs">
                                        <div class="min-w-0 flex-1">
                                            <span class="text-[10px] font-bold text-teal-700 block truncate">{{ $member->position }}</span>
                                            <h5 class="text-xs font-bold text-slate-900 truncate">{{ $member->name }}</h5>
                                            <p class="text-[11px] text-slate-400 truncate">{{ $member->nim ?? '-' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <!-- Section 3: Program Kerja & Kegiatan Beserta Bukti Kegiatan -->
    <section id="kegiatan" class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-xs scroll-mt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3.5 py-1 rounded-full border border-emerald-200">
                    Dokumentasi &amp; Program
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Program Kerja &amp; Bukti Kegiatan</h2>
                <p class="text-sm text-slate-500 mt-1">Daftar program kerja tervalidasi beserta bukti kegiatan, capaian dampak, dan versi dokumentasi {{ $ukm->name }}.</p>
            </div>

            <div class="flex items-center gap-1.5 text-xs">
                <a href="{{ route('ukm.show', $ukm->slug) }}#kegiatan"
                   class="px-3 py-1.5 rounded-xl font-bold border {{ ($programType ?? 'all') === 'all' ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    Semua
                </a>
                <a href="{{ route('ukm.show', [$ukm->slug, 'program_type' => 'lomba']) }}#kegiatan"
                   class="px-3 py-1.5 rounded-xl font-bold border {{ ($programType ?? 'all') === 'lomba' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    Lomba
                </a>
                <a href="{{ route('ukm.show', [$ukm->slug, 'program_type' => 'non_lomba']) }}#kegiatan"
                   class="px-3 py-1.5 rounded-xl font-bold border {{ ($programType ?? 'all') === 'non_lomba' ? 'bg-sky-700 text-white border-sky-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    Non-Lomba
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($activities as $act)
                <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col group">
                    <div class="h-44 max-h-44 shrink-0 relative overflow-hidden bg-slate-800" style="height: 11rem;">
                        <img src="{{ $act->image_url }}" alt="{{ $act->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @if($act->photos->count() > 0)
                            @php $maxVersion = (int) ($act->photos->max('version') ?? 1); @endphp
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-lg bg-slate-950/80 backdrop-blur-md text-[10px] font-bold text-white flex items-center gap-1 shadow-xs border border-white/20">
                                <span>{{ $act->photos->count() }} Bukti Foto (v{{ $maxVersion }})</span>
                            </span>
                        @endif
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-bold {{ $act->status_badge['bg'] }} {{ $act->status_badge['text'] }} shadow-xs">
                            {{ $act->status_badge['label'] }}
                        </span>
                        <div class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-slate-950/80 backdrop-blur-md text-xs font-bold text-white">
                            {{ $act->event_date ? $act->event_date->translatedFormat('j F Y') : 'Jadwal Segera' }}
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold {{ $act->isLomba() ? 'bg-amber-100 text-amber-900' : 'bg-sky-100 text-sky-900' }}">
                                    {{ $act->program_type_label }}
                                </span>
                                @if($act->achievement_title)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-900">
                                        Prestasi: {{ $act->achievement_title }}
                                    </span>
                                @endif
                            </div>
                            <h4 class="font-bold text-slate-900 text-base group-hover:text-emerald-700 transition">{{ $act->title }}</h4>
                            <p class="text-xs text-slate-600 mt-1.5 line-clamp-3 leading-relaxed">
                                {{ $act->description ?? 'Kegiatan organisasi mahasiswa universitas.' }}
                            </p>
                            @if(!empty($act->impact_categories))
                                <div class="flex flex-wrap gap-1 mt-2">
                                    @foreach($act->impact_categories as $imp)
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            {{ \App\Models\Activity::IMPACT_OPTIONS[$imp] ?? ucfirst($imp) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between gap-2 text-xs text-slate-500">
                            <span class="truncate">{{ $act->location ?? 'Kampus Utama' }}</span>
                            @if($act->evidence_url)
                                <a href="{{ $act->evidence_url }}" target="_blank" class="text-[11px] font-bold text-emerald-700 hover:underline shrink-0">
                                    Bukti Kegiatan
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500 text-sm">
                    Belum ada kegiatan yang dipublikasikan untuk filter ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Section 4: Mitra UKM -->
    @if(($partners ?? collect())->isNotEmpty())
        <section id="mitra" class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-xs scroll-mt-24">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3.5 py-1 rounded-full border border-emerald-200">
                    Jejaring Kerja Sama
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-2">Mitra {{ $ukm->name }}</h2>
                <p class="text-sm text-slate-500 mt-1">Instansi, komunitas, dan mitra strategis yang berkolaborasi mendukung program kerja UKM.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($partners as $partner)
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex items-start gap-3.5">
                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-slate-900 truncate">{{ $partner->name }}</h4>
                            <p class="text-[11px] font-semibold text-emerald-800">{{ $partner->partner_type }}</p>
                            @if($partner->cooperation_field)
                                <p class="text-[11px] text-slate-600 mt-1">{{ $partner->cooperation_field }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>

<!-- Modal Pendaftaran Calon Anggota Baru (Open Recruitment) -->
<div id="modal-register-member"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-register-title"
     onclick="if (event.target === this) this.classList.add('hidden')"
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/65 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative border border-slate-200">
        <!-- Close button -->
        <button type="button" onclick="document.getElementById('modal-register-member').classList.add('hidden')"
                aria-label="Tutup formulir pendaftaran"
                class="absolute top-6 right-6 p-2 min-w-[40px] min-h-[40px] flex items-center justify-center rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-300">
                    Formulir Online
                </span>
                <h3 id="modal-register-title" class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5">Pendaftaran Anggota Baru</h3>
                <p class="text-xs text-slate-500">{{ $ukm->name }} &bull; Periode {{ $activePeriod?->name ?? 'Aktif' }}</p>
            </div>
        </div>

        <form action="{{ route('ukm.apply', $ukm->slug) }}" method="POST" class="space-y-4 mt-6 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="oprec-name" class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input id="oprec-name" type="text" name="name" required placeholder="Contoh: Rian Pratama"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label for="oprec-nim" class="block font-bold text-slate-700 mb-1">Nomor Induk Mahasiswa (NIM) <span class="text-rose-500">*</span></label>
                    <input id="oprec-nim" type="text" name="nim" required placeholder="Contoh: 230102030"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="oprec-email" class="block font-bold text-slate-700 mb-1">Email Mahasiswa / Aktif <span class="text-rose-500">*</span></label>
                    <input id="oprec-email" type="email" name="email" required placeholder="rian@student.unsil.ac.id"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label for="oprec-phone" class="block font-bold text-slate-700 mb-1">No. WhatsApp / Telepon <span class="text-rose-500">*</span></label>
                    <input id="oprec-phone" type="text" name="phone" required placeholder="081234567890"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="oprec-faculty" class="block font-bold text-slate-700 mb-1">Fakultas</label>
                    <input id="oprec-faculty" type="text" name="faculty" placeholder="Teknik / FKIP"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label for="oprec-dept" class="block font-bold text-slate-700 mb-1">Program Studi / Jurusan</label>
                    <input id="oprec-dept" type="text" name="department" placeholder="Informatika"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label for="oprec-semester" class="block font-bold text-slate-700 mb-1">Semester</label>
                    <input id="oprec-semester" type="number" name="semester" min="1" max="14" placeholder="1"
                           class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>

            <div>
                <label for="oprec-division" class="block font-bold text-slate-700 mb-1">Pilihan Divisi / Minat</label>
                <input id="oprec-division" type="text" name="division_preference" placeholder="Contoh: Humas / Media / Perlengkapan / Kaderisasi"
                       class="ui-control w-full px-3.5 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-xs">
            </div>

            <div>
                <label for="oprec-reason" class="block font-bold text-slate-700 mb-1">Alasan / Motivasi Bergabung</label>
                <textarea id="oprec-reason" name="reason" rows="3" placeholder="Ceritakan motivasi dan apa yang ingin Anda kembangkan di UKM ini..."
                          class="ui-control w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs leading-relaxed"></textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('modal-register-member').classList.add('hidden')"
                        class="px-4 py-2.5 min-h-[42px] rounded-xl border border-slate-300 text-slate-700 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="btn-tactile px-5 py-2.5 min-h-[42px] rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white font-bold shadow-md shadow-emerald-900/15 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Kirim Formulir Pendaftaran</span>
                </button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.getElementById('modal-register-member')?.classList.add('hidden');
    }
});
</script>
@endsection
