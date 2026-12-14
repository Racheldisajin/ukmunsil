@extends('layouts.public')

@section('title', 'Program Kerja (Proker) UKM - Universitas Siliwangi')

@section('content')
<div class="bg-gradient-to-r from-[#022815] via-[#033c20] to-[#022815] text-white py-10 sm:py-14 border-b border-emerald-900/40 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-400/20 inline-flex items-center gap-1.5">
                Rancangan &amp; Capaian Dampak
            </span>
            <h1 class="text-2xl sm:text-4xl font-black mt-3 text-white tracking-tight">Program Kerja (Proker) UKM</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-2 leading-relaxed">
                Daftar program kerja UKM tervalidasi Pembina beserta klasifikasi Lomba / Non-Lomba, capaian dampak (Ekonomi, Sosial, Lingkungan, Kurikulum), dan bukti pelaksanaan kegiatan.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('prokers.index', request()->except('program_type', 'page')) }}"
               class="px-4 py-2 rounded-xl border transition {{ $programType === 'all' ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                Semua Proker
            </a>
            <a href="{{ route('prokers.index', array_merge(request()->except('page'), ['program_type' => 'lomba'])) }}"
               class="px-4 py-2 rounded-xl border transition {{ $programType === 'lomba' ? 'bg-amber-600 text-white border-amber-600' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                Proker Lomba
            </a>
            <a href="{{ route('prokers.index', array_merge(request()->except('page'), ['program_type' => 'non_lomba'])) }}"
               class="px-4 py-2 rounded-xl border transition {{ $programType === 'non_lomba' ? 'bg-sky-700 text-white border-sky-700' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                Proker Non-Lomba
            </a>
        </div>

        <form action="{{ route('prokers.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            @if($programType !== 'all')
                <input type="hidden" name="program_type" value="{{ $programType }}">
            @endif
            <select name="ukm_id" class="text-xs font-semibold py-2 px-3 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <option value="">Semua UKM</option>
                @foreach($ukms as $u)
                    <option value="{{ $u->id }}" {{ (string) request('ukm_id') === (string) $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari proker atau dampak..."
                   class="text-xs py-2 px-3.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Proker Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($prokers as $proker)
            <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                <div class="h-40 relative bg-slate-900 overflow-hidden">
                    <img src="{{ $proker->image_url }}" alt="{{ $proker->title }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase {{ $proker->isLomba() ? 'bg-amber-400 text-slate-950' : 'bg-sky-600 text-white' }}">
                        {{ $proker->program_type_label }}
                    </span>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-bold border {{ $proker->validation_badge['bg'] }} {{ $proker->validation_badge['text'] }} {{ $proker->validation_badge['border'] }}">
                        {{ $proker->validation_badge['label'] }}
                    </span>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <p class="text-[11px] font-bold text-emerald-800">{{ $proker->ukm?->name ?? '-' }}</p>
                        <h3 class="text-base font-extrabold text-slate-900 leading-snug">{{ $proker->title }}</h3>
                        <p class="text-xs text-slate-600 line-clamp-2">{{ $proker->description ?? 'Program kerja resmi UKM Universitas Siliwangi.' }}</p>

                        @if(!empty($proker->impact_categories))
                            <div class="pt-1 space-y-1">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($proker->impact_categories as $imp)
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            {{ \App\Models\Activity::IMPACT_OPTIONS[$imp] ?? ucfirst($imp) }}
                                        </span>
                                    @endforeach
                                </div>
                                @if($proker->impact_description)
                                    <p class="text-[11px] text-slate-500 italic line-clamp-2">"{{ $proker->impact_description }}"</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $proker->event_date ? $proker->event_date->translatedFormat('j M Y') : 'Terjadwal' }}</span>
                        <a href="{{ route('ukm.show', $proker->ukm->slug) }}#kegiatan" class="font-bold text-emerald-800 hover:underline">Lihat UKM &rarr;</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-2 lg:col-span-3 bg-white rounded-3xl border border-slate-200 p-12 text-center text-sm text-slate-500">
                Belum ada program kerja UKM yang sesuai dengan filter.
            </div>
        @endforelse
    </div>

    @if($prokers->hasPages())
        <div class="pt-4">{{ $prokers->links() }}</div>
    @endif
</div>
@endsection
