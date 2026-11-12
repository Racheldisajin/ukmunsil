@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Akun Mahasiswa & Dosen')

@section('content')
<div class="space-y-6">
    <!-- Stat Summary Cards (Clean Academic Theme) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-2xs hover:border-emerald-300 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Akun</span>
                <span class="p-2 rounded-xl bg-slate-100 text-slate-600 group-hover:bg-emerald-50 group-hover:text-emerald-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 tracking-tight">{{ $counts['total'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Semua pengguna terdaftar</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'mahasiswa']) }}" class="bg-white rounded-2xl border {{ $role === 'mahasiswa' ? 'border-teal-500 ring-2 ring-teal-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-teal-300 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-teal-800">Mahasiswa</span>
                <span class="p-2 rounded-xl bg-teal-50 text-teal-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-teal-700 tracking-tight">{{ $counts['mahasiswa'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Pengurus &amp; Anggota UKM</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'dosen']) }}" class="bg-white rounded-2xl border {{ $role === 'dosen' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-amber-300 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Dosen Pembina</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-amber-700 tracking-tight">{{ $counts['dosen'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Pembina Unit UKM</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'staff']) }}" class="bg-white rounded-2xl border {{ in_array($role, ['staff', 'admin', 'operator', 'katim_kemahasiswaan', 'bendahara_univ', 'wr_3']) ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-emerald-300 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Staf &amp; Pimpinan</span>
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $counts['staff'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Admin, Katim, WR 3, Bendahara</p>
        </a>
    </div>

    <!-- Top Action & Filter Bar (Clean Modern Tabs) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-2xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <!-- Role filter tabs -->
        <div class="flex items-center gap-1.5 flex-wrap text-xs w-full md:w-auto">
            <a href="{{ route('admin.users.index') }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ !$role ? 'bg-emerald-800 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'mahasiswa']) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ $role === 'mahasiswa' ? 'bg-teal-700 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Mahasiswa ({{ $counts['mahasiswa'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'dosen']) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ $role === 'dosen' ? 'bg-amber-700 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Dosen ({{ $counts['dosen'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'staff']) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ in_array($role, ['staff', 'admin', 'operator', 'katim_kemahasiswaan', 'bendahara_univ', 'wr_3']) ? 'bg-emerald-800 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Staf &amp; Pimpinan ({{ $counts['staff'] }})
            </a>
            <a href="{{ route('roles.index') }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200/80 font-semibold flex items-center gap-1.5"
               title="Buka Halaman Rekapan Seluruh 8 Peran">
                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Rekapan Peran</span>
            </a>
        </div>

        <button type="button" onclick="document.getElementById('modal-add-user').classList.remove('hidden')"
                class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-2xs transition flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Tambah Akun Baru</span>
        </button>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Nama Pengguna</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Peran / Role</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">NIM / NIP</th>
                        <th class="py-3.5 px-4">Jurusan / Unit</th>
                        <th class="py-3.5 px-4">UKM Ditugaskan</th>
                        <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                @php
                                    $uRoleRow = $u->getStudentRoleDetails();
                                    $uTheme = $u->getRoleVisualTheme($uRoleRow);
                                @endphp
                                <div class="flex items-center gap-3">
                                    <div class="relative shrink-0">
                                        <div class="rounded-full p-0.5 bg-white ring-2 {{ $uTheme['ring'] }} shadow-2xs">
                                            <img src="{{ $u->getAvatarUrl($uRoleRow) }}"
                                                 alt="{{ $u->name }}" class="w-9 h-9 rounded-full object-cover block">
                                        </div>
                                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full {{ $uTheme['dot'] }} ring-2 ring-white"
                                              title="{{ $uRoleRow['title'] }}"></span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $u->name }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @php
                                    if ($u->isStudent()) {
                                        $uRole = $u->getStudentRoleDetails();
                                        $subLabel = match($uRole['type']) {
                                            'representative' => 'Perwakilan Resmi (Ketua)',
                                            'uploader' => 'Mandat Upload',
                                            'member' => 'Anggota Terdaftar',
                                            'demisioner' => 'Demisioner',
                                            default => 'Mahasiswa Umum',
                                        };
                                        $roleBadge = [
                                            'label' => 'Mahasiswa Pengurus • ' . $subLabel,
                                            'bg' => $uRole['badge_classes'],
                                        ];
                                    } elseif ($u->isLecturer()) {
                                        $roleBadge = [
                                            'label' => 'Dosen Pembimbing',
                                            'bg' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        ];
                                    } else {
                                        $badgeConfig = $u->getRoleBadge();
                                        $roleBadge = [
                                            'label' => $badgeConfig['label'],
                                            'bg' => $badgeConfig['bg'],
                                        ];
                                    }
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border shadow-2xs {{ $roleBadge['bg'] }} whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $roleBadge['dot'] ?? $uTheme['dot'] }} shrink-0"></span>
                                    <span>{{ $roleBadge['label'] }}</span>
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
                                    @php
                                        $uRole = $u->getStudentRoleDetails();
                                    @endphp
                                    @if($uRole['type'] === 'representative')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-teal-50 text-teal-800 border border-teal-200/90 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-600 shrink-0"></span>
                                            <span>Perwakilan Aktif: {{ $uRole['ukm_name'] }}</span>
                                        </span>
                                    @elseif($uRole['type'] === 'uploader')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200/90 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 shrink-0"></span>
                                            <span>Mandat Upload: {{ $uRole['ukm_name'] }} ({{ $uRole['position'] }})</span>
                                        </span>
                                    @elseif($uRole['type'] === 'demisioner')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200/90 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600 shrink-0"></span>
                                            <span>Demisioner: {{ $uRole['ukm_name'] }}</span>
                                        </span>
                                    @elseif($uRole['type'] === 'member')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-800 border border-sky-200/90 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-600 shrink-0"></span>
                                            <span>Pengurus Terdaftar: {{ $uRole['ukm_name'] }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200/80">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0"></span>
                                            <span>Mahasiswa Umum</span>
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
                                @elseif($u->isUniversityStaff())
                                    <span class="text-xs font-semibold text-slate-600">{{ $u->department ?? 'Biro Kemahasiswaan' }}</span>
                                @else
                                    <span class="text-slate-400">Pengelola Sistem</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" onclick="openEditUserModal({{ json_encode($u) }})"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Edit Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Akun">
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
<div id="modal-add-user" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4 hidden" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-lg w-full shadow-2xl relative flex flex-col overflow-hidden my-auto" style="max-height: calc(100vh - 2.5rem);">
        <!-- Fixed Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between shrink-0">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Tambah Akun Pengguna</h3>
                <p class="text-xs text-slate-500 mt-0.5">Buat akun untuk Mahasiswa perwakilan UKM, Dosen pembimbing, atau Administrator.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-user').classList.add('hidden')"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition shrink-0 ml-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="flex flex-col flex-1 overflow-hidden m-0">
            @csrf

            <!-- Scrollable Body -->
            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1" style="overflow-y: auto;">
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
                            @foreach(\App\Models\User::availableRoles() as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" {{ $roleKey === 'mahasiswa' ? 'selected' : '' }}>
                                    {{ $roleLabel }}
                                </option>
                            @endforeach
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
                        <option value="">Pilih UKM (Bisa ditugaskan nanti)</option>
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
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider">
                            Tugaskan Membina UKM (Bisa Lebih Dari 1)
                        </label>
                        <span id="add-dosen-selected-badge" class="text-[10px] font-bold text-amber-900 bg-amber-200/80 px-2 py-0.5 rounded-full">
                            0 UKM Dipilih
                        </span>
                    </div>
                    <p class="text-[11px] text-amber-800 mb-2">
                        Dosen pembina dapat membina lebih dari 1 UKM sekaligus. Centang seluruh UKM yang dibina:
                    </p>

                    <!-- Instant Search Bar -->
                    <div class="relative mb-2">
                        <input type="text" id="add-ukm-search-input" oninput="filterUkmChecklist(this, 'add')" placeholder="Cari nama UKM..."
                               class="w-full text-xs pl-8 pr-3 py-1.5 rounded-lg border border-amber-300 bg-white focus:outline-none focus:ring-1 focus:ring-amber-500 placeholder-slate-400">
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <!-- Scrollable Checklist with strict max-height -->
                    <div class="space-y-1 p-2 bg-white rounded-xl border border-amber-200" style="max-height: 180px; overflow-y: auto;">
                        @foreach($ukms as $ukmItem)
                            <label class="flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-amber-50/60 cursor-pointer text-xs ukm-row-add transition">
                                <input type="checkbox" name="guided_ukm_ids[]" value="{{ $ukmItem->id }}" onchange="updateSelectedDosenBadge('add')"
                                       class="add-dosen-ukm-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                                <span class="font-medium text-slate-800 truncate ukm-row-name">{{ $ukmItem->name }}</span>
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
            </div>

            <!-- Fixed Footer -->
            <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50/70 rounded-b-3xl flex items-center justify-end gap-3 shrink-0">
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
<div id="modal-edit-user" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4 hidden" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-lg w-full shadow-2xl relative flex flex-col overflow-hidden my-auto" style="max-height: calc(100vh - 2.5rem);">
        <!-- Fixed Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between shrink-0">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Edit Akun Pengguna</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui profil dan wewenang pengguna.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-edit-user').classList.add('hidden')"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition shrink-0 ml-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-user" method="POST" class="flex flex-col flex-1 overflow-hidden m-0">
            @csrf
            @method('PUT')

            <!-- Scrollable Body -->
            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1" style="overflow-y: auto;">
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
                            @foreach(\App\Models\User::availableRoles() as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}">
                                    {{ $roleLabel }}
                                </option>
                            @endforeach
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
                        <option value="">Tidak Ditugaskan ke UKM Manapun</option>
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
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider">
                            Tugaskan Membina UKM (Bisa Lebih Dari 1)
                        </label>
                        <span id="edit-dosen-selected-badge" class="text-[10px] font-bold text-amber-900 bg-amber-200/80 px-2 py-0.5 rounded-full">
                            0 UKM Dipilih
                        </span>
                    </div>
                    <p class="text-[11px] text-amber-800 mb-2">
                        Dosen pembina dapat membina lebih dari 1 UKM sekaligus. Centang seluruh UKM yang dibina:
                    </p>

                    <!-- Instant Search Bar -->
                    <div class="relative mb-2">
                        <input type="text" id="edit-ukm-search-input" oninput="filterUkmChecklist(this, 'edit')" placeholder="Cari nama UKM..."
                               class="w-full text-xs pl-8 pr-3 py-1.5 rounded-lg border border-amber-300 bg-white focus:outline-none focus:ring-1 focus:ring-amber-500 placeholder-slate-400">
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <!-- Scrollable Checklist with strict max-height -->
                    <div class="space-y-1 p-2 bg-white rounded-xl border border-amber-200" style="max-height: 180px; overflow-y: auto;">
                        @foreach($ukms as $ukmItem)
                            <label class="flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-amber-50/60 cursor-pointer text-xs ukm-row-edit transition">
                                <input type="checkbox" name="guided_ukm_ids[]" value="{{ $ukmItem->id }}" onchange="updateSelectedDosenBadge('edit')"
                                       class="edit-dosen-ukm-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                                <span class="font-medium text-slate-800 truncate ukm-row-name">{{ $ukmItem->name }}</span>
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
            </div>

            <!-- Fixed Footer -->
            <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50/70 rounded-b-3xl flex items-center justify-end gap-3 shrink-0">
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
            } else if (role === 'dosen' || role === 'pembina') {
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
            } else if (role === 'dosen' || role === 'pembina') {
                mhsWrapper.classList.add('hidden');
                dosenWrapper.classList.remove('hidden');
            } else {
                mhsWrapper.classList.add('hidden');
                dosenWrapper.classList.add('hidden');
            }
        }
    }

    function filterUkmChecklist(input, mode) {
        const query = (input.value || '').toLowerCase().trim();
        const selector = mode === 'add' ? '.ukm-row-add' : '.ukm-row-edit';
        document.querySelectorAll(selector).forEach(row => {
            const nameEl = row.querySelector('.ukm-row-name');
            const name = (nameEl ? nameEl.textContent : '').toLowerCase();
            if (name.includes(query)) {
                row.style.display = 'flex';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function updateSelectedDosenBadge(mode) {
        const selector = mode === 'add' ? '.add-dosen-ukm-checkbox:checked' : '.edit-dosen-ukm-checkbox:checked';
        const badgeId = mode === 'add' ? 'add-dosen-selected-badge' : 'edit-dosen-selected-badge';
        const count = document.querySelectorAll(selector).length;
        const badgeEl = document.getElementById(badgeId);
        if (badgeEl) {
            badgeEl.textContent = `${count} UKM Dipilih`;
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

        // Reset search input
        const searchInput = document.getElementById('edit-ukm-search-input');
        if (searchInput) {
            searchInput.value = '';
            filterUkmChecklist(searchInput, 'edit');
        }

        // Reset and check Dosen checkboxes
        document.querySelectorAll('.edit-dosen-ukm-checkbox').forEach(cb => cb.checked = false);
        if (user.role === 'dosen' || user.role === 'pembina') {
            const advised = user.advised_ukms || user.ukms_as_advisor || [];
            const advisedIds = advised.map(u => typeof u === 'object' ? u.id : u);
            document.querySelectorAll('.edit-dosen-ukm-checkbox').forEach(cb => {
                if (advisedIds.includes(parseInt(cb.value))) {
                    cb.checked = true;
                }
            });
        }

        updateSelectedDosenBadge('edit');
        toggleRoleUkm('edit');
        document.getElementById('modal-edit-user').classList.remove('hidden');
    }
</script>
@endsection
