@extends('layouts.dashboard')

@section('title', 'Detail & LPJ: ' . $proposal->title)

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('mahasiswa.funding.index') }}" class="hover:text-emerald-800 transition">Dana Bantuan</a>
                <span>/</span>
                <span class="text-slate-800">Detail Usulan #{{ $proposal->id }}</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $proposal->title }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Periode Kepengurusan {{ $proposal->period->name ?? 'Aktif' }} • {{ $ukm->name }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('mahasiswa.funding.index') }}"
               class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs">
                &larr; Kembali
            </a>
            @if($proposal->isApproved())
                <a href="{{ route('admin.funding.print', $proposal) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Lihat Berita Acara Resmi</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Feedback messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- 2 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Proposal Details -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Card: Status Banner -->
            @php $badge = $proposal->status_badge; @endphp
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">ID: #PROP-{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Diajukan</span>
                        <p class="text-lg font-black text-slate-900 mt-0.5">Rp {{ number_format($proposal->amount_requested, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                        <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Disetujui Admin</span>
                        <p class="text-lg font-black text-emerald-950 mt-0.5">
                            @if($proposal->amount_approved)
                                Rp {{ number_format($proposal->amount_approved, 0, ',', '.') }}
                            @else
                                <span class="text-xs text-slate-400 font-semibold italic">Dalam telaah</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($proposal->admin_notes)
                    <div class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200 text-xs">
                        <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider block">Disposisi & Catatan Admin Kemahasiswaan:</span>
                        <p class="text-amber-950 mt-1 font-medium">{{ $proposal->admin_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Card: Uraian Kegiatan -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Rincian Kegiatan & RAB</h2>
                <div class="text-xs text-slate-700 bg-slate-50 p-3.5 rounded-xl border border-slate-200 leading-relaxed whitespace-pre-line">
                    {{ $proposal->description }}
                </div>

                @if($proposal->proposal_file)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center font-bold text-[10px]">PDF</span>
                            <span class="font-bold text-slate-800">Berkas Proposal Terlampir</span>
                        </div>
                        <a href="{{ $proposal->proposal_file_url }}" target="_blank"
                           class="text-xs font-bold text-emerald-800 hover:underline">
                            Buka Berkas
                        </a>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right: Receipts & LPJ Upload -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Card: Progress Serapan -->
            @php
                $verifiedAmount = $proposal->total_receipts_amount;
                $approvedAmount = $proposal->amount_approved ?? 0;
                $absorption = $approvedAmount > 0 ? min(100, round(($verifiedAmount / $approvedAmount) * 100)) : 0;
            @endphp
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Realisasi & Kuitansi LPJ</h2>
                        <p class="text-sm font-bold text-slate-900 mt-0.5">Penyerapan Anggaran Terverifikasi</p>
                    </div>
                    <span class="text-lg font-black {{ $absorption >= 100 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $absorption }}%</span>
                </div>

                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-emerald-600 h-2 rounded-full transition-all duration-300" style="width: {{ $absorption }}%"></div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                    <span>Terverifikasi Sah: <strong class="text-emerald-800">Rp {{ number_format($verifiedAmount, 0, ',', '.') }}</strong></span>
                    <span>Plafon: <strong class="text-slate-800">Rp {{ number_format($approvedAmount, 0, ',', '.') }}</strong></span>
                </div>
            </div>

            <!-- Upload Receipt Form (Active if proposal is approved) -->
            @if($proposal->canUploadReceipts())
                <div class="p-5 rounded-2xl bg-white border border-emerald-200 shadow-xs ring-1 ring-emerald-600/10 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">Unggah Kuitansi / Bukti Pembayaran Baru</h2>
                    </div>

                    <form method="POST" action="{{ route('mahasiswa.funding.receipts.store', $proposal) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Keperluan / Judul Nota Belanja <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" required placeholder="Contoh: Sewa Lapangan & Konsumsi Wasit" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Nota (Rupiah) <span class="text-rose-500">*</span></label>
                                <input type="number" name="amount" min="1000" required placeholder="Contoh: 750000" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kuitansi <span class="text-rose-500">*</span></label>
                                <input type="date" name="receipt_date" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Scan / Foto Kuitansi (JPG, PNG, PDF) <span class="text-rose-500">*</span></label>
                            <input type="file" name="receipt_file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 cursor-pointer border border-slate-200 rounded-xl p-1">
                            <p class="text-[10px] text-slate-400 mt-1">Pastikan stempel toko/pihak ketiga dan rincian belanja terlihat jelas.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Tambahan</label>
                            <input type="text" name="notes" placeholder="Opsional (misal: nota pembelian nomor 042)..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                            Unggah Bukti Kuitansi ke Admin
                        </button>
                    </form>
                </div>
            @endif

            <!-- Receipts List -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">
                    Daftar Bukti Kuitansi Diunggah ({{ $proposal->receipts->count() }})
                </h2>

                @if($proposal->receipts->isEmpty())
                    <div class="p-8 text-center rounded-xl bg-slate-50 border border-dashed border-slate-300">
                        <p class="text-xs font-bold text-slate-700">Belum ada kuitansi yang diunggah</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Unggah bukti nota pengeluaran setelah kegiatan berlangsung untuk verifikasi LPJ.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($proposal->receipts as $receipt)
                            @php $receiptBadge = $receipt->status_badge; @endphp
                            <div class="p-3.5 rounded-xl border border-slate-200 hover:border-slate-300 transition space-y-2 bg-white">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block">{{ $receipt->receipt_date->format('d M Y') }}</span>
                                        <p class="font-extrabold text-slate-900 text-xs">{{ $receipt->title }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-black text-slate-900 block">Rp {{ number_format($receipt->amount, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border mt-0.5 {{ $receiptBadge['bg'] }} {{ $receiptBadge['text'] }} {{ $receiptBadge['border'] }}">
                                            {{ $receiptBadge['label'] }}
                                        </span>
                                    </div>
                                </div>

                                @if($receipt->verification_notes)
                                    <p class="text-[11px] text-amber-900 bg-amber-50 p-2 rounded-lg border border-amber-200">
                                        <span class="font-bold text-amber-800">Catatan Admin:</span> {{ $receipt->verification_notes }}
                                    </p>
                                @endif

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                    <a href="{{ $receipt->receipt_file_url }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 hover:underline">
                                        <span>Lihat Bukti Foto / Dokumen</span>
                                    </a>
                                    <span class="text-[10px] text-slate-400">
                                        Diunggah {{ $receipt->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
