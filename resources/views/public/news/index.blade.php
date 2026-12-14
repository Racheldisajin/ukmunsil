@extends('layouts.public')

@section('title', 'Berita & Kabar UKM - Universitas Siliwangi')

@section('content')
<div class="bg-gradient-to-r from-[#022815] via-[#033c20] to-[#022815] text-white py-10 sm:py-14 border-b border-emerald-900/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-400/20 inline-flex">
            News &amp; Liputan Mahasiswa
        </span>
        <h1 class="text-2xl sm:text-4xl font-black mt-3 text-white tracking-tight">Berita Terbaru UKM &amp; Kampus</h1>
        <p class="text-slate-300 text-xs sm:text-sm mt-2 max-w-2xl">
            Informasi prestasi mahasiswa, liputan kegiatan, pengumuman kemahasiswaan, serta kemitraan UKM Universitas Siliwangi.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('news.index') }}"
               class="px-3.5 py-2 rounded-xl border {{ !request('category') ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                Semua Berita
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('news.index', ['category' => $cat]) }}"
                   class="px-3.5 py-2 rounded-xl border {{ request('category') === $cat ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('news.index') }}" method="GET" class="flex items-center gap-2">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita..."
                   class="text-xs py-2 px-3.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold transition">
                Cari
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($newsList as $item)
            <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col group">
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
                        <h2 class="text-base font-extrabold text-slate-900 mt-1.5 line-clamp-2 group-hover:text-emerald-800 transition">
                            <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                        </h2>
                        <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                            {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 140) }}
                        </p>
                    </div>
                    <a href="{{ route('news.show', $item->slug) }}" class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-emerald-800 hover:underline inline-flex items-center gap-1">
                        <span>Baca Selengkapnya</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="md:col-span-3 bg-white rounded-3xl border border-slate-200 p-12 text-center text-sm text-slate-500">
                Belum ada berita yang dipublikasikan.
            </div>
        @endforelse
    </div>

    @if($newsList->hasPages())
        <div>{{ $newsList->links() }}</div>
    @endif
</div>
@endsection
