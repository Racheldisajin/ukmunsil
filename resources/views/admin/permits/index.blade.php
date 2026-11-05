@extends('layouts.dashboard')

@section('title', 'Manajemen SIK Kegiatan - Biro Kemahasiswaan')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Biro Kemahasiswaan &amp; Alumni
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        Penerbitan SIK Resmi
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Manajemen Surat Izin Kegiatan (SIK)
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Pengawasan, penelaahan, dan penerbitan izin resmi untuk seluruh kegiatan ormawa (kegiatan internal dalam kampus &amp; kegiatan eksternal luar kampus).
                </p>
            </div>

            <div class="flex flex-row items-center gap-2 sm:gap-3 shrink-0">
                @if(!auth()->user()->isWr3() && !auth()->user()->isBendahara())
                    <a href="{{ route('admin.permits.create') }}"
                       class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white text-xs font-bold transition inline-flex items-center gap-2 shadow-md shadow-emerald-950/20 whitespace-nowrap">
                        <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Input SIK Manual</span>
                    </a>
                @endif
                <a href="{{ route('sik.verify') }}" target="_blank"
                   class="px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-300 transition inline-flex items-center gap-2 shadow-2xs whitespace-nowrap">
                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Laman Verifikasi Publik</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats Cards (Clean White Theme) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-8 gap-3 sm:gap-3.5">
        <a href="{{ route('admin.permits.index') }}"
           class="bg-white rounded-3xl border border-slate-200 p-4 shadow-xs hover:border-emerald-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total SIK</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Seluruh permohonan</span>
        </a>

        <a href="{{ route('admin.permits.index', ['status' => 'pending']) }}"
           class="bg-white rounded-3xl border border-amber-300 p-4 shadow-xs bg-amber-50/20 hover:border-amber-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800 block">Menunggu Review</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</div>
            <span class="text-[10px] text-amber-700 mt-0.5 block font-semibold">Butuh telaah</span>
        </a>

        <a href="{{ route('admin.permits.index', ['status' => 'approved']) }}"
           class="bg-white rounded-3xl border border-emerald-200 p-4 shadow-xs bg-emerald-50/20 hover:border-emerald-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800 block">SIK Disetujui</span>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['approved'] }}</div>
            <span class="text-[10px] text-emerald-700 mt-0.5 block">Surat aktif</span>
        </a>

        <!-- Highlight Surat Balasan Terbit -->
        <a href="{{ route('admin.permits.index', ['letter_status' => 'sent']) }}"
           class="bg-white rounded-3xl border-2 border-emerald-400 p-4 shadow-xs bg-emerald-50/30 hover:border-emerald-500 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-900 block flex items-center gap-1">
                <span>Terkirim Mhs</span>
            </span>
            <div class="text-2xl font-black text-emerald-800 mt-1">{{ $stats['letter_sent'] }}</div>
            <span class="text-[10px] text-emerald-700 mt-0.5 block font-bold">Siap diunduh ormawa</span>
        </a>

        <!-- Highlight Menunggu TTD Warek 3 -->
        <a href="{{ route('admin.permits.index', ['letter_status' => 'sent_to_wr3']) }}"
           class="bg-white rounded-3xl border-2 border-amber-300 p-4 shadow-xs bg-amber-50/30 hover:border-amber-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-900 block flex items-center gap-1">
                <span>TTD Warek 3</span>
            </span>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $stats['letter_waiting_wr3'] ?? 0 }}</div>
            <span class="text-[10px] text-amber-700 mt-0.5 block font-semibold">Menunggu TTD WR 3</span>
        </a>

        <!-- Highlight Sudah Di-TTD Warek 3 -->
        <a href="{{ route('admin.permits.index', ['letter_status' => 'signed']) }}"
           class="bg-white rounded-3xl border-2 border-purple-300 p-4 shadow-xs bg-purple-50/30 hover:border-purple-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-purple-900 block flex items-center gap-1">
                <span>Sudah Di-TTD</span>
            </span>
            <div class="text-2xl font-black text-purple-700 mt-1">{{ $stats['letter_signed'] ?? 0 }}</div>
            <span class="text-[10px] text-purple-700 mt-0.5 block font-semibold">Siap dikirim operator</span>
        </a>

        <!-- Highlight Perlu Surat Balasan -->
        <a href="{{ route('admin.permits.index', ['letter_status' => 'pending']) }}"
           class="bg-white rounded-3xl border-2 border-indigo-300 p-4 shadow-xs bg-indigo-50/30 hover:border-indigo-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-900 block flex items-center gap-1">
                <span>Draft Operator</span>
            </span>
            <div class="text-2xl font-black text-indigo-700 mt-1">{{ $stats['letter_pending'] }}</div>
            <span class="text-[10px] text-indigo-600 mt-0.5 block font-semibold">Belum diajukan</span>
        </a>

        <a href="{{ route('admin.permits.index', ['type' => 'internal']) }}"
           class="bg-white rounded-3xl border border-teal-200 p-4 shadow-xs bg-teal-50/20 hover:border-teal-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800 block">Keg. Internal</span>
            <div class="text-2xl font-black text-teal-700 mt-1">{{ $stats['internal'] }}</div>
            <span class="text-[10px] text-teal-700 mt-0.5 block">Dalam kampus</span>
        </a>

        <a href="{{ route('admin.permits.index', ['organizer_filter' => 'non_ukm']) }}"
           class="bg-white rounded-3xl border border-indigo-200 p-4 shadow-xs bg-indigo-50/20 hover:border-indigo-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-800 block">Non-UKM Manual</span>
            <div class="text-2xl font-black text-indigo-700 mt-1">{{ $stats['non_ukm'] ?? 0 }}</div>
            <span class="text-[10px] text-indigo-700 mt-0.5 block">Ketik manual</span>
        </a>

        <a href="{{ route('admin.permits.index', ['status' => 'rejected']) }}"
           class="bg-white rounded-3xl border border-rose-200 p-4 shadow-xs bg-rose-50/20 hover:border-rose-400 transition block">
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-800 block">Ditolak</span>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $stats['rejected'] }}</div>
            <span class="text-[10px] text-rose-700 mt-0.5 block">Perlu revisi</span>
        </a>
    </div>

    <!-- Filter and Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
        <form method="GET" action="{{ route('admin.permits.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-7 gap-3">
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari Kegiatan / No. SIK</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Judul, No SIK, No Surat, PJ, Ormawa..."
                       class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-medium">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Penyelenggara</label>
                <select name="organizer_filter" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-semibold text-slate-700">
                    <option value="">-- Semua Entitas --</option>
                    <option value="ukm" {{ request('organizer_filter') === 'ukm' ? 'selected' : '' }}>UKM Terdaftar</option>
                    <option value="non_ukm" {{ request('organizer_filter') === 'non_ukm' ? 'selected' : '' }}>Non-UKM / Manual</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Pilih UKM</label>
                <select name="ukm_id" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-semibold text-slate-700">
                    <option value="">-- Semua UKM ({{ $ukms->count() }}) --</option>
                    @foreach($ukms as $u)
                        <option value="{{ $u->id }}" {{ request('ukm_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Surat Balasan Dinas</label>
                <select name="letter_status" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-semibold text-slate-700">
                    <option value="">-- Semua Surat Balasan --</option>
                    <option value="sent" {{ request('letter_status') === 'sent' ? 'selected' : '' }}>Sudah Terbit (Terkirim)</option>
                    <option value="pending" {{ request('letter_status') === 'pending' ? 'selected' : '' }}>Belum Terbit (Perlu Dibuat)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status SIK</label>
                <select name="status" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-emerald-600 font-semibold text-slate-700">
                    <option value="">Semua Status SIK</option>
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
                    <span>Terapkan</span>
                </button>
                @if(request()->hasAny(['q', 'type', 'status', 'ukm_id', 'organizer_filter', 'letter_status']))
                    <a href="{{ route('admin.permits.index') }}"
                       class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table of Permits -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Permohonan Surat Izin Kegiatan</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Seluruh permohonan yang diajukan oleh UKM untuk ditelaah oleh Biro Kemahasiswaan.</p>
            </div>
            <span class="text-xs font-extrabold text-slate-500">
                Total {{ $permits->total() }} Permohonan
            </span>
        </div>

        @if($permits->isEmpty())
            <div class="text-center py-16 px-4 space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl">
                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Tidak Ada Permohonan SIK</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                    Tidak ditemukan permohonan izin kegiatan yang sesuai dengan kriteria filter saat ini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-extrabold">
                        <tr>
                            <th class="py-3.5 px-5 min-w-[240px]">Ormawa (UKM) &amp; Acara</th>
                            <th class="py-3.5 px-4 min-w-[130px]">Lingkup</th>
                            <th class="py-3.5 px-4 min-w-[140px]">Jadwal &amp; Lokasi</th>
                            <th class="py-3.5 px-4 min-w-[150px]">Penanggung Jawab</th>
                            <th class="py-3.5 px-4 min-w-[160px]">Status &amp; No. SIK</th>
                            <th class="py-3.5 px-4 min-w-[160px]">Surat Balasan Resmi</th>
                            <th class="py-3.5 px-5 min-w-[120px] text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($permits as $permit)
                            @php
                                $typeBadge = $permit->getTypeBadge();
                                $statusBadge = $permit->getStatusBadge();
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition {{ $permit->isPending() ? 'bg-amber-50/15' : '' }}">
                                <td class="py-4 px-5">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-extrabold text-slate-900 text-xs sm:text-sm">{{ $permit->organizer_display }}</span>
                                            @if($permit->ukm)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/80 whitespace-nowrap shrink-0">
                                                    {{ $permit->ukm->category->name ?? 'UKM' }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 whitespace-nowrap shrink-0">
                                                    Non-UKM Manual
                                                </span>
                                            @endif
                                        </div>
                                        <p class="font-semibold text-slate-700 text-xs line-clamp-1">{{ $permit->title }}</p>
                                        <p class="text-[11px] text-slate-400">
                                            Diajukan: {{ $permit->created_at->translatedFormat('d M Y H:i') }}
                                        </p>
                                    </div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="space-y-0.5">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border whitespace-nowrap {{ $typeBadge['bg'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $permit->isInternal() ? 'bg-teal-500' : 'bg-purple-500' }}"></span>
                                            <span>{{ $typeBadge['label'] }}</span>
                                        </span>
                                        <p class="text-[10px] text-slate-400 pl-2 font-medium">{{ $typeBadge['sublabel'] ?? ($permit->isInternal() ? 'Dalam Kampus' : 'Luar Kampus') }}</p>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <div class="space-y-0.5">
                                        <p class="font-semibold text-slate-800 whitespace-nowrap">
                                            {{ $permit->start_date->translatedFormat('d F Y') }}
                                        </p>
                                        <p class="text-[11px] text-slate-400 truncate max-w-[180px] flex items-center gap-1" title="{{ $permit->location }}">
                                            <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="truncate">{{ $permit->location }}</span>
                                        </p>
                                        <p class="text-[10px] text-slate-400">
                                            {{ $permit->participant_count }} Peserta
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
                                            <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                                            <span>{{ $statusBadge['label'] }}</span>
                                        </span>
                                        @if($permit->permit_number)
                                            <p class="text-[11px] font-mono font-bold text-emerald-800 block truncate max-w-[170px]" title="{{ $permit->permit_number }}">
                                                {{ $permit->permit_number }}
                                            </p>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    @php $letterBadge = $permit->letter_status_badge; @endphp
                                    <div class="space-y-1.5">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $letterBadge['bg'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $letterBadge['dot'] }}"></span>
                                            <span>{{ $letterBadge['label'] }}</span>
                                        </span>

                                        @if($permit->letter_number)
                                            <p class="text-[10px] font-mono font-bold text-slate-800 truncate max-w-[140px]" title="{{ $permit->letter_number }}">
                                                {{ $permit->letter_number }}
                                            </p>
                                        @endif

                                        <div class="flex items-center gap-1.5 pt-0.5">
                                            @if($permit->isLetterSent())
                                                <a href="{{ route('admin.permits.letter.print', $permit->id) }}" target="_blank"
                                                   class="px-2.5 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[10px] inline-flex items-center gap-1 transition shadow-2xs whitespace-nowrap"
                                                   title="Cetak Format Surat Dinas UNSIL">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                    <span>Cetak</span>
                                                </a>
                                            @endif

                                            @if($permit->isLetterSigned() && in_array(auth()->user()->role, ['super_admin', 'admin', 'operator']))
                                                <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                                                   class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] inline-flex items-center gap-1 transition shadow-2xs whitespace-nowrap"
                                                   title="Kirim ke Mahasiswa">
                                                    <span>Kirim ke Mhs</span>
                                                </a>
                                            @elseif($permit->isLetterWaitingWr3() && auth()->user()->canApproveWr3())
                                                <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                                                   class="px-2.5 py-1 rounded-lg bg-purple-700 hover:bg-purple-800 text-white font-bold text-[10px] inline-flex items-center gap-1 transition shadow-2xs whitespace-nowrap"
                                                   title="Tandatangani Surat">
                                                    <span>TTD Surat</span>
                                                </a>
                                            @elseif(in_array(auth()->user()->role, ['super_admin', 'admin', 'operator', 'katim_kemahasiswaan', 'wr_3']))
                                                <a href="{{ route('admin.permits.letter.edit', $permit->id) }}"
                                                   class="px-2.5 py-1 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-bold text-[10px] inline-flex items-center gap-1 transition shadow-2xs whitespace-nowrap"
                                                   title="Kelola Surat Balasan">
                                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    <span>{{ $permit->isLetterDraft() ? 'Buat Surat' : 'Kelola' }}</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.permits.show', $permit->id) }}"
                                           class="px-3.5 py-1.5 rounded-xl {{ $permit->isPending() ? 'bg-amber-600 hover:bg-amber-700 text-white font-black shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold' }} text-xs transition">
                                            {{ $permit->isPending() ? 'Review SIK' : 'Detail' }}
                                        </a>

                                        @if($permit->isApproved())
                                            <a href="{{ route('admin.permits.print', $permit->id) }}" target="_blank"
                                               class="p-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 transition"
                                               title="Cetak Surat Izin Kegiatan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            </a>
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

