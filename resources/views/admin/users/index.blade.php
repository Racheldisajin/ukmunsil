@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Akun Mahasiswa & Dosen')

@section('content')
<div class="space-y-6">
    <!-- Top Action & Filter -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Role filter pills -->
        <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-2 sm:pb-0 text-xs font-bold">
            <a href="{{ route('admin.users.index') }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ !$role ? 'bg-gradient-to-r from-emerald-700 to-teal-800 text-white shadow-sm shadow-emerald-700/25' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'mahasiswa']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $role === 'mahasiswa' ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Mahasiswa ({{ $counts['mahasiswa'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'dosen']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $role === 'dosen' ? 'bg-amber-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Dosen ({{ $counts['dosen'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $role === 'admin' ? 'bg-emerald-800 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Admin ({{ $counts['admin'] }})
            </a>
        </div>

        <button type="button" onclick="document.getElementById('modal-add-user').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Tambah Akun Baru</span>
        </button>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Nama Pengguna</th>
                        <th class="py-3.5 px-4">Role</th>
                        <th class="py-3.5 px-4">NIM / NIP</th>
                        <th class="py-3.5 px-4">Jurusan / Unit</th>
                        <th class="py-3.5 px-4">UKM Ditugaskan</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $u->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($u->name) . '&background=056839&color=fff' }}"
                                         alt="{{ $u->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $u->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $roleBadge = match($u->role) {
                                        'admin' => ['label' => 'Admin Kemahasiswaan', 'color' => 'bg-emerald-100 text-emerald-800 border border-emerald-300'],
                                        'dosen' => ['label' => 'Dosen Pembimbing', 'color' => 'bg-amber-100 text-amber-800 border border-amber-300'],
                                        default => ['label' => 'Mahasiswa Pengurus', 'color' => 'bg-teal-100 text-teal-800 border border-teal-300'],
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $roleBadge['color'] }}">
                                    {{ $roleBadge['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-mono text-[11px]">
                                {{ $u->nip_nim ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                {{ $u->department ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-slate-800">
                                @if($u->isStudent())
                                    @if($u->ukmAsLeader)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-300 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Perwakilan Aktif: {{ $u->ukmAsLeader->name }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-500 italic">
                                            Bukan Perwakilan Aktif (Arsip/Alumni)
                                        </span>
                                    @endif
                                @elseif($u->isLecturer())
                                    @php
                                        $advisedList = $u->advisedUkms->isNotEmpty() ? $u->advisedUkms : $u->ukmsAsAdvisor;
                                    @endphp
                                    <div>
                                        <span class="text-amber-800 font-bold text-xs">{{ $advisedList->count() }} UKM Bimbingan</span>
                                        @if($advisedList->isNotEmpty())
                                            <p class="text-[10px] text-slate-500 truncate max-w-[220px]" title="{{ $advisedList->pluck('name')->join(', ') }}">
                                                {{ $advisedList->pluck('name')->join(', ') }}
                                            </p>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400">Pengelola Sistem</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="openEditUserModal({{ json_encode($u) }})"
                                            class="p-2 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 italic">
                                Belum ada akun pengguna yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Modal Add User -->
<div id="modal-add-user" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tambah Akun Pengguna</h3>
        <p class="text-xs text-slate-500 mb-6">Buat akun untuk Mahasiswa perwakilan UKM, Dosen pembimbing, atau Administrator.</p>

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama Lengkap"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Role Akun</label>
                    <select name="role" id="add-user-role" required onchange="toggleRoleUkm('add')"
                            class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="mahasiswa" selected>Mahasiswa (Perwakilan UKM)</option>
                        <option value="dosen">Dosen (Pembimbing UKM)</option>
                        <option value="admin">Administrator Kemahasiswaan</option>
                    </select>
                </div>
            </div>

            <!-- UKM Assignment for Mahasiswa -->
            <div id="wrapper-add-ukm" class="p-3 bg-teal-50/60 rounded-2xl border border-teal-200">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-teal-900 uppercase tracking-wider">
                        Tugaskan Sebagai Perwakilan UKM
                    </label>
                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">1 Mahasiswa / UKM</span>
                </div>
                <select name="ukm_id" class="w-full text-xs p-2.5 rounded-xl border border-teal-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                    <option value="">-- Pilih UKM (Bisa ditugaskan nanti) --</option>
                    @foreach($ukms as $ukmItem)
                        <option value="{{ $ukmItem->id }}">
                            {{ $ukmItem->name }} (Saat ini: {{ $ukmItem->leader?->name ?? 'Belum ada perwakilan' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-teal-700 mt-1">
                    Ketentuan: Hanya 1 orang perwakilan resmi per UKM yang dapat mengakses sistem. Memilih UKM yang sudah memiliki perwakilan akan otomatis memindahkan hak akses ke akun ini.
                </p>
            </div>

            <!-- UKM Assignment for Dosen (Bisa Lebih Dari 1 UKM) -->
            <div id="wrapper-add-dosen-ukm" class="p-3 bg-amber-50/60 rounded-2xl border border-amber-200 hidden">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider">
                        Tugaskan Membina UKM (Bisa Lebih Dari 1)
                    </label>
                    <span class="text-[10px] font-bold text-amber-900 bg-amber-200/80 px-2 py-0.5 rounded-full">Multi-UKM Dosen</span>
                </div>
                <p class="text-[11px] text-amber-800 mb-2">
                    Dosen pembina dapat membina lebih dari 1 UKM sekaligus. Centang seluruh UKM yang dibina:
                </p>
                <div class="max-h-40 overflow-y-auto space-y-1.5 p-2.5 bg-white rounded-xl border border-amber-200">
                    @foreach($ukms as $ukmItem)
                        <label class="flex items-center gap-2.5 p-1.5 rounded hover:bg-amber-50/60 cursor-pointer text-xs">
                            <input type="checkbox" name="guided_ukm_ids[]" value="{{ $ukmItem->id }}"
                                   class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="font-medium text-slate-800 truncate">{{ $ukmItem->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Kampus</label>
                    <input type="email" name="email" required placeholder="nama@ukm.ac.id"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM / NIP</label>
                    <input type="text" name="nip_nim" placeholder="Nomor Induk"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jurusan / Program Studi</label>
                    <input type="text" name="department" placeholder="Contoh: Pendidikan Jasmani"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. Handphone / WhatsApp</label>
                <input type="text" name="phone" placeholder="081234567890"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-add-user').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit User -->
<div id="modal-edit-user" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Edit Akun Pengguna</h3>
        <p class="text-xs text-slate-500 mb-6">Perbarui profil dan wewenang pengguna.</p>

        <form id="form-edit-user" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit-user-name" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Role Akun</label>
                    <select name="role" id="edit-user-role" required onchange="toggleRoleUkm('edit')"
                            class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="mahasiswa">Mahasiswa (Perwakilan UKM)</option>
                        <option value="dosen">Dosen (Pembimbing UKM)</option>
                        <option value="admin">Administrator Kemahasiswaan</option>
                    </select>
                </div>
            </div>

            <!-- UKM Assignment for Mahasiswa (Edit) -->
            <div id="wrapper-edit-ukm" class="p-3 bg-teal-50/60 rounded-2xl border border-teal-200">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-teal-900 uppercase tracking-wider">
                        Perwakilan / Penanggung Jawab UKM
                    </label>
                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">1 Mahasiswa / UKM</span>
                </div>
                <select name="ukm_id" id="edit-user-ukm" class="w-full text-xs p-2.5 rounded-xl border border-teal-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                    <option value="">-- Tidak Ditugaskan ke UKM Manapun --</option>
                    @foreach($ukms as $ukmItem)
                        <option value="{{ $ukmItem->id }}">
                            {{ $ukmItem->name }} (Saat ini: {{ $ukmItem->leader?->name ?? 'Belum ada' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-teal-700 mt-1">
                    Sistem membatasi 1 orang perwakilan per UKM. Mengubah pilihan ini akan mengalihkan hak akses UKM kepada akun ini.
                </p>
            </div>

            <!-- UKM Assignment for Dosen (Edit - Bisa Lebih Dari 1 UKM) -->
            <div id="wrapper-edit-dosen-ukm" class="p-3 bg-amber-50/60 rounded-2xl border border-amber-200 hidden">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider">
                        Tugaskan Membina UKM (Bisa Lebih Dari 1)
                    </label>
                    <span class="text-[10px] font-bold text-amber-900 bg-amber-200/80 px-2 py-0.5 rounded-full">Multi-UKM Dosen</span>
                </div>
                <p class="text-[11px] text-amber-800 mb-2">
                    Dosen pembina dapat membina lebih dari 1 UKM sekaligus. Centang seluruh UKM yang dibina:
                </p>
                <div class="max-h-40 overflow-y-auto space-y-1.5 p-2.5 bg-white rounded-xl border border-amber-200">
                    @foreach($ukms as $ukmItem)
                        <label class="flex items-center gap-2.5 p-1.5 rounded hover:bg-amber-50/60 cursor-pointer text-xs">
                            <input type="checkbox" name="guided_ukm_ids[]" value="{{ $ukmItem->id }}"
                                   class="edit-dosen-ukm-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="font-medium text-slate-800 truncate">{{ $ukmItem->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Kampus</label>
                    <input type="email" name="email" id="edit-user-email" required
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ganti Password (Opsional)</label>
                    <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak diubah"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM / NIP</label>
                    <input type="text" name="nip_nim" id="edit-user-nip"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jurusan / Program Studi</label>
                    <input type="text" name="department" id="edit-user-dept"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. Handphone / WhatsApp</label>
                <input type="text" name="phone" id="edit-user-phone"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-user').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                    Perbarui Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRoleUkm(mode) {
        if (mode === 'add') {
            const role = document.getElementById('add-user-role').value;
            const mhsWrapper = document.getElementById('wrapper-add-ukm');
            const dosenWrapper = document.getElementById('wrapper-add-dosen-ukm');
            if (role === 'mahasiswa') {
                mhsWrapper.classList.remove('hidden');
                dosenWrapper.classList.add('hidden');
            } else if (role === 'dosen') {
                mhsWrapper.classList.add('hidden');
                dosenWrapper.classList.remove('hidden');
            } else {
                mhsWrapper.classList.add('hidden');
                dosenWrapper.classList.add('hidden');
            }
        } else if (mode === 'edit') {
            const role = document.getElementById('edit-user-role').value;
            const mhsWrapper = document.getElementById('wrapper-edit-ukm');
            const dosenWrapper = document.getElementById('wrapper-edit-dosen-ukm');
            if (role === 'mahasiswa') {
                mhsWrapper.classList.remove('hidden');
                dosenWrapper.classList.add('hidden');
            } else if (role === 'dosen') {
                mhsWrapper.classList.add('hidden');
                dosenWrapper.classList.remove('hidden');
            } else {
                mhsWrapper.classList.add('hidden');
                dosenWrapper.classList.add('hidden');
            }
        }
    }

    function openEditUserModal(user) {
        document.getElementById('form-edit-user').action = `/admin/users/${user.id}`;
        document.getElementById('edit-user-name').value = user.name || '';
        document.getElementById('edit-user-role').value = user.role || 'mahasiswa';
        document.getElementById('edit-user-email').value = user.email || '';
        document.getElementById('edit-user-nip').value = user.nip_nim || '';
        document.getElementById('edit-user-dept').value = user.department || '';
        document.getElementById('edit-user-phone').value = user.phone || '';

        const ukmSelect = document.getElementById('edit-user-ukm');
        if (ukmSelect) {
            ukmSelect.value = (user.ukm_as_leader && user.ukm_as_leader.id) ? user.ukm_as_leader.id : '';
        }

        // Reset and check Dosen checkboxes
        document.querySelectorAll('.edit-dosen-ukm-checkbox').forEach(cb => cb.checked = false);
        if (user.role === 'dosen') {
            const advised = user.advised_ukms || user.ukms_as_advisor || [];
            const advisedIds = advised.map(u => typeof u === 'object' ? u.id : u);
            document.querySelectorAll('.edit-dosen-ukm-checkbox').forEach(cb => {
                if (advisedIds.includes(parseInt(cb.value))) {
                    cb.checked = true;
                }
            });
        }

        toggleRoleUkm('edit');
        document.getElementById('modal-edit-user').classList.remove('hidden');
    }
</script>
@endsection
