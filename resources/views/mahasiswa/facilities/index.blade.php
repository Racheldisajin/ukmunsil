@extends('layouts.dashboard')

@section('title', 'Peminjaman Fasilitas & Ruangan')
@section('header_title', 'Peminjaman Sarana, Prasarana & Ruangan Kampus')

@section('content')
<div class="space-y-8">
    <!-- Top Banner & Action Header -->
    <div class="bg-gradient-to-r from-emerald-800 via-teal-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>Sistem Reservasi & Validasi Anti-Bentrok</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-black tracking-tight text-white">Layanan Peminjaman Sarpras & Ruangan UKM</h3>
                <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                    Pengurus <span class="font-bold text-amber-300">{{ $ukm->name }}</span> dapat mengajukan izin peminjaman gedung, aula, ruang rapat, dan perlengkapan sarana kampus dengan validasi otomatis agar tidak bentrok dengan agenda ormawa lainnya.
                </p>
            </div>
            <a href="{{ route('mahasiswa.facilities.create') }}"
               class="px-5 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs sm:text-sm font-extrabold shadow-lg shadow-amber-500/25 transition transform hover:-translate-y-0.5 flex items-center gap-2.5 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan Peminjaman Baru</span>
            </a>
        </div>
    </div>

    <!-- Section: Riwayat Pengajuan Peminjaman UKM -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h4 class="text-base font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    <span>Daftar Pengajuan Peminjaman {{ $ukm->name }}</span>
                </h4>
                <p class="text-xs text-slate-500 mt-1">Status verifikasi berkas permohonan peminjaman ruangan dan peralatan oleh Biro Kemahasiswaan.</p>
            </div>
            <span class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-xl self-start sm:self-auto">
                Total: {{ $bookings->total() }} Pengajuan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Kode & Fasilitas</th>
                        <th class="py-3.5 px-4">Agenda / Keperluan</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Jadwal Penggunaan</th>
                        <th class="py-3.5 px-4">Penanggung Jawab</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($bookings as $b)
                        @php
                            $badge = $b->getStatusBadgeDetails();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <span class="font-mono text-[10px] text-teal-800 bg-teal-50 px-2 py-0.5 rounded border border-teal-200 font-bold block w-fit mb-1">
                                    {{ $b->booking_code }}
                                </span>
                                <p class="font-bold text-slate-900 text-xs flex items-center gap-1.5">
                                    @if($b->facility->isRoom())
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                    @endif
                                    <span>{{ $b->facility->name }}</span>
                                </p>
                                <p class="text-[11px] text-slate-400">{{ $b->facility->location ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 max-w-[220px]">
                                <p class="font-bold text-slate-800 truncate" title="{{ $b->purpose }}">{{ $b->purpose }}</p>
                                @if($b->activity)
                                    <span class="text-[10px] text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-full inline-block mt-0.5">
                                        Proker: {{ $b->activity->title }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="text-[11px]">
                                    <p class="font-bold text-slate-900">{{ $b->start_time->isoFormat('D MMM Y') }}</p>
                                    <p class="text-slate-500 font-mono">{{ $b->start_time->format('H:i') }} - {{ $b->end_time->format('H:i') }} WIB</p>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <p class="font-bold text-slate-900">{{ $b->borrower_name }}</p>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $b->borrower_phone }}</p>
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('mahasiswa.facilities.show', $b) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Detail
                                    </a>
                                    @if($b->isApproved())
                                        <a href="{{ route('mahasiswa.facilities.print', $b) }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 text-xs font-bold transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            <span>Slip</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm font-bold text-slate-600">Belum Ada Pengajuan Peminjaman</p>
                                <p class="text-xs text-slate-400 mt-1">Pilih fasilitas kampus di bawah ini dan ajukan kebutuhan ruangan atau peralatan untuk proker UKM Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    <!-- Section: Katalog Fasilitas Kampus Tersedia -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-lg font-black text-slate-900 tracking-tight">Katalog Sarana & Prasarana Kampus</h4>
                <p class="text-xs text-slate-500">Pilih fasilitas yang siap dipinjam untuk mendukung kegiatan ormawa.</p>
            </div>
            <!-- Type Filters -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-2xl text-xs font-bold self-start sm:self-auto">
                <a href="{{ route('mahasiswa.facilities.index') }}"
                   class="px-3 py-1.5 rounded-xl transition {{ !$typeFilter ? 'bg-white text-emerald-950 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Semua
                </a>
                <a href="{{ route('mahasiswa.facilities.index', ['type' => 'room']) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ $typeFilter === 'room' ? 'bg-white text-emerald-950 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Ruangan & Gedung
                </a>
                <a href="{{ route('mahasiswa.facilities.index', ['type' => 'equipment']) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ $typeFilter === 'equipment' ? 'bg-white text-emerald-950 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Inventaris & Alat
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $f)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col group">
                    <!-- Image Banner -->
                    <div class="h-44 bg-slate-100 relative overflow-hidden">
                        <img src="{{ $f->image ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80' }}"
                             alt="{{ $f->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider backdrop-blur-md {{ $f->isRoom() ? 'bg-emerald-900/80 text-emerald-200 border border-emerald-500/30' : 'bg-blue-900/80 text-blue-200 border border-blue-500/30' }}">
                            {{ $f->isRoom() ? 'Ruangan / Gedung' : 'Inventaris / Alat' }}
                        </span>
                        @if($f->capacity)
                            <span class="absolute bottom-3 left-3 text-white text-xs font-bold flex items-center gap-1.5 drop-shadow">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Kapasitas: {{ number_format($f->capacity) }} Orang</span>
                            </span>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">{{ $f->category ?? 'Sarana Umum' }}</span>
                            <h5 class="text-sm font-extrabold text-slate-900 leading-snug group-hover:text-emerald-700 transition">{{ $f->name }}</h5>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <span>{{ $f->location ?? 'Universitas Siliwangi' }}</span>
                            </p>
                            @if($f->description)
                                <p class="text-xs text-slate-600 mt-2.5 line-clamp-2 leading-relaxed">
                                    {{ $f->description }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span>Tersedia</span>
                            </span>
                            <a href="{{ route('mahasiswa.facilities.create', ['facility_id' => $f->id]) }}"
                               class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm shadow-emerald-900/20 transition flex items-center gap-1.5">
                                <span>Pinjam</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Section: Transparansi Jadwal Fasilitas Terpakai (Upcoming Bookings) -->
    @if($upcomingBookings->isNotEmpty())
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <span>Jadwal Penggunaan Fasilitas Kampus Terdekat</span>
                    </h4>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi jadwal yang telah disetujui resmi untuk menghindari bentrok kegiatan.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($upcomingBookings as $ub)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            {{ $ub->start_time->format('d') }}<br>{{ $ub->start_time->format('M') }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $ub->facility->name }}</p>
                            <p class="text-[11px] text-emerald-800 font-semibold truncate">{{ $ub->ukm->name }}</p>
                            <p class="text-[11px] text-slate-500 mt-1 font-mono">
                                {{ $ub->start_time->format('H:i') }} - {{ $ub->end_time->format('H:i') }} WIB
                            </p>
                            <p class="text-[10px] text-slate-400 mt-0.5 truncate">{{ $ub->purpose }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

