@extends('layouts.dashboard')

@section('title', 'Dashboard Dosen Pembimbing')
@section('header_title', 'Dashboard Pembimbing UKM')

@section('content')
<div class="space-y-8">
    <!-- Dosen Welcome Banner -->
    <div class="bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-emerald-900/20 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden border border-emerald-600/40">
        <!-- Ambient subtle emerald glow -->
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex items-start sm:items-center gap-4">
            <div class="relative shrink-0">
                <img src="{{ auth()->user()->getAvatarUrl() }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-full object-cover ring-2 ring-amber-300/80 ring-offset-2 ring-offset-emerald-800 shadow-md">
                <span class="absolute bottom-0 right-0 w-4 h-4 rounded-full bg-amber-400 ring-2 ring-emerald-800"></span>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-400/20 text-amber-200 border border-amber-300/40 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300 shrink-0"></span>
                    <span>Dosen Pembimbing UKM</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Selamat Datang, {{ auth()->user()->name }}</h2>
                <p class="text-xs sm:text-sm text-emerald-100/90 mt-1 max-w-xl leading-relaxed">
                    Pantau perkembangan UKM binaan Anda, periksa dokumen visi-misi dan struktur kepengurusan, serta berikan persetujuan atau catatan revisi.
                </p>
            </div>
        </div>

        <div class="relative z-10 shrink-0 w-full sm:w-auto">
            <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-center min-w-[170px] shadow-sm">
                <span class="text-3xl font-extrabold text-amber-300">{{ $stats['pending_review'] }}</span>
                <span class="text-xs text-emerald-100 block font-semibold mt-0.5">Pengajuan Perlu Review</span>
            </div>
        </div>
    </div>

    <!-- Stats 4 Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total UKM Binaan</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['total_guided'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Ditugaskan oleh Kampus</div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-bold text-amber-600 uppercase tracking-wider">Menunggu Review</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['pending_review'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Diajukan oleh Mahasiswa</div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Lolos / Tayang</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-2">{{ $stats['approved_published'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Disetujui / Validasi Admin</div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-bold text-teal-600 uppercase tracking-wider">Antrean Review RAB</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-teal-700 mt-2">{{ $stats['pending_proposals'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Usulan Anggaran UKM</div>
        </div>
    </div>

    <!-- Section: Antrean Pengajuan Usulan RAB / Anggaran Kegiatan (Pembina Approval Stage 1) -->
    @if($pendingProposals->isNotEmpty())
        <div class="bg-teal-50/60 rounded-3xl border border-teal-200 p-6 sm:p-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-teal-200 text-teal-900 uppercase tracking-wider">
                        Persetujuan Anggaran Diperlukan ({{ $pendingProposals->count() }})
                    </span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1">Pengajuan Rencana Anggaran (RAB) Menunggu Persetujuan Pembina</h3>
                    <p class="text-xs text-slate-600 mt-0.5">Sesuai ketentuan, rincian biaya proker wajib disetujui Pembina sebelum diteruskan ke Operator Kemahasiswaan.</p>
                </div>
                <a href="{{ route('dosen.funding.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-teal-300 text-xs font-bold text-teal-900 hover:bg-teal-100/70 transition shrink-0">
                    <span>Lihat Halaman Usulan RAB</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($pendingProposals->take(4) as $prop)
                    <div class="bg-white rounded-2xl border border-teal-200 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <span class="text-xs font-bold text-teal-800">{{ $prop->ukm->name }}</span>
                                @if($prop->activity)
                                    @php $catBadge = $prop->activity->category_badge; @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                        {{ $catBadge['label'] }}
                                    </span>
                                @endif
                            </div>

                            <h4 class="font-extrabold text-slate-900 text-base leading-snug">{{ $prop->title }}</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Diajukan oleh: {{ $prop->user->name ?? 'Mahasiswa' }} • {{ $prop->created_at->diffForHumans() }}</p>

                            <div class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Nominal RAB Diajukan:</span>
                                <span class="text-lg font-black text-slate-900">Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}</span>
                            </div>

                            @if($prop->activity)
                                <p class="text-[11px] text-slate-600 mt-2">
                                    <strong>Proker:</strong> {{ $prop->activity->title }} ({{ $prop->activity->start_date ? $prop->activity->start_date->translatedFormat('j F Y') : 'Tentatif' }})
                                </p>
                            @endif
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border bg-amber-50 text-amber-800 border-amber-200">
                                Menunggu Persetujuan Pembina
                            </span>
                            <a href="{{ route('dosen.funding.show', $prop->id) }}"
                               class="px-4 py-2 rounded-xl bg-teal-800 hover:bg-teal-900 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                                <span>Tinjau & Setujui RAB</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($pendingProposals->count() > 4)
                <div class="mt-4 text-center">
                    <a href="{{ route('dosen.funding.index') }}" class="text-xs font-bold text-teal-800 hover:text-teal-950 underline">
                        Lihat {{ $pendingProposals->count() - 4 }} usulan RAB lainnya di Halaman Pemeriksaan Usulan RAB &rarr;
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Section: Antrean Pengajuan Menunggu Review Dosen (High Priority) -->
    @if($pendingReviews->isNotEmpty())
        <div class="bg-amber-50/60 rounded-3xl border border-amber-200 p-6 sm:p-8 shadow-xs">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-200 text-amber-900 uppercase tracking-wider">
                        Tindakan Diperlukan ({{ $pendingReviews->count() }})
                    </span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1">Pengajuan Masuk Memerlukan Peninjauan Anda</h3>
                    <p class="text-xs text-slate-600 mt-0.5">Silakan buka detail untuk memeriksa kelayakan profil dan struktur sebelum menyetujui atau meminta revisi.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($pendingReviews as $ukm)
                    <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3.5 mb-3">
                                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                <div>
                                    <span class="text-[11px] font-semibold text-amber-700">{{ $ukm->category->name }}</span>
                                    <h4 class="font-bold text-slate-900 text-base leading-tight">{{ $ukm->name }}</h4>
                                    <p class="text-[11px] text-slate-400">Diajukan oleh: {{ $ukm->leader?->name ?? 'Ketua Mahasiswa' }} ({{ $ukm->submitted_at?->diffForHumans() }})</p>
                                </div>
                            </div>

                            @if($ukm->submission_notes)
                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 text-xs text-slate-600 mb-4">
                                    <span class="font-bold text-slate-700 block mb-0.5">Catatan Pengantar Mahasiswa:</span>
                                    "{{ $ukm->submission_notes }}"
                                </div>
                            @endif

                            <div class="flex items-center gap-4 text-xs text-slate-500 mb-4 font-medium">
                                <span>&bull; {{ $ukm->members_count }} Anggota Struktur</span>
                                <span>&bull; {{ $ukm->activities_count }} Kegiatan</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <x-status-badge :status="$ukm->status" />
                            <a href="{{ route('dosen.ukm.show', $ukm->id) }}"
                               class="px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white font-bold text-xs shadow-sm shadow-emerald-700/20 transition flex items-center gap-1.5">
                                <span>Buka & Tinjau</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Section: Seluruh UKM Bimbingan -->
    <div id="daftar-ukm" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Daftar UKM Bimbingan Anda</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Menampilkan <span class="font-bold text-slate-700">{{ $ukms->firstItem() ?? 0 }}-{{ $ukms->lastItem() ?? 0 }}</span> dari total <span class="font-bold text-slate-700">{{ $ukms->total() }}</span> ormawa binaan Anda.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('dosen.ukms.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 transition">
                    <span>Buka Direktori Lengkap UKM</span>
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="py-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
<!-- Filter Pills with Counter Badges -->
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $currentStatus = request('status', 'all');
                    $filters = [
                        'all' => ['label' => 'Semua UKM', 'count' => $stats['total_guided']],
                        \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER => ['label' => 'Perlu Review', 'count' => $stats['pending_review']],
                        \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER => ['label' => 'Menunggu Admin', 'count' => $stats['pending_admin']],
                        \App\Models\Ukm::STATUS_PUBLISHED => ['label' => 'Aktif & Publik', 'count' => $stats['published']],
                        \App\Models\Ukm::STATUS_REVISION_REQUIRED => ['label' => 'Perlu Revisi', 'count' => $stats['revision_required']],
                    ];
                @endphp

                @foreach($filters as $val => $item)
                    <a href="{{ route('dosen.dashboard', array_merge(request()->except(['page', 'status']), ['status' => $val])) }}#daftar-ukm"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $currentStatus === $val ? 'bg-emerald-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        <span>{{ $item['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $currentStatus === $val ? 'bg-white/20 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                            {{ $item['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

                        <!-- Search Form -->
            <form action="{{ route('dosen.dashboard') }}#daftar-ukm" method="GET" class="flex items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari UKM binaan..."
                           class="w-56 sm:w-64 pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs transition">
                    Cari
                </button>
                @if(request('q') || request('status') !== null && request('status') !== 'all')
                    <a href="{{ route('dosen.dashboard') }}#daftar-ukm" class="px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-800" title="Reset filter">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- UKM Cards Grid (Paginated 6 items per page) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pt-2">
            @forelse($ukms as $ukm)
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 flex flex-col justify-between hover:border-emerald-400/80 transition hover:shadow-xs">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-emerald-700">{{ $ukm->category->name }}</span>
                            <x-status-badge :status="$ukm->status" />
                        </div>

                        <div class="flex items-center gap-3 mb-3">
                            <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm leading-tight">{{ $ukm->name }}</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Ketua: {{ $ukm->leader?->name ?? '-' }}</p>
                            </div>
                        </div>

                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed mb-4">
                            {{ $ukm->short_description ?? 'Unit kegiatan mahasiswa di bawah binaan Anda.' }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">{{ $ukm->members_count }} Pengurus</span>
                        <a href="{{ route('dosen.ukm.show', $ukm->id) }}" class="font-bold text-emerald-700 hover:text-emerald-900 transition flex items-center gap-1">
                            <span>Lihat Detail</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-slate-50/50 rounded-2xl border border-dashed border-slate-200">
                    <p class="text-sm font-semibold text-slate-600">Tidak ada UKM yang sesuai dengan filter.</p>
                    <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau ubah tab status.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Section -->
        @if($ukms->hasPages())
            <div class="mt-8 pt-6 border-t border-slate-100">
                {{ $ukms->fragment('daftar-ukm')->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
