@extends('layouts.public')

@section('title', $article->title . ' - Berita UKM Universitas Siliwangi')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-10">
    <div>
        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:underline mb-4">
            &larr; Kembali ke Semua Berita
        </a>

        <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="h-64 sm:h-96 bg-slate-900 relative overflow-hidden">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>

            <div class="p-6 sm:p-10 space-y-5">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-3 py-1 rounded-full font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                        {{ $article->category }}
                    </span>
                    <span class="text-slate-500 font-medium">
                        {{ ($article->published_at ?? $article->created_at)->translatedFormat('l, j F Y') }}
                    </span>
                    @if($article->ukm)
                        <span class="text-slate-300">&bull;</span>
                        <a href="{{ route('ukm.show', $article->ukm->slug) }}" class="font-bold text-emerald-800 hover:underline">
                            {{ $article->ukm->name }}
                        </a>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight">{{ $article->title }}</h1>

                @if($article->excerpt)
                    <p class="text-sm sm:text-base font-semibold text-slate-600 leading-relaxed border-l-4 border-emerald-600 pl-4">
                        {{ $article->excerpt }}
                    </p>
                @endif

                <div class="prose prose-slate max-w-none text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $article->content }}
                </div>
            </div>
        </article>
    </div>

    @if($relatedNews->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Berita Terkait Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($relatedNews as $rel)
                    <a href="{{ route('news.show', $rel->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-emerald-300 transition block space-y-2">
                        <span class="text-[10px] font-bold text-emerald-700 uppercase">{{ $rel->category }}</span>
                        <h3 class="text-sm font-bold text-slate-900 line-clamp-2">{{ $rel->title }}</h3>
                        <p class="text-[11px] text-slate-400">{{ ($rel->published_at ?? $rel->created_at)->translatedFormat('j M Y') }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
