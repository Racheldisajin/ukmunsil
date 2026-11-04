@extends('layouts.dashboard')

@section('title', 'Editor Surat Balasan SIK - ' . $permit->title)

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="letterEditorData()">

    <!-- Top Breadcrumb & Actions Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.permits.show', $permit->id) }}"
               class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-emerald-800 hover:border-emerald-300 transition shadow-2xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Penerbitan Surat Dinas Resmi Kemahasiswaan</span>
                    @if($permit->isLetterSent())
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Telah Terkirim ke Mahasiswa
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Mode Draft / Pengeditan
                        </span>
                    @endif
                </div>
                <h1 class="text-xl font-black text-slate-900 mt-0.5">Surat Balasan Izin Kegiatan (SIK)</h1>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.permits.letter.print', $permit->id) }}" target="_blank"
               class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Pratinjau / Cetak</span>
            </a>
            <button type="button" @click="submitSave()"
                    class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span>Simpan Draft</span>
            </button>
            <button type="button" @click="submitSend()"
                    class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-emerald-700/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                <span>{{ $permit->isLetterSent() ? 'Kirim Pembaruan Surat' : 'Kirim ke Mahasiswa' }}</span>
            </button>
        </div>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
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

    <!-- Petunjuk Singkat & Tombol Cepat -->
    <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-indigo-50 border border-emerald-200 text-xs text-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-start gap-3">
            <span class="text-xl">💡</span>
            <div>
                <p class="font-bold text-slate-900">Panduan Praktis Pembuatan Surat Balasan:</p>
                <p class="text-slate-600 mt-0.5 leading-relaxed">
                    Formulir di bawah ini <strong>sudah otomatis terisi</strong> dari data permohonan SIK dan template resmi universitas (termasuk 8 butir ketentuan &amp; penandatangan WR 3). Anda cukup menyesuaikan teks bila diperlukan, lalu klik tombol hijau <strong>"Kirim ke Mahasiswa"</strong>.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="submitSend()"
                    class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black text-xs shadow-md shadow-emerald-700/20 transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                <span>{{ $permit->isLetterSent() ? 'Kirim Pembaruan Surat' : '✓ Langsung Kirim ke Mahasiswa' }}</span>
            </button>
        </div>
    </div>

    <!-- Split Screen: Form Editor on Left, Live Sheet Preview on Right -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Form Column (5 cols on lg) -->
        <div class="lg:col-span-5 space-y-4">
            <form id="letterForm" method="POST" action="{{ route('admin.permits.letter.update', $permit->id) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="PUT">

                <!-- Meta Surat Card -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            1. Kepala &amp; Nomor Surat
                        </span>
                        <span class="text-[10px] text-slate-400 font-medium">Kop Biro Kemahasiswaan</span>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nomor Surat Resmi <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_number" x-model="letterNumber" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: 0192/UN58/KM.01.00/2026">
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
                            <span class="w-2 h-2 rounded-full bg-teal-600"></span>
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
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            3. Rincian Jadwal Pelaksanaan
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Hari / Tanggal <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_schedule_day_date" x-model="scheduleDayDate" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: Sabtu, 28 September 2026">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Waktu <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_schedule_time" x-model="scheduleTime" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: 08.00 s.d. selesai">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Tempat <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="letter_schedule_place" x-model="schedulePlace" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white"
                                   placeholder="Contoh: Gedung Rektorat Lt. 2 Universitas Siliwangi">
                        </div>
                    </div>
                </div>

                <!-- Poin-Poin Ketentuan Resmi (8 Ketentuan SIK) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-700"></span>
                            4. Ketentuan Izin Kegiatan (Poin 1 - 8)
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
                            <span class="w-2 h-2 rounded-full bg-slate-700"></span>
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
                    </div>
                </div>

                <!-- Action Sticky Bar -->
                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center justify-between gap-3 sticky bottom-4 z-10">
                    <span class="text-[11px] text-slate-500 font-medium">Perubahan langsung terpratinjau di lembar kanan.</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="submitSave()"
                                class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition shadow-xs">
                            Simpan Draft
                        </button>
                        <button type="button" @click="submitSend()"
                                class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-md shadow-emerald-700/20">
                            Kirim ke Mahasiswa
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Live Preview Sheet Column (7 cols on lg) -->
        <div class="lg:col-span-7 sticky top-6">
            <div class="bg-slate-200/70 p-3 sm:p-5 rounded-3xl border border-slate-300 shadow-inner">
                <div class="flex items-center justify-between mb-3 px-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Live Pratinjau Lembar Surat Resmi</span>
                    </div>
                    <span class="text-[11px] font-mono text-slate-500">Format Dinas UNSIL</span>
                </div>

                <!-- The Formal White Letter Sheet -->
                <div class="bg-white rounded-lg shadow-xl p-8 sm:p-10 border border-slate-300 text-black leading-relaxed"
                     style="font-family: 'Times New Roman', Times, serif; font-size: 11pt; min-height: 850px;">

                    <!-- Kop Surat Resmi -->
                    <div class="flex items-center justify-center gap-4 pb-3 border-b-2 border-black mb-4 text-center">
                        <img src="{{ asset('images/logo-unsil.png') }}"
                             alt="Logo UNSIL"
                             onerror="this.src='https://upload.wikimedia.org/wikipedia/id/8/87/Logo_Universitas_Siliwangi.png'"
                             class="w-16 h-16 object-contain shrink-0">
                        <div class="text-center">
                            <h3 class="text-[10pt] font-normal uppercase tracking-wide" style="margin: 0; line-height: 1.2;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
                            <h2 class="text-[12pt] font-bold uppercase tracking-wider" style="margin: 0; line-height: 1.2;">UNIVERSITAS SILIWANGI</h2>
                            <h3 class="text-[10pt] font-bold uppercase tracking-wide" style="margin: 0; line-height: 1.2;">BIRO AKADEMIK, KEMAHASISWAAN, DAN ALUMNI</h3>
                            <p class="text-[8pt] text-slate-700" style="margin: 0; line-height: 1.2;">
                                Jalan Siliwangi Nomor 24 Kota Tasikmalaya Kode Pos 46115<br>
                                Telepon (0265) 323532 Fax (0265) 325812 Laman www.unsil.ac.id Pos-el info@unsil.ac.id
                            </p>
                        </div>
                    </div>

                    <!-- Letter Meta Table -->
                    <table class="w-full text-[10pt] mb-3" style="border-collapse: collapse;">
                        <tr>
                            <td style="width: 80px; vertical-align: top;">Nomor</td>
                            <td style="width: 15px; vertical-align: top;">:</td>
                            <td style="vertical-align: top; font-weight: bold;" x-text="letterNumber || '.../UN58/KM.01.00/2026'"></td>
                            <td style="width: 180px; text-align: right; vertical-align: top;" x-text="formattedDate"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Lampiran</td>
                            <td style="vertical-align: top;">:</td>
                            <td colspan="2" style="vertical-align: top;" x-text="letterAttachment || '-'"></td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Hal</td>
                            <td style="vertical-align: top;">:</td>
                            <td colspan="2" style="vertical-align: top; font-weight: bold;" x-text="letterSubject || 'Izin Kegiatan'"></td>
                        </tr>
                    </table>

                    <!-- Recipient -->
                    <div class="mb-4 text-[10pt]">
                        <p>Yth. <span class="font-bold" x-text="letterRecipient || 'Ketua Ormawa / Panitia Pelaksana'"></span></p>
                        <p>di Universitas Siliwangi</p>
                    </div>

                    <!-- Paragraph Opening -->
                    <div class="text-justify text-[10.5pt] mb-3 leading-normal">
                        <p>
                            Sehubungan dengan surat Saudara
                            <span x-show="refLetterNumber">Nomor: <strong x-text="refLetterNumber"></strong></span>
                            perihal permohonan izin kegiatan <strong class="uppercase text-black">{{ $permit->title }}</strong> yang akan dilaksanakan sesuai jadwal pada:
                        </p>
                    </div>

                    <!-- Schedule Sub-Table -->
                    <div style="margin-left: 20px;" class="mb-3">
                        <table class="text-[10pt]" style="border-collapse: collapse; width: 100%;">
                            <tr>
                                <td style="width: 120px; padding: 2px 0;">Hari/Tanggal</td>
                                <td style="width: 15px; padding: 2px 0;">:</td>
                                <td style="padding: 2px 0; font-weight: bold;" x-text="scheduleDayDate || '-'"></td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 0;">Waktu</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 0;" x-text="scheduleTime || '-'"></td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 0;">Tempat</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 0; font-weight: bold;" x-text="schedulePlace || '-'"></td>
                            </tr>
                        </table>
                    </div>

                    <!-- Body Principle Statement -->
                    <div class="text-justify text-[10.5pt] mb-2 leading-normal">
                        <p>
                            Pada prinsipnya Wakil Rektor Bidang Kemahasiswaan dan Alumni memberikan izin untuk menyelenggarakan kegiatan tersebut, dengan ketentuan sebagai berikut:
                        </p>
                    </div>

                    <!-- Numbered Conditions List -->
                    <ol class="list-decimal text-justify text-[10pt] space-y-1 mb-4" style="margin-left: 25px; line-height: 1.35;">
                        <template x-for="(cond, index) in conditionsList" :key="index">
                            <li x-text="cond" class="pl-1"></li>
                        </template>
                    </ol>

                    <!-- Closing -->
                    <div class="text-justify text-[10.5pt] mb-6 leading-normal">
                        <p>Demikian hal ini disampaikan, atas perhatiannya kami ucapkan terima kasih.</p>
                    </div>

                    <!-- Signature Block -->
                    <div class="flex justify-end pt-2">
                        <div style="width: 280px; text-align: left;" class="text-[10pt]">
                            <p x-text="signatoryTitle || 'Wakil Rektor Bidang Kemahasiswaan dan Alumni'"></p>
                            
                            <!-- Electronic Signature & QR Stamp -->
                            <div class="my-3 flex items-center gap-3">
                                <div class="w-16 h-16 p-1 bg-white border border-slate-300 rounded shadow-2xs flex items-center justify-center">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(route('admin.permits.show', $permit->id)) }}"
                                         alt="QR Verifikasi" class="w-14 h-14">
                                </div>
                                <div class="text-[8pt] text-slate-600 leading-tight">
                                    <span class="font-bold text-emerald-800 uppercase block">Ditandatangani secara elektronik</span>
                                    <span>SIM UKM &amp; Kemahasiswaan</span><br>
                                    <span>Universitas Siliwangi</span>
                                </div>
                            </div>

                            <p class="font-bold underline text-[10.5pt]" x-text="signatoryName || 'Nurul Hiron'"></p>
                            <p class="text-[9.5pt]">NIP <span x-text="signatoryNip || '197508192021211003'"></span></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

<script>
function letterEditorData() {
    const defaultTemplateConditions = @json(\App\Models\ActivityPermit::defaultConditions());

    return {
        letterNumber: @json($permit->letter_number ?: \App\Models\ActivityPermit::generateOfficialLetterNumber()),
        letterDate: @json($permit->letter_date ? $permit->letter_date->format('Y-m-d') : now()->format('Y-m-d')),
        letterAttachment: @json($permit->letter_attachment ?: '-'),
        letterSubject: @json($permit->letter_subject ?: 'Izin Kegiatan'),
        letterRecipient: @json($permit->letter_recipient ?: $permit->getDefaultRecipient()),
        refLetterNumber: @json($permit->reference_letter_number ?: ''),
        scheduleDayDate: @json($permit->letter_schedule_day_date ?: $permit->getDefaultScheduleDayDate()),
        scheduleTime: @json($permit->letter_schedule_time ?: $permit->getDefaultScheduleTime()),
        schedulePlace: @json($permit->letter_schedule_place ?: $permit->location),
        conditionsRaw: @json($permit->letter_conditions ?: implode("\n", \App\Models\ActivityPermit::defaultConditions())),
        signatoryTitle: @json($permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni'),
        signatoryName: @json($permit->signatory_name ?: 'Nurul Hiron'),
        signatoryNip: @json($permit->signatory_nip ?: '197508192021211003'),

        get formattedDate() {
            if (!this.letterDate) return '';
            try {
                const d = new Date(this.letterDate);
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
            } catch (e) {
                return this.letterDate;
            }
        },

        get conditionsList() {
            if (!this.conditionsRaw) return [];
            return this.conditionsRaw.split('\n')
                .map(s => s.trim())
                .filter(s => s.length > 0)
                .map(s => s.replace(/^\d+[\.\)\-]\s*/, '')); // Strip existing numbers if any
        },

        resetConditions() {
            if (confirm('Pulihkan poin ketentuan ke format template standar universitas (8 poin)?')) {
                this.conditionsRaw = defaultTemplateConditions.join('\n');
            }
        },

        submitSave() {
            const form = document.getElementById('letterForm');
            const methodInput = document.getElementById('formMethod');
            form.action = "{{ route('admin.permits.letter.update', $permit->id) }}";
            methodInput.value = "PUT";
            form.submit();
        },

        submitSend() {
            if (confirm('Apakah Anda yakin ingin menerbitkan dan mengirimkan surat balasan resmi ini langsung kepada mahasiswa pemohon? Status SIK akan otomatis disetujui bila sebelumnya pending.')) {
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

