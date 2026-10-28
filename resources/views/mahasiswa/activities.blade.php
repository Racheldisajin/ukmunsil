@extends('layouts.dashboard')

@section('title', 'Kelola Kegiatan & Program Kerja - ' . $ukm->name)
@section('header_title', 'Program Kerja & Kegiatan UKM')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar & Stat Summary -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-slate-900">Agenda & Program Kerja UKM</h3>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                    {{ $activities->total() }} Kegiatan
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Seluruh agenda kegiatan, tiket HTM, serta dokumentasi foto kegiatan yang tampil di profil publik UKM.</p>
        </div>

        <div class="flex items-center gap-3 shrink-0 w-full sm:w-auto justify-end">
            @if($canUploadActivity)
                <button type="button" onclick="document.getElementById('modal-add-activity').classList.remove('hidden')"
                        class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Program Kerja</span>
                </button>
            @else
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold shrink-0">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Mode Baca (Akses Terbatas)</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Activities Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full table-fixed text-xs">
                <colgroup>
                    <col class="w-[38%]">
                    <col class="w-[24%]">
                    <col class="w-[14%]">
                    <col class="w-[11%]">
                    <col class="w-[13%]">
                </colgroup>
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80 text-[11px]">
                    <tr>
                        <th class="py-3 px-5 text-left">Kegiatan</th>
                        <th class="py-3 px-4 text-left">Jadwal & Lokasi</th>
                        <th class="py-3 px-2 text-center">Biaya / HTM</th>
                        <th class="py-3 px-2 text-center">Status</th>
                        <th class="py-3 px-3 text-center">Dokumentasi & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($activities as $act)
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Kegiatan -->
                            <td class="py-4 px-5 align-middle">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <img src="{{ $act->image_url }}" alt="{{ $act->title }}" class="w-16 h-12 rounded-xl object-cover border border-slate-200/90 shadow-2xs shrink-0 mt-0.5">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900 text-xs sm:text-sm leading-snug line-clamp-2" title="{{ $act->title }}">{{ $act->title }}</p>
                                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $act->description ?? 'Tidak ada deskripsi.' }}</p>
                                        
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            @php $catBadge = $act->category_badge; @endphp
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $catBadge['dot'] }}"></span>
                                                <span>{{ $catBadge['label'] }}</span>
                                            </span>
                                            @if($act->period)
                                                <div class="flex items-center gap-1 text-[10px] text-slate-400 font-medium">
                                                    <span>• Periode {{ $act->period->name }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Jadwal & Lokasi -->
                            <td class="py-4 px-4 align-middle">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex items-center gap-1.5 font-bold text-slate-800 text-xs">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $act->event_date ? $act->event_date->translatedFormat('d M Y') : 'Jadwal Segera' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-500 truncate" title="{{ $act->location }}">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="truncate">{{ $act->location ?? 'Kampus Utama' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Biaya / HTM -->
                            <td class="py-4 px-2 text-center align-middle">
                                @if($act->isPaid())
                                    <div class="flex flex-col items-center justify-center space-y-0.5">
                                        <span class="inline-flex items-center justify-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span>HTM {{ $act->formatted_price }}</span>
                                        </span>
                                        <span class="text-[9px] text-amber-800 font-medium">Bayar di Tempat (OTS)</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center justify-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Gratis (Free Entry)</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-2 text-center align-middle">
                                @php
                                    $statusConfigs = [
                                        'upcoming' => ['label' => 'Akan Datang', 'color' => 'bg-sky-50 text-sky-700 border-sky-200', 'dot' => 'bg-sky-500'],
                                        'ongoing' => ['label' => 'Berlangsung', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500 animate-pulse'],
                                        'completed' => ['label' => 'Selesai', 'color' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-400'],
                                    ];
                                    $st = $statusConfigs[$act->status] ?? ['label' => ucfirst($act->status), 'color' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-400'];
                                @endphp
                                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold border shadow-2xs whitespace-nowrap {{ $st['color'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $st['dot'] }} shrink-0"></span>
                                    <span>{{ $st['label'] }}</span>
                                </span>
                            </td>

                            <!-- Dokumentasi & Aksi -->
                            <td class="py-4 px-3 text-center align-middle">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Tombol Kelola Dokumentasi Foto -->
                                    <button type="button" onclick="openPhotosModal({{ json_encode($act) }}, {{ json_encode($act->photos) }})"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold transition shadow-2xs {{ $act->photos->count() > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-emerald-100' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-emerald-700' }}"
                                            title="Kelola Dokumentasi & Foto Acara">
                                        <svg class="w-3.5 h-3.5 {{ $act->photos->count() > 0 ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $act->photos->count() > 0 ? $act->photos->count() . ' Foto' : '+ Foto' }}</span>
                                    </button>

                                    @if($canUploadActivity)
                                        <!-- Edit Trigger -->
                                        <button type="button" onclick="openEditActivityModal({{ json_encode($act) }})"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-teal-700 hover:bg-teal-50 transition border border-transparent hover:border-teal-200" title="Edit Kegiatan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>

                                        <!-- Delete Form -->
                                        <form action="{{ route('mahasiswa.activities.destroy', $act->id) }}" method="POST" onsubmit="return confirm('Hapus kegiatan {{ $act->title }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition border border-transparent hover:border-rose-200" title="Hapus Kegiatan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 italic">
                                Belum ada kegiatan atau program kerja yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $activities->links() }}
        </div>
    </div>
</div>

@if($canUploadActivity)
<!-- Modal Add Activity -->
<div id="modal-add-activity" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 sm:p-6 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full shadow-2xl relative flex flex-col max-h-[90vh] my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0 bg-white">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-0.5">Tambah Program Kerja / Event</h3>
                <p class="text-xs text-slate-500">Informasikan kegiatan mendatang (Gratis atau Berbayar/HTM) untuk publik dan mahasiswa.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-activity').classList.add('hidden')"
                    class="p-2 -mr-2 -mt-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition shrink-0" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('mahasiswa.activities.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf

            <!-- Scrollable Form Body -->
            <div class="p-5 sm:p-6 overflow-y-auto flex-1 min-h-0 space-y-4 overscroll-contain">

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama / Judul Kegiatan</label>
                <input type="text" name="title" required placeholder="Contoh: Seminar Nasional AI 2026 atau Workshop Desain"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- Kategori Event: Gratis vs Berbayar -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Kategori Event</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2.5 p-3 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
                        <input type="radio" name="is_paid" value="0" checked onchange="toggleAddPaidFields(false)" class="text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <p class="text-xs font-bold text-slate-900">Event Gratis</p>
                            <p class="text-[10px] text-slate-500 leading-tight">Free entry & terbuka umum</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-2.5 p-3 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/60">
                        <input type="radio" name="is_paid" value="1" onchange="toggleAddPaidFields(true)" class="text-amber-600 focus:ring-amber-500">
                        <div>
                            <p class="text-xs font-bold text-slate-900">Event Berbayar (HTM)</p>
                            <p class="text-[10px] text-slate-500 leading-tight">HTM bayar di tempat saat acara (OTS)</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Paid Fields Container (Add Modal) -->
            <div id="add-paid-fields" class="hidden space-y-3 p-4 bg-amber-50/90 rounded-2xl border border-amber-200">
                <div class="p-2.5 bg-amber-100/80 rounded-xl text-[11px] text-amber-950 leading-relaxed flex items-start gap-2">
                    <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>Pemberitahuan HTM:</strong> Web hanya menampilkan informasi besaran HTM. Pembayaran tiket dilakukan langsung di tempat saat hadir (On The Spot), tanpa formulir pendaftaran di web.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider mb-1">Besaran HTM (Rp) &ndash; Bayar di Tempat (OTS)</label>
                    <input type="number" name="ticket_price" min="0" step="1000" placeholder="Contoh: 25000"
                           class="w-full text-xs p-2.5 rounded-xl border border-amber-300 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kategori Program Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="category" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="lomba">🏆 Lomba (Partisipasi Kompetisi)</option>
                        <option value="pelatihan">🎓 Pelatihan / Workshop / Seminar</option>
                        <option value="pelaksanaan_lomba">✨ Pelaksanaan Lomba (Penyelenggara)</option>
                        <option value="lainnya" selected>📅 Kegiatan Umum / Rutin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Kegiatan</label>
                    <select name="status" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="upcoming" selected>Akan Datang (Rencana)</option>
                        <option value="ongoing">Sedang Berlangsung</option>
                        <option value="completed">Selesai Terlaksana</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Pelaksanaan</label>
                    <input type="date" name="event_date"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                    <select name="period_id" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">-- Tanpa Periode Tertentu --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi / Tempat</label>
                    <input type="text" name="location" placeholder="Contoh: Auditorium Rektorat Lt. 3"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                    <select name="period_id" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">-- Tanpa Periode Tertentu --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Penjelasan Singkat</label>
                <textarea name="description" rows="3" placeholder="Tujuan, target peserta, dan rangkaian kegiatan..."
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Foto Poster / Dokumentasi</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            </div>

            <!-- Sticky Footer -->
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-3 shrink-0 rounded-b-3xl">
                <button type="button" onclick="document.getElementById('modal-add-activity').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition">
                    Simpan Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Activity -->
<div id="modal-edit-activity" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 sm:p-6 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full shadow-2xl relative flex flex-col max-h-[90vh] my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0 bg-white">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-0.5">Edit Program Kerja / Event</h3>
                <p class="text-xs text-slate-500">Perbarui informasi kegiatan UKM, jadwal, dan kategori biaya.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-edit-activity').classList.add('hidden')"
                    class="p-2 -mr-2 -mt-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition shrink-0" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-activity" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            @method('PUT')

            <!-- Scrollable Form Body -->
            <div class="p-5 sm:p-6 overflow-y-auto flex-1 min-h-0 space-y-4 overscroll-contain">

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama / Judul Kegiatan</label>
                <input type="text" name="title" id="edit-act-title" required
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- Kategori Event: Gratis vs Berbayar (Edit Modal) -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Kategori Event</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2.5 p-3 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60">
                        <input type="radio" name="is_paid" id="edit-act-free" value="0" onchange="toggleEditPaidFields(false)" class="text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <p class="text-xs font-bold text-slate-900">Event Gratis</p>
                            <p class="text-[10px] text-slate-500 leading-tight">Free entry & terbuka umum</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-2.5 p-3 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/60">
                        <input type="radio" name="is_paid" id="edit-act-paid" value="1" onchange="toggleEditPaidFields(true)" class="text-amber-600 focus:ring-amber-500">
                        <div>
                            <p class="text-xs font-bold text-slate-900">Event Berbayar (HTM)</p>
                            <p class="text-[10px] text-slate-500 leading-tight">HTM bayar di tempat saat acara (OTS)</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Paid Fields Container (Edit Modal) -->
            <div id="edit-paid-fields" class="hidden space-y-3 p-4 bg-amber-50/90 rounded-2xl border border-amber-200">
                <div class="p-2.5 bg-amber-100/80 rounded-xl text-[11px] text-amber-950 leading-relaxed flex items-start gap-2">
                    <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>Pemberitahuan HTM:</strong> Web hanya menampilkan informasi besaran HTM. Pembayaran tiket dilakukan langsung di tempat saat hadir (On The Spot), tanpa formulir pendaftaran di web.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider mb-1">Besaran HTM (Rp) &ndash; Bayar di Tempat (OTS)</label>
                    <input type="number" name="ticket_price" id="edit-act-price" min="0" step="1000" placeholder="Contoh: 25000"
                           class="w-full text-xs p-2.5 rounded-xl border border-amber-300 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kategori Program Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="category" id="edit-act-category" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="lomba">🏆 Lomba (Partisipasi Kompetisi)</option>
                        <option value="pelatihan">🎓 Pelatihan / Workshop / Seminar</option>
                        <option value="pelaksanaan_lomba">✨ Pelaksanaan Lomba (Penyelenggara)</option>
                        <option value="lainnya">📅 Kegiatan Umum / Rutin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Kegiatan</label>
                    <select name="status" id="edit-act-status" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="upcoming">Akan Datang (Rencana)</option>
                        <option value="ongoing">Sedang Berlangsung</option>
                        <option value="completed">Selesai Terlaksana</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Pelaksanaan</label>
                    <input type="date" name="event_date" id="edit-act-date"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                    <select name="period_id" id="edit-act-period" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">-- Tanpa Periode Tertentu --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi / Tempat</label>
                    <input type="text" name="location" id="edit-act-location"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                    <select name="period_id" id="edit-act-period" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">-- Tanpa Periode Tertentu --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Penjelasan Singkat</label>
                <textarea name="description" id="edit-act-desc" rows="3"
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ganti Foto Poster (Opsional)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            </div>

            <!-- Sticky Footer -->
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-3 shrink-0 rounded-b-3xl">
                <button type="button" onclick="document.getElementById('modal-edit-activity').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition">
                    Perbarui Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Modal Dokumentasi Foto Kegiatan -->
<div id="modal-photos-activity" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 sm:p-6 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-2xl w-full shadow-2xl relative flex flex-col max-h-[90vh] my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-center justify-between gap-4 shrink-0 bg-white">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-tight truncate" id="photo-modal-title">Dokumentasi & Foto Kegiatan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unggah foto acara dan dokumentasi kegiatan untuk ditampilkan pada profil UKM.</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-photos-activity').classList.add('hidden')"
                    class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition shrink-0" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-5 sm:p-6 overflow-y-auto flex-1 min-h-0 space-y-6">
            @if($canUploadActivity)
                <!-- Form Upload Foto Baru -->
                <form id="form-upload-photos" method="POST" enctype="multipart/form-data" class="bg-slate-50/80 rounded-2xl p-4 sm:p-5 border border-slate-200/80 space-y-3.5">
                    @csrf
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Unggah Foto Baru (Bisa Pilih Banyak Foto)</span>
                        </label>
                        <span class="text-[10px] text-slate-400">Maks. 5MB per foto</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" required
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100/80 file:text-emerald-800 hover:file:bg-emerald-200 border border-slate-200 rounded-xl bg-white p-1">
                        </div>
                        <div>
                            <input type="text" name="caption" placeholder="Keterangan foto (opsional)"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Mulai Unggah Foto</span>
                        </button>
                    </div>
                </form>
            @endif

            <!-- Galeri Foto Yang Sudah Diunggah -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Foto Dokumentasi Tersimpan</h4>
                    <span id="photo-count-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">0 Foto</span>
                </div>

                <div id="photos-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <!-- Dynamic Photos Generated via JS -->
                </div>

                <div id="photos-empty" class="py-8 text-center text-slate-400 italic text-xs hidden">
                    Belum ada foto dokumentasi untuk kegiatan ini.
                </div>
            </div>
        </div>

        <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-end shrink-0">
            <button type="button" onclick="document.getElementById('modal-photos-activity').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function toggleAddPaidFields(isPaid) {
        const container = document.getElementById('add-paid-fields');
        if (container) {
            if (isPaid) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }
    }

    function toggleEditPaidFields(isPaid) {
        const container = document.getElementById('edit-paid-fields');
        if (container) {
            if (isPaid) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }
    }

    function openEditActivityModal(act) {
        document.getElementById('form-edit-activity').action = `/mahasiswa/activities/${act.id}`;
        document.getElementById('edit-act-title').value = act.title || '';
        document.getElementById('edit-act-category').value = act.category || 'lainnya';
        document.getElementById('edit-act-date').value = act.event_date ? act.event_date.split('T')[0] : '';
        document.getElementById('edit-act-status').value = act.status || 'upcoming';
        document.getElementById('edit-act-location').value = act.location || '';
        document.getElementById('edit-act-period').value = act.period_id || '';
        document.getElementById('edit-act-desc').value = act.description || '';

        const isPaid = !!act.is_paid;
        if (isPaid) {
            document.getElementById('edit-act-paid').checked = true;
            document.getElementById('edit-act-free').checked = false;
            toggleEditPaidFields(true);
            document.getElementById('edit-act-price').value = act.ticket_price || '';
        } else {
            document.getElementById('edit-act-free').checked = true;
            document.getElementById('edit-act-paid').checked = false;
            toggleEditPaidFields(false);
            document.getElementById('edit-act-price').value = '';
        }

        document.getElementById('modal-edit-activity').classList.remove('hidden');
    }

    function openPhotosModal(act, photos) {
        document.getElementById('photo-modal-title').textContent = `Dokumentasi: ${act.title}`;
        const formUpload = document.getElementById('form-upload-photos');
        if (formUpload) {
            formUpload.action = `/mahasiswa/activities/${act.id}/photos`;
        }

        const grid = document.getElementById('photos-grid');
        const empty = document.getElementById('photos-empty');
        const badge = document.getElementById('photo-count-badge');
        grid.innerHTML = '';

        const photoList = Array.isArray(photos) ? photos : [];
        badge.textContent = `${photoList.length} Foto`;

        if (photoList.length === 0) {
            empty.classList.remove('hidden');
        } else {
            empty.classList.add('hidden');
            photoList.forEach(photo => {
                const url = photo.photo_path.startsWith('http') ? photo.photo_path : `/storage/${photo.photo_path}`;
                const item = document.createElement('div');
                item.className = 'group relative rounded-xl overflow-hidden border border-slate-200 aspect-video bg-slate-100 shadow-2xs';
                item.innerHTML = `
                    <img src="${url}" alt="Dokumentasi" class="w-full h-full object-cover">
                    ${photo.caption ? `<div class="absolute bottom-0 inset-x-0 bg-slate-950/70 p-1 text-[9px] text-white truncate text-center">${photo.caption}</div>` : ''}
                    <form action="/mahasiswa/activities/${act.id}/photos/${photo.id}" method="POST" onsubmit="return confirm('Hapus foto ini?');" class="absolute top-1.5 right-1.5 opacity-0 group-hover:opacity-100 transition">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="p-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white shadow-xs transition" title="Hapus Foto">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                `;
                grid.appendChild(item);
            });
        }

        document.getElementById('modal-photos-activity').classList.remove('hidden');
    }
</script>
@endsection
