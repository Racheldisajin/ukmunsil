@extends('layouts.dashboard')

@section('title', 'Surat Izin Kegiatan (SIK) UKM')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        {{ $ukm ? $ukm->name : 'Permohonan SIK Mandiri' }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                        Manajemen SIK Resmi
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Surat Izin Kegiatan (SIK)
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Pengajuan permohonan izin resmi kegiatan ormawa (Internal &amp; Eksternal) yang ditinjau dan diterbitkan langsung oleh Biro Kemahasiswaan Universitas.
                </p>
            </div>

            <div class="flex flex-row items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('sik.verify') }}"
                   class="px-3.5 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-2xs transition inline-flex items-center gap-1.5 whitespace-nowrap"
                   title="Buka portal verifikasi keabsahan nomor surat SIK resmi">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Verifikasi SIK</span>
                </a>
                <a href="{{ route('mahasiswa.permits.create', ['type' => 'internal']) }}"
                   class="px-4 py-2.5 rounded-2xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-sm shadow-teal-600/20 transition inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>+ SIK Internal</span>
                </a>
                <a href="{{ route('mahasiswa.permits.create', ['type' => 'external']) }}"
                   class="px-4 py-2.5 rounded-2xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold shadow-sm shadow-purple-700/20 transition inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>+ SIK Eksternal</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Quick Stats Cards (Clean White) -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4">
        <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total SIK</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">Riwayat pengajuan</span>
        </div>

        <div class="bg-white rounded-3xl border border-amber-200 p-4 sm:p-5 shadow-xs bg-amber-50/20">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 block">Menunggu Tinjauan</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</div>
            <span class="text-[11px] text-amber-700 mt-0.5 block">Dalam proses review</span>
        </div>

        <div class="bg-white rounded-3xl border border-emerald-200 p-4 sm:p-5 shadow-xs bg-emerald-50/20">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800 block">SIK Disetujui</span>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['approved'] }}</div>
            <span class="text-[11px] text-emerald-700 mt-0.5 block">Surat resmi terbit</span>
        </div>

        <div class="bg-white rounded-3xl border border-teal-200 p-4 sm:p-5 shadow-xs bg-teal-50/20">
            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800 block">Kegiatan Internal</span>
            <div class="text-2xl font-black text-teal-700 mt-1">{{ $stats['internal'] }}</div>
            <span class="text-[11px] text-teal-700 mt-0.5 block">Di lingkungan kampus</span>
        </div>

        <div class="bg-white rounded-3xl border border-purple-200 p-4 sm:p-5 shadow-xs bg-purple-50/20 col-span-2 lg:col-span-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-purple-800 block">Kegiatan Eksternal</span>
            <div class="text-2xl font-black text-purple-700 mt-1">{{ $stats['external'] }}</div>
            <span class="text-[11px] text-purple-700 mt-0.5 block">Di luar kampus / mitra</span>
        </div>
    </div>

    <!-- Filter and Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
        <form method="GET" action="{{ route('mahasiswa.permits.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari Kegiatan / No. SIK</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."
                       class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-medium">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lingkup Kegiatan</label>
                <select name="type" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-semibold text-slate-700">
                    <option value="">Semua Lingkup (Internal &amp; Eksternal)</option>
                    <option value="internal" {{ request('type') === 'internal' ? 'selected' : '' }}>Kegiatan Internal (Dalam Kampus)</option>
                    <option value="external" {{ request('type') === 'external' ? 'selected' : '' }}>Kegiatan Eksternal (Luar Kampus)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status Tinjauan</label>
                <select name="status" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-semibold text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Tinjauan</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui (Diterbitkan)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak / Revisi</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai Terlaksana</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 py-2 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['q', 'type', 'status']))
                    <a href="{{ route('mahasiswa.permits.index') }}"
                       class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- SIK Permits List -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Pengajuan Surat Izin Kegiatan (SIK)</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Seluruh permohonan izin kegiatan resmi untuk masa kepengurusan berjalan.</p>
            </div>
            <span class="text-xs font-extrabold text-slate-500">
                Menampilkan {{ $permits->total() }} SIK
            </span>
        </div>

        @if($permits->isEmpty())
            <div class="text-center py-16 px-4 space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl">
                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Belum Ada Pengajuan SIK</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                    Setiap kegiatan resmi UKM (baik di dalam lingkungan kampus maupun di luar kampus) wajib memiliki Surat Izin Kegiatan (SIK) yang disetujui oleh Kemahasiswaan.
                </p>
                <div class="pt-2 flex justify-center gap-2">
                    <a href="{{ route('mahasiswa.permits.create', ['type' => 'internal']) }}"
                       class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold hover:bg-teal-700 transition">
                        + Ajukan SIK Internal
                    </a>
                    <a href="{{ route('mahasiswa.permits.create', ['type' => 'external']) }}"
                       class="px-4 py-2 rounded-xl bg-purple-700 text-white text-xs font-bold hover:bg-purple-800 transition">
                        + Ajukan SIK Eksternal
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-extrabold">
                        <tr>
                            <th class="py-3 px-5 min-w-[220px]">Kegiatan &amp; Lingkup</th>
                            <th class="py-3 px-4 min-w-[140px]">Waktu &amp; Lokasi</th>
                            <th class="py-3 px-4 min-w-[140px]">Penanggung Jawab</th>
                            <th class="py-3 px-4 min-w-[150px]">Status &amp; No. SIK</th>
                            <th class="py-3 px-5 min-w-[200px] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($permits as $permit)
                            @php
                                $typeBadge = $permit->getTypeBadge();
                                $statusBadge = $permit->getStatusBadge();
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-5">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border whitespace-nowrap shrink-0 {{ $typeBadge['bg'] }}">
                                                {{ $typeBadge['label'] }}
                                            </span>
                                            @if($permit->activity)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/80 whitespace-nowrap shrink-0">
                                                    Proker Terhubung
                                                </span>
                                            @endif
                                        </div>
                                        <p class="font-extrabold text-slate-900 text-xs sm:text-sm line-clamp-1">{{ $permit->title }}</p>
                                        <p class="text-[11px] text-slate-400 flex items-center gap-2">
                                            <span>Diajukan: {{ $permit->created_at->translatedFormat('d M Y') }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $permit->participant_count }} Peserta</span>
                                        </p>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <div class="space-y-0.5">
                                        <p class="font-semibold text-slate-800 whitespace-nowrap">
                                            {{ $permit->start_date->translatedFormat('d M Y') }}
                                            @if($permit->end_date && $permit->end_date->ne($permit->start_date))
                                                &minus; {{ $permit->end_date->translatedFormat('d M Y') }}
                                            @endif
                                        </p>
                                        <p class="text-[11px] text-slate-400 truncate max-w-[200px] flex items-center gap-1" title="{{ $permit->location }}">
                                            <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="truncate">{{ $permit->location }}</span>
                                        </p>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $permit->person_in_charge_name }}</p>
                                        <p class="text-[11px] text-slate-400 font-mono whitespace-nowrap">{{ $permit->person_in_charge_phone }}</p>
                                    </div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border whitespace-nowrap {{ $statusBadge['bg'] }}">
                                            <span>{{ $statusBadge['label'] }}</span>
                                        </span>
                                        @if($permit->permit_number)
                                            <p class="text-[11px] font-mono font-bold text-emerald-800 block truncate max-w-[180px]" title="{{ $permit->permit_number }}">
                                                {{ $permit->permit_number }}
                                            </p>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-4 px-5 text-right">
                                    <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                        <a href="{{ route('mahasiswa.permits.show', $permit->id) }}"
                                           class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-xs transition shadow-2xs">
                                            Detail
                                        </a>

                                        <!-- 1. Cetak Surat Permohonan Pengajuan Mahasiswa -->
                                        <a href="{{ route('mahasiswa.permits.request.print', $permit->id) }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-800 border border-teal-200 font-bold text-xs transition flex items-center gap-1"
                                           title="Cetak Surat Permohonan Pengajuan dari Mahasiswa ke Kemahasiswaan">
                                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Permohonan</span>
                                        </a>

                                        <!-- 2. Cetak Surat Balasan Resmi SIK (Jika Disetujui / Terbit) -->
                                        @if($permit->isApproved() || $permit->isLetterSent())
                                            <a href="{{ route('mahasiswa.permits.letter.print', $permit->id) }}" target="_blank"
                                               class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-sm"
                                               title="Cetak Surat Balasan Izin Kegiatan Resmi dari Wakil Rektor III">
                                                <svg class="w-3.5 h-3.5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                <span>Surat Balasan (Resmi)</span>
                                            </a>
                                        @elseif($permit->isPending())
                                            <form action="{{ route('mahasiswa.permits.cancel', $permit->id) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan permohonan SIK ini?');">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-xl text-rose-600 hover:bg-rose-50 border border-rose-200 font-bold text-xs transition">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100 bg-white">
                {{ $permits->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

