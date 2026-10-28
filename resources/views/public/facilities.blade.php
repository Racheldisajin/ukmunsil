@extends('layouts.public')

@section('title', 'Katalog Sarpras & Jadwal Penggunaan Ruangan Kampus - Universitas Siliwangi')

@section('content')
<div class="py-10 space-y-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Hero Header -->
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 border border-emerald-300 text-xs font-bold">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Transparansi Sarana & Prasarana Kampus</span>
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Katalog Fasilitas & Jadwal Agenda Ruangan</h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                Informasi ketersediaan aula, gedung, lapangan olahraga, serta peralatan multimedia kampus untuk menunjang kegiatan kemahasiswaan dan ormawa Universitas Siliwangi.
            </p>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto text-xs font-bold pb-2 sm:pb-0">
                <a href="{{ route('facilities.index') }}"
                   class="px-4 py-2 rounded-xl transition shrink-0 {{ !$type ? 'bg-gradient-to-r from-emerald-700 to-teal-800 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    Semua Fasilitas
                </a>
                <a href="{{ route('facilities.index', ['type' => 'room']) }}"
                   class="px-4 py-2 rounded-xl transition shrink-0 {{ $type === 'room' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    Ruangan & Gedung
                </a>
                <a href="{{ route('facilities.index', ['type' => 'equipment']) }}"
                   class="px-4 py-2 rounded-xl transition shrink-0 {{ $type === 'equipment' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    Inventaris & Alat
                </a>
            </div>

            @auth
                @if(auth()->user()->isStudent())
                    <a href="{{ route('mahasiswa.facilities.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-2 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Ajukan Peminjaman</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1.5 shrink-0">
                    <span>Login Pengurus UKM</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @endauth
        </div>

        <!-- Facilities Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $f)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col group">
                    <div class="h-48 bg-slate-100 relative overflow-hidden">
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

                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">{{ $f->category ?? 'Sarana Umum' }}</span>
                            <h3 class="text-base font-extrabold text-slate-900 leading-snug group-hover:text-emerald-700 transition">{{ $f->name }}</h3>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <span>{{ $f->location ?? 'Universitas Siliwangi' }}</span>
                            </p>
                            @if($f->description)
                                <p class="text-xs text-slate-600 mt-3 line-clamp-3 leading-relaxed">
                                    {{ $f->description }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span>Tersedia untuk Ormawa</span>
                            </span>
                            <a href="{{ route('facilities.index', ['facility_id' => $f->id]) }}"
                               class="font-bold text-slate-600 hover:text-emerald-700 underline text-[11px]">
                                Cek Jadwal &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Schedule of Approved Bookings (Calendar Transparency) -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs space-y-4 p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <span>Jadwal Penggunaan Ruangan & Fasilitas Terjadwal</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Daftar agenda kegiatan ormawa yang telah mengantongi izin resmi Biro Kemahasiswaan.</p>
                </div>
                @if($facilityId)
                    <a href="{{ route('facilities.index') }}" class="text-xs font-bold text-rose-600 hover:underline">
                        &times; Reset Filter Fasilitas
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Tanggal & Jam</th>
                            <th class="py-3 px-4">Fasilitas Kampus</th>
                            <th class="py-3 px-4">Organisasi / UKM</th>
                            <th class="py-3 px-4">Agenda Kegiatan</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @forelse($approvedBookings as $ab)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-bold text-slate-900">{{ $ab->start_time->isoFormat('dddd, D MMMM Y') }}</p>
                                    <p class="text-[11px] font-mono text-slate-500">{{ $ab->start_time->format('H:i') }} - {{ $ab->end_time->format('H:i') }} WIB</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-900">{{ $ab->facility->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $ab->facility->location ?? '-' }}</p>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-emerald-800">
                                    {{ $ab->ukm->name }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-800">
                                    {{ $ab->purpose }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        <span>Terjadwal Resmi</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400">
                                    <p class="text-xs font-semibold">Tidak ada jadwal peminjaman pada periode mendatang untuk filter ini.</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Semua ruangan dan fasilitas pada tanggal ini berstatus siap dipinjam.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($approvedBookings->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $approvedBookings->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

