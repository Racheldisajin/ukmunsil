@extends('layouts.dashboard')

@section('title', 'Manajemen UKM Kampus')
@section('header_title', 'Kelola Status & Data UKM')

@section('content')
<div class="space-y-6">
    <!-- Stat Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Total UKM -->
        <a href="{{ route('admin.ukms.index') }}" class="group bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total UKM</span>
                <span class="p-2.5 rounded-2xl bg-slate-100 text-slate-700 group-hover:bg-emerald-50 group-hover:text-emerald-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-slate-900 tracking-tight">{{ $stats['total'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Ormawa terdaftar</p>
        </a>

        <!-- UKM Aktif / Published -->
        <a href="{{ route('admin.ukms.index', ['status' => 'published']) }}" class="group bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition {{ request('status') === 'published' ? 'ring-2 ring-emerald-500 border-emerald-500' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Aktif &amp; Publik</span>
                <span class="p-2.5 rounded-2xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-emerald-700 tracking-tight">{{ $stats['active'] }}</p>
            <p class="text-xs text-emerald-800/80 mt-1">Tayang di web publik</p>
        </a>

        <!-- UKM Non-Aktif / Inactive -->
        <a href="{{ route('admin.ukms.index', ['status' => 'inactive']) }}" class="group bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-rose-300 hover:shadow-md transition {{ request('status') === 'inactive' ? 'ring-2 ring-rose-500 border-rose-500' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-800">Non-Aktif / Beku</span>
                <span class="p-2.5 rounded-2xl bg-rose-50 text-rose-700 group-hover:bg-rose-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-rose-700 tracking-tight">{{ $stats['inactive'] }}</p>
            <p class="text-xs text-rose-800/80 mt-1">Disembunyikan dari publik</p>
        </a>

        <!-- Menunggu Validasi -->
        <a href="{{ route('admin.ukms.index', ['status' => 'approved_by_lecturer']) }}" class="group bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-amber-300 hover:shadow-md transition {{ request('status') === 'approved_by_lecturer' ? 'ring-2 ring-amber-500 border-amber-500' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Menunggu Validasi</span>
                <span class="p-2.5 rounded-2xl bg-amber-50 text-amber-700 group-hover:bg-amber-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-amber-700 tracking-tight">{{ $stats['pending'] }}</p>
            <p class="text-xs text-amber-800/80 mt-1">Perlu review/validasi</p>
        </a>
    </div>

    <!-- Top Action & Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Search & Filter -->
        <form action="{{ route('admin.ukms.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <select name="category_id" onchange="this.form.submit()" class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Status --</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Dipublikasikan (Aktif)</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-Aktif / Dibekukan</option>
                <option value="approved_by_lecturer" {{ request('status') === 'approved_by_lecturer' ? 'selected' : '' }}>Menunggu Validasi Admin</option>
                <option value="submitted_to_lecturer" {{ request('status') === 'submitted_to_lecturer' ? 'selected' : '' }}>Menunggu Review Dosen</option>
                <option value="revision_required" {{ request('status') === 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft Mahasiswa</option>
            </select>

            <div class="relative flex-1 sm:w-64">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama UKM..."
                       class="w-full text-xs pl-8 pr-3 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            @if(request()->anyFilled(['category_id', 'status', 'q']))
                <a href="{{ route('admin.ukms.index') }}" class="text-xs text-rose-600 hover:underline font-bold px-1">Reset</a>
            @endif
        </form>

        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.ukms.create') }}"
               class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Daftarkan UKM Baru</span>
            </a>
        @else
            <div class="px-3.5 py-2 rounded-xl bg-cyan-50 border border-cyan-200 text-cyan-800 text-xs font-semibold flex items-center gap-1.5 shrink-0">
                <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Mode Pemantauan UKM (Read-Only)</span>
            </div>
        @endif
    </div>

    <!-- Table UKM -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">UKM</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Dosen Pembimbing</th>
                        <th class="py-3.5 px-4">Ketua (Mahasiswa)</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi Cepat</th>
                        <th class="py-3.5 px-6 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($ukms as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Info UKM -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $u->logo_url }}" alt="{{ $u->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $u->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $u->members_count }} Pengurus &bull; {{ $u->activities_count }} Kegiatan</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="py-4 px-4 font-semibold text-slate-800">
                                {{ $u->category->name }}
                            </td>

                            <!-- Pembimbing -->
                            <td class="py-4 px-4 text-slate-700">
                                @php
                                    $advisors = $u->advisors->isNotEmpty() ? $u->advisors : ($u->advisor ? collect([$u->advisor]) : collect());
                                @endphp
                                @if($advisors->isNotEmpty())
                                    <div class="space-y-1">
                                        <p class="font-semibold text-slate-900 leading-tight">{{ $advisors->first()->name }}</p>
                                        @if($advisors->count() > 1)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                +{{ $advisors->count() - 1 }} Pembina Lainnya
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>

                            <!-- Ketua Mahasiswa -->
                            <td class="py-4 px-4 text-slate-700">
                                @if($u->leader)
                                    <div>
                                        <p class="font-semibold text-slate-900 leading-tight">{{ $u->leader->name }}</p>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 mt-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            1 Perwakilan
                                        </span>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td class="py-4 px-4">
                                <x-status-badge :status="$u->status" />
                                @if($u->admin_notes)
                                    <div class="mt-1 text-[11px] text-slate-500 line-clamp-1 italic max-w-xs" title="Catatan Admin: {{ $u->admin_notes }}">
                                        Catatan: {{ $u->admin_notes }}
                                    </div>
                                @endif
                            </td>

                            <!-- Aksi Cepat (Toggle Aktif / Non-Aktif) -->
                            <td class="py-4 px-4 text-center">
                                @if(auth()->user()->isSuperAdmin())
                                    @if($u->isPublished())
                                        <form action="{{ route('admin.ukms.toggle-status', $u->id) }}" method="POST" onsubmit="return confirm('Nonaktifkan operasional UKM {{ $u->name }}? Profil dan kegiatan UKM tidak akan tampil lagi di portal publik.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition"
                                                    title="Klik untuk menonaktifkan / membekukan UKM ini">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Nonaktifkan</span>
                                            </button>
                                        </form>
                                    @elseif($u->isInactive())
                                        <form action="{{ route('admin.ukms.toggle-status', $u->id) }}" method="POST" onsubmit="return confirm('Aktifkan kembali UKM {{ $u->name }}? UKM ini akan segera tayang kembali di portal publik.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition"
                                                    title="Klik untuk mengaktifkan kembali UKM ini ke publik">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Aktifkan</span>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                onclick="openStatusModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->status }}', '{{ addslashes($u->admin_notes ?? '') }}')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 transition"
                                                title="Tinjau dan tetapkan status">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                            <span>Tetapkan Status</span>
                                        </button>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200" title="Kewenangan perubahan status operasional berada pada Super Admin">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Read-Only</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Menu (Tetapkan Status, Edit, Hapus, Lihat) -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if(auth()->user()->isSuperAdmin())
                                        <!-- Tombol Dialog Tetapkan Status Lengkap -->
                                        <button type="button"
                                                onclick="openStatusModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->status }}', '{{ addslashes($u->admin_notes ?? '') }}')"
                                                class="p-2 rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition border border-transparent hover:border-emerald-200"
                                                title="Atur Status & Catatan Evaluasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        </button>

                                        @if($u->isPublished())
                                            <a href="{{ route('ukm.show', $u->slug) }}" target="_blank"
                                               class="p-2 rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition border border-transparent hover:border-emerald-200" title="Lihat di Web Publik">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        @endif

                                        <a href="{{ route('admin.ukms.edit', $u->id) }}"
                                           class="p-2 rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition border border-transparent hover:border-emerald-200" title="Edit Data UKM">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        <form action="{{ route('admin.ukms.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus UKM {{ $u->name }} secara permanen? Seluruh data terkait akan ikut terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition border border-transparent hover:border-rose-200" title="Hapus UKM">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        @if($u->isPublished())
                                            <a href="{{ route('ukm.show', $u->slug) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition border border-slate-200">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                <span>Lihat Profil</span>
                                            </a>
                                        @else
                                            <a href="{{ route('admin.submissions.show', $u->id) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Tinjau &amp; Validasi</span>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 italic">
                                Belum ada data UKM yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $ukms->links() }}
        </div>
    </div>
</div>

<!-- Modal Tetapkan Status UKM -->
<div id="modal-set-status" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden" onclick="if(event.target === this) closeStatusModal()">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-150">
        <!-- Modal Header -->
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-200 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tetapkan Status UKM</h3>
                    <p id="modal-status-ukm-name" class="text-xs text-slate-500 font-medium truncate max-w-xs">Nama UKM</p>
                </div>
            </div>
            <button type="button" onclick="closeStatusModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold p-1">&times;</button>
        </div>

        <!-- Form Status -->
        <form id="form-set-status" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <!-- Pilihan Status -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Pilih Status Baru <span class="text-rose-500">*</span>
                </label>
                <select name="status" id="modal-select-status" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    @foreach($availableStatuses as $statusCode => $statusMeta)
                        <option value="{{ $statusCode }}">
                            {{ $statusMeta['label'] }} — {{ $statusMeta['description'] }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-slate-500 mt-1">
                    Status <strong>Dipublikasikan (Aktif)</strong> menampilkan UKM di portal publik. Status <strong>Non-Aktif / Dibekukan</strong> menyembunyikan UKM dari pencarian publik.
                </p>
            </div>

            <!-- Catatan Admin -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Catatan Evaluasi / Alasan Perubahan Status (Opsional)
                </label>
                <textarea name="admin_notes" id="modal-admin-notes" rows="3"
                          placeholder="Tuliskan catatan atau instruksi bagi Pengurus UKM & Dosen Pembina (contoh: Dibekukan sementara karena belum menyetorkan LPJ tahunan)..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white resize-none"></textarea>
            </div>

            <!-- Info box -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-2.5 text-xs text-slate-600">
                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-[11px] leading-relaxed">
                    Setiap perubahan status akan dicatat pada <strong>Log Audit</strong> dan notifikasi instan akan dikirimkan otomatis ke <strong>Ketua UKM</strong> dan <strong>Dosen Pembina</strong>.
                </p>
            </div>

            <!-- Footer Buttons -->
            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeStatusModal()"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-xs font-bold transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/20 transition">
                    Simpan Perubahan Status
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openStatusModal(ukmId, ukmName, currentStatus, currentNotes) {
        const modal = document.getElementById('modal-set-status');
        const form = document.getElementById('form-set-status');
        const titleEl = document.getElementById('modal-status-ukm-name');
        const selectEl = document.getElementById('modal-select-status');
        const notesEl = document.getElementById('modal-admin-notes');

        form.action = `/admin/ukms/${ukmId}/status`;
        titleEl.textContent = ukmName;
        selectEl.value = currentStatus;
        notesEl.value = currentNotes || '';

        modal.classList.remove('hidden');
    }

    function closeStatusModal() {
        document.getElementById('modal-set-status').classList.add('hidden');
    }
</script>
@endsection
