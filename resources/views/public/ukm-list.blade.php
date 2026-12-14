@extends('layouts.public')

@section('title', 'Katalog Direktori UKM')

@section('content')
<div class="bg-gradient-to-r from-[#022815] via-[#033c20] to-[#022815] text-white py-10 sm:py-14 border-b border-emerald-900/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-400/20">
                Direktori Resmi Universitas Siliwangi
            </span>
            <h1 class="text-2xl sm:text-4xl font-black mt-3">Katalog UKM</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-2 leading-relaxed">
                Temukan wadah minat, bakat, olahraga, seni budaya Sunda, keilmuan, kepanduan, dan kerohanian yang sesuai dengan passion Anda.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <!-- Filter and Search Bar: Luas, Nyaman, dan Responsif -->
    <div class="ui-surface rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 mb-8 sm:mb-10 space-y-4 sm:space-y-5">
        <!-- Top Row: Search Form & Result Counter -->
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 sm:gap-4">
            <form action="{{ route('ukm.index') }}" method="GET" class="w-full md:max-w-lg relative flex items-center">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <label for="ukm-catalog-search" class="sr-only">Cari nama UKM</label>
                <div class="absolute left-3.5 sm:left-4 pointer-events-none text-emerald-700">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input id="ukm-catalog-search" type="text" name="q" value="{{ request('q') }}" placeholder="Cari (misal: Teater)..."
                       class="ui-control w-full pl-10 sm:pl-12 pr-24 sm:pr-28 py-2.5 sm:py-3 min-h-[44px] bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm focus:bg-white">
                <div class="absolute right-2 flex items-center gap-1.5">
                    @if(request('q'))
                        <a href="{{ route('ukm.index', request()->except('q')) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 text-[11px] sm:text-xs font-semibold transition" title="Hapus Pencarian">
                            &times; Hapus
                        </a>
                    @endif
                    <button type="submit" class="px-3.5 sm:px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-xs transition">
                        Cari
                    </button>
                </div>
            </form>

            <div class="text-xs font-semibold text-slate-600 flex items-center justify-between sm:justify-start gap-2 bg-slate-50 px-4 py-2.5 rounded-xl border border-slate-200/80 tabular-nums-kpi">
                <span>Menampilkan <strong>{{ $ukms->total() ?? $ukms->count() }}</strong> UKM</span>
            </div>
        </div>

        <!-- Bottom Row: Category Chips -->
        <div class="pt-3 sm:pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('ukm.index', request()->only('q')) }}"
               class="px-3.5 sm:px-4 py-2 min-h-[40px] inline-flex items-center rounded-xl font-bold transition text-xs {{ !request('category') ? 'bg-gradient-to-r from-emerald-700 to-emerald-900 text-white shadow-sm shadow-emerald-950/15' : 'bg-slate-100 hover:bg-emerald-50 hover:text-emerald-900 text-slate-700 border border-slate-200/80' }}">
                Semua Kategori ({{ $categories->sum('ukms_count') ?: 33 }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('ukm.index', array_merge(request()->query(), ['category' => $cat->slug])) }}"
                   class="px-3.5 sm:px-4 py-2 min-h-[40px] inline-flex items-center gap-1.5 rounded-xl transition text-xs {{ request('category') === $cat->slug ? 'bg-gradient-to-r from-emerald-700 to-emerald-900 text-white font-bold shadow-sm shadow-emerald-950/15' : 'bg-slate-100 hover:bg-emerald-50 hover:text-emerald-900 text-slate-700 border border-slate-200/80 font-medium' }}">
                    <span>{{ $cat->name }}</span>
                    <span class="opacity-75 tabular-nums-kpi">({{ $cat->ukms_count }})</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- UKMs Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse($ukms as $ukm)
            <div class="ui-card-interactive bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs flex flex-col group">
                <div class="h-40 sm:h-44 relative bg-emerald-950 overflow-hidden">
                    <img src="{{ $ukm->cover_url }}" alt="{{ $ukm->name }}" width="640" height="320" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                    <span class="absolute top-3.5 left-3.5 sm:top-4 sm:left-4 px-2.5 sm:px-3 py-1 rounded-lg text-[11px] sm:text-xs font-bold bg-white text-emerald-950 shadow-sm">
                        {{ $ukm->category->name }}
                    </span>
                    <span class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 px-2 sm:px-2.5 py-1 rounded-lg text-[10px] sm:text-[11px] font-bold bg-emerald-700 text-white flex items-center gap-1 shadow-sm">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Terverifikasi
                    </span>
                </div>

                <div class="p-5 sm:p-6 flex-1 flex flex-col -mt-7 sm:-mt-8 relative z-10">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-white p-1 border border-slate-200 shadow-md overflow-hidden shrink-0">
                        <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" width="64" height="64" class="w-full h-full object-cover rounded-xl">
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

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <div class="flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>{{ $ukm->members_count }} Pengurus</span>
                        </div>
                        <a href="{{ route('ukm.show', $ukm->slug) }}" class="inline-flex items-center gap-1 font-bold text-emerald-700 hover:text-emerald-800">
                            <span>Lihat Profil & Struktur</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="text-base font-bold text-slate-800">Tidak ada UKM yang cocok</h3>
                <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci pencarian lain atau pilih kategori yang berbeda.</p>
                <a href="{{ route('ukm.index') }}" class="inline-block mt-4 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 rounded-xl transition">
                    Reset Filter
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $ukms->links() }}
    </div>
</div>
@endsection
