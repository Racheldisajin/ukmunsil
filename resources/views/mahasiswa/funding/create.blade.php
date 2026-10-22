@extends('layouts.dashboard')

@section('title', 'Ajukan Proposal Dana Bantuan UKM')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('mahasiswa.funding.index') }}" class="hover:text-emerald-800 transition">Dana Bantuan</a>
                <span>/</span>
                <span class="text-slate-800">Pengajuan Baru</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Ajukan Proposal Bantuan Dana UKM</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pengajuan dana kegiatan UKM ke Biro Kemahasiswaan untuk Periode {{ $activePeriod->name }}.</p>
        </div>

        <a href="{{ route('mahasiswa.funding.index') }}"
           class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs">
            &larr; Kembali
        </a>
    </div>

    <!-- Errors -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold">
            <p class="font-extrabold mb-1">Terdapat kesalahan pengisian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5 font-normal">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('mahasiswa.funding.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Info Box -->
            <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs text-emerald-950 flex items-start gap-3">
                <div class="w-6 h-6 rounded-lg bg-emerald-200 text-emerald-900 flex items-center justify-center shrink-0 font-bold">i</div>
                <div>
                    <p class="font-bold">Ketentuan Pengajuan Dana Bantuan Kemahasiswaan:</p>
                    <p class="text-[11px] text-emerald-900 mt-0.5">
                        Proposal yang diajukan akan diverifikasi oleh Dosen Pembimbing dan Admin Kemahasiswaan. Setelah disetujui, dana akan dicairkan dan pengurus UKM berkewajiban mengunggah bukti kuitansi pertanggungjawaban (LPJ).
                    </p>
                </div>
            </div>

            <!-- Judul -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Kegiatan / Judul Proposal <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Contoh: Pengajuan Bantuan Dana Pelatihan & Kejuaraan UKM 2026"
                       class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>

            <!-- Nominal -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nominal Anggaran yang Diajukan (Rupiah) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-xs font-bold text-slate-500">Rp</span>
                    <input type="number" name="amount_requested" value="{{ old('amount_requested') }}"
                           min="100000" max="100000000" required
                           placeholder="Contoh: 5000000"
                           class="w-full pl-9 pr-3 py-2.5 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
                <p class="text-[10px] text-slate-500 mt-1">Masukkan nominal angka murni tanpa titik atau koma.</p>
            </div>

            <!-- Uraian / RAB -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Uraian Kegiatan & Rincian Rencana Anggaran (RAB) <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" rows="5" required
                          placeholder="Jelaskan tujuan kegiatan, waktu & tempat pelaksanaan, estimasi peserta, serta poin-poin alokasi anggaran belanja secara transparan..."
                          class="w-full p-3 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">{{ old('description') }}</textarea>
            </div>

            <!-- Unggah Berkas Proposal -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Unggah Berkas Proposal Resmi (PDF)
                </label>
                <input type="file" name="proposal_file" accept=".pdf"
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-xl p-1.5">
                <p class="text-[10px] text-slate-500 mt-1">Format PDF, ukuran maksimal 10 MB. Dilengkapi lembar pengesahan ketua dan pembina.</p>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('mahasiswa.funding.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-sm">
                    Kirim Proposal ke Kemahasiswaan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
