@extends('layouts.dashboard')

@section('title', 'Master Sarpras & Fasilitas')
@section('header_title', 'Master Data Sarana, Prasarana & Fasilitas Kampus')

@section('content')
<div class="space-y-6">
    <!-- Top Action & Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Type Filter Pills -->
        <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-2 sm:pb-0 text-xs font-bold">
            <a href="{{ route('admin.facilities.index') }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ !$type ? 'bg-gradient-to-r from-emerald-700 to-teal-800 text-white shadow-sm shadow-emerald-700/25' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Semua Fasilitas ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.facilities.index', ['type' => 'room']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $type === 'room' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Ruangan & Gedung ({{ $counts['room'] }})
            </a>
            <a href="{{ route('admin.facilities.index', ['type' => 'equipment']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $type === 'equipment' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Inventaris & Alat ({{ $counts['equipment'] }})
            </a>
        </div>

        <div class="flex items-center gap-2.5 self-end sm:self-auto shrink-0">
            <a href="{{ route('admin.facilities.bookings') }}"
               class="px-3.5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                Antrean Booking
            </a>
            <button type="button" onclick="document.getElementById('modal-add-facility').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-900/25 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Fasilitas</span>
            </button>
        </div>
    </div>

    <!-- Table of Facilities -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Nama & Kategori Fasilitas</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Tipe</th>
                        <th class="py-3.5 px-4">Lokasi Kampus</th>
                        <th class="py-3.5 px-4 text-center">Kapasitas</th>
                        <th class="py-3.5 px-4 text-center">Aktivitas Peminjaman</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($facilities as $f)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $f->image ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=200&q=80' }}"
                                         alt="{{ $f->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 text-xs">{{ $f->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $f->category ?? 'Sarana Umum' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $f->isRoom() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-blue-50 text-blue-800 border border-blue-200' }}">
                                    {{ $f->isRoom() ? 'Ruangan' : 'Alat' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                {{ $f->location ?? 'Universitas Siliwangi' }}
                            </td>
                            <td class="py-4 px-4 text-center font-bold">
                                {{ $f->capacity ? number_format($f->capacity) . ' Orang' : '-' }}
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded text-[11px]">
                                    {{ $f->approved_bookings_count }} Disetujui
                                </span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Total {{ $f->bookings_count }} pengajuan</span>
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($f->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" onclick="openEditFacilityModal({{ json_encode($f) }})"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    <form action="{{ route('admin.facilities.toggle', $f) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="p-1.5 rounded-lg {{ $f->is_active ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }} transition"
                                                title="{{ $f->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.facilities.destroy', $f) }}" method="POST"
                                          onsubmit="return confirm('Hapus fasilitas {{ $f->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <p class="text-sm font-bold text-slate-600">Belum Ada Fasilitas Kampus Terdaftar</p>
                                <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Tambah Fasilitas" untuk mendaftarkan gedung, aula, atau perlengkapan kampus.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($facilities->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $facilities->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Fasilitas -->
<div id="modal-add-facility" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full shadow-2xl overflow-hidden my-auto max-h-[90vh] flex flex-col">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between shrink-0">
            <h4 class="text-sm font-extrabold text-slate-900">Tambah Fasilitas Kampus Baru</h4>
            <button type="button" onclick="document.getElementById('modal-add-facility').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
        </div>

        <form action="{{ route('admin.facilities.store') }}" method="POST" class="p-6 space-y-4 overflow-y-auto flex-1">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Fasilitas <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Gedung Mandala / Sound System 1000W"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tipe Fasilitas <span class="text-rose-500">*</span></label>
                    <select name="type" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="room">Ruangan / Gedung</option>
                        <option value="equipment">Inventaris / Alat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                    <input type="text" name="category" placeholder="Contoh: Aula & Auditorium"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi Kampus</label>
                    <input type="text" name="location" placeholder="Contoh: Kampus 1 Mugarsari"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" min="1" placeholder="Contoh: 500"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">URL Foto Fasilitas</label>
                <input type="url" name="image" placeholder="https://..."
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Spesifikasi</label>
                <textarea name="description" rows="2" placeholder="Fasilitas AC, panggung, sound system, kursi..."
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tata Tertib & Ketentuan Peminjaman</label>
                <textarea name="terms" rows="2" placeholder="Syarat surat izin, jam operasional..."
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" onclick="document.getElementById('modal-add-facility').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold transition">
                    Simpan Fasilitas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Fasilitas -->
<div id="modal-edit-facility" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full shadow-2xl overflow-hidden my-auto max-h-[90vh] flex flex-col">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between shrink-0">
            <h4 class="text-sm font-extrabold text-slate-900">Perbarui Data Fasilitas</h4>
            <button type="button" onclick="document.getElementById('modal-edit-facility').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
        </div>

        <form id="form-edit-facility" method="POST" class="p-6 space-y-4 overflow-y-auto flex-1">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Fasilitas <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="edit-fac-name" required
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tipe Fasilitas <span class="text-rose-500">*</span></label>
                    <select name="type" id="edit-fac-type" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="room">Ruangan / Gedung</option>
                        <option value="equipment">Inventaris / Alat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                    <input type="text" name="category" id="edit-fac-category"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi Kampus</label>
                    <input type="text" name="location" id="edit-fac-location"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" id="edit-fac-capacity" min="1"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">URL Foto Fasilitas</label>
                <input type="url" name="image" id="edit-fac-image"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Spesifikasi</label>
                <textarea name="description" id="edit-fac-description" rows="2"
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tata Tertib & Ketentuan Peminjaman</label>
                <textarea name="terms" id="edit-fac-terms" rows="2"
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" onclick="document.getElementById('modal-edit-facility').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold transition">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditFacilityModal(fac) {
        document.getElementById('form-edit-facility').action = `/admin/facilities/${fac.id}`;
        document.getElementById('edit-fac-name').value = fac.name || '';
        document.getElementById('edit-fac-type').value = fac.type || 'room';
        document.getElementById('edit-fac-category').value = fac.category || '';
        document.getElementById('edit-fac-location').value = fac.location || '';
        document.getElementById('edit-fac-capacity').value = fac.capacity || '';
        document.getElementById('edit-fac-image').value = fac.image || '';
        document.getElementById('edit-fac-description').value = fac.description || '';
        document.getElementById('edit-fac-terms').value = fac.terms || '';
        document.getElementById('modal-edit-facility').classList.remove('hidden');
    }
</script>
@endsection

