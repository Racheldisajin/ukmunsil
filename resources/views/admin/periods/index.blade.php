@extends('layouts.dashboard')

@section('title', 'Periode Kepengurusan UKM')
@section('header_title', 'Master Data Periode Kepengurusan')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $activePeriod = $periods->firstWhere('is_active', true);
        @endphp

        <!-- Stat 1: Active Period -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Periode Aktif</span>
                <p class="text-base font-extrabold text-slate-900 truncate">
                    {{ $activePeriod ? 'Periode ' . $activePeriod->name : 'Belum Ada' }}
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    {{ $activePeriod ? $activePeriod->start_year . ' - ' . $activePeriod->end_year : 'Non-aktif' }}
                </span>
            </div>
        </div>

        <!-- Stat 2: Total Periods -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Periode</span>
                <p class="text-base font-extrabold text-slate-900">{{ $periods->count() }} Periode</p>
                <span class="text-[11px] text-slate-500">Termasuk arsip masa bakti</span>
            </div>
        </div>

        <!-- Stat 3: Total Representatives in Periods -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-800 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Kontak Perwakilan</span>
                <p class="text-base font-extrabold text-slate-900">{{ $periods->sum('representatives_count') }} Mahasiswa</p>
                <span class="text-[11px] text-slate-500">1 Mahasiswa / UKM</span>
            </div>
        </div>

        <!-- Stat 4: Total Activities -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-800 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Program Kerja</span>
                <p class="text-base font-extrabold text-slate-900">{{ $periods->sum('activities_count') }} Kegiatan</p>
                <span class="text-[11px] text-slate-500">Dokumentasi ormawa</span>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Tahun Periode Kepengurusan Ormawa</h3>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Atur tahun masa bakti kepengurusan organisasi mahasiswa. Hanya 1 periode yang dapat berstatus <strong class="text-emerald-800">Aktif</strong> sebagai acuan saat ini.
            </p>
        </div>

        <button type="button" onclick="document.getElementById('modal-add-period').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white text-xs font-bold shadow-md shadow-emerald-900/20 transition flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Periode Baru</span>
        </button>
    </div>

    <!-- Periods Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-6">Nama Periode</th>
                        <th class="py-3.5 px-4">Rentang Tahun</th>
                        <th class="py-3.5 px-4">Kontak Perwakilan (1 Mhs/UKM)</th>
                        <th class="py-3.5 px-4">Pengurus Terdata</th>
                        <th class="py-3.5 px-4">Program Kerja</th>
                        <th class="py-3.5 px-4">Status Masa Bakti</th>
                        <th class="py-3.5 px-6 text-right">Tindakan Pengelolaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($periods as $period)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6 font-extrabold text-slate-900 text-sm">
                                <div class="flex items-center gap-2">
                                    <span>Periode {{ $period->name }}</span>
                                    @if($period->is_active)
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-semibold">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 font-mono text-[11px]">
                                    {{ $period->start_year }} - {{ $period->end_year }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <a href="{{ route('admin.periods.representatives', $period->id) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 transition shadow-2xs">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span>Kontak Perwakilan ({{ $period->representatives_count }} UKM) &rarr;</span>
                                </a>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-extrabold text-slate-900">{{ $period->organization_members_count }}</span>
                                <span class="text-slate-400">Anggota</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-extrabold text-slate-900">{{ $period->activities_count }}</span>
                                <span class="text-slate-400">Kegiatan</span>
                            </td>
                            <td class="py-4 px-4">
                                @if($period->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span>Aktif Saat Ini</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                        Arsip / Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Set as Active Button -->
                                    @if(! $period->is_active)
                                        <form action="{{ route('admin.periods.set-active', $period->id) }}" method="POST">
                                             @csrf
                                             <button type="submit"
                                                     onclick="return confirm('Jadikan Periode {{ $period->name }} sebagai periode aktif saat ini? Periode lain akan otomatis diarsipkan.')"
                                                     class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-800 hover:border-emerald-300 border border-slate-200 text-slate-700 font-bold text-xs transition">
                                                 Jadikan Aktif
                                             </button>
                                         </form>
                                     @endif

                                     <!-- Edit Button -->
                                     <button type="button"
                                             onclick="openEditPeriodModal({{ json_encode($period) }})"
                                             class="p-2 rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 border border-slate-200 transition"
                                             title="Edit Periode">
                                         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                     </button>

                                     <!-- Delete Button (only if inactive) -->
                                     @if(! $period->is_active)
                                         <form action="{{ route('admin.periods.destroy', $period->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus periode ini?');">
                                             @csrf
                                             @method('DELETE')
                                             <button type="submit"
                                                     class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 transition"
                                                     title="Hapus Periode">
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                             </button>
                                         </form>
                                     @endif
                                 </div>
                             </td>
                         </tr>
                     @empty
                         <tr>
                             <td colspan="7" class="py-12 text-center text-slate-400">
                                 Belum ada data periode kepengurusan. Silakan klik tombol "Tambah Periode Baru".
                             </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Guideline / System Rule Note -->
    <div class="bg-emerald-50/60 border border-emerald-200/80 rounded-2xl p-4 flex items-start gap-3.5 text-xs text-emerald-950">
        <svg class="w-5 h-5 text-emerald-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="leading-relaxed">
            <strong class="font-bold text-emerald-950 block mb-0.5">Aturan Sinkronisasi Periode:</strong>
            Hanya 1 periode kepengurusan yang berstatus aktif dalam satu waktu. Ketika periode baru diaktifkan, seluruh formulir pengajuan struktur organisasi UKM mahasiswa akan diarahkan ke periode aktif tersebut, sementara data periode sebelumnya tetap tersimpan rapi sebagai arsip digital.
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: ADD PERIOD                                                         -->
<!-- ========================================================================= -->
<div id="modal-add-period" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 sm:p-7 shadow-2xl relative">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-5">
            <h3 class="text-base font-extrabold text-slate-900">Tambah Periode Baru</h3>
            <button type="button" onclick="document.getElementById('modal-add-period').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.periods.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Periode</label>
                <input type="text" name="name" required placeholder="Contoh: 2026/2027"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <p class="text-[11px] text-slate-400 mt-1">Gunakan format tahun akademik/masa bakti kepengurusan.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Mulai</label>
                    <input type="number" name="start_year" value="{{ date('Y') }}" min="2000" max="2100" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Selesai</label>
                    <input type="number" name="end_year" value="{{ date('Y') + 1 }}" min="2000" max="2100" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" class="w-4 h-4 rounded text-emerald-700 border-slate-300 focus:ring-emerald-600">
                <label for="is_active" class="text-xs font-semibold text-slate-700 cursor-pointer">
                    Langsung jadikan sebagai periode aktif saat ini
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-add-period').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white text-xs font-bold shadow-md shadow-emerald-900/20 transition">
                    Simpan Periode
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: EDIT PERIOD                                                        -->
<!-- ========================================================================= -->
<div id="modal-edit-period" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 sm:p-7 shadow-2xl relative">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-5">
            <h3 class="text-base font-extrabold text-slate-900">Edit Periode Kepengurusan</h3>
            <button type="button" onclick="document.getElementById('modal-edit-period').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-period" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Periode</label>
                <input type="text" id="edit-period-name" name="name" required
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Mulai</label>
                    <input type="number" id="edit-period-start" name="start_year" min="2000" max="2100" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Selesai</label>
                    <input type="number" id="edit-period-end" name="end_year" min="2000" max="2100" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="edit-period-active" value="1" class="w-4 h-4 rounded text-emerald-700 border-slate-300 focus:ring-emerald-600">
                <label for="edit-period-active" class="text-xs font-semibold text-slate-700 cursor-pointer">
                    Jadikan sebagai periode aktif saat ini
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-period').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 text-white text-xs font-bold shadow-md shadow-emerald-900/20 transition">
                    Perbarui Periode
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPeriodModal(period) {
        document.getElementById('form-edit-period').action = '/admin/periods/' + period.id;
        document.getElementById('edit-period-name').value = period.name;
        document.getElementById('edit-period-start').value = period.start_year;
        document.getElementById('edit-period-end').value = period.end_year;
        document.getElementById('edit-period-active').checked = !!period.is_active;

        document.getElementById('modal-edit-period').classList.remove('hidden');
    }
</script>
@endsection
