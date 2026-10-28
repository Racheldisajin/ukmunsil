@extends('layouts.dashboard')

@section('title', 'Verifikasi Peminjaman Sarpras')
@section('header_title', 'Kelola & Verifikasi Peminjaman Fasilitas Kampus')

@section('content')
<div class="space-y-6">
    <!-- Top Action & Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <!-- Status Filter Pills -->
        <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0 text-xs font-bold">
            <a href="{{ route('admin.facilities.bookings') }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ !$status ? 'bg-gradient-to-r from-emerald-700 to-teal-800 text-white shadow-sm shadow-emerald-700/25' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.facilities.bookings', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Menunggu ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.facilities.bookings', ['status' => 'approved']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $status === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Disetujui ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.facilities.bookings', ['status' => 'rejected']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $status === 'rejected' ? 'bg-rose-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Ditolak ({{ $counts['rejected'] }})
            </a>
            <a href="{{ route('admin.facilities.bookings', ['status' => 'completed']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ $status === 'completed' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                Selesai ({{ $counts['completed'] }})
            </a>
        </div>

        <a href="{{ route('admin.facilities.index') }}"
           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span>Master Data Fasilitas</span>
        </a>
    </div>

    <!-- Table of Bookings -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Kode & Pemohon UKM</th>
                        <th class="py-3.5 px-4">Fasilitas Kampus</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Jadwal Penggunaan</th>
                        <th class="py-3.5 px-4">Agenda Kegiatan</th>
                        <th class="py-3.5 px-4">Kontak Peminjam</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($bookings as $b)
                        @php
                            $badge = $b->getStatusBadgeDetails();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <span class="font-mono text-[10px] text-teal-800 bg-teal-50 px-2 py-0.5 rounded border border-teal-200 font-bold block w-fit mb-1">
                                    {{ $b->booking_code }}
                                </span>
                                <p class="font-bold text-slate-900 text-xs">{{ $b->ukm->name }}</p>
                                <p class="text-[10px] text-slate-400">Diajukan: {{ $b->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                    @if($b->facility->isRoom())
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                    @endif
                                    <span>{{ $b->facility->name }}</span>
                                </p>
                                <p class="text-[11px] text-slate-400">{{ $b->facility->location ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="text-[11px]">
                                    <p class="font-bold text-slate-900">{{ $b->start_time->isoFormat('D MMM Y') }}</p>
                                    <p class="text-slate-500 font-mono">{{ $b->start_time->format('H:i') }} - {{ $b->end_time->format('H:i') }} WIB</p>
                                    <span class="text-[10px] text-teal-700 bg-teal-50 px-1.5 py-0.2 rounded font-semibold">{{ $b->start_time->diffInHours($b->end_time) }} Jam</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 max-w-[200px]">
                                <p class="font-bold text-slate-800 truncate" title="{{ $b->purpose }}">{{ $b->purpose }}</p>
                                @if($b->supporting_document)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($b->supporting_document) }}" target="_blank"
                                       class="text-[10px] text-emerald-700 font-bold hover:underline flex items-center gap-1 mt-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Surat Permohonan</span>
                                    </a>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <p class="font-bold text-slate-900">{{ $b->borrower_name }}</p>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $b->borrower_phone) }}" target="_blank"
                                   class="text-[11px] text-teal-800 font-mono hover:underline flex items-center gap-1">
                                    <span>{{ $b->borrower_phone }}</span>
                                </a>
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($b->isPending())
                                        <!-- Approve Button (Form) -->
                                        <form action="{{ route('admin.facilities.approve', $b) }}" method="POST"
                                              onsubmit="return confirm('Setujui permohonan peminjaman fasilitas ini?');">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-xs transition flex items-center gap-1"
                                                    title="Setujui">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <!-- Reject Button (Modal Trigger) -->
                                        <button type="button" onclick="openRejectModal({{ $b->id }}, '{{ addslashes($b->facility->name) }}', '{{ addslashes($b->ukm->name) }}')"
                                                class="px-2.5 py-1.5 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-bold transition flex items-center gap-1"
                                                title="Tolak">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Tolak</span>
                                        </button>
                                    @elseif($b->isApproved())
                                        <form action="{{ route('admin.facilities.complete', $b) }}" method="POST"
                                              onsubmit="return confirm('Tandai kegiatan/pengembalian fasilitas telah selesai?');">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 text-xs font-bold transition">
                                                Selesai
                                            </button>
                                        </form>
                                        <a href="{{ route('mahasiswa.facilities.print', $b) }}" target="_blank"
                                           class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Cetak Slip">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-sm font-bold text-slate-600">Tidak Ada Data Permohonan Peminjaman</p>
                                <p class="text-xs text-slate-400 mt-1">Belum ada pengajuan peminjaman fasilitas yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tolak Peminjaman -->
<div id="modal-reject" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden" onclick="if(event.target === this) closeModalReject()">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-md w-full shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-rose-50/50">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                <h4 class="text-sm font-extrabold text-slate-900">Tolak Permohonan Peminjaman</h4>
            </div>
            <button type="button" onclick="closeModalReject()" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
        </div>

        <form id="form-reject" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <p class="text-xs text-slate-600 mb-1" id="reject-summary-text"></p>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Alasan Penolakan <span class="text-rose-500">*</span>
                </label>
                <textarea name="admin_notes" required rows="3"
                          placeholder="Contoh: Ruangan digunakan untuk agenda pimpinan universitas / Berkas surat belum lengkap."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModalReject()"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                    Konfirmasi Penolakan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id, facilityName, ukmName) {
        document.getElementById('form-reject').action = `/admin/facilities/bookings/${id}/reject`;
        document.getElementById('reject-summary-text').textContent = `Menolak peminjaman ${facilityName} oleh ${ukmName}.`;
        document.getElementById('modal-reject').classList.remove('hidden');
    }

    function closeModalReject() {
        document.getElementById('modal-reject').classList.add('hidden');
    }
</script>
@endsection

