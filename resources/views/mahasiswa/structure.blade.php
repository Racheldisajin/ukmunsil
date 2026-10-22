@extends('layouts.dashboard')

@section('title', 'Kelola Struktur Organisasi - ' . $ukm->name)
@section('header_title', 'Struktur Organisasi & Kepengurusan')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Period Selector -->
        <form action="{{ route('mahasiswa.structure.index') }}" method="GET" class="flex items-center gap-2">
            <label for="period_id" class="text-xs font-bold text-slate-500 uppercase tracking-wider shrink-0">Periode:</label>
            <select name="period_id" id="period_id" onchange="this.form.submit()"
                    class="text-xs font-semibold py-2 px-3 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-teal-500">
                @foreach($periods as $period)
                    <option value="{{ $period->id }}" {{ $selectedPeriodId == $period->id ? 'selected' : '' }}>
                        Periode {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </form>

        <!-- Add Member Button -->
        <button type="button" onclick="document.getElementById('modal-add-member').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Anggota Pengurus</span>
        </button>
    </div>

    <!-- Members Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Pengurus UKM ({{ $members->count() }} Orang)</h3>
                <p class="text-xs text-slate-500 mt-0.5">Disusun menurut hierarki: Pimpinan Utama &rarr; BPH &rarr; Kepala Divisi &rarr; Anggota/Staff</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Pengurus</th>
                        <th class="py-3.5 px-4">Jabatan</th>
                        <th class="py-3.5 px-4">Divisi / Departemen</th>
                        <th class="py-3.5 px-4">Tingkat (Level)</th>
                        <th class="py-3.5 px-4">Kontak / Medsos</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $member->name }}</p>
                                        <p class="text-[11px] text-slate-400">NIM: {{ $member->nim ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-bold text-teal-800">
                                {{ $member->position }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                    {{ $member->department_division }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $levelLabels = [
                                        1 => ['label' => 'Level 1 (Pimpinan Utama)', 'color' => 'bg-emerald-100 text-emerald-800 border border-emerald-200'],
                                        2 => ['label' => 'Level 2 (BPH Inti)', 'color' => 'bg-teal-100 text-teal-800 border border-teal-200'],
                                        3 => ['label' => 'Level 3 (Kadiv / Koordinator)', 'color' => 'bg-amber-100 text-amber-800 border border-amber-200'],
                                        4 => ['label' => 'Level 4 (Staff / Anggota)', 'color' => 'bg-slate-100 text-slate-800 border border-slate-200'],
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $levelLabels[$member->level]['color'] ?? 'bg-slate-100' }}">
                                    {{ $levelLabels[$member->level]['label'] ?? "Level {$member->level}" }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-[11px] text-slate-500">
                                @if($member->email)<div>{{ $member->email }}</div>@endif
                                @if($member->instagram)<div class="text-pink-600 font-medium">{{ $member->instagram }}</div>@endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit Trigger -->
                                    <button type="button" onclick="openEditModal({{ json_encode($member) }})"
                                            class="p-2 rounded-lg text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    <!-- Delete Form -->
                                    <form action="{{ route('mahasiswa.structure.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $member->name }} dari kepengurusan?');">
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
                                Belum ada pengurus yang ditambahkan pada periode kepengurusan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add Member -->
<div id="modal-add-member" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tambah Pengurus UKM Baru</h3>
        <p class="text-xs text-slate-500 mb-6">Tambahkan anggota kepengurusan ke dalam struktur organisasi.</p>

        <form action="{{ route('mahasiswa.structure.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriodId }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama Mahasiswa"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM</label>
                    <input type="text" name="nim" placeholder="Contoh: 220102001"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jabatan Spesifik</label>
                    <input type="text" name="position" required placeholder="Contoh: Ketua Umum, Kadiv Humas"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Divisi / Departemen</label>
                    <input type="text" name="department_division" required placeholder="Contoh: BPH, Divisi Humas, Litbang"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tingkat Hierarki (Level)</label>
                    <select name="level" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                        <option value="1">Level 1 - Pimpinan Utama (Ketua / Wakil)</option>
                        <option value="2">Level 2 - BPH (Sekretaris / Bendahara)</option>
                        <option value="3">Level 3 - Kepala Divisi / Koordinator</option>
                        <option value="4" selected>Level 4 - Anggota / Staff Divisi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Urutan Tampil (Order)</label>
                    <input type="number" name="order" value="0" min="0"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Foto Formal Pengurus</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Instagram</label>
                    <input type="text" name="instagram" placeholder="@username"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tautan LinkedIn</label>
                    <input type="url" name="linkedin" placeholder="https://linkedin.com/in/..."
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-add-member').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition">
                    Simpan Anggota
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Member -->
<div id="modal-edit-member" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Edit Pengurus UKM</h3>
        <p class="text-xs text-slate-500 mb-6">Perbarui data anggota pengurus UKM.</p>

        <form id="form-edit-member" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="period_id" id="edit-period-id">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit-name" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM</label>
                    <input type="text" name="nim" id="edit-nim"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jabatan Spesifik</label>
                    <input type="text" name="position" id="edit-position" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Divisi / Departemen</label>
                    <input type="text" name="department_division" id="edit-division" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tingkat Hierarki (Level)</label>
                    <select name="level" id="edit-level" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                        <option value="1">Level 1 - Pimpinan Utama (Ketua / Wakil)</option>
                        <option value="2">Level 2 - BPH (Sekretaris / Bendahara)</option>
                        <option value="3">Level 3 - Kepala Divisi / Koordinator</option>
                        <option value="4" selected>Level 4 - Anggota / Staff Divisi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Urutan Tampil (Order)</label>
                    <input type="number" name="order" id="edit-order" min="0"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ganti Foto (Opsional)</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Username Instagram</label>
                    <input type="text" name="instagram" id="edit-instagram"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tautan LinkedIn</label>
                    <input type="url" name="linkedin" id="edit-linkedin"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-member').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition">
                    Perbarui Anggota
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(member) {
        document.getElementById('form-edit-member').action = `/mahasiswa/structure/${member.id}`;
        document.getElementById('edit-period-id').value = member.period_id;
        document.getElementById('edit-name').value = member.name || '';
        document.getElementById('edit-nim').value = member.nim || '';
        document.getElementById('edit-position').value = member.position || '';
        document.getElementById('edit-division').value = member.department_division || '';
        document.getElementById('edit-level').value = member.level || 4;
        document.getElementById('edit-order').value = member.order || 0;
        document.getElementById('edit-instagram').value = member.instagram || '';
        document.getElementById('edit-linkedin').value = member.linkedin || '';
        document.getElementById('modal-edit-member').classList.remove('hidden');
    }
</script>
@endsection

