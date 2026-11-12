@extends('layouts.dashboard')

@section('title', 'Kontak Perwakilan Mahasiswa - Periode ' . $period->name)
@section('header_title', 'Direktori Kontak Perwakilan UKM')

@section('content')
<div class="space-y-6">

    <!-- Top Navigation / Breadcrumb -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('admin.periods.index') }}" class="font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Master Periode</span>
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-900 font-extrabold">Kontak Perwakilan Mahasiswa Periode {{ $period->name }}</span>
        </div>

        <!-- Period Switcher Dropdown -->
        <div class="flex items-center gap-2">
            <label class="text-xs font-bold text-slate-500">Pilih Periode:</label>
            <select onchange="window.location.href = '/admin/periods/' + this.value + '/representatives'"
                    class="text-xs font-bold py-2 px-3 rounded-xl border border-slate-300 bg-white text-slate-800 shadow-2xs focus:ring-2 focus:ring-emerald-500 focus:outline-none cursor-pointer">
                @foreach($allPeriods as $p)
                    <option value="{{ $p->id }}" {{ $p->id === $period->id ? 'selected' : '' }}>
                        Periode {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '(Arsip Sebelumnya)' }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Period Banner Card -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-teal-900 to-slate-900 text-white p-6 sm:p-8 shadow-xl">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2.5 mb-2">
                    @if($period->is_active)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-400/20 text-emerald-200 border border-emerald-400/40">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Periode Aktif Saat Ini
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-400/20 text-amber-200 border border-amber-400/40">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Arsip Masa Bakti Sebelumnya
                        </span>
                    @endif
                    <span class="text-xs font-mono text-emerald-200 bg-white/10 px-2.5 py-0.5 rounded-lg border border-white/10">
                        Masa Bakti: {{ $period->start_year }} - {{ $period->end_year }}
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Direktori Kontak Perwakilan Mahasiswa (1 Orang / UKM)
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/80 mt-1.5 max-w-2xl leading-relaxed">
                    Setiap UKM hanya memiliki 1 mahasiswa perwakilan resmi yang memegang hak akses sistem. Data kontak berikut dapat digunakan Admin Kemahasiswaan untuk komunikasi langsung, konfirmasi laporan pertanggungjawaban (LPJ), maupun koordinasi lintas periode.
                </p>
            </div>

            <!-- Quick Action Buttons on Banner -->
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
                <button type="button" onclick="openBroadcastModal()"
                        class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 text-xs font-bold transition flex items-center gap-2 shadow-sm backdrop-blur-xs">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                    <span>Salin Daftar Kontak (WA)</span>
                </button>

                @if($availableUkms->isNotEmpty())
                    <button type="button" onclick="document.getElementById('modal-add-representative').classList.remove('hidden')"
                            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-black text-xs transition flex items-center gap-2 shadow-lg shadow-amber-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Kontak UKM</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Summary Stats Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total UKM Kampus</span>
            <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['total_ukms'] }} Ormawa</p>
            <span class="text-[11px] text-slate-500">Universitas Siliwangi</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Perwakilan Terdata</span>
            <p class="text-xl font-extrabold text-emerald-800 mt-0.5">{{ $stats['recorded_reps'] }} / {{ $stats['total_ukms'] }}</p>
            <span class="text-[11px] text-emerald-700 font-semibold">{{ round(($stats['recorded_reps'] / max($stats['total_ukms'], 1)) * 100) }}% Tercover Periode Ini</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">WhatsApp Tersedia</span>
            <p class="text-xl font-extrabold text-teal-800 mt-0.5">{{ $stats['has_phone'] }} Kontak</p>
            <span class="text-[11px] text-slate-500">Dapat dihubungi langsung</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Email Terdata</span>
            <p class="text-xl font-extrabold text-blue-800 mt-0.5">{{ $stats['has_email'] }} Akun</span>
            <span class="text-[11px] text-slate-500">Email resmi / mahasiswa</span>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <form action="{{ route('admin.periods.representatives', $period->id) }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto flex-1">
            <div class="relative flex-1 min-w-[240px]">
                <svg class="w-4 h-4 absolute left-3.5 top-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama perwakilan, UKM, NIM, atau nomor HP..."
                       class="w-full text-xs pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="min-w-[180px]">
                <select name="category_id" onchange="this.form.submit()"
                        class="w-full text-xs py-2.5 px-3 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Kategori UKM</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">
                Cari
            </button>

            @if(request()->hasAny(['q', 'category_id']))
                <a href="{{ route('admin.periods.representatives', $period->id) }}" class="text-xs font-semibold text-slate-500 hover:text-rose-600 transition">
                    Reset Filter
                </a>
            @endif
        </form>

        <span class="text-xs font-bold text-slate-500 shrink-0">
            Menampilkan <strong class="text-slate-900">{{ $representatives->total() }}</strong> Kontak
        </span>
    </div>

    <!-- Representatives Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($representatives as $rep)
            <div class="bg-white rounded-3xl border border-slate-200/90 hover:border-emerald-300 hover:shadow-md transition p-5 flex flex-col justify-between space-y-4">
                <div>
                    <!-- UKM Badge & Category -->
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2 min-w-0">
                            <img src="{{ $rep->ukm->logo_url }}" alt="{{ $rep->ukm->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200 shrink-0">
                            <div class="min-w-0">
                                <h4 class="text-xs font-extrabold text-slate-900 truncate" title="{{ $rep->ukm->name }}">
                                    {{ $rep->ukm->name }}
                                </h4>
                                <span class="text-[10px] font-semibold text-emerald-700 block truncate">
                                    {{ $rep->ukm->category->name }}
                                </span>
                            </div>
                        </div>

                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 shrink-0">
                            {{ $period->name }}
                        </span>
                    </div>

                    <!-- Representative Person Info -->
                    <div class="pt-3 flex items-start gap-3.5">
                        <img src="{{ $rep->avatar_url }}" alt="{{ $rep->name }}"
                             class="w-12 h-12 rounded-full object-cover ring-2 ring-emerald-500/30 ring-offset-2 shrink-0 shadow-2xs">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-extrabold text-slate-900 leading-snug">
                                {{ $rep->name }}
                            </p>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/70 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 shrink-0"></span>
                                <span>{{ $rep->position }}</span>
                            </span>
                            <div class="text-[11px] text-slate-500 mt-1 font-mono">
                                NIM: <span class="text-slate-800 font-semibold">{{ $rep->nim ?? '-' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 truncate">
                                {{ $rep->department ?? 'Universitas Siliwangi' }}
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details Box -->
                    <div class="mt-4 p-3 rounded-2xl bg-slate-50/80 border border-slate-200/70 space-y-2 text-xs">
                        <!-- Phone / WhatsApp -->
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500 flex items-center gap-1.5 shrink-0 text-[11px]">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>No. WhatsApp:</span>
                            </span>
                            <span class="font-bold text-slate-900 font-mono truncate text-[11px]">
                                {{ $rep->phone ?? '-' }}
                            </span>
                        </div>

                        <!-- Email -->
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500 flex items-center gap-1.5 shrink-0 text-[11px]">
                                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>Email:</span>
                            </span>
                            <span class="font-medium text-slate-800 truncate text-[11px]" title="{{ $rep->email }}">
                                {{ $rep->email ?? '-' }}
                            </span>
                        </div>

                        <!-- Instagram -->
                        @if($rep->instagram)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500 flex items-center gap-1.5 shrink-0 text-[11px]">
                                    <svg class="w-3.5 h-3.5 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    <span>Instagram:</span>
                                </span>
                                <span class="font-semibold text-slate-800 text-[11px]">
                                    {{ $rep->instagram }}
                                </span>
                            </div>
                        @endif

                        @if($rep->notes)
                            <div class="text-[10px] text-slate-500 italic pt-1 border-t border-slate-200">
                                "{{ $rep->notes }}"
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons per card -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        @if($rep->whatsapp_url)
                            <a href="{{ $rep->whatsapp_url }}" target="_blank"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 text-xs font-bold transition"
                               title="Chat WhatsApp Perwakilan">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                <span>WhatsApp</span>
                            </a>
                        @endif

                        @if($rep->email)
                            <a href="mailto:{{ $rep->email }}"
                               class="p-1.5 rounded-xl text-slate-500 hover:text-teal-700 hover:bg-teal-50 border border-slate-200 transition"
                               title="Kirim Email">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="openEditRepModal({{ json_encode($rep) }})"
                                class="p-1.5 rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 border border-slate-200 transition"
                                title="Edit Kontak">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>

                        <form action="{{ route('admin.periods.representatives.destroy', [$period->id, $rep->id]) }}" method="POST"
                              onsubmit="return confirm('Hapus data kontak perwakilan ini dari periode {{ $period->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 transition"
                                    title="Hapus Dari Periode Ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl border border-slate-200 p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-base font-extrabold text-slate-800">Belum Ada Kontak Perwakilan Terdata di Periode Ini</h3>
                <p class="text-xs text-slate-500 mt-1.5 max-w-md mx-auto leading-relaxed">
                    Data kontak perwakilan mahasiswa untuk Periode <strong>{{ $period->name }}</strong> belum diinputkan atau belum disinkronkan.
                </p>
                @if($availableUkms->isNotEmpty())
                    <button type="button" onclick="document.getElementById('modal-add-representative').classList.remove('hidden')"
                            class="mt-4 px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold transition inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Kontak Perwakilan Sekarang</span>
                    </button>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="p-4 bg-white rounded-2xl border border-slate-200/90 shadow-2xs">
        {{ $representatives->links() }}
    </div>

</div>

<!-- ========================================================================= -->
<!-- MODAL: ADD REPRESENTATIVE TO THIS PERIOD                                  -->
<!-- ========================================================================= -->
<div id="modal-add-representative" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-7 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-5">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Catat Kontak Perwakilan Mahasiswa</h3>
                <p class="text-[11px] text-slate-500">Masa Bakti Periode {{ $period->name }} (1 Mahasiswa / UKM)</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-representative').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.periods.representatives.store', $period->id) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pilih UKM</label>
                <select name="ukm_id" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">Pilih UKM yang Belum Terdata</option>
                    @foreach($availableUkms as $availUkm)
                        <option value="{{ $availUkm->id }}">{{ $availUkm->name }} ({{ $availUkm->category->name }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap Mahasiswa</label>
                    <input type="text" name="name" required placeholder="Contoh: Ahmad Farhan"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jabatan Periode Ini</label>
                    <input type="text" name="position" value="Ketua / Penanggung Jawab UKM" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM Mahasiswa</label>
                    <input type="text" name="nim" placeholder="220102001"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jurusan / Program Studi</label>
                    <input type="text" name="department" placeholder="Pendidikan Jasmani"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="phone" required placeholder="081234567890"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Mahasiswa</label>
                    <input type="email" name="email" placeholder="mahasiswa@unsil.ac.id"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Instagram (Opsional)</label>
                    <input type="text" name="instagram" placeholder="@username"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Misal: Alumni angkatan 2021"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-add-representative').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                    Simpan Kontak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: EDIT REPRESENTATIVE                                                -->
<!-- ========================================================================= -->
<div id="modal-edit-representative" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-7 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-5">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Perbarui Kontak Perwakilan</h3>
                <p id="edit-rep-ukm-name" class="text-[11px] text-emerald-800 font-bold"></p>
            </div>
            <button type="button" onclick="document.getElementById('modal-edit-representative').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-representative" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap Mahasiswa</label>
                    <input type="text" name="name" id="edit-rep-name" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jabatan Periode Ini</label>
                    <input type="text" name="position" id="edit-rep-position" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM Mahasiswa</label>
                    <input type="text" name="nim" id="edit-rep-nim"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jurusan / Program Studi</label>
                    <input type="text" name="department" id="edit-rep-department"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="phone" id="edit-rep-phone" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Mahasiswa</label>
                    <input type="email" name="email" id="edit-rep-email"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Instagram (Opsional)</label>
                    <input type="text" name="instagram" id="edit-rep-instagram"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" id="edit-rep-notes"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-representative').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: BROADCAST / COPY CONTACT LIST                                      -->
<!-- ========================================================================= -->
<div id="modal-broadcast" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full p-6 sm:p-7 shadow-2xl relative">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Salin Daftar Kontak Perwakilan</h3>
                <p class="text-[11px] text-slate-500">Format teks siap disalin untuk WhatsApp broadcast atau arsip Admin.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-broadcast').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <textarea id="broadcast-textarea" rows="12" readonly
                  class="w-full text-xs p-3.5 rounded-2xl border border-slate-300 bg-slate-50 font-mono focus:outline-none select-all leading-relaxed"></textarea>

        <div class="flex items-center justify-between pt-4 border-t border-slate-100 mt-4">
            <span id="copy-success-hint" class="text-xs font-bold text-emerald-700 hidden">
                &check; Berhasil disalin ke clipboard!
            </span>
            <div class="flex items-center gap-2 ml-auto">
                <button type="button" onclick="document.getElementById('modal-broadcast').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Tutup
                </button>
                <button type="button" onclick="copyBroadcastText()"
                        class="px-5 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 text-white text-xs font-bold shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                    <span>Salin Semua Teks</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openEditRepModal(rep) {
        document.getElementById('form-edit-representative').action = `/admin/periods/{{ $period->id }}/representatives/${rep.id}`;
        document.getElementById('edit-rep-ukm-name').textContent = rep.ukm ? rep.ukm.name : 'UKM';
        document.getElementById('edit-rep-name').value = rep.name || '';
        document.getElementById('edit-rep-position').value = rep.position || 'Ketua / Penanggung Jawab UKM';
        document.getElementById('edit-rep-nim').value = rep.nim || '';
        document.getElementById('edit-rep-department').value = rep.department || '';
        document.getElementById('edit-rep-phone').value = rep.phone || '';
        document.getElementById('edit-rep-email').value = rep.email || '';
        document.getElementById('edit-rep-instagram').value = rep.instagram || '';
        document.getElementById('edit-rep-notes').value = rep.notes || '';

        document.getElementById('modal-edit-representative').classList.remove('hidden');
    }

    function openBroadcastModal() {
        let text = `*DAFTAR KONTAK PERWAKILAN UKM MAHASISWA*\n` +
                   `*UNIVERSITAS SILIWANGI - PERIODE {{ $period->name }}*\n` +
                   `--------------------------------------------------\n\n`;

        @foreach($representatives as $idx => $r)
            text += `{{ $loop->iteration }}. *{{ $r->ukm->name }}*\n` +
                    `   Nama : {{ $r->name }} ({{ $r->position }})\n` +
                    `   NIM  : {{ $r->nim ?? '-' }}\n` +
                    `   No HP: {{ $r->phone ?? '-' }}\n` +
                    `   Email: {{ $r->email ?? '-' }}\n\n`;
        @endforeach

        document.getElementById('broadcast-textarea').value = text;
        document.getElementById('copy-success-hint').classList.add('hidden');
        document.getElementById('modal-broadcast').classList.remove('hidden');
    }

    function copyBroadcastText() {
        const textarea = document.getElementById('broadcast-textarea');
        textarea.select();
        navigator.clipboard.writeText(textarea.value).then(() => {
            const hint = document.getElementById('copy-success-hint');
            hint.classList.remove('hidden');
            setTimeout(() => hint.classList.add('hidden'), 3000);
        });
    }
</script>
@endsection
