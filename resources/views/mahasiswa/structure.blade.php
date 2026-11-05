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

    <!-- Delegated Upload Role Information Banner -->
    <div class="p-5 rounded-3xl bg-gradient-to-r from-teal-50/90 via-emerald-50/60 to-slate-50 border border-teal-200/90 text-xs text-teal-950 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-teal-100 border border-teal-300 text-teal-800 flex items-center justify-center shrink-0 shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <p class="font-extrabold text-slate-900 text-sm">Sistem Delegasi Mandat & Hak Akses Pengurus</p>
                <p class="text-xs text-teal-900 mt-1 leading-relaxed max-w-2xl">
                    Sebagai Perwakilan Resmi UKM, Anda dapat mendelegasikan hak akses modular kepada anggota:
                    <strong class="text-emerald-900 font-bold">Izin Kelola Kegiatan</strong> (untuk seksi acara/humas mengunggah event & dokumentasi) dan
                    <strong class="text-sky-900 font-bold">Izin Upload Dokumen</strong> (untuk sekretaris/bendahara mengunggah SK, proposal BAAK, dan berkas LPJ).
                </p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-900 bg-emerald-100/80 px-3 py-1.5 rounded-xl border border-emerald-300 shadow-2xs" title="Jumlah pengurus yang berhak mengelola kegiatan">
                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>{{ $members->filter(fn($m) => $m->hasActivityUploadAccess())->count() }} Mandat Kegiatan</span>
            </span>
            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-900 bg-sky-100/80 px-3 py-1.5 rounded-xl border border-sky-300 shadow-2xs" title="Jumlah pengurus yang berhak mengunggah berkas/dokumen">
                <svg class="w-3.5 h-3.5 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>{{ $members->filter(fn($m) => $m->hasDocumentUploadAccess())->count() }} Mandat Dokumen</span>
            </span>
        </div>
    </div>

    <!-- Members Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Pengurus UKM ({{ $members->count() }} Orang)</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pengurus UKM periode aktif dan pengaturan hak akses delegasi dashboard.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full table-fixed text-xs">
                <colgroup>
                    <col class="w-[42%]">
                    <col class="w-[28%]">
                    <col class="w-[20%]">
                    <col class="w-[10%]">
                </colgroup>
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80 text-[11px]">
                    <tr>
                        <th class="py-3 px-4 text-left">Pengurus & Kontak</th>
                        <th class="py-3 px-3 text-left">Jabatan & Divisi</th>
                        <th class="py-3 px-2 text-center">Hak Akses Upload</th>
                        <th class="py-3 px-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Column 1: Pengurus & Kontak -->
                            <td class="py-3.5 px-4 align-middle">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200/90 shadow-2xs shrink-0">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900 text-xs sm:text-sm truncate" title="{{ $member->name }}">{{ $member->name }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5 text-[11px] text-slate-500">
                                            <span class="font-medium text-slate-600">NIM: {{ $member->nim ?? '-' }}</span>
                                            @if($member->user || $member->email)
                                                <span class="text-slate-300">•</span>
                                                <span class="text-slate-500 truncate" title="{{ $member->user?->email ?? $member->email }}">{{ $member->user?->email ?? $member->email }}</span>
                                            @endif
                                        </div>
                                        @if($member->phone || $member->instagram)
                                            <div class="flex items-center gap-2 mt-0.5 text-[10px]">
                                                @if($member->phone)
                                                    <span class="font-mono text-slate-500 flex items-center gap-0.5">
                                                        <svg class="w-2.5 h-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                                        {{ $member->phone }}
                                                    </span>
                                                @endif
                                                @if($member->instagram)
                                                    <span class="text-pink-600 font-medium truncate">@ {{ ltrim($member->instagram, '@') }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Column 2: Jabatan & Divisi -->
                            <td class="py-3.5 px-3 align-middle text-left">
                                <div class="min-w-0">
                                    <span class="font-bold text-teal-800 text-xs sm:text-sm leading-snug block" title="{{ $member->position }}">
                                        {{ $member->position }}
                                    </span>
                                    <div class="mt-1 flex items-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/80 shadow-2xs max-w-full truncate" title="{{ $member->department_division }}">
                                            <svg class="w-2.5 h-2.5 mr-1 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            <span class="truncate">{{ str_replace(' (Badan Pengurus Harian)', '', $member->department_division) }}</span>
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Column 3: Role & Hak Akses Upload -->
                            <td class="py-3.5 px-2 text-center align-middle">
                                <div class="flex flex-col items-center justify-center space-y-1">
                                    @php
                                        $hasAct = $member->hasActivityUploadAccess();
                                        $hasDoc = $member->hasDocumentUploadAccess();
                                    @endphp

                                    @if($hasAct && $hasDoc)
                                        <span class="inline-flex items-center justify-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200 shadow-2xs">
                                            <svg class="w-2.5 h-2.5 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                            <span>Mandat Penuh</span>
                                        </span>
                                    @elseif($hasAct)
                                        <span class="inline-flex items-center justify-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                            <svg class="w-2.5 h-2.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span>Izin Kegiatan</span>
                                        </span>
                                    @elseif($hasDoc)
                                        <span class="inline-flex items-center justify-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold bg-sky-50 text-sky-700 border border-sky-200 shadow-2xs">
                                            <svg class="w-2.5 h-2.5 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Izin Dokumen</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[9px] font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                            Hanya Baca
                                        </span>
                                    @endif

                                    <!-- Modular Quick Toggles -->
                                    <div class="flex items-center justify-center gap-1 pt-0.5">
                                        <!-- Toggle Kegiatan -->
                                        <form action="{{ route('mahasiswa.structure.toggle-upload', $member->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="permission" value="activity">
                                            <button type="submit" class="inline-flex items-center justify-center gap-1 px-2 py-0.5 rounded-md text-[9px] font-bold border transition shadow-2xs {{ $hasAct ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-emerald-50 hover:text-emerald-800 hover:border-emerald-300' }}"
                                                    title="{{ $hasAct ? 'Cabut izin kelola kegiatan' : 'Berikan izin kelola kegiatan' }}">
                                                @if($hasAct)
                                                    <svg class="w-2.5 h-2.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                @else
                                                    <span>+</span>
                                                @endif
                                                <span>Kegiatan</span>
                                            </button>
                                        </form>

                                        <!-- Toggle Dokumen -->
                                        <form action="{{ route('mahasiswa.structure.toggle-upload', $member->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="permission" value="document">
                                            <button type="submit" class="inline-flex items-center justify-center gap-1 px-2 py-0.5 rounded-md text-[9px] font-bold border transition shadow-2xs {{ $hasDoc ? 'bg-sky-50 text-sky-800 border-sky-300 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-sky-50 hover:text-sky-800 hover:border-sky-300' }}"
                                                    title="{{ $hasDoc ? 'Cabut izin unggah dokumen' : 'Berikan izin unggah dokumen' }}">
                                                @if($hasDoc)
                                                    <svg class="w-2.5 h-2.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                @else
                                                    <span>+</span>
                                                @endif
                                                <span>Dokumen</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>

                            <!-- Column 4: Aksi -->
                            <td class="py-3.5 px-2 text-center align-middle">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Edit Trigger -->
                                    <button type="button" onclick="openEditModal({{ json_encode($member) }})"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-teal-700 hover:bg-teal-50 transition border border-transparent hover:border-teal-200" title="Edit Data & Hak Akses">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    <!-- Delete Form -->
                                    <form action="{{ route('mahasiswa.structure.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $member->name }} dari kepengurusan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition border border-transparent hover:border-rose-200" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400 italic">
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
<div id="modal-add-member" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 sm:p-6 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200/90 max-w-2xl w-full shadow-2xl relative flex flex-col max-h-[90vh] my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-center justify-between gap-4 shrink-0 bg-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-teal-50 border border-teal-200 text-teal-700 flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Tambah Pengurus UKM Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi profil pengurus dan tentukan wewenang hak akses dashboard.</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-member').classList.add('hidden')"
                    class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition shrink-0" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('mahasiswa.structure.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriodId }}">

            <!-- Scrollable Form Body -->
            <div class="p-5 sm:p-6 overflow-y-auto flex-1 min-h-0 space-y-5 overscroll-contain">
                <!-- SECTION 1: DATA POKOK KEPENGURUSAN -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 text-slate-900 font-bold text-xs pb-1 border-b border-slate-100">
                        <span class="w-5 h-5 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center text-[11px] font-black">1</span>
                        <span>Data Pokok & Posisi Kepengurusan</span>
                    </div>

                    <!-- Foto Formal Upload with Preview -->
                    <div class="flex items-center gap-4 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                        <div class="relative shrink-0">
                            <img id="add-photo-preview" src="https://ui-avatars.com/api/?name=Pengurus+UKM&background=0d9488&color=fff&size=150" alt="Preview Foto" class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow-xs">
                        </div>
                        <div class="flex-1 min-w-0">
                            <label class="block text-xs font-bold text-slate-800 mb-1">Foto Formal Pengurus</label>
                            <input type="file" name="photo" accept="image/*" onchange="previewMemberPhoto(this, 'add-photo-preview')"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-1">Format JPG/PNG, maks. 2MB. Disarankan pasfoto formal/jas almamater.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <input type="text" name="name" required placeholder="Contoh: Fadhil Kurniawan"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIM Mahasiswa</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                                </div>
                                <input type="text" name="nim" placeholder="Contoh: 220102033"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jabatan Spesifik <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <input type="text" name="position" required placeholder="Contoh: Ketua Umum / Bendahara Umum"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Divisi / Departemen <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <input type="text" name="department_division" required placeholder="Contoh: BPH / Divisi Humas / Litbang"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tingkat Hierarki (Level)</label>
                            <select name="level" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                                <option value="1">Level 1 - Pimpinan Utama (Ketua / Wakil)</option>
                                <option value="2">Level 2 - BPH (Sekretaris / Bendahara)</option>
                                <option value="3">Level 3 - Kepala Divisi / Koordinator</option>
                                <option value="4" selected>Level 4 - Anggota / Staff Divisi</option>
                            </select>
                            <p class="text-[10px] text-slate-400 mt-1">Menentukan urutan tampilan hierarki bagan di profil publik.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan Tampil (Order)</label>
                            <input type="number" name="order" value="0" min="0"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            <p class="text-[10px] text-slate-400 mt-1">Nomor urut posisi pada level yang sama (misal 1, 2, dst).</p>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: DELEGASI WEWENANG & MANDAT AKSES SISTEM -->
                <div class="rounded-2xl border border-teal-200/90 bg-gradient-to-br from-teal-50/70 via-emerald-50/40 to-slate-50 p-4 sm:p-5 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-lg bg-teal-700 text-white flex items-center justify-center text-[11px] font-black">2</span>
                                <h4 class="text-xs font-bold text-slate-900">Mandat Hak Akses Operasional Dashboard</h4>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-teal-100 text-teal-800 border border-teal-300">Modular Access</span>
                            </div>
                            <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                                Tentukan apakah pengurus ini boleh login dan mengelola konten UKM. Jika keduanya tidak dicentang, pengurus berstatus <strong>Anggota Biasa (Hanya Tampil di Profil Publik)</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- 2 Interactive Selection Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <!-- Card 1: Kelola Kegiatan -->
                        <label class="group relative flex flex-col justify-between p-3.5 rounded-2xl border-2 border-slate-200 bg-white hover:border-emerald-400 hover:shadow-xs transition cursor-pointer select-none has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block leading-tight">Izin Kelola Kegiatan</span>
                                            <span class="text-[9px] font-semibold text-emerald-800 bg-emerald-100/80 px-1.5 py-0.5 rounded">Divisi Acara / Humas</span>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="can_upload_activity" value="1" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 cursor-pointer">
                                </div>
                                <ul class="text-[10px] text-slate-600 space-y-1 mt-2.5 pt-2 border-t border-slate-100">
                                    <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">&#10003;</span> Tambah & edit proker/event UKM</li>
                                    <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">&#10003;</span> Atur info HTM / tiket OTS acara</li>
                                    <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">&#10003;</span> Upload dokumentasi galeri foto</li>
                                </ul>
                            </div>
                        </label>

                        <!-- Card 2: Upload Dokumen -->
                        <label class="group relative flex flex-col justify-between p-3.5 rounded-2xl border-2 border-slate-200 bg-white hover:border-sky-400 hover:shadow-xs transition cursor-pointer select-none has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50/50 has-[:checked]:ring-2 has-[:checked]:ring-sky-500/20">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block leading-tight">Izin Upload Dokumen</span>
                                            <span class="text-[9px] font-semibold text-sky-800 bg-sky-100/80 px-1.5 py-0.5 rounded">Sekretaris / Bendahara</span>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="can_upload_document" value="1" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 border-slate-300 cursor-pointer">
                                </div>
                                <ul class="text-[10px] text-slate-600 space-y-1 mt-2.5 pt-2 border-t border-slate-100">
                                    <li class="flex items-center gap-1.5"><span class="text-sky-600 font-bold">&#10003;</span> Unggah SK Kepengurusan & AD/ART</li>
                                    <li class="flex items-center gap-1.5"><span class="text-sky-600 font-bold">&#10003;</span> Unggah Proposal & LPJ ke BAAK</li>
                                    <li class="flex items-center gap-1.5"><span class="text-sky-600 font-bold">&#10003;</span> Kelola arsip dokumen resmi</li>
                                </ul>
                            </div>
                        </label>
                    </div>

                    <!-- Sub-grid: Tautkan Akun & Catatan Mandat -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-teal-200/60">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1">Tautkan Akun Login Mahasiswa</label>
                            <select name="user_id" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option value="">Auto-link dari NIM / Email jika ada (Rekomendasi)</option>
                                @foreach($students as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->nip_nim ?? $st->email }})</option>
                                @endforeach
                            </select>
                            <p class="text-[10px] text-slate-500 mt-1">Akun ini yang akan dipakai login oleh pengurus terkait.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1">Catatan Mandat / Peran Khusus (Opsional)</label>
                            <input type="text" name="upload_role_notes" placeholder="Contoh: Sekretaris 1 - Penanggung jawab arsip SK"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                            <p class="text-[10px] text-slate-500 mt-1">Catatan pengingat tugas internal kepengurusan.</p>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: KONTAK & MEDIA SOSIAL -->
                <div class="space-y-3 pt-1">
                    <div class="flex items-center gap-2 text-slate-900 font-bold text-xs pb-1 border-b border-slate-100">
                        <span class="w-5 h-5 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center text-[11px] font-black">3</span>
                        <span>Kontak & Jejaring Sosial (Ditampilkan pada Profil Publik)</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Email Mahasiswa</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <span class="text-xs font-bold">@</span>
                                </div>
                                <input type="email" name="email" placeholder="nama@student.unsil.ac.id"
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">No. WhatsApp / HP</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <input type="text" name="phone" placeholder="08xxxxxxxxxx"
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Username Instagram</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-pink-500 font-bold text-xs">
                                    IG
                                </div>
                                <input type="text" name="instagram" placeholder="@username"
                                       class="w-full text-xs pl-9 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Tautan LinkedIn</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-blue-600 font-bold text-xs">
                                    in
                                </div>
                                <input type="url" name="linkedin" placeholder="https://linkedin.com/in/..."
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/90 flex items-center justify-end gap-3 shrink-0 rounded-b-3xl">
                <button type="button" onclick="document.getElementById('modal-add-member').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Pengurus Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Member -->
<div id="modal-edit-member" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 sm:p-6 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200/90 max-w-2xl w-full shadow-2xl relative flex flex-col max-h-[90vh] my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-center justify-between gap-4 shrink-0 bg-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-teal-50 border border-teal-200 text-teal-700 flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Edit Pengurus UKM & Hak Akses</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui profil pengurus serta mandat wewenang operasional UKM.</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-edit-member').classList.add('hidden')"
                    class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition shrink-0" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-member" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <input type="hidden" name="period_id" id="edit-period-id">

            <!-- Scrollable Form Body -->
            <div class="p-5 sm:p-6 overflow-y-auto flex-1 min-h-0 space-y-5 overscroll-contain">
                <!-- SECTION 1: DATA POKOK KEPENGURUSAN -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 text-slate-900 font-bold text-xs pb-1 border-b border-slate-100">
                        <span class="w-5 h-5 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center text-[11px] font-black">1</span>
                        <span>Data Pokok & Posisi Kepengurusan</span>
                    </div>

                    <!-- Foto Formal Upload with Preview -->
                    <div class="flex items-center gap-4 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                        <div class="relative shrink-0">
                            <img id="edit-photo-preview" src="https://ui-avatars.com/api/?name=Pengurus+UKM&background=0d9488&color=fff&size=150" alt="Preview Foto" class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow-xs">
                        </div>
                        <div class="flex-1 min-w-0">
                            <label class="block text-xs font-bold text-slate-800 mb-1">Ganti Foto Formal Pengurus (Opsional)</label>
                            <input type="file" name="photo" id="edit-photo" accept="image/*" onchange="previewMemberPhoto(this, 'edit-photo-preview')"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengganti foto saat ini (JPG/PNG, maks. 2MB).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <input type="text" name="name" id="edit-name" required placeholder="Contoh: Fadhil Kurniawan"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIM Mahasiswa</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                                </div>
                                <input type="text" name="nim" id="edit-nim" placeholder="Contoh: 220102033"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jabatan Spesifik <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <input type="text" name="position" id="edit-position" required placeholder="Contoh: Ketua Umum / Bendahara Umum"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Divisi / Departemen <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <input type="text" name="department_division" id="edit-division" required placeholder="Contoh: BPH / Divisi Humas / Litbang"
                                       class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tingkat Hierarki (Level)</label>
                            <select name="level" id="edit-level" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                                <option value="1">Level 1 - Pimpinan Utama (Ketua / Wakil)</option>
                                <option value="2">Level 2 - BPH (Sekretaris / Bendahara)</option>
                                <option value="3">Level 3 - Kepala Divisi / Koordinator</option>
                                <option value="4" selected>Level 4 - Anggota / Staff Divisi</option>
                            </select>
                            <p class="text-[10px] text-slate-400 mt-1">Menentukan urutan tampilan hierarki bagan di profil publik.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan Tampil (Order)</label>
                            <input type="number" name="order" id="edit-order" min="0"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                            <p class="text-[10px] text-slate-400 mt-1">Nomor urut posisi pada level yang sama (misal 1, 2, dst).</p>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: DELEGASI WEWENANG & MANDAT AKSES SISTEM -->
                <div class="rounded-2xl border border-teal-200/90 bg-gradient-to-br from-teal-50/70 via-emerald-50/40 to-slate-50 p-4 sm:p-5 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-lg bg-teal-700 text-white flex items-center justify-center text-[11px] font-black">2</span>
                                <h4 class="text-xs font-bold text-slate-900">Mandat Hak Akses Operasional Dashboard</h4>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-teal-100 text-teal-800 border border-teal-300">Modular Access</span>
                            </div>
                            <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                                Tentukan apakah pengurus ini boleh login dan mengelola konten UKM. Jika keduanya tidak dicentang, pengurus berstatus <strong>Anggota Biasa (Hanya Tampil di Profil Publik)</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- 2 Interactive Selection Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <!-- Card 1: Kelola Kegiatan -->
                        <label class="group relative flex flex-col justify-between p-3.5 rounded-2xl border-2 border-slate-200 bg-white hover:border-emerald-400 hover:shadow-xs transition cursor-pointer select-none has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block leading-tight">Izin Kelola Kegiatan</span>
                                            <span class="text-[9px] font-semibold text-emerald-800 bg-emerald-100/80 px-1.5 py-0.5 rounded">Divisi Acara / Humas</span>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="can_upload_activity" id="edit-can-upload-activity" value="1" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 cursor-pointer">
                                </div>
                                <ul class="text-[10px] text-slate-600 space-y-1 mt-2.5 pt-2 border-t border-slate-100">
                                    <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">&#10003;</span> Tambah & edit proker/event UKM</li>
                                    <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">&#10003;</span> Atur info HTM / tiket OTS acara</li>
                                    <li class="flex items-center gap-1.5"><span class="text-emerald-600 font-bold">&#10003;</span> Upload dokumentasi galeri foto</li>
                                </ul>
                            </div>
                        </label>

                        <!-- Card 2: Upload Dokumen -->
                        <label class="group relative flex flex-col justify-between p-3.5 rounded-2xl border-2 border-slate-200 bg-white hover:border-sky-400 hover:shadow-xs transition cursor-pointer select-none has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50/50 has-[:checked]:ring-2 has-[:checked]:ring-sky-500/20">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block leading-tight">Izin Upload Dokumen</span>
                                            <span class="text-[9px] font-semibold text-sky-800 bg-sky-100/80 px-1.5 py-0.5 rounded">Sekretaris / Bendahara</span>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="can_upload_document" id="edit-can-upload-document" value="1" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 border-slate-300 cursor-pointer">
                                </div>
                                <ul class="text-[10px] text-slate-600 space-y-1 mt-2.5 pt-2 border-t border-slate-100">
                                    <li class="flex items-center gap-1.5"><span class="text-sky-600 font-bold">&#10003;</span> Unggah SK Kepengurusan & AD/ART</li>
                                    <li class="flex items-center gap-1.5"><span class="text-sky-600 font-bold">&#10003;</span> Unggah Proposal & LPJ ke BAAK</li>
                                    <li class="flex items-center gap-1.5"><span class="text-sky-600 font-bold">&#10003;</span> Kelola arsip dokumen resmi</li>
                                </ul>
                            </div>
                        </label>
                    </div>

                    <!-- Sub-grid: Tautkan Akun & Catatan Mandat -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-teal-200/60">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1">Tautkan Akun Login Mahasiswa</label>
                            <select name="user_id" id="edit-user-id" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option value="">Auto-link dari NIM / Email jika ada (Rekomendasi)</option>
                                @foreach($students as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->nip_nim ?? $st->email }})</option>
                                @endforeach
                            </select>
                            <p class="text-[10px] text-slate-500 mt-1">Akun ini yang akan dipakai login oleh pengurus terkait.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1">Catatan Mandat / Peran Khusus (Opsional)</label>
                            <input type="text" name="upload_role_notes" id="edit-upload-role-notes" placeholder="Contoh: Sekretaris 1 - Penanggung jawab arsip SK"
                                   class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                            <p class="text-[10px] text-slate-500 mt-1">Catatan pengingat tugas internal kepengurusan.</p>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: KONTAK & MEDIA SOSIAL -->
                <div class="space-y-3 pt-1">
                    <div class="flex items-center gap-2 text-slate-900 font-bold text-xs pb-1 border-b border-slate-100">
                        <span class="w-5 h-5 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center text-[11px] font-black">3</span>
                        <span>Kontak & Jejaring Sosial (Ditampilkan pada Profil Publik)</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Email Mahasiswa</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <span class="text-xs font-bold">@</span>
                                </div>
                                <input type="email" name="email" id="edit-email" placeholder="nama@student.unsil.ac.id"
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">No. WhatsApp / HP</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <input type="text" name="phone" id="edit-phone" placeholder="08xxxxxxxxxx"
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Username Instagram</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-pink-500 font-bold text-xs">
                                    IG
                                </div>
                                <input type="text" name="instagram" id="edit-instagram" placeholder="@username"
                                       class="w-full text-xs pl-9 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Tautan LinkedIn</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-blue-600 font-bold text-xs">
                                    in
                                </div>
                                <input type="url" name="linkedin" id="edit-linkedin" placeholder="https://linkedin.com/in/..."
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/90 flex items-center justify-end gap-3 shrink-0 rounded-b-3xl">
                <button type="button" onclick="document.getElementById('modal-edit-member').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Perbarui Anggota & Hak Akses</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewMemberPhoto(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openEditModal(member) {
        document.getElementById('form-edit-member').action = `/mahasiswa/structure/${member.id}`;
        document.getElementById('edit-period-id').value = member.period_id;
        document.getElementById('edit-name').value = member.name || '';
        document.getElementById('edit-nim').value = member.nim || '';
        document.getElementById('edit-position').value = member.position || '';
        document.getElementById('edit-division').value = member.department_division || '';
        document.getElementById('edit-level').value = member.level || 4;
        document.getElementById('edit-order').value = member.order || 0;
        document.getElementById('edit-email').value = member.email || '';
        document.getElementById('edit-phone').value = member.phone || '';
        document.getElementById('edit-instagram').value = member.instagram || '';
        document.getElementById('edit-linkedin').value = member.linkedin || '';

        // Photo preview
        const photoUrl = member.photo_url || ('https://ui-avatars.com/api/?name=' + encodeURIComponent(member.name || 'Pengurus') + '&background=0d9488&color=fff&size=150');
        document.getElementById('edit-photo-preview').src = photoUrl;
        document.getElementById('edit-photo').value = '';

        // Modular Role & Upload Access
        document.getElementById('edit-can-upload-activity').checked = !!(member.can_upload || member.can_upload_activity);
        document.getElementById('edit-can-upload-document').checked = !!(member.can_upload || member.can_upload_document);
        document.getElementById('edit-user-id').value = member.user_id || '';
        document.getElementById('edit-upload-role-notes').value = member.upload_role_notes || '';

        document.getElementById('modal-edit-member').classList.remove('hidden');
    }
</script>
@endsection


