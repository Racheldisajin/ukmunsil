@extends('layouts.dashboard')

@section('title', 'Editor Surat Balasan SIK - ' . $permit->title)

@php
    $authUser = auth()->user();
    $isWr3 = $authUser->canApproveWr3();
    $isOperator = in_array($authUser->role, [\App\Models\User::ROLE_OPERATOR, \App\Models\User::ROLE_ADMIN]);
    $statusBadge = $permit->letter_status_badge;

    $logoUnsilPath = public_path('images/logo-unsil.png');
    $logoUnsilBase64 = file_exists($logoUnsilPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoUnsilPath))
        : asset('images/logo-unsil.png');

    $logoBluPath = public_path('images/logo-blu.png');
    $logoBluBase64 = file_exists($logoBluPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoBluPath))
        : asset('images/logo-blu.png');
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="letterEditorData()">

    <!-- Top Breadcrumb & Title Bar (Clean Header Without Crowded Buttons) -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('admin.permits.show', $permit->id) }}"
               class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-800 hover:border-emerald-300 transition shadow-2xs shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Penerbitan Surat Dinas Resmi Kemahasiswaan</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold border whitespace-nowrap shrink-0 {{ $statusBadge['bg'] }}">
                        <span>{{ $statusBadge['label'] }}</span>
                    </span>
                </div>
                <h1 class="text-xl font-black text-slate-900 mt-0.5 truncate">Surat Balasan Izin Kegiatan (SIK)</h1>
            </div>
        </div>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('warning'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold space-y-1">
            <p class="font-bold">Terdapat kesalahan validasi surat balasan:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Alur Kerja SIK (Operator <-> Warek 3 <-> Mahasiswa) -->
    @if($permit->isLetterRevision())
        <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-xs text-rose-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-start gap-3">
                <span class="p-1 rounded-lg bg-rose-100 text-rose-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
                <div>
                    <p class="font-extrabold text-rose-900">Catatan Pengembalian / Revisi dari Wakil Rektor III:</p>
                    <p class="text-rose-800 mt-0.5 leading-relaxed font-medium bg-white/70 p-2.5 rounded-xl border border-rose-200 mt-1">
                        "{{ $permit->letter_wr3_notes }}"
                    </p>
                    <p class="text-[11px] text-rose-700 mt-1">Silakan sesuaikan formulir di bawah ini, lalu klik tombol <strong>"Kirim ke Warek 3"</strong> kembali.</p>
                </div>
            </div>
            <div class="shrink-0">
                <button type="button" @click="submitSendToWr3()"
                        class="px-4 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                    <span>Kirim Ulang ke Warek 3</span>
                </button>
            </div>
        </div>
    @elseif($permit->isLetterWaitingWr3())
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="p-1 rounded-lg bg-amber-100 text-amber-700 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <p class="font-medium text-amber-900">
                    {{ $isWr3 ? 'Draf surat balasan menunggu peninjauan dan tanda tangan Anda.' : 'Surat sedang dalam proses penandatanganan Wakil Rektor III.' }}
                </p>
            </div>
            @if($isWr3)
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" @click="submitSignByWr3()"
                            class="px-4 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-purple-900/20">
                        <span>Tandatangani &amp; Kembalikan</span>
                    </button>
                </div>
            @endif
        </div>
    @elseif($permit->isLetterSigned())
        <div class="p-4 rounded-xl bg-purple-50 border border-purple-200 text-xs text-purple-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="p-1 rounded-lg bg-purple-100 text-purple-700 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </span>
                <p class="font-medium text-purple-900">
                    Surat telah ditandatangani Wakil Rektor III pada {{ $permit->letter_signed_at?->translatedFormat('d F Y H:i') }}. Siap dikirimkan ke mahasiswa.
                </p>
            </div>
            <div class="shrink-0">
                <button type="button" @click="submitSend()"
                        class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-emerald-700/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>Kirim ke Mahasiswa</span>
                </button>
            </div>
        </div>
    @elseif($permit->isLetterSent())
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="p-1 rounded-lg bg-emerald-100 text-emerald-700 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <p class="font-medium text-emerald-900">
                    Surat Nomor <strong>{{ $permit->letter_number }}</strong> telah dikirimkan kepada mahasiswa pada {{ $permit->letter_sent_at?->translatedFormat('d F Y H:i') }}.
                </p>
            </div>
            <div class="shrink-0">
                <a :href="'{{ route('admin.permits.letter.print', $permit->id) }}?date_mode=' + dateMode" target="_blank"
                   class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                    <span>Cetak Lembar Resmi</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Main Content Layout (Atas-Bawah / Stacked) -->
    <div class="space-y-8">

        <!-- Form Column (Full-width) -->
        <div class="w-full space-y-5">
            <form id="letterForm" method="POST" action="{{ route('admin.permits.letter.update', $permit->id) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="PUT">
                <input type="hidden" name="date_mode" :value="dateMode">
                <input type="hidden" name="signatory_signature" :value="signatorySignature">

                <!-- Responsive Grid for Cards 1 to 4 -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    <!-- Meta Surat Card -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            1. Kepala &amp; Nomor Surat
                        </span>
                        <span class="text-[10px] text-slate-400 font-medium">Kop Biro Kemahasiswaan</span>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                    Nomor Surat Resmi <span class="text-rose-500">*</span>
                                </label>
                                <button type="button"
                                        @click="letterNumber = '{{ \App\Models\ActivityPermit::generateOfficialLetterNumber() }}'"
                                        class="text-[10px] font-bold text-emerald-700 hover:text-emerald-800 hover:underline inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Gunakan Nomor Otomatis</span>
                                </button>
                            </div>
                            <input type="text" name="letter_number" x-model="letterNumber" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: 0192/UN58/KM.01.00/{{ date('Y') }}">
                            <p class="text-[10px] text-slate-400 mt-1">Nomor surat dinas dapat diedit manual atau gunakan format nomor otomatis universitas.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Tanggal Surat <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="letter_date" x-model="letterDate" required
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Lampiran
                                </label>
                                <input type="text" name="letter_attachment" x-model="letterAttachment"
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                       placeholder="- (Satu Berkas / -)">
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-slate-600">Format Tanggal:</span>
                            <div class="flex items-center gap-3">
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-[11px] text-slate-700 font-medium">
                                    <input type="radio" value="full" x-model="dateMode" class="text-emerald-600">
                                    <span>5 November 2026 (d b m)</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-[11px] text-slate-700 font-medium">
                                    <input type="radio" value="dmy_slash" x-model="dateMode" class="text-emerald-600">
                                    <span>05/11/2026</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-[11px] text-slate-700 font-medium">
                                    <input type="radio" value="month_year" x-model="dateMode" class="text-emerald-600">
                                    <span>November 2026</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Perihal <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_subject" x-model="letterSubject" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Izin Kegiatan">
                        </div>
                    </div>
                </div>

                <!-- Tujuan & Referensi Permohonan -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            2. Tujuan &amp; Surat Pemohon
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Yth. Penerima Surat (Mahasiswa / Ormawa) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_recipient" x-model="letterRecipient" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: Ketua Umum Forum KIP-K di Universitas Siliwangi">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nomor Surat Permohonan Pengantar (Referensi Pemohon)
                            </label>
                            <input type="text" name="reference_letter_number" x-model="refLetterNumber"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: 019/B/SPM/RK-UNSIL/IX/2026">
                            <p class="text-[10px] text-slate-400 mt-1">Dicantumkan pada alinea pembuka: "Sehubungan dengan surat Saudara Nomor..."</p>
                        </div>
                    </div>
                </div>

                <!-- Jadwal Kegiatan -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            3. Rincian Jadwal Pelaksanaan
                        </span>
                        <span class="text-[10px] text-slate-400 font-medium">Hari otomatis locale id-ID</span>
                    </div>

                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Tanggal Mulai <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" x-model="startDateInput" @change="computeDayDate()"
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Tanggal Selesai (Opsional)
                                </label>
                                <input type="date" x-model="endDateInput" @change="computeDayDate()"
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Hari / Tanggal (Otomatis / Bisa Diedit) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_schedule_day_date" x-model="scheduleDayDate" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: Minggu, 20 September 2026">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                    Waktu Pelaksanaan <span class="text-rose-500">*</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-[10px] text-slate-600 font-semibold">
                                    <input type="checkbox" x-model="isSampaiSelesai" @change="onTimeChange()" class="rounded text-emerald-600">
                                    <span>s.d Selesai</span>
                                </label>
                            </div>
                            <input type="text" name="letter_schedule_time" x-model="scheduleTime" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: 18.00 WIB s.d Selesai">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Tempat Pelaksanaan (Boleh multi-baris) <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="letter_schedule_place" x-model="schedulePlace" rows="2" required
                                      class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                      placeholder="Contoh: Zoom Meeting / Gedung Rektorat Lt. 2 Universitas Siliwangi"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Pendanaan Kegiatan (Klausul DIPA / Non-DIPA) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            4. Sumber Pendanaan Kegiatan
                        </span>
                        <span class="text-[10px] text-slate-400 font-medium">Klausul DIPA (Item 7 &amp; 8)</span>
                    </div>

                    <div class="space-y-2.5">
                        <label class="flex items-start gap-3 p-3 rounded-2xl border cursor-pointer transition"
                               :class="fundingMode === 'non_dipa' ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 bg-slate-50'">
                            <input type="radio" name="pendanaan" value="non_dipa" x-model="fundingMode" @change="onFundingChange()" class="mt-0.5 text-emerald-600">
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">(a) Tidak Dibebankan DIPA (Default Template)</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">Menyertakan klausul butir ke-7: "Pelaksanaan kegiatan tidak dibebankan kepada DIPA Universitas Siliwangi; dan"</span>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3 rounded-2xl border cursor-pointer transition"
                               :class="fundingMode === 'dipa' ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 bg-slate-50'">
                            <input type="radio" name="pendanaan" value="dipa" x-model="fundingMode" @change="onFundingChange()" class="mt-0.5 text-emerald-600">
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">(b) Menggunakan Dana DIPA Universitas Siliwangi</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">Klausul "tidak dibebankan" disembunyikan. Wajib menyampaikan laporan LPJ maksimal 7 hari kerja.</span>
                            </div>
                        </label>
                    </div>
                </div>

                </div>

                <!-- Poin-Poin Ketentuan Resmi (Daftar Ketentuan) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            5. Ketentuan Izin Kegiatan
                        </span>
                        <button type="button" @click="resetConditions()"
                                class="text-[10px] font-bold text-emerald-800 hover:underline">
                            Pulihkan Template Asli
                        </button>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Isi Ketentuan (Satu baris per nomor) <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="letter_conditions" x-model="conditionsRaw" rows="10" required
                                  class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono text-slate-800 leading-relaxed focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"></textarea>
                        <p class="text-[10px] text-slate-400 mt-1">
                            Setiap baris akan otomatis dinomori urut (1, 2, 3...) pada surat balasan resmi.
                        </p>
                    </div>
                </div>

                <!-- Penandatangan Surat -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            5. Penandatangan Resmi (WR 3)
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Jabatan Penandatangan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="signatory_title" x-model="signatoryTitle" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Nama Pejabat <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="signatory_name" x-model="signatoryName" required
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    NIP Pejabat <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="signatory_nip" x-model="signatoryNip" required
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                            </div>
                        </div>

                        <!-- Kolom Tanda Tangan (Unggah PNG atau Gambar TTD Langsung) -->
                        <div class="pt-3 border-t border-slate-100 space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                    Tanda Tangan Pejabat
                                </label>
                                <template x-if="signatorySignature">
                                    <button type="button" @click="clearSignature()"
                                            class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 flex items-center gap-1 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus (Kembalikan ke TTD Basah)</span>
                                    </button>
                                </template>
                            </div>

                            <!-- Pilihan Mode Input TTD: Unggah File vs Buat Langsung -->
                            <div class="flex items-center p-1 bg-slate-100 rounded-xl gap-1">
                                <button type="button" @click="sigTab = 'upload'"
                                        :class="sigTab === 'upload' ? 'bg-white text-slate-800 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-800 font-medium'"
                                        class="flex-1 py-1.5 px-3 rounded-lg text-xs transition flex items-center justify-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    <span>Unggah PNG</span>
                                </button>
                                <button type="button" @click="sigTab = 'draw'; $nextTick(() => initAdminPad())"
                                        :class="sigTab === 'draw' ? 'bg-white text-slate-800 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-800 font-medium'"
                                        class="flex-1 py-1.5 px-3 rounded-lg text-xs transition flex items-center justify-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Buat TTD Langsung</span>
                                </button>
                            </div>

                            <!-- Opsi 1: Unggah File PNG -->
                            <div x-show="sigTab === 'upload'" class="space-y-2">
                                <div class="border-2 border-dashed border-slate-200 hover:border-slate-300 rounded-2xl p-4 text-center bg-slate-50/50 transition">
                                    <input type="file" id="sigFileInput" accept="image/png,image/jpeg,image/webp"
                                           @change="handleFileUpload($event)" class="hidden">
                                    <label for="sigFileInput" class="cursor-pointer block space-y-1.5">
                                        <div class="w-10 h-10 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <p class="text-xs font-semibold text-slate-700">Pilih file gambar TTD (.png transparan disarankan)</p>
                                        <p class="text-[10px] text-slate-400">Format PNG, JPG, atau WEBP maks 2MB</p>
                                    </label>
                                </div>
                            </div>

                            <!-- Opsi 2: Buat Tanda Tangan Langsung (Canvas) -->
                            <div x-show="sigTab === 'draw'" class="space-y-2">
                                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3 space-y-2">
                                    <div class="relative bg-white rounded-xl border border-slate-300 overflow-hidden shadow-inner">
                                        <canvas id="sigCanvas"
                                                class="w-full h-44 block touch-none cursor-crosshair bg-white"
                                                style="touch-action: none; width: 100%; height: 176px;"></canvas>
                                        <div class="absolute bottom-2 left-2 text-[10px] text-slate-400 pointer-events-none select-none">
                                            Tandatangani langsung dengan mouse, stylus, atau sentuhan jari
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <button type="button" @click="clearCanvas()"
                                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-medium transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            <span>Bersihkan</span>
                                        </button>
                                        <button type="button" @click="saveCanvas()"
                                                class="px-3.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-1 shadow-xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Terapkan TTD</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview Status TTD Saat Ini -->
                            <div class="flex items-center gap-3 p-2.5 rounded-xl border bg-slate-50 transition"
                                 :class="signatorySignature ? 'border-emerald-200 bg-emerald-50/40' : 'border-slate-200'">
                                <div class="w-16 h-12 rounded-lg bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                    <template x-if="signatorySignature">
                                        <img :src="signatorySignature" class="max-h-11 max-w-15 object-contain" alt="TTD Pejabat">
                                    </template>
                                    <template x-if="!signatorySignature">
                                        <span class="text-[9px] text-slate-400 text-center font-medium leading-tight">Kosong<br>(Manual)</span>
                                    </template>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-800"
                                       x-text="signatorySignature ? 'Tanda Tangan Digital Terpasang' : 'Tanda Tangan Manual (Fisik)'"></p>
                                    <p class="text-[10px] text-slate-500"
                                       x-text="signatorySignature ? 'Gambar tanda tangan akan tampil pada surat resmi.' : 'Menyediakan ruang kosong 4 baris untuk tanda tangan basah & cap stempel.'"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>

        <!-- Live Preview Sheet Column -->
        <div class="w-full">
            <div class="bg-slate-200/80 p-4 sm:p-6 rounded-3xl border border-slate-300 shadow-inner">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 px-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Live Pratinjau Lembar Surat Resmi</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white text-slate-600 border border-slate-200">Format A4</span>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" @click="submitDownloadDocx()"
                                class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-bold transition flex items-center gap-1"
                                title="Unduh Word (.docx)">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Word</span>
                        </button>
                        <button type="button" @click="submitDownloadPdf()"
                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold transition flex items-center gap-1"
                                :disabled="isGeneratingPdf"
                                title="Unduh PDF">
                            <svg x-show="!isGeneratingPdf" class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <svg x-show="isGeneratingPdf" class="w-3.5 h-3.5 text-rose-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <span x-text="isGeneratingPdf ? '...' : 'PDF'"></span>
                        </button>
                        <span class="text-[11px] font-mono text-slate-500">210 × 297 mm</span>
                        <a :href="'{{ route('admin.permits.letter.print', $permit->id) }}?date_mode=' + dateMode" target="_blank"
                           class="text-xs font-bold text-emerald-800 hover:text-emerald-950 flex items-center gap-1 hover:underline">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Buka Pratinjau Penuh</span>
                        </a>
                    </div>
                </div>

                <!-- Overflow wrapper to prevent squishing on narrow viewports -->
                <div class="overflow-x-auto pb-4 flex justify-center">
                    <!-- The Formal White Letter Sheet (Format Kertas A4: 210mm x 297mm) -->
                    <div id="letterSheetContainer"
                         class="bg-white rounded-lg shadow-xl border border-slate-300 text-black relative"
                         style="font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.25; width: 210mm; min-width: 210mm; max-width: 210mm; height: 296mm; max-height: 296mm; padding: 12mm 20mm 15mm 20mm; box-sizing: border-box; position: relative; overflow: hidden; page-break-after: avoid; page-break-inside: avoid; break-inside: avoid;">

                        <!-- Kop Surat Resmi (Sesuai Spesifikasi Teknis: Lebar Teks 170mm) -->
                        <div style="position: relative; width: 170mm; margin: 0 auto 8px auto;">
                            <!-- Logo di sisi kiri, ukuran 3 × 3 cm (rasio dikunci), rata margin kiri, ±0.13 cm di bawah awal paragraf pertama -->
                            <img src="{{ $logoUnsilBase64 }}"
                                 alt="Logo UNSIL"
                                 style="position: absolute; left: 0; top: 1.3mm; width: 30mm; height: 30mm; object-fit: contain; pointer-events: none; z-index: 10;">
                            <!-- Teks Kop: font Times New Roman, warna hitam, rata tengah (center), indent/padding 24mm -->
                            <div style="margin: 0; padding: 0 24mm; text-align: center; color: #000000; font-family: 'Times New Roman', Times, serif; letter-spacing: normal;">
                                <p style="margin: 0; padding: 0; font-size: 15pt; font-weight: normal; line-height: 1.15;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS,</p>
                                <p style="margin: 0; padding: 0; font-size: 15pt; font-weight: normal; line-height: 1.15;">DAN TEKNOLOGI</p>
                                <p style="margin: 0; padding: 0; font-size: 13.5pt; font-weight: bold; line-height: 1.15;">UNIVERSITAS SILIWANGI</p>
                                <p style="margin: 0; padding: 0; font-size: 11pt; font-weight: normal; line-height: 1.15;">Jalan Siliwangi Nomor 24 Kota Tasikmalaya Kode Pos 46115</p>
                                <p style="margin: 0; padding: 0; font-size: 11pt; font-weight: normal; line-height: 1.15;">Jalan Mugarsari Kecamatan Tamansari 46146</p>
                                <p style="margin: 0; padding: 0; font-size: 11pt; font-weight: normal; line-height: 1.15;">Telepon (0265) 330634, 333092 Faksimile (0265) 325812</p>
                                <p style="margin: 0; padding: 0; font-size: 11pt; font-weight: normal; line-height: 1.15;">Laman: <a href="http://www.unsil.ac.id" style="color: #000000; text-decoration: none;">www.unsil.ac.id</a> Posel: <a href="mailto:info@unsil.ac.id" style="color: #000000; text-decoration: none;">info@unsil.ac.id</a></p>
                            </div>
                            <!-- Garis Pemisah Kop: Panjang 17 cm, tebal 2.75 pt solid, 5 pt di bawah baris ke-7 -->
                            <div style="margin: 0; padding-top: 4pt; width: 170mm;">
                                <div style="width: 170mm; border-bottom: 2.75pt solid #000000; height: 0; margin: 0;"></div>
                            </div>
                        </div>

                    <!-- Letter Meta Table -->
                    <table class="w-full text-[10pt] mb-2" style="border-collapse: collapse; line-height: 1.25;">
                        <tr>
                            <td style="width: 75px; vertical-align: top;">Nomor</td>
                            <td style="width: 15px; vertical-align: top; text-align: center;">:</td>
                            <td style="vertical-align: top;" x-text="letterNumber || '.../UN58/KM.01.00/2026'"></td>
                            <td style="width: 180px; text-align: right; vertical-align: top;" x-text="formattedDate"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Lampiran</td>
                            <td style="vertical-align: top; text-align: center;">:</td>
                            <td colspan="2" style="vertical-align: top;" x-text="letterAttachment || '-'"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Hal</td>
                            <td style="vertical-align: top; text-align: center;">:</td>
                            <td colspan="2" style="vertical-align: top;" x-text="letterSubject || 'Izin Kegiatan'"></td>
                        </tr>
                    </table>

                    <!-- Recipient -->
                    <div class="mb-2 text-[10pt]" style="line-height: 1.25;">
                        <p>Yth. <span x-text="cleanRecipient"></span></p>
                        <p>di Universitas Siliwangi</p>
                    </div>

                    <!-- Paragraph Opening -->
                    <div class="text-justify text-[10pt] mb-1.5" style="line-height: 1.25;">
                        <p>
                            Sehubungan dengan surat Saudara
                            <span x-show="refLetterNumber">Nomor: <span x-text="refLetterNumber"></span></span>
                            perihal permohonan izin kegiatan <span class="text-black">{{ $permit->title }}</span> yang akan dilaksanakan sesuai jadwal pada;
                        </p>
                    </div>

                    <!-- Schedule Sub-Table -->
                    <div class="mb-1.5">
                        <table class="text-[10pt]" style="border-collapse: collapse; width: 100%; line-height: 1.25;">
                            <tr>
                                <td style="width: 110px; padding: 1px 0;">Hari, Tanggal</td>
                                <td style="width: 15px; padding: 1px 0; text-align: center;">:</td>
                                <td style="padding: 1px 0;" x-text="scheduleDayDate || '-'"></td>
                            </tr>
                            <tr x-show="scheduleTime && scheduleTime !== 'Sesuai Jadwal'">
                                <td style="padding: 1px 0;">Waktu</td>
                                <td style="padding: 1px 0; text-align: center;">:</td>
                                <td style="padding: 1px 0;" x-text="scheduleTime"></td>
                            </tr>
                            <tr>
                                <td style="padding: 1px 0;">Tempat</td>
                                <td style="padding: 1px 0; text-align: center;">:</td>
                                <td style="padding: 1px 0;" x-text="schedulePlace || '-'"></td>
                            </tr>
                        </table>
                    </div>

                    <!-- Body Principle Statement -->
                    <div class="text-justify text-[10pt] mb-1" style="line-height: 1.25;">
                        <p>
                            Pada prinsipnya <span x-text="signatoryTitle || 'Wakil Rektor Bidang Kemahasiswaan dan Alumni'"></span> memberikan izin untuk mengikuti kegiatan tersebut, dengan ketentuan sebagai berikut:
                        </p>
                    </div>

                    <!-- Numbered Conditions List -->
                    <ol class="list-decimal text-justify text-[9.5pt] mb-2" style="margin-left: 20px; line-height: 1.22;">
                        <template x-for="(cond, index) in conditionsList" :key="index">
                            <li class="pl-0.5 mb-0.5"><span x-html="formatCondition(cond)"></span></li>
                        </template>
                    </ol>

                    <!-- Closing -->
                    <div class="text-justify text-[10pt] mb-2" style="line-height: 1.25;">
                        <p>Demikian hal ini disampaikan, atas perhatiannya kami ucapkan terima kasih.</p>
                    </div>

                    <!-- Signature Block (Left-aligned at 58% page width, exactly like template) -->
                    <div style="margin-left: 58%; width: 42%; text-align: left; line-height: 1.25;" class="text-[10pt]">
                        <p><span x-html="signatoryTitle ? signatoryTitle.replace(/Kemahasiswaan dan Alumni/i, 'Kemahasiswaan<br>dan Alumni') : 'Wakil Rektor Bidang Kemahasiswaan<br>dan Alumni'"></span>,</p>

                        <!-- Ruang Kosong untuk Tanda Tangan Fisik & Cap Stempel Resmi (Space 4 Baris / ~65px) atau Gambar TTD -->
                        <div style="height: 65px; min-height: 65px; display: flex; align-items: center; justify-content: flex-start;" class="select-none" aria-hidden="true">
                            <template x-if="signatorySignature">
                                <img :src="signatorySignature" alt="Tanda Tangan Pejabat" style="height: 60px; max-height: 65px; max-width: 220px; object-fit: contain;">
                            </template>
                        </div>

                        <p x-text="signatoryName || 'Nurul Hiron'"></p>
                        <p>NIP <span x-text="signatoryNip || '197508192021211003'"></span></p>
                    </div>

                    <!-- BLU Logo Emblem (Bottom Right Footer) -->
                    <div style="position: absolute; right: 65px; bottom: 25px; width: 44px; height: 44px;" class="flex items-center justify-center pointer-events-none select-none">
                        <img src="{{ $logoBluBase64 }}"
                             alt="Logo BLU SPEED"
                             class="w-11 h-11 object-contain block">
                    </div>

                </div>
            </div>
        </div>

        <!-- Bottom Action Bar (Export & Workflow Actions) -->
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-3 sticky bottom-4 z-20">
            <div class="flex items-center gap-2 text-[11px] text-slate-500 font-medium">
                <span>Perubahan formulir langsung terpratinjau pada lembar surat di atas.</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="submitDownloadDocx()"
                        class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs"
                        title="Unduh naskah dalam format Microsoft Word (.docx)">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh .docx</span>
                </button>

                <button type="button" @click="submitDownloadPdf()"
                        class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs"
                        :disabled="isGeneratingPdf"
                        title="Unduh berkas PDF resmi secara langsung dari data formulir saat ini">
                    <svg x-show="!isGeneratingPdf" class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <svg x-show="isGeneratingPdf" class="w-4 h-4 text-rose-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    <span x-text="isGeneratingPdf ? 'Membuat PDF...' : 'Unduh PDF'"></span>
                </button>

                <a :href="'{{ route('admin.permits.letter.print', $permit->id) }}?date_mode=' + dateMode" target="_blank"
                   class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Pratinjau / Cetak</span>
                </a>

                @if($isWr3 && ($permit->isLetterWaitingWr3() || $permit->isLetterDraft() || $permit->isLetterRevision()))
                    <!-- Actions Warek 3: TTD & Kembalikan ke Operator OR Minta Revisi -->
                    <button type="button" @click="submitSignByWr3()"
                            class="px-4 py-2 rounded-xl bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-800 hover:to-indigo-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-purple-900/20">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>TTD &amp; Kembalikan ke Operator</span>
                    </button>
                    <button type="button" onclick="openRevisionModal()"
                            class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                        <span>Kembalikan (Revisi)</span>
                    </button>
                @endif

                @if($permit->isLetterDraft() || $permit->isLetterRevision())
                    <!-- Actions Operator: Simpan Draft & Kirim ke Warek 3 -->
                    <button type="button" @click="submitSave()"
                            class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Simpan Draft</span>
                    </button>
                    <button type="button" @click="submitSendToWr3()"
                            class="px-4 py-2 rounded-xl bg-gradient-to-r from-purple-700 via-indigo-700 to-indigo-800 hover:from-purple-800 hover:to-indigo-900 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-indigo-900/20">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Kirim ke Warek 3 (Ajukan TTD)</span>
                    </button>
                @elseif($permit->isLetterWaitingWr3() && !$isWr3)
                    <!-- Operator view when waiting for Warek 3 -->
                    <button type="button" @click="submitRecallDraft()"
                            class="px-3.5 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                        <span>Tarik ke Draft Operator</span>
                    </button>
                @elseif($permit->isLetterSigned() || $permit->isLetterSent())
                    <!-- Operator view after Warek 3 has signed -->
                    <button type="button" @click="submitSend()"
                            class="px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-emerald-700/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $permit->isLetterSent() ? 'Kirim Pembaruan ke Mahasiswa' : 'Kirim ke Mahasiswa' }}</span>
                    </button>
                @endif
            </div>
        </div>

    </div>

    </div>

    <!-- Modal Catatan Revisi Warek 3 -->
    <div id="revisionModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Kembalikan ke Operator (Revisi)</h3>
                        <p class="text-[11px] text-slate-500">Berikan catatan perbaikan yang harus disesuaikan operator.</p>
                    </div>
                </div>
                <button type="button" onclick="closeRevisionModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.permits.letter.return-revision', $permit->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Revisi dari Wakil Rektor III <span class="text-rose-500">*</span></label>
                    <textarea name="letter_wr3_notes" rows="4" required
                              placeholder="Tuliskan arahan revisi (misal: penyesuaian jadwal, klausul izin, atau persyaratan kegiatan)..."
                              class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:outline-rose-500 text-slate-800 font-medium"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeRevisionModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white transition flex items-center gap-1.5 shadow-sm">
                        <span>Kembalikan ke Operator</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script src="{{ asset('vendor/html2pdf/html2pdf.bundle.min.js') }}"></script>
<script>
function openRevisionModal() {
    const el = document.getElementById('revisionModal');
    if (el) el.classList.remove('hidden');
}

function closeRevisionModal() {
    const el = document.getElementById('revisionModal');
    if (el) el.classList.add('hidden');
}

let adminPad = null;

function getTrimmedCanvas(sourceCanvas) {
    const ctx = sourceCanvas.getContext('2d');
    const width = sourceCanvas.width;
    const height = sourceCanvas.height;
    if (width === 0 || height === 0) return sourceCanvas;

    const imgData = ctx.getImageData(0, 0, width, height);
    const data = imgData.data;

    let hasAlpha = false;
    for (let i = 3; i < data.length; i += 4) {
        if (data[i] < 250) {
            hasAlpha = true;
            break;
        }
    }

    let minX = width, minY = height, maxX = 0, maxY = 0;
    let found = false;

    for (let y = 0; y < height; y++) {
        for (let x = 0; x < width; x++) {
            const idx = (y * width + x) * 4;
            const r = data[idx];
            const g = data[idx + 1];
            const b = data[idx + 2];
            const a = data[idx + 3];

            const isInk = hasAlpha ? (a > 15) : !(r > 242 && g > 242 && b > 242);

            if (isInk) {
                if (x < minX) minX = x;
                if (x > maxX) maxX = x;
                if (y < minY) minY = y;
                if (y > maxY) maxY = y;
                found = true;
            }
        }
    }

    if (!found) return sourceCanvas;

    const padding = 10;
    minX = Math.max(0, minX - padding);
    minY = Math.max(0, minY - padding);
    maxX = Math.min(width, maxX + padding);
    maxY = Math.min(height, maxY + padding);

    const trimmedWidth = maxX - minX;
    const trimmedHeight = maxY - minY;

    const trimmedCanvas = document.createElement('canvas');
    trimmedCanvas.width = trimmedWidth;
    trimmedCanvas.height = trimmedHeight;
    const trimmedCtx = trimmedCanvas.getContext('2d');

    trimmedCtx.drawImage(
        sourceCanvas,
        minX, minY, trimmedWidth, trimmedHeight,
        0, 0, trimmedWidth, trimmedHeight
    );

    return trimmedCanvas;
}

function createSignaturePad(canvasEl) {
    if (!canvasEl) return null;
    const ctx = canvasEl.getContext('2d');
    let isDrawing = false;
    let hasStrokes = false;
    let lastX = 0;
    let lastY = 0;

    function resize() {
        const rect = canvasEl.getBoundingClientRect();
        const w = Math.round(rect.width) || canvasEl.offsetWidth || canvasEl.parentElement?.clientWidth || 360;
        const h = Math.round(rect.height) || canvasEl.offsetHeight || 176;

        if (w > 0 && h > 0 && (canvasEl.width !== w || canvasEl.height !== h)) {
            let tempImg = null;
            if (hasStrokes && canvasEl.width > 0 && canvasEl.height > 0) {
                try {
                    tempImg = canvasEl.toDataURL();
                } catch (e) {}
            }

            canvasEl.width = w;
            canvasEl.height = h;

            if (tempImg) {
                const img = new Image();
                img.onload = () => {
                    try { ctx.drawImage(img, 0, 0); } catch (e) {}
                };
                img.src = tempImg;
            }
        }
    }

    function getPos(e) {
        const rect = canvasEl.getBoundingClientRect();
        const clientX = (e.touches && e.touches.length > 0) ? e.touches[0].clientX : e.clientX;
        const clientY = (e.touches && e.touches.length > 0) ? e.touches[0].clientY : e.clientY;
        return {
            x: clientX - rect.left,
            y: clientY - rect.top
        };
    }

    function startDraw(e) {
        if (e.button && e.button !== 0) return;
        if (isDrawing && e.type === 'mousedown') return;
        resize();
        isDrawing = true;
        hasStrokes = true;

        if (e.pointerId && canvasEl.setPointerCapture) {
            try { canvasEl.setPointerCapture(e.pointerId); } catch (err) {}
        }

        const pos = getPos(e);
        lastX = pos.x;
        lastY = pos.y;

        ctx.fillStyle = '#000000';
        ctx.beginPath();
        ctx.arc(lastX, lastY, 1.8, 0, Math.PI * 2);
        ctx.fill();
    }

    function moveDraw(e) {
        if (!isDrawing) return;
        if (e.cancelable) e.preventDefault();

        const pos = getPos(e);

        ctx.strokeStyle = '#000000';
        ctx.lineWidth = 3.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();

        lastX = pos.x;
        lastY = pos.y;
    }

    function endDraw(e) {
        if (!isDrawing) return;
        isDrawing = false;
        if (e.pointerId && canvasEl.releasePointerCapture) {
            try { canvasEl.releasePointerCapture(e.pointerId); } catch (err) {}
        }
    }

    if (window.PointerEvent) {
        canvasEl.addEventListener('pointerdown', startDraw);
        canvasEl.addEventListener('pointermove', moveDraw);
        canvasEl.addEventListener('pointerup', endDraw);
        canvasEl.addEventListener('pointercancel', endDraw);
        window.addEventListener('pointerup', endDraw);
    }
    canvasEl.addEventListener('mousedown', startDraw);
    canvasEl.addEventListener('mousemove', moveDraw);
    window.addEventListener('mouseup', endDraw);

    canvasEl.addEventListener('touchstart', startDraw, { passive: false });
    canvasEl.addEventListener('touchmove', moveDraw, { passive: false });
    window.addEventListener('touchend', endDraw);

    resize();

    return {
        clear() {
            ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);
            hasStrokes = false;
        },
        hasDrawn() {
            return hasStrokes;
        },
        toDataURL() {
            const trimmed = getTrimmedCanvas(canvasEl);
            return trimmed.toDataURL('image/png');
        },
        resize
    };
}

function letterEditorData() {
    const defaultTemplateConditions = @json(\App\Models\ActivityPermit::defaultConditions());

    return {
        letterNumber: @json($permit->letter_number ?: \App\Models\ActivityPermit::generateOfficialLetterNumber()),
        letterDate: @json($permit->letter_date ? $permit->letter_date->format('Y-m-d') : now()->format('Y-m-d')),
        dateMode: 'full',
        letterAttachment: @json($permit->letter_attachment ?: '-'),
        letterSubject: @json($permit->letter_subject ?: 'Izin Kegiatan'),
        letterRecipient: @json($permit->letter_recipient ?: $permit->getDefaultRecipient()),
        refLetterNumber: @json($permit->reference_letter_number ?: ''),
        startDateInput: @json($permit->start_date ? $permit->start_date->format('Y-m-d') : now()->format('Y-m-d')),
        endDateInput: @json($permit->end_date ? $permit->end_date->format('Y-m-d') : ($permit->start_date ? $permit->start_date->format('Y-m-d') : now()->format('Y-m-d'))),
        scheduleDayDate: @json($permit->formatted_schedule_day_date),
        scheduleTime: @json($permit->letter_schedule_time ?: $permit->getDefaultScheduleTime()),
        isSampaiSelesai: true,
        schedulePlace: @json($permit->letter_schedule_place ?: $permit->location),
        fundingMode: 'non_dipa',
        conditionsRaw: @json($permit->letter_conditions ?: implode("\n", \App\Models\ActivityPermit::defaultConditions())),
        signatoryTitle: @json($permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni'),
        signatoryName: @json($permit->signatory_name ?: 'Nurul Hiron'),
        signatoryNip: @json($permit->signatory_nip ?: '197508192021211003'),
        sigTab: 'upload',
        signatorySignature: @json($permit->signatory_signature_url ?: ''),
        isGeneratingPdf: false,

        get formattedDate() {
            if (!this.letterDate) return '';
            try {
                const d = new Date(this.letterDate);
                const day = String(d.getDate()).padStart(2, '0');
                const monthNum = String(d.getMonth() + 1).padStart(2, '0');
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

                if (this.dateMode === 'dmy_slash' || this.dateMode === 'slash') {
                    return `${day}/${monthNum}/${d.getFullYear()}`;
                } else if (this.dateMode === 'month_year') {
                    return `${months[d.getMonth()]} ${d.getFullYear()}`;
                }
                return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
            } catch (e) {
                return this.letterDate;
            }
        },

        computeDayDate() {
            if (!this.startDateInput) return;
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            const d1 = new Date(this.startDateInput);
            const day1 = days[d1.getDay()];
            const formatted1 = `${day1}, ${d1.getDate()} ${months[d1.getMonth()]} ${d1.getFullYear()}`;

            if (!this.endDateInput || this.endDateInput === this.startDateInput) {
                this.scheduleDayDate = formatted1;
                return;
            }

            const d2 = new Date(this.endDateInput);
            const day2 = days[d2.getDay()];

            if (d1.getMonth() === d2.getMonth() && d1.getFullYear() === d2.getFullYear()) {
                this.scheduleDayDate = `${day1} - ${day2}, ${d1.getDate()} - ${d2.getDate()} ${months[d1.getMonth()]} ${d1.getFullYear()}`;
            } else if (d1.getFullYear() === d2.getFullYear()) {
                this.scheduleDayDate = `${day1} - ${day2}, ${d1.getDate()} ${months[d1.getMonth()]} - ${d2.getDate()} ${months[d2.getMonth()]} ${d1.getFullYear()}`;
            } else {
                this.scheduleDayDate = `${day1}, ${d1.getDate()} ${months[d1.getMonth()]} ${d1.getFullYear()} - ${day2}, ${d2.getDate()} ${months[d2.getMonth()]} ${d2.getFullYear()}`;
            }
        },

        onTimeChange() {
            if (this.isSampaiSelesai) {
                if (!this.scheduleTime.includes('Selesai')) {
                    this.scheduleTime = this.scheduleTime.replace(/\s*s\.d.*$/i, '').trim() + ' WIB s.d Selesai';
                }
            }
        },

        onFundingChange() {
            let list = defaultTemplateConditions.slice();
            if (this.fundingMode === 'dipa') {
                // Remove item "tidak dibebankan"
                list = list.filter(item => !item.toLowerCase().includes('tidak dibebankan'));
            }
            this.conditionsRaw = list.join('\n');
        },

        get cleanRecipient() {
            if (!this.letterRecipient) return 'Ketua Umum Ormawa';
            return this.letterRecipient.replace(/\s*di Universitas Siliwangi\s*$/i, '').trim();
        },

        get conditionsList() {
            if (!this.conditionsRaw) return [];
            return this.conditionsRaw.split('\n')
                .map(s => s.trim())
                .filter(s => s.length > 0)
                .map(s => s.replace(/^\d+[\.\)\-]\s*/, '')); // Strip existing numbers if any
        },

        formatCondition(text) {
            if (!text) return '';
            // Remove markdown bold if present and return clean unbolded text
            return text.replace(/\*\*(.*?)\*\*/g, '$1');
        },

        resetConditions() {
            if (confirm('Pulihkan poin ketentuan ke format template standar universitas (8 poin)?')) {
                this.conditionsRaw = defaultTemplateConditions.join('\n');
            }
        },

        initAdminPad() {
            if (!adminPad) {
                const el = document.getElementById('sigCanvas');
                if (el) adminPad = createSignaturePad(el);
            }
            if (adminPad) {
                adminPad.resize();
                setTimeout(() => { if (adminPad) adminPad.resize(); }, 60);
            }
        },

        clearCanvas() {
            if (adminPad) adminPad.clear();
        },

        saveCanvas() {
            if (!adminPad || !adminPad.hasDrawn()) {
                alert('Silakan buat goresan tanda tangan terlebih dahulu pada bidang tanda tangan.');
                return;
            }
            this.signatorySignature = adminPad.toDataURL();
        },

        handleFileUpload(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file gambar tanda tangan maksimal 2MB.');
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                const img = new Image();
                img.onload = () => {
                    const tempCanvas = document.createElement('canvas');
                    tempCanvas.width = img.width;
                    tempCanvas.height = img.height;
                    const tempCtx = tempCanvas.getContext('2d');
                    tempCtx.drawImage(img, 0, 0);
                    const trimmed = getTrimmedCanvas(tempCanvas);
                    this.signatorySignature = trimmed.toDataURL('image/png');
                };
                img.src = evt.target.result;
            };
            reader.readAsDataURL(file);
        },

        clearSignature() {
            this.signatorySignature = '';
            const fileInput = document.getElementById('sigFileInput');
            if (fileInput) fileInput.value = '';
            if (adminPad) adminPad.clear();
        },

        submitDownloadDocx() {
            const form = document.getElementById('letterForm');
            const prevAction = form.action;
            const prevMethod = document.getElementById('formMethod').value;
            const prevTarget = form.target;

            form.action = "{{ route('admin.permits.letter.docx', $permit->id) }}";
            document.getElementById('formMethod').value = "POST";
            form.submit();

            setTimeout(() => {
                form.action = prevAction;
                document.getElementById('formMethod').value = prevMethod;
                form.target = prevTarget;
            }, 500);
        },

        submitDownloadPdf() {
            if (this.isGeneratingPdf) return;
            this.isGeneratingPdf = true;

            const element = document.getElementById('letterSheetContainer');
            if (!element) {
                alert('Elemen lembar surat tidak ditemukan.');
                this.isGeneratingPdf = false;
                return;
            }

            if (typeof html2pdf === 'undefined') {
                alert('Pustaka pembuat PDF sedang dimuat. Silakan gunakan opsi Pratinjau / Cetak untuk Simpan sebagai PDF.');
                this.isGeneratingPdf = false;
                return;
            }

            const rawTitle = @json($permit->title);
            const cleanTitle = rawTitle.replace(/[^a-zA-Z0-9_-]/g, '_').substring(0, 40);
            const dateStr = this.letterDate ? this.letterDate.replace(/-/g, '_') : '{{ date('Y_m_d') }}';
            const filename = `Format_SIK_${cleanTitle}_${dateStr}.pdf`;

            // Save original styling
            const originalShadow = element.style.boxShadow;
            const originalBorder = element.style.border;
            const originalRadius = element.style.borderRadius;

            // Remove visual frame for pure A4 export
            element.style.boxShadow = 'none';
            element.style.border = 'none';
            element.style.borderRadius = '0px';

            const opt = {
                margin: 0,
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    allowTaint: false,
                    letterRendering: true,
                    logging: false,
                    scrollX: 0,
                    scrollY: 0
                },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak: { mode: 'avoid-all' }
            };

            html2pdf().from(element).set(opt).toPdf().get('pdf').then((pdf) => {
                // Ensure strictly 1 single page: delete any accidental overflow page
                while (pdf.internal.getNumberOfPages() > 1) {
                    pdf.deletePage(pdf.internal.getNumberOfPages());
                }
            }).save()
                .then(() => {
                    this.isGeneratingPdf = false;
                })
                .catch((err) => {
                    console.error('PDF generation error:', err);
                    const fallbackUrl = "{{ route('admin.permits.letter.print', $permit->id) }}?download=pdf&date_mode=" + encodeURIComponent(this.dateMode || 'now');
                    if (confirm('Ekspor langsung di peramban mengalami kendala. Buka halaman cetak/simpan PDF otomatis sekarang?')) {
                        window.open(fallbackUrl, '_blank');
                    }
                })
                .finally(() => {
                    element.style.boxShadow = originalShadow;
                    element.style.border = originalBorder;
                    element.style.borderRadius = originalRadius;
                    this.isGeneratingPdf = false;
                });
        },

        submitSave() {
            const form = document.getElementById('letterForm');
            const methodInput = document.getElementById('formMethod');
            form.action = "{{ route('admin.permits.letter.update', $permit->id) }}";
            methodInput.value = "PUT";
            form.submit();
        },

        submitSendToWr3() {
            if (confirm('Ajukan draf surat balasan resmi ini ke Wakil Rektor III untuk penandatanganan dinas?')) {
                const form = document.getElementById('letterForm');
                const methodInput = document.getElementById('formMethod');
                form.action = "{{ route('admin.permits.letter.send-wr3', $permit->id) }}";
                methodInput.value = "POST";
                form.submit();
            }
        },

        submitSignByWr3() {
            if (confirm('Apakah Anda menyetujui dan menandatangani surat balasan izin kegiatan ini atas nama Wakil Rektor III? Surat yang telah ditandatangani akan dikembalikan ke Operator untuk diserahkan ke mahasiswa.')) {
                const form = document.getElementById('letterForm');
                const methodInput = document.getElementById('formMethod');
                form.action = "{{ route('admin.permits.letter.sign-wr3', $permit->id) }}";
                methodInput.value = "POST";
                form.submit();
            }
        },

        submitRecallDraft() {
            if (confirm('Tarik kembali surat balasan ini ke status Draft Operator?')) {
                const form = document.getElementById('letterForm');
                const methodInput = document.getElementById('formMethod');
                form.action = "{{ route('admin.permits.letter.recall-draft', $permit->id) }}";
                methodInput.value = "POST";
                form.submit();
            }
        },

        submitSend() {
            if (confirm('Apakah Anda yakin ingin menerbitkan dan memberikan surat balasan resmi yang telah ditandatangani ini kepada mahasiswa?')) {
                const form = document.getElementById('letterForm');
                const methodInput = document.getElementById('formMethod');
                form.action = "{{ route('admin.permits.letter.send', $permit->id) }}";
                methodInput.value = "POST";
                form.submit();
            }
        }
    }
}
</script>
@endsection

