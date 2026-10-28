@extends('layouts.dashboard')

@section('title', 'Review RAB: ' . $proposal->title)
@section('header_title', 'Tinjauan RAB & Anggaran UKM')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">

    <!-- Header Navigation -->
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('dosen.dashboard') }}" class="hover:text-emerald-800 transition">Dashboard Pembimbing</a>
                <span>/</span>
                <span class="text-slate-800">Review Usulan RAB #{{ $proposal->id }}</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $proposal->title }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ $proposal->ukm->name }} • Diajukan oleh {{ $proposal->user->name ?? 'Pengurus UKM' }} ({{ $proposal->created_at->format('d M Y H:i') }})</p>
        </div>

        <a href="{{ route('dosen.dashboard') }}"
           class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs">
            &larr; Kembali
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    <!-- Status & Approval Action Header -->
    @php $badge = $proposal->status_badge; @endphp
    <div class="bg-white rounded-2xl border-2 {{ $proposal->status === 'submitted' ? 'border-amber-400 bg-amber-50/20' : 'border-slate-200' }} p-6 shadow-xs">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">ID: #PROP-{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="mt-2">
                    <span class="text-xs text-slate-500 font-bold uppercase tracking-wider block">Total Anggaran RAB Diajukan:</span>
                    <p class="text-2xl font-black text-slate-900 mt-0.5">Rp {{ number_format($proposal->amount_requested, 0, ',', '.') }}</p>
                </div>
            </div>

            @if($proposal->status === 'submitted')
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Reject / Revision Button -->
                    <button type="button" onclick="document.getElementById('modal-reject-proposal').classList.remove('hidden')"
                            class="px-4 py-2.5 rounded-xl border border-rose-300 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Tolak / Minta Revisi RAB</span>
                    </button>

                    <!-- Approve Button -->
                    <button type="button" onclick="document.getElementById('modal-approve-proposal').classList.remove('hidden')"
                            class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Setujui RAB & Teruskan ke Ketua Kemahasiswaan</span>
                    </button>
                </div>
            @else
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                    <p class="font-bold">Tahap Peninjauan Pembina Selesai</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        @if($proposal->reviewed_by_lecturer_at)
                            Telah ditinjau pada {{ $proposal->reviewed_by_lecturer_at->format('d M Y H:i') }}
                        @endif
                    </p>
                </div>
            @endif
        </div>

        @if($proposal->lecturer_notes)
            <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                <span class="font-bold text-slate-700 block mb-0.5">Catatan Pembina UKM:</span>
                <p class="text-slate-800 italic">"{{ $proposal->lecturer_notes }}"</p>
            </div>
        @endif
    </div>

    <!-- 2 Columns Detail -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Program Kerja & Deskripsi -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Linked Activity / Proker -->
            @if($proposal->activity)
                @php $catBadge = $proposal->activity->category_badge; @endphp
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Program Kerja (Proker) Terkait</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                            {{ $catBadge['label'] }}
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-slate-900">{{ $proposal->activity->title }}</h3>
                    <div class="grid grid-cols-2 gap-3 text-xs text-slate-600">
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[10px] text-slate-400 block font-bold uppercase">Tanggal Kegiatan</span>
                            <span class="font-bold text-slate-800">{{ $proposal->activity->start_date ? $proposal->activity->start_date->format('d M Y') : 'Tentatif' }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[10px] text-slate-400 block font-bold uppercase">Lokasi / Tempat</span>
                            <span class="font-bold text-slate-800">{{ $proposal->activity->location ?? '-' }}</span>
                        </div>
                    </div>

                    @if($proposal->activity->description)
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-700">
                            <span class="font-bold text-slate-600 block mb-0.5">Deskripsi Proker:</span>
                            <p class="leading-relaxed">{{ $proposal->activity->description }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Deskripsi Proposal & RAB -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Rincian Kegiatan & Alokasi Anggaran Belanja (RAB)</h2>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $proposal->description }}
                </div>
            </div>

        </div>

        <!-- Right: Berkas Lampiran & Info UKM -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Berkas Unduhan -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Berkas Lampiran Pengajuan</h2>

                @if($proposal->rab_file)
                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-teal-50/50 border border-teal-200 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xs">RAB</span>
                            <div>
                                <span class="font-bold text-teal-950 block">Rincian Anggaran (RAB)</span>
                                <span class="text-[10px] text-teal-700">Dokumen tabel anggaran</span>
                            </div>
                        </div>
                        <a href="{{ $proposal->rab_file_url }}" target="_blank"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-teal-700 hover:bg-teal-800 transition">
                            Unduh RAB
                        </a>
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Berkas file terpisah RAB tidak dilampirkan (rincian tertulis di proposal).</p>
                @endif

                @if($proposal->proposal_file)
                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-rose-50/50 border border-rose-200 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-xs">PDF</span>
                            <div>
                                <span class="font-bold text-rose-950 block">Proposal Resmi Lengkap</span>
                                <span class="text-[10px] text-rose-700">Dilengkapi lembar pengesahan</span>
                            </div>
                        </div>
                        <a href="{{ $proposal->proposal_file_url }}" target="_blank"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-rose-700 hover:bg-rose-800 transition">
                            Unduh PDF
                        </a>
                    </div>
                @endif
            </div>

            <!-- Info UKM Pengaju -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3 text-xs">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Informasi Lembaga UKM</h2>
                <div class="flex items-center gap-3">
                    <img src="{{ $proposal->ukm->logo_url }}" alt="{{ $proposal->ukm->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $proposal->ukm->name }}</h4>
                        <span class="text-[11px] text-slate-500">{{ $proposal->ukm->category->name ?? 'UKM' }}</span>
                    </div>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1 text-slate-600">
                    <p><strong>Ketua UKM:</strong> {{ $proposal->ukm->leader?->name ?? '-' }} (NIM: {{ $proposal->ukm->leader?->nip_nim ?? '-' }})</p>
                    <p><strong>Periode Aktif:</strong> {{ $proposal->period->name ?? '2026/2027' }}</p>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Modal Approve Proposal -->
<div id="modal-approve-proposal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Setujui Usulan RAB UKM</h3>
            <button type="button" onclick="document.getElementById('modal-approve-proposal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <p class="text-xs text-slate-600">
            Anda akan menyetujui rincian anggaran (RAB) kegiatan <strong>{{ $proposal->title }}</strong> sebesar <strong>Rp {{ number_format($proposal->amount_requested, 0, ',', '.') }}</strong>. Usulan ini akan diteruskan ke <strong>Ketua Kemahasiswaan</strong> untuk evaluasi kelayakan RAB sebelum ditinjau oleh Pak WR 3.
        </p>

        <form method="POST" action="{{ route('dosen.funding.approve', $proposal) }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Persetujuan Pembina (Opsional)</label>
                <textarea name="notes" rows="3" placeholder="Contoh: Rincian kebutuhan biaya telah sesuai dengan target luaran kegiatan pelatihan/kejuaraan. Disetujui untuk diproses oleh kemahasiswaan..."
                          class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-approve-proposal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition">
                    Konfirmasi Setujui & Teruskan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reject Proposal -->
<div id="modal-reject-proposal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-rose-700">Tolak / Kembalikan Usulan RAB</h3>
            <button type="button" onclick="document.getElementById('modal-reject-proposal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <p class="text-xs text-slate-600">
            Pengajuan akan dikembalikan ke mahasiswa. Harap berikan alasan evaluasi atau poin belanja yang perlu diperbaiki.
        </p>

        <form method="POST" action="{{ route('dosen.funding.reject', $proposal) }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Alasan Penolakan / Evaluasi <span class="text-rose-500">*</span></label>
                <textarea name="notes" rows="4" required placeholder="Tuliskan alasan penolakan, pos biaya yang tidak rasional, atau dokumen yang belum lengkap..."
                          class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-rose-600"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-reject-proposal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-rose-700 hover:bg-rose-800 transition">
                    Kirim Penolakan ke Mahasiswa
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
