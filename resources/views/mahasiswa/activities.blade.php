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

        <div class="flex flex-wrap items-center gap-3 shrink-0 w-full sm:w-auto justify-end">
            <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold">
                <a href="{{ route('mahasiswa.activities.index') }}"
                   class="px-3 py-1.5 rounded-lg transition {{ ($programType ?? 'all') === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">Semua</a>
                <a href="{{ route('mahasiswa.activities.index', ['program_type' => 'lomba']) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ ($programType ?? 'all') === 'lomba' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">Lomba</a>
                <a href="{{ route('mahasiswa.activities.index', ['program_type' => 'non_lomba']) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ ($programType ?? 'all') === 'non_lomba' ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">Non-Lomba</a>
            </div>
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
    <div class="ui-surface rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80 text-[11px]">
                    <tr>
                        <th class="py-3.5 px-5 text-left min-w-[270px]">Kegiatan</th>
                        <th class="py-3.5 px-5 text-left min-w-[180px]">Jadwal &amp; Lokasi</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Biaya / HTM</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Dokumentasi &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($activities as $act)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Kegiatan -->
                            <td class="py-4 px-5 align-middle">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <img src="{{ $act->image_url }}" alt="{{ $act->title }}" width="64" height="48" class="w-16 h-12 rounded-xl object-cover border border-slate-200/90 shadow-2xs shrink-0 mt-0.5">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900 text-xs sm:text-sm leading-snug line-clamp-2" title="{{ $act->title }}">{{ $act->title }}</p>
                                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $act->description ?? 'Tidak ada deskripsi.' }}</p>

                                        <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                            @php
                                                $catBadge = $act->category_badge;
                                                $valBadge = $act->validation_badge;
                                            @endphp
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                                <span>{{ $catBadge['label'] }}</span>
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $act->isLomba() ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-50 text-slate-700 border-slate-200' }}">
                                                {{ $act->isLomba() ? 'Lomba' : 'Non-Lomba' }}
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $valBadge['bg'] }} {{ $valBadge['text'] }} {{ $valBadge['border'] }}">
                                                {{ $valBadge['label'] }}
                                            </span>
                                            @if($act->is_trending_event)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                    Event Hits
                                                </span>
                                            @endif
                                            @if($act->period)
                                                <span class="text-[10px] text-slate-500 font-medium">
                                                    Periode {{ $act->period->name }}
                                                </span>
                                            @endif
                                        </div>
                                        @if(!empty($act->impact_categories))
                                            <div class="mt-1.5 flex flex-wrap items-center gap-1">
                                                @foreach($act->impact_categories as $imp)
                                                    <span class="px-1.5 py-0.5 rounded bg-teal-50 text-teal-800 border border-teal-200 text-[9px] font-bold uppercase">{{ $impactOptions[$imp] ?? $imp }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Jadwal & Lokasi -->
                            <td class="py-4 px-5 align-middle">
                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex items-center gap-1.5 font-bold text-slate-800 text-xs whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $act->event_date ? $act->event_date->translatedFormat('j F Y') : 'Jadwal Segera' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-500 max-w-[200px]" title="{{ $act->location }}">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="truncate">{{ $act->location ?? 'Kampus Utama' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Biaya / HTM -->
                            <td class="py-4 px-4 text-center align-middle whitespace-nowrap">
                                @if($act->isPaid())
                                    <div class="flex flex-col items-center justify-center space-y-1">
                                        <span class="inline-flex items-center justify-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap tabular-nums-kpi">
                                            <span>HTM {{ $act->formatted_price }}</span>
                                        </span>
                                        <span class="text-[10px] text-amber-800 font-medium">Bayar di Tempat (OTS)</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center justify-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                        <span>Gratis (Free Entry)</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4 text-center align-middle whitespace-nowrap">
                                @php
                                    $statusConfigs = [
                                        'upcoming' => ['label' => 'Akan Datang', 'color' => 'bg-sky-50 text-sky-700 border-sky-200'],
                                        'ongoing' => ['label' => 'Berlangsung', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                        'completed' => ['label' => 'Selesai', 'color' => 'bg-slate-100 text-slate-700 border-slate-200'],
                                    ];
                                    $st = $statusConfigs[$act->status] ?? ['label' => ucfirst($act->status), 'color' => 'bg-slate-100 text-slate-700 border-slate-200'];
                                @endphp
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg text-[10px] font-bold border whitespace-nowrap {{ $st['color'] }}">
                                    <span>{{ $st['label'] }}</span>
                                </span>
                            </td>

                            <!-- Dokumentasi & Aksi -->
                            <td class="py-4 px-5 text-right align-middle whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <!-- Tombol Kelola Dokumentasi Foto -->
                                    <button type="button" onclick="openPhotosModal({{ json_encode($act) }}, {{ json_encode($act->photos) }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-[11px] font-bold transition whitespace-nowrap shrink-0 {{ $act->photos->count() > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-emerald-100' : 'bg-slate-50 text-slate-700 border border-slate-200 hover:bg-emerald-50 hover:text-emerald-800 hover:border-emerald-200' }}"
                                            title="Kelola Dokumentasi & Foto Acara">
                                        <svg class="w-3.5 h-3.5 shrink-0 {{ $act->photos->count() > 0 ? 'text-emerald-700' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $act->photos->count() > 0 ? $act->photos->count() . ' Foto Tersimpan' : '+ Dokumentasi Foto' }}</span>
                                    </button>

                                    @if($canUploadActivity)
                                        @if(!$act->latestFundingProposal)
                                            <a href="{{ route('mahasiswa.funding.create', ['activity_id' => $act->id]) }}"
                                               class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[10px] font-bold transition whitespace-nowrap"
                                               title="Ajukan Dana Bantuan untuk Proker ini">
                                                + Ajukan Dana
                                            </a>
                                        @endif

                                        @if($act->isLockedByPembina() || ($act->creator && $act->creator->isLecturer()))
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-600 border border-slate-200 text-[10px] font-bold"
                                                  title="Rancangan proker dikunci / dirancang Pembina sehingga tidak dapat diubah atau dihapus pengurus">
                                                Terkunci Pembina
                                            </span>
                                        @else
                                            <!-- Edit Trigger -->
                                            <button type="button" onclick="openEditActivityModal({{ json_encode($act) }})"
                                                    aria-label="Edit Kegiatan {{ $act->title }}"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-800 hover:bg-teal-50 transition border border-slate-200/80 hover:border-teal-200 shrink-0" title="Edit Kegiatan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </button>

                                            <!-- Delete Form -->
                                            <form action="{{ route('mahasiswa.activities.destroy', $act->id) }}" method="POST" onsubmit="return confirm('Hapus kegiatan {{ $act->title }}?');" class="inline-flex">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus Kegiatan {{ $act->title }}"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition border border-slate-200/80 hover:border-rose-200 shrink-0" title="Hapus Kegiatan">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-slate-500">
                                <p class="font-bold text-slate-700">Belum ada kegiatan atau program kerja yang ditambahkan.</p>
                                <p class="text-[11px] text-slate-400 mt-1">Klik tombol Tambah Program Kerja untuk mulai mencatat agenda UKM Anda.</p>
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
                    <input type="text" inputmode="numeric" data-nominal-input name="ticket_price" placeholder="Contoh: 25.000"
                           class="w-full text-xs p-2.5 rounded-xl border border-amber-300 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kategori Program Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="category" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        @foreach(\App\Models\Activity::CATEGORY_OPTIONS as $catKey => $catLabel)
                            <option value="{{ $catKey }}" {{ $catKey === \App\Models\Activity::CATEGORY_LAINNYA ? 'selected' : '' }}>{{ $catLabel }}</option>
                        @endforeach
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
                        <option value="">Tanpa Periode Tertentu</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi / Tempat</label>
                <input type="text" name="location" placeholder="Contoh: Auditorium Rektorat Lt. 3"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Penjelasan Singkat</label>
                <textarea name="description" rows="3" placeholder="Tujuan, target peserta, dan rangkaian kegiatan..."
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Program <span class="text-rose-500">*</span></label>
                    <select name="program_type" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="non_lomba">Non-Lomba</option>
                        <option value="lomba">Lomba</option>
                    </select>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2 text-xs font-bold text-emerald-900 cursor-pointer">
                        <input type="checkbox" name="is_trending_event" value="1" class="rounded border-slate-300 text-emerald-700">
                        <span>Tandai sebagai Event Hits / Trend Bulanan</span>
                    </label>
                </div>
            </div>

            <!-- Capaian Dampak Program (Minimal 1 + Deskripsi) -->
            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 space-y-3">
                <div>
                    <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-1">Capaian Dampak Program <span class="text-rose-500">*</span></label>
                    <p class="text-[11px] text-emerald-800 mb-2">Pilih satu atau lebih aspek dampak beserta penjelasannya.</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($impactOptions as $impKey => $impLabel)
                            <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-emerald-200 text-xs font-semibold text-slate-800 cursor-pointer">
                                <input type="checkbox" name="impact_categories[]" value="{{ $impKey }}" class="rounded border-slate-300 text-emerald-700">
                                <span>{{ $impLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-1">Deskripsi Capaian Dampak <span class="text-rose-500">*</span></label>
                    <textarea name="impact_description" required rows="2" placeholder="Jelaskan dampak konkret program terhadap aspek yang dipilih..."
                              class="w-full text-xs p-2.5 rounded-xl border border-emerald-300 bg-white"></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Capaian Prestasi (Jika Ada)</label>
                    <input type="text" name="achievement_title" placeholder="Contoh: Juara 1 Nasional Gemastik"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tingkat Prestasi</label>
                    <select name="achievement_level" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="Lokal">Kampus / Lokal</option>
                        <option value="Regional">Regional / Provinsi</option>
                        <option value="Nasional">Nasional</option>
                        <option value="Internasional">Internasional</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Bukti Kegiatan / Mitra (Opsional, PDF/Foto)</label>
                <input type="file" name="evidence_file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                       class="w-full text-xs text-slate-500">
            </div>

            <!-- Pengajuan Dana Terintegrasi didalam Proker -->
            <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 space-y-3" x-data="{ reqFunding: false }">
                <label class="flex items-center gap-2 text-xs font-extrabold text-amber-950 cursor-pointer">
                    <input type="checkbox" name="request_funding" value="1" x-model="reqFunding" class="rounded border-amber-400 text-amber-700">
                    <span>Ajukan Dana Bantuan untuk Proker Ini Sekaligus</span>
                </label>
                <div x-show="reqFunding" x-cloak class="space-y-3 pt-2 border-t border-amber-200">
                    <div>
                        <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider mb-1">Nominal Dana Diajukan (Rp)</label>
                        <input type="text" inputmode="numeric" data-nominal-input name="amount_requested" placeholder="Contoh: 2.500.000"
                               class="w-full text-xs p-2.5 rounded-xl border border-amber-300 bg-white font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider mb-1">Rincian Penggunaan Dana</label>
                        <textarea name="funding_description" rows="2" class="w-full text-xs p-2.5 rounded-xl border border-amber-300 bg-white"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-amber-950 mb-1">File Proposal (PDF/DOC)</label>
                            <input type="file" name="proposal_file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="w-full text-[11px]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-amber-950 mb-1">File RAB (Excel/PDF)</label>
                            <input type="file" name="rab_file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="w-full text-[11px]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Foto Poster / Banner Utama Kegiatan (Opsional)
                </label>
                <div class="p-3.5 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 hover:bg-slate-50 transition">
                    <input type="file" name="image" id="add-act-image" accept="image/jpeg,image/png,image/jpg,image/webp"
                           onchange="previewPoster(this, 'add-poster-preview', 'add-poster-img', 'add-poster-info')"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100/80 file:text-emerald-800 hover:file:bg-emerald-200">
                    <div id="add-poster-preview" class="hidden mt-3 p-2 bg-white rounded-xl border border-slate-200 flex items-center gap-3">
                        <img src="" id="add-poster-img" class="w-16 h-12 rounded-lg object-cover border border-slate-200 shadow-2xs">
                        <div class="min-w-0 flex-1">
                            <p id="add-poster-info" class="text-xs font-bold text-slate-800 truncate"></p>
                            <p class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                                <svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Poster siap digunakan</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-[10px] text-slate-400">
                    <span>Format: JPG, PNG, WEBP</span>
                    <span>&bull;</span>
                    <span>Maks. 3 MB</span>
                    <span>&bull;</span>
                    <span>Rasio Rekomendasi: 16:9 Landscape</span>
                </div>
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
                    <input type="text" inputmode="numeric" data-nominal-input name="ticket_price" id="edit-act-price" placeholder="Contoh: 25.000"
                           class="w-full text-xs p-2.5 rounded-xl border border-amber-300 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kategori Program Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="category" id="edit-act-category" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        @foreach(\App\Models\Activity::CATEGORY_OPTIONS as $catKey => $catLabel)
                            <option value="{{ $catKey }}">{{ $catLabel }}</option>
                        @endforeach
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
                        <option value="">Tanpa Periode Tertentu</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi / Tempat</label>
                <input type="text" name="location" id="edit-act-location"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Penjelasan Singkat</label>
                <textarea name="description" id="edit-act-desc" rows="3"
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Program</label>
                    <select name="program_type" id="edit-act-program-type" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="non_lomba">Non-Lomba</option>
                        <option value="lomba">Lomba</option>
                    </select>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2 text-xs font-bold text-emerald-900 cursor-pointer">
                        <input type="checkbox" name="is_trending_event" id="edit-act-trending" value="1" class="rounded border-slate-300 text-emerald-700">
                        <span>Event Hits / Trend Bulanan</span>
                    </label>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 space-y-3">
                <div>
                    <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-1">Capaian Dampak Program <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($impactOptions as $impKey => $impLabel)
                            <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-emerald-200 text-xs font-semibold text-slate-800 cursor-pointer">
                                <input type="checkbox" name="impact_categories[]" value="{{ $impKey }}" class="edit-impact-checkbox rounded border-slate-300 text-emerald-700">
                                <span>{{ $impLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-1">Deskripsi Capaian Dampak <span class="text-rose-500">*</span></label>
                    <textarea name="impact_description" id="edit-act-impact-desc" required rows="2" class="w-full text-xs p-2.5 rounded-xl border border-emerald-300 bg-white"></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Capaian Prestasi</label>
                    <input type="text" name="achievement_title" id="edit-act-achievement-title" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tingkat Prestasi</label>
                    <select name="achievement_level" id="edit-act-achievement-level" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="Lokal">Kampus / Lokal</option>
                        <option value="Regional">Regional / Provinsi</option>
                        <option value="Nasional">Nasional</option>
                        <option value="Internasional">Internasional</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Perbarui Bukti Kegiatan (Opsional)</label>
                <input type="file" name="evidence_file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full text-xs text-slate-500">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Ganti Foto Poster (Opsional)</label>
                <div class="p-3.5 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 hover:bg-slate-50 transition">
                    <input type="file" name="image" id="edit-act-image" accept="image/jpeg,image/png,image/jpg,image/webp"
                           onchange="previewPoster(this, 'edit-poster-preview', 'edit-poster-img', 'edit-poster-info')"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100/80 file:text-emerald-800 hover:file:bg-emerald-200">
                    <div id="edit-poster-preview" class="hidden mt-3 p-2 bg-white rounded-xl border border-slate-200 flex items-center gap-3">
                        <img src="" id="edit-poster-img" class="w-16 h-12 rounded-lg object-cover border border-slate-200 shadow-2xs">
                        <div class="min-w-0 flex-1">
                            <p id="edit-poster-info" class="text-xs font-bold text-slate-800 truncate"></p>
                            <p class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                                <svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Poster baru siap diunggah</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-[10px] text-slate-400">
                    <span>Format: JPG, PNG, WEBP</span>
                    <span>&bull;</span>
                    <span>Maks. 3 MB</span>
                    <span>&bull;</span>
                    <span>Rasio Rekomendasi: 16:9 Landscape</span>
                </div>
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
                <form id="form-upload-photos" method="POST" enctype="multipart/form-data" class="bg-slate-50/90 rounded-2xl p-4 sm:p-5 border border-slate-200/90 space-y-4">
                    @csrf
                    <!-- Info Alert -->
                    <div class="p-3.5 rounded-xl bg-emerald-50/90 border border-emerald-200 text-emerald-950 text-xs flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="leading-relaxed">
                            <p class="font-bold">Ketentuan & Transparansi Dokumentasi Foto:</p>
                            <p class="text-[11px] text-emerald-900 mt-0.5">
                                Foto yang diunggah akan tampil pada profil UKM dan dapat dipantau oleh <strong>Admin Kemahasiswaan & Pejabat Universitas (WR 3, Katim, Operator, Bendahara)</strong> untuk rekam jejak kegiatan mahasiswa.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center justify-between">
                            <span>Pilih Berkas Foto (Bisa Pilih Banyak Sekaligus)</span>
                            <span class="text-[10px] text-slate-400 font-normal">Hingga 10 foto</span>
                        </label>
                        <div class="p-3.5 rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-emerald-500 transition">
                            <input type="file" name="photos[]" id="input-multiple-photos" multiple accept="image/jpeg,image/png,image/jpg,image/webp" required
                                   onchange="handleMultiplePhotosSelection(this)"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-100/80 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                        </div>
                        <div class="flex items-center gap-2 text-[10px] text-slate-400">
                            <span>Maksimal 10 foto</span>
                            <span>&bull;</span>
                            <span>Maks. 5MB per foto</span>
                            <span>&bull;</span>
                            <span>Format: JPG, PNG, WEBP</span>
                        </div>
                    </div>

                    <!-- Live Queue Preview Container -->
                    <div id="photos-queue-container" class="hidden space-y-2 pt-2 border-t border-slate-200/80">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Antrean Foto Siap Diunggah:</span>
                            <span id="queue-count-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">0 Berkas</span>
                        </div>
                        <div id="photos-queue-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <!-- Injected via JS -->
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan / Caption Foto (Opsional)</label>
                            <input type="text" name="caption" placeholder="Contoh: Sesi pembukaan & penyerahan sertifikat juara"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Versi Baru (Opsional)</label>
                            <input type="text" name="version_note" placeholder="Contoh: Tambahan dokumentasi hari ke-2"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <p class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 font-medium">
                        Catatan: Pengurus hanya dapat menambahkan versi baru dokumentasi. Penghapusan foto dokumentasi hanya dapat dilakukan oleh Dosen Pembina.
                    </p>

                    <div class="flex justify-end pt-1">
                        <button type="submit" id="btn-submit-upload" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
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

<!-- ========================================================================= -->
<!-- LIGHTBOX MODAL VIEWER MAHASISWA                                           -->
<!-- ========================================================================= -->
<div id="student-lightbox-modal" class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md hidden flex items-center justify-center p-3 sm:p-6 select-none">
    <div class="relative w-full max-w-4xl h-[88vh] flex flex-col bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-2xl">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between text-white shrink-0 bg-slate-900/90">
            <div class="min-w-0 pr-4">
                <span id="st-counter" class="text-xs text-amber-400 font-bold block">Foto 1 dari 1</span>
                <h3 id="st-activity-title" class="text-sm font-bold text-white truncate mt-0.5">Judul Kegiatan</h3>
            </div>
            <button type="button" onclick="closeStudentLightbox()"
                    class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 relative flex items-center justify-center p-4 bg-slate-950 overflow-hidden">
            <button type="button" onclick="navigateStudentLightbox(-1)" id="st-prev-btn"
                    class="absolute left-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white transition border border-slate-700/80 shadow-lg cursor-pointer z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <img id="st-main-image" src="" alt="Dokumentasi Full" class="max-h-full max-w-full object-contain rounded-xl shadow-2xl transition">
            <button type="button" onclick="navigateStudentLightbox(1)" id="st-next-btn"
                    class="absolute right-4 top-1/2 -translate-y-1/2 p-3 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white transition border border-slate-700/80 shadow-lg cursor-pointer z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        <div class="p-3.5 border-t border-slate-800 bg-slate-900 shrink-0 text-center">
            <p id="st-caption" class="text-xs text-slate-300 italic">- Tidak ada keterangan -</p>
        </div>
    </div>
</div>

<script>
    function previewPoster(input, previewContainerId, imgId, infoId) {
        const file = input.files && input.files[0];
        const preview = document.getElementById(previewContainerId);
        const img = document.getElementById(imgId);
        const info = document.getElementById(infoId);

        if (file) {
            const sizeKB = (file.size / 1024).toFixed(0);
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            const sizeStr = file.size > 1024 * 1024 ? `${sizeMB} MB` : `${sizeKB} KB`;

            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                info.textContent = `${file.name} (${sizeStr})`;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
        }
    }

    function handleMultiplePhotosSelection(input) {
        const files = Array.from(input.files || []);
        const queueContainer = document.getElementById('photos-queue-container');
        const queueGrid = document.getElementById('photos-queue-grid');
        const badge = document.getElementById('queue-count-badge');

        if (files.length === 0) {
            queueContainer.classList.add('hidden');
            return;
        }

        queueGrid.innerHTML = '';
        badge.textContent = `${files.length} Foto`;
        queueContainer.classList.remove('hidden');

        files.slice(0, 10).forEach((file, idx) => {
            const card = document.createElement('div');
            card.className = 'relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-video flex flex-col justify-end p-1.5 shadow-2xs';

            const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
            card.innerHTML = `
                <img id="queue-thumb-${idx}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                <div class="relative z-10 text-[9px] text-white font-bold truncate">${file.name}</div>
                <div class="relative z-10 text-[8px] text-emerald-300 font-semibold">${sizeMB} MB</div>
            `;
            queueGrid.appendChild(card);

            const reader = new FileReader();
            reader.onload = function(e) {
                const thumb = document.getElementById(`queue-thumb-${idx}`);
                if (thumb) thumb.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    let currentStPhotos = [];
    let currentStIndex = 0;
    let currentStActivityTitle = '';

    function openStudentLightbox(photos, startIndex, activityTitle) {
        currentStPhotos = Array.isArray(photos) ? photos : [];
        currentStIndex = startIndex;
        currentStActivityTitle = activityTitle || 'Kegiatan';

        if (currentStPhotos.length === 0) return;
        renderStudentLightbox();
        document.getElementById('student-lightbox-modal').classList.remove('hidden');
    }

    function closeStudentLightbox() {
        document.getElementById('student-lightbox-modal').classList.add('hidden');
    }

    function navigateStudentLightbox(dir) {
        if (currentStPhotos.length <= 1) return;
        currentStIndex = (currentStIndex + dir + currentStPhotos.length) % currentStPhotos.length;
        renderStudentLightbox();
    }

    function renderStudentLightbox() {
        const photo = currentStPhotos[currentStIndex];
        if (!photo) return;

        const photoUrl = photo.photo_path.startsWith('http') ? photo.photo_path : `/storage/${photo.photo_path}`;
        document.getElementById('st-main-image').src = photoUrl;
        document.getElementById('st-activity-title').textContent = currentStActivityTitle;
        document.getElementById('st-counter').textContent = `Foto ${currentStIndex + 1} dari ${currentStPhotos.length}`;
        document.getElementById('st-caption').textContent = photo.caption ? `"${photo.caption}"` : '- Dokumentasi Acara -';

        const prevBtn = document.getElementById('st-prev-btn');
        const nextBtn = document.getElementById('st-next-btn');
        if (currentStPhotos.length <= 1) {
            prevBtn.classList.add('hidden');
            nextBtn.classList.add('hidden');
        } else {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.remove('hidden');
        }
    }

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
        document.getElementById('edit-act-program-type').value = act.program_type || 'non_lomba';
        document.getElementById('edit-act-trending').checked = !!act.is_trending_event;
        document.getElementById('edit-act-impact-desc').value = act.impact_description || '';
        document.getElementById('edit-act-achievement-title').value = act.achievement_title || '';
        document.getElementById('edit-act-achievement-level').value = act.achievement_level || '';

        const impacts = Array.isArray(act.impact_categories) ? act.impact_categories : [];
        document.querySelectorAll('.edit-impact-checkbox').forEach(cb => {
            cb.checked = impacts.includes(cb.value);
        });

        const isPaid = !!act.is_paid;
        if (isPaid) {
            document.getElementById('edit-act-paid').checked = true;
            document.getElementById('edit-act-free').checked = false;
            toggleEditPaidFields(true);
            const priceInput = document.getElementById('edit-act-price');
            priceInput.value = act.ticket_price || '';
            if (window.formatNominalInput) {
                window.formatNominalInput(priceInput);
            }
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

        // Reset queue preview
        const queueContainer = document.getElementById('photos-queue-container');
        if (queueContainer) queueContainer.classList.add('hidden');
        const queueGrid = document.getElementById('photos-queue-grid');
        if (queueGrid) queueGrid.innerHTML = '';
        const inputFiles = document.getElementById('input-multiple-photos');
        if (inputFiles) inputFiles.value = '';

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
            photoList.forEach((photo, idx) => {
                const url = photo.photo_path.startsWith('http') ? photo.photo_path : `/storage/${photo.photo_path}`;
                const item = document.createElement('div');
                item.className = 'group relative rounded-xl overflow-hidden border border-slate-200 aspect-video bg-slate-100 shadow-2xs cursor-pointer hover:ring-2 hover:ring-emerald-500 transition';
                item.innerHTML = `
                    <img src="${url}" alt="Dokumentasi" class="w-full h-full object-cover" onclick="openStudentLightbox(${JSON.stringify(photoList).replace(/"/g, '&quot;')}, ${idx}, '${(act.title || '').replace(/'/g, "\\'")}')">
                    <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-slate-900/80 text-white text-[9px] font-bold">v${photo.version || 1}</span>
                    ${photo.caption ? `<div class="absolute bottom-0 inset-x-0 bg-slate-950/70 p-1 text-[9px] text-white truncate text-center">${photo.caption}${photo.version_note ? ' (' + photo.version_note + ')' : ''}</div>` : ''}
                `;
                grid.appendChild(item);
            });
        }

        document.getElementById('modal-photos-activity').classList.remove('hidden');
    }
</script>
@endsection
