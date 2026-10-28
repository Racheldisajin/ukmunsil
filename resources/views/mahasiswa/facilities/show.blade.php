@extends('layouts.dashboard')

@section('title', 'Detail Peminjaman Fasilitas')
@section('header_title', 'Detail Permohonan Peminjaman')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Top Nav / Back -->
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('mahasiswa.facilities.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-emerald-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Riwayat Peminjaman</span>
        </a>

        @if($booking->isApproved())
            <a href="{{ route('mahasiswa.facilities.print', $booking) }}" target="_blank"
               class="px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-900/20 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Bukti Peminjaman Resmi</span>
            </a>
        @endif
    </div>

    <!-- Status Card -->
    @php
        $badge = $booking->getStatusBadgeDetails();
    @endphp
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <div class="flex items-center gap-2.5">
                <span class="font-mono text-xs text-teal-800 bg-teal-50 px-2.5 py-1 rounded-md border border-teal-200 font-extrabold">
                    {{ $booking->booking_code }}
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }}">
                    <span class="w-2 h-2 rounded-full {{ $badge['dot'] }}"></span>
                    <span>{{ $badge['label'] }}</span>
                </span>
            </div>
            <h3 class="text-xl font-black text-slate-900 tracking-tight">{{ $booking->purpose }}</h3>
            <p class="text-xs text-slate-500">Diajukan pada {{ $booking->created_at->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB</p>
        </div>

        @if($booking->isPending())
            <form action="{{ route('mahasiswa.facilities.cancel', $booking) }}" method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan permohonan peminjaman ini?');">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-bold transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Batalkan Pengajuan</span>
                </button>
            </form>
        @endif
    </div>

    <!-- Catatan Verifikator Kemahasiswaan -->
    @if($booking->admin_notes)
        <div class="p-5 rounded-2xl {{ $booking->isApproved() ? 'bg-emerald-50 border border-emerald-200 text-emerald-950' : ($booking->isRejected() ? 'bg-rose-50 border border-rose-200 text-rose-950' : 'bg-slate-50 border border-slate-200 text-slate-800') }} space-y-1">
            <p class="text-xs font-extrabold flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Catatan Verifikasi Kemahasiswaan:</span>
            </p>
            <p class="text-xs leading-relaxed font-medium pl-5.5">{{ $booking->admin_notes }}</p>
            @if($booking->approver)
                <p class="text-[10px] text-slate-500 pl-5.5 pt-1">Oleh: {{ $booking->approver->name }} ({{ $booking->approved_at?->format('d/m/Y H:i') }})</p>
            @endif
        </div>
    @endif

    <!-- 2 Column Details -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Fasilitas Detail -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Informasi Fasilitas Kampus</span>
            </h4>

            <div class="flex items-start gap-4">
                <img src="{{ $booking->facility->image ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=400&q=80' }}"
                     alt="{{ $booking->facility->name }}"
                     class="w-20 h-20 rounded-2xl object-cover border border-slate-200 shrink-0">
                <div class="min-w-0 flex-1">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $booking->facility->isRoom() ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ $booking->facility->isRoom() ? 'Ruangan' : 'Alat' }}
                    </span>
                    <h5 class="text-sm font-extrabold text-slate-900 mt-1">{{ $booking->facility->name }}</h5>
                    <p class="text-xs text-slate-500">{{ $booking->facility->location ?? 'Universitas Siliwangi' }}</p>
                    @if($booking->facility->capacity)
                        <p class="text-[11px] text-slate-600 font-semibold mt-1">Kapasitas: {{ number_format($booking->facility->capacity) }} Orang</p>
                    @endif
                </div>
            </div>

            @if($booking->facility->terms)
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-slate-600 text-[11px] space-y-1">
                    <p class="font-bold text-slate-800">Tata Tertib & Ketentuan Fasilitas:</p>
                    <p class="leading-relaxed">{{ $booking->facility->terms }}</p>
                </div>
            @endif
        </div>

        <!-- Jadwal & Peminjam -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span>Waktu & Kontak Penanggung Jawab</span>
            </h4>

            <div class="space-y-3 text-xs">
                <div class="flex items-start justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Mulai Penggunaan:</span>
                    <span class="font-extrabold text-slate-900 text-right">{{ $booking->start_time->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB</span>
                </div>
                <div class="flex items-start justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Selesai Penggunaan:</span>
                    <span class="font-extrabold text-slate-900 text-right">{{ $booking->end_time->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB</span>
                </div>
                <div class="flex items-start justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Durasi:</span>
                    <span class="font-bold text-slate-800">{{ $booking->start_time->diffInHours($booking->end_time) }} Jam</span>
                </div>
                <div class="flex items-start justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Penanggung Jawab:</span>
                    <span class="font-bold text-slate-900">{{ $booking->borrower_name }}</span>
                </div>
                <div class="flex items-start justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">No. WhatsApp / HP:</span>
                    <span class="font-mono font-bold text-teal-800">{{ $booking->borrower_phone }}</span>
                </div>
                @if($booking->supporting_document)
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-slate-500 font-medium">Surat Permohonan:</span>
                        <a href="{{ Storage::url($booking->supporting_document) }}" target="_blank"
                           class="text-xs font-bold text-emerald-700 hover:text-emerald-800 underline flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Lihat Berkas</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

