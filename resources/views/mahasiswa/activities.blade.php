@extends('layouts.dashboard')

@section('title', 'Kelola Kegiatan & Program Kerja - ' . $ukm->name)
@section('header_title', 'Program Kerja & Kegiatan UKM')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-slate-900">Agenda & Program Kerja UKM</h3>
            <p class="text-xs text-slate-500 mt-0.5">Seluruh kegiatan yang ditambahkan akan ditampilkan di profil UKM dan kalender publik.</p>
        </div>

        <button type="button" onclick="document.getElementById('modal-add-activity').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Program Kerja</span>
        </button>
    </div>

    <!-- Activities Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Kegiatan</th>
                        <th class="py-3.5 px-4">Kategori & HTM</th>
                        <th class="py-3.5 px-4">Tanggal & Lokasi</th>
                        <th class="py-3.5 px-4">Periode</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($activities as $act)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $act->image_url }}" alt="{{ $act->title }}" class="w-12 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 text-xs truncate">{{ $act->title }}</p>
                                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $act->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                @if($act->isPaid())
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                            <span>HTM {{ $act->formatted_price }}</span>
                                        </span>
                                        <p class="text-[10px] text-amber-900 font-semibold">Bayar di Tempat (OTS)</p>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span>Gratis (Free Entry)</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-800">{{ $act->event_date ? $act->event_date->translatedFormat('d M Y') : 'Jadwal Segera' }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $act->location ?? 'Kampus' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                {{ $act->period?->name ?? '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $act->status_badge['bg'] }} {{ $act->status_badge['text'] }}">
                                    {{ $act->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="openEditActivityModal({{ json_encode($act) }})"
                                            class="p-2 rounded-lg text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    <form action="{{ route('mahasiswa.activities.destroy', $act->id) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 italic">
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

<!-- Modal Add Activity -->
<div id="modal-add-activity" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tambah Program Kerja / Event</h3>
        <p class="text-xs text-slate-500 mb-6">Informasikan kegiatan mendatang (Gratis atau Berbayar/HTM) untuk publik dan mahasiswa.</p>

        <form action="{{ route('mahasiswa.activities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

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
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Pelaksanaan</label>
                    <input type="date" name="event_date"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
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

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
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
<div id="modal-edit-activity" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Edit Program Kerja / Event</h3>
        <p class="text-xs text-slate-500 mb-6">Perbarui informasi kegiatan UKM, jadwal, dan kategori biaya.</p>

        <form id="form-edit-activity" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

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
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Pelaksanaan</label>
                    <input type="date" name="event_date" id="edit-act-date"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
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

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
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

<script>
    function toggleAddPaidFields(isPaid) {
        const container = document.getElementById('add-paid-fields');
        if (isPaid) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }

    function toggleEditPaidFields(isPaid) {
        const container = document.getElementById('edit-paid-fields');
        if (isPaid) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }

    function openEditActivityModal(act) {
        document.getElementById('form-edit-activity').action = `/mahasiswa/activities/${act.id}`;
        document.getElementById('edit-act-title').value = act.title || '';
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
</script>
@endsection
