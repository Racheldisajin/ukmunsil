@extends('layouts.dashboard')

@section('title', 'Akun Anggota & Pengurus - ' . $ukm->name)
@section('header_title', 'Akun Anggota & Pengurus UKM')

@section('content')
<div class="space-y-6">
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
            <p class="font-bold">Terjadi kesalahan pada data yang dikirim:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Stat Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('mahasiswa.accounts.index') }}"
           class="bg-white rounded-2xl border {{ $filter === 'all' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-emerald-300 transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1.5">Total Pengurus</span>
            <p class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums-kpi">{{ $counts['total'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Periode {{ $activePeriod?->name ?? 'Aktif' }}</p>
        </a>

        <a href="{{ route('mahasiswa.accounts.index', ['filter' => 'with_account']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'with_account' ? 'border-teal-500 ring-2 ring-teal-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-teal-300 transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-teal-800 block mb-1.5">Akun Login Aktif</span>
            <p class="text-2xl font-bold text-teal-700 tracking-tight tabular-nums-kpi">{{ $counts['with_account'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Sudah bisa login portal</p>
        </a>

        <a href="{{ route('mahasiswa.accounts.index', ['filter' => 'uploader']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'uploader' ? 'border-indigo-500 ring-2 ring-indigo-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-indigo-300 transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-indigo-800 block mb-1.5">Mandat Upload</span>
            <p class="text-2xl font-bold text-indigo-700 tracking-tight tabular-nums-kpi">{{ $counts['uploader'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Kegiatan / Dokumen UKM</p>
        </a>

        <a href="{{ route('mahasiswa.accounts.index', ['filter' => 'without_account']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'without_account' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200/90' }} p-4 sm:p-5 shadow-2xs hover:border-amber-300 transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-800 block mb-1.5">Belum Punya Akun</span>
            <p class="text-2xl font-bold text-amber-700 tracking-tight tabular-nums-kpi">{{ $counts['without_account'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Terdaftar di struktur saja</p>
        </a>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-2xs flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <div class="flex items-center gap-1.5 flex-wrap text-xs">
            <a href="{{ route('mahasiswa.accounts.index', ['q' => $search ?: null]) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ $filter === 'all' ? 'bg-emerald-800 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('mahasiswa.accounts.index', ['filter' => 'with_account', 'q' => $search ?: null]) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ $filter === 'with_account' ? 'bg-teal-700 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Punya Akun ({{ $counts['with_account'] }})
            </a>
            <a href="{{ route('mahasiswa.accounts.index', ['filter' => 'without_account', 'q' => $search ?: null]) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ $filter === 'without_account' ? 'bg-amber-600 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Belum Ada Akun ({{ $counts['without_account'] }})
            </a>
            <a href="{{ route('mahasiswa.accounts.index', ['filter' => 'uploader', 'q' => $search ?: null]) }}"
               class="px-3.5 py-1.5 rounded-xl transition shrink-0 {{ $filter === 'uploader' ? 'bg-indigo-700 text-white font-bold shadow-2xs' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-600 font-medium' }}">
                Mandat Upload ({{ $counts['uploader'] }})
            </a>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <form action="{{ route('mahasiswa.accounts.index') }}" method="GET" class="flex items-center gap-2">
                @if($filter !== 'all')
                    <input type="hidden" name="filter" value="{{ $filter }}">
                @endif
                <div class="relative flex-1 sm:w-56">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, jabatan..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                    Cari
                </button>
            </form>

            <button type="button" onclick="openCreateMemberAccountModal()"
                    class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-2xs transition flex items-center justify-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <span>Tambah Akun Anggota</span>
            </button>
        </div>
    </div>

    <!-- Accounts Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-2xs">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Akun Anggota &amp; Pengurus {{ $ukm->name }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Buat akun login untuk Sekretaris, Bendahara, Kepala Divisi, Staff, maupun Anggota Biasa agar dapat masuk ke portal UKM.</p>
            </div>
            <a href="{{ route('mahasiswa.structure.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 hover:underline shrink-0">
                Lihat Bagan Struktur &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Nama &amp; Email Login</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">NIM / Prodi</th>
                        <th class="py-3.5 px-4">Jabatan &amp; Divisi</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status Akun</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Hak Akses Portal</th>
                        <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($members as $m)
                        @php
                            $linkedUser = $m->user;
                            $hasAccount = $linkedUser !== null;
                            $hasAct = $m->hasActivityUploadAccess();
                            $hasDoc = $m->hasDocumentUploadAccess();
                            $isLeaderSelf = $linkedUser && ($linkedUser->id === auth()->id() || $linkedUser->id === $ukm->leader_id);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $m->photo_url }}" alt="{{ $m->name }}"
                                         class="w-9 h-9 rounded-full object-cover ring-2 {{ $hasAccount ? 'ring-teal-500/30' : 'ring-slate-200' }} shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 truncate">{{ $m->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">
                                            {{ $linkedUser?->email ?? $m->email ?? 'Belum ada email login' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-mono text-[11px] font-semibold text-slate-800 block">{{ $linkedUser?->nip_nim ?? $m->nim ?? '-' }}</span>
                                <span class="text-[11px] text-slate-400 block truncate max-w-[160px]">{{ $linkedUser?->department ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-bold text-teal-800 block">{{ $m->position }}</span>
                                <span class="text-[11px] text-slate-500">{{ $m->department_division }} (Level {{ $m->level }})</span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($hasAccount)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>{{ $isLeaderSelf ? 'Akun Ketua UKM' : 'Akun Aktif' }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span>Belum Ada Akun</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($hasAct && $hasDoc)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                        Kegiatan &amp; Dokumen
                                    </span>
                                @elseif($hasAct)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Kelola Kegiatan
                                    </span>
                                @elseif($hasDoc)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-800 border border-sky-200">
                                        Upload Dokumen
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                        Anggota Biasa (Baca &amp; SIK)
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                @php
                                    $payload = [
                                        'id' => $m->id,
                                        'has_account' => $hasAccount,
                                        'is_leader_self' => $isLeaderSelf,
                                        'name' => $linkedUser?->name ?? $m->name,
                                        'email' => $linkedUser?->email ?? $m->email ?? '',
                                        'nip_nim' => $linkedUser?->nip_nim ?? $m->nim ?? '',
                                        'department' => $linkedUser?->department ?? '',
                                        'phone' => $linkedUser?->phone ?? $m->phone ?? '',
                                        'position' => $m->position,
                                        'department_division' => $m->department_division,
                                        'level' => $m->level,
                                        'can_upload_activity' => $hasAct,
                                        'can_upload_document' => $hasDoc,
                                        'upload_role_notes' => $m->upload_role_notes ?? '',
                                    ];
                                @endphp
                                <div class="flex items-center justify-end gap-1.5">
                                    @if(! $hasAccount)
                                        <button type="button" onclick='openProvisionAccountModal(@json($payload))'
                                                class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 text-[11px] font-bold transition">
                                            + Buatkan Akun
                                        </button>
                                    @else
                                        <button type="button" onclick='openEditMemberAccountModal(@json($payload))'
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Edit Akun & Reset Sandi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                    @endif

                                    @if(! $isLeaderSelf)
                                        <form action="{{ route('mahasiswa.accounts.destroy', $m->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus akses & keanggotaan {{ addslashes($m->name) }} dari {{ addslashes($ukm->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Akun Anggota">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Belum ada anggota atau akun pengurus pada filter ini. Klik <strong>Tambah Akun Anggota</strong> untuk membuat akun baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($members->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Create / Provision Member Account -->
<div id="modal-add-member-account" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4 hidden" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full shadow-2xl relative flex flex-col overflow-hidden my-auto" style="max-height: calc(100vh - 2.5rem);">
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between shrink-0">
            <div>
                <h3 id="add-modal-title" class="text-base sm:text-lg font-bold text-slate-900">Tambah Akun Anggota &amp; Pengurus</h3>
                <p id="add-modal-subtitle" class="text-xs text-slate-500 mt-0.5">Buat akun login baru untuk anggota, sekretaris, bendahara, atau divisi di {{ $ukm->name }}.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-member-account').classList.add('hidden')"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition shrink-0 ml-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('mahasiswa.accounts.store') }}" method="POST" class="flex flex-col flex-1 overflow-hidden m-0">
            @csrf
            <input type="hidden" name="member_id" id="add-acc-member-id" value="">

            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="add-acc-name" required placeholder="Contoh: Siti Rahmawati"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM Mahasiswa</label>
                        <input type="text" name="nip_nim" id="add-acc-nim" placeholder="Contoh: 230101045"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Login <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" id="add-acc-email" required placeholder="nama@student.unsil.ac.id"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" id="add-acc-password" required minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jurusan / Prodi</label>
                        <input type="text" name="department" id="add-acc-department" placeholder="Contoh: Informatika"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" id="add-acc-phone" placeholder="08xxxxxxxxxx"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-800">Jabatan &amp; Divisi di UKM</span>
                        <select onchange="applyPositionPreset(this.value, 'add')"
                                class="text-[11px] font-semibold px-2.5 py-1 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Pilih cepat jabatan...</option>
                            @foreach($positionOptions as $preset)
                                <option value="{{ $preset }}">{{ $preset }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Jabatan <span class="text-rose-500">*</span></label>
                            <input type="text" name="position" id="add-acc-position" required placeholder="Sekretaris / Anggota"
                                   class="w-full text-xs p-2 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Divisi <span class="text-rose-500">*</span></label>
                            <input type="text" name="department_division" id="add-acc-division" required placeholder="BPH / Acara / Anggota"
                                   class="w-full text-xs p-2 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Level Hierarki</label>
                            <select name="level" id="add-acc-level" required class="w-full text-xs p-2 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="1">Level 1 - Pimpinan</option>
                                <option value="2">Level 2 - BPH</option>
                                <option value="3">Level 3 - Kadiv</option>
                                <option value="4" selected>Level 4 - Anggota/Staff</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-teal-50/70 border border-teal-200 space-y-2.5">
                    <span class="text-xs font-bold text-teal-950 block">Hak Akses Portal Mahasiswa</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-white border border-teal-200/80 cursor-pointer">
                            <input type="checkbox" name="can_upload_activity" id="add-acc-can-activity" value="1"
                                   class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-xs font-semibold text-slate-800">Izin Kelola Kegiatan</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-white border border-teal-200/80 cursor-pointer">
                            <input type="checkbox" name="can_upload_document" id="add-acc-can-document" value="1"
                                   class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 border-slate-300">
                            <span class="text-xs font-semibold text-slate-800">Izin Upload Dokumen</span>
                        </label>
                    </div>
                    <input type="text" name="upload_role_notes" id="add-acc-notes" placeholder="Catatan mandat peran (opsional)"
                           class="w-full text-xs p-2 rounded-xl border border-teal-200 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <p class="text-[11px] text-teal-800">Jika kedua izin tidak dicentang, akun masuk sebagai <strong>Anggota Biasa</strong> (akses baca UKM &amp; pengajuan SIK).</p>
                </div>
            </div>

            <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="document.getElementById('modal-add-member-account').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-2xs transition">
                    Simpan &amp; Buat Akun
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Member Account -->
<div id="modal-edit-member-account" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4 hidden" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full shadow-2xl relative flex flex-col overflow-hidden my-auto" style="max-height: calc(100vh - 2.5rem);">
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between shrink-0">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Edit Akun Anggota &amp; Hak Akses</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui profil anggota, jabatan, hak akses, atau atur ulang kata sandi.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-edit-member-account').classList.add('hidden')"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition shrink-0 ml-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-member-account" method="POST" class="flex flex-col flex-1 overflow-hidden m-0">
            @csrf
            @method('PUT')

            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="edit-acc-name" required
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM Mahasiswa</label>
                        <input type="text" name="nip_nim" id="edit-acc-nim"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Login <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" id="edit-acc-email" required
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Reset Kata Sandi (Opsional)</label>
                        <input type="password" name="password" id="edit-acc-password" minlength="6" placeholder="Kosongkan jika tetap"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jurusan / Prodi</label>
                        <input type="text" name="department" id="edit-acc-department"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" id="edit-acc-phone"
                               class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-800">Jabatan &amp; Divisi di UKM</span>
                        <select onchange="applyPositionPreset(this.value, 'edit')"
                                class="text-[11px] font-semibold px-2.5 py-1 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Pilih cepat jabatan...</option>
                            @foreach($positionOptions as $preset)
                                <option value="{{ $preset }}">{{ $preset }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Jabatan <span class="text-rose-500">*</span></label>
                            <input type="text" name="position" id="edit-acc-position" required
                                   class="w-full text-xs p-2 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Divisi <span class="text-rose-500">*</span></label>
                            <input type="text" name="department_division" id="edit-acc-division" required
                                   class="w-full text-xs p-2 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Level Hierarki</label>
                            <select name="level" id="edit-acc-level" required class="w-full text-xs p-2 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="1">Level 1 - Pimpinan</option>
                                <option value="2">Level 2 - BPH</option>
                                <option value="3">Level 3 - Kadiv</option>
                                <option value="4">Level 4 - Anggota/Staff</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-teal-50/70 border border-teal-200 space-y-2.5">
                    <span class="text-xs font-bold text-teal-950 block">Hak Akses Portal Mahasiswa</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-white border border-teal-200/80 cursor-pointer">
                            <input type="checkbox" name="can_upload_activity" id="edit-acc-can-activity" value="1"
                                   class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-xs font-semibold text-slate-800">Izin Kelola Kegiatan</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-white border border-teal-200/80 cursor-pointer">
                            <input type="checkbox" name="can_upload_document" id="edit-acc-can-document" value="1"
                                   class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 border-slate-300">
                            <span class="text-xs font-semibold text-slate-800">Izin Upload Dokumen</span>
                        </label>
                    </div>
                    <input type="text" name="upload_role_notes" id="edit-acc-notes" placeholder="Catatan mandat peran (opsional)"
                           class="w-full text-xs p-2 rounded-xl border border-teal-200 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="document.getElementById('modal-edit-member-account').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-2xs transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function applyPositionPreset(preset, mode) {
        if (!preset) return;

        const posEl = document.getElementById(`${mode}-acc-position`);
        const divEl = document.getElementById(`${mode}-acc-division`);
        const lvlEl = document.getElementById(`${mode}-acc-level`);

        posEl.value = preset;

        if (preset.includes('Ketua')) {
            divEl.value = 'BPH';
            lvlEl.value = '1';
        } else if (preset.includes('Sekretaris') || preset.includes('Bendahara')) {
            divEl.value = 'BPH';
            lvlEl.value = '2';
        } else if (preset.includes('Kepala Divisi')) {
            divEl.value = preset.replace('Kepala ', '');
            lvlEl.value = '3';
        } else if (preset === 'Anggota Biasa') {
            divEl.value = 'Anggota';
            lvlEl.value = '4';
        } else {
            if (!divEl.value) divEl.value = 'Divisi Umum';
            lvlEl.value = '4';
        }
    }

    function openCreateMemberAccountModal() {
        document.getElementById('add-modal-title').textContent = 'Tambah Akun Anggota & Pengurus';
        document.getElementById('add-modal-subtitle').textContent = 'Buat akun login baru untuk anggota, sekretaris, bendahara, atau divisi di {{ addslashes($ukm->name) }}.';
        document.getElementById('add-acc-member-id').value = '';
        document.getElementById('add-acc-name').value = '';
        document.getElementById('add-acc-nim').value = '';
        document.getElementById('add-acc-email').value = '';
        document.getElementById('add-acc-password').value = '';
        document.getElementById('add-acc-department').value = '';
        document.getElementById('add-acc-phone').value = '';
        document.getElementById('add-acc-position').value = 'Anggota Biasa';
        document.getElementById('add-acc-division').value = 'Anggota';
        document.getElementById('add-acc-level').value = '4';
        document.getElementById('add-acc-can-activity').checked = false;
        document.getElementById('add-acc-can-document').checked = false;
        document.getElementById('add-acc-notes').value = '';
        document.getElementById('modal-add-member-account').classList.remove('hidden');
    }

    function openProvisionAccountModal(member) {
        document.getElementById('add-modal-title').textContent = 'Buatkan Akun Login Anggota';
        document.getElementById('add-modal-subtitle').textContent = `Aktivasi akun login untuk ${member.name} (${member.position}).`;
        document.getElementById('add-acc-member-id').value = member.id;
        document.getElementById('add-acc-name').value = member.name || '';
        document.getElementById('add-acc-nim').value = member.nip_nim || '';
        document.getElementById('add-acc-email').value = member.email || '';
        document.getElementById('add-acc-password').value = '';
        document.getElementById('add-acc-department').value = member.department || '';
        document.getElementById('add-acc-phone').value = member.phone || '';
        document.getElementById('add-acc-position').value = member.position || 'Anggota Biasa';
        document.getElementById('add-acc-division').value = member.department_division || 'Anggota';
        document.getElementById('add-acc-level').value = member.level || '4';
        document.getElementById('add-acc-can-activity').checked = !!member.can_upload_activity;
        document.getElementById('add-acc-can-document').checked = !!member.can_upload_document;
        document.getElementById('add-acc-notes').value = member.upload_role_notes || '';
        document.getElementById('modal-add-member-account').classList.remove('hidden');
    }

    function openEditMemberAccountModal(member) {
        document.getElementById('form-edit-member-account').action = `/mahasiswa/accounts/${member.id}`;
        document.getElementById('edit-acc-name').value = member.name || '';
        document.getElementById('edit-acc-nim').value = member.nip_nim || '';
        document.getElementById('edit-acc-email').value = member.email || '';
        document.getElementById('edit-acc-password').value = '';
        document.getElementById('edit-acc-department').value = member.department || '';
        document.getElementById('edit-acc-phone').value = member.phone || '';
        document.getElementById('edit-acc-position').value = member.position || '';
        document.getElementById('edit-acc-division').value = member.department_division || '';
        document.getElementById('edit-acc-level').value = member.level || '4';
        document.getElementById('edit-acc-can-activity').checked = !!member.can_upload_activity;
        document.getElementById('edit-acc-can-document').checked = !!member.can_upload_document;
        document.getElementById('edit-acc-notes').value = member.upload_role_notes || '';
        document.getElementById('modal-edit-member-account').classList.remove('hidden');
    }
</script>
@endsection
