@extends('layouts.dashboard')

@section('title', 'Ajukan Permohonan SIK (Surat Izin Kegiatan)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Back button & Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('mahasiswa.permits.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar SIK</span>
        </a>
        <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
            {{ $ukm ? $ukm->name : 'Permohonan Non-UKM / Mandiri' }}
        </span>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Biro Kemahasiswaan Universitas Siliwangi</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Formulir Pengajuan Surat Izin Kegiatan (SIK)
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-2xl">
            Ajukan permohonan izin kegiatan secara langsung di aplikasi. Setelah disetujui, Biro Kemahasiswaan &amp; Wakil Rektor III akan menerbitkan <strong>Surat Balasan Izin Kegiatan Resmi</strong> yang dapat langsung Anda unduh dan cetak.
        </p>

        <!-- Workflow Step Indicator -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-100">
            <div class="p-3 rounded-2xl bg-emerald-50/60 border border-emerald-200 flex items-start gap-2.5">
                <span class="w-6 h-6 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs shrink-0">1</span>
                <div>
                    <span class="text-xs font-bold text-slate-900 block">Pengajuan Mahasiswa</span>
                    <span class="text-[11px] text-slate-500">Isi formulir &amp; dapatkan Surat Permohonan Anda.</span>
                </div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-2.5">
                <span class="w-6 h-6 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">2</span>
                <div>
                    <span class="text-xs font-bold text-slate-900 block">Verifikasi Kemahasiswaan</span>
                    <span class="text-[11px] text-slate-500">Peninjauan jadwal, lokasi &amp; berkas acara.</span>
                </div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-2.5">
                <span class="w-6 h-6 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">3</span>
                <div>
                    <span class="text-xs font-bold text-slate-900 block">Surat Balasan SIK Terbit</span>
                    <span class="text-[11px] text-slate-500">Surat balasan resmi dari WR 3 siap dicetak.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Validation Messages -->
    @if($errors->any())
        <div class="p-5 rounded-3xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
            <div class="flex items-center gap-2 font-bold mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Mohon periksa kembali isian formulir:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Section -->
    <form action="{{ route('mahasiswa.permits.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Card 1: Penyelenggara Kegiatan (UKM Saya vs Non-UKM Manual) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">1. Penyelenggara Kegiatan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pengajuan kegiatan resmi untuk UKM Anda atau Kepanitiaan Mandiri.</p>
                </div>
                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200">Wajib Diisi</span>
            </div>

            @if($ukm)
                <!-- Pilihan: UKM Saya vs Ketik Manual -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Option 1: UKM Saya -->
                    <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/40 border-slate-200 hover:border-slate-300">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-base shadow-xs">🏛️</span>
                                <div>
                                    <span class="font-extrabold text-slate-900 text-sm block">{{ $ukm->name }}</span>
                                    <span class="text-[11px] text-emerald-700 font-bold">UKM Anda (Terdaftar Resmi)</span>
                                </div>
                            </div>
                            <input type="radio" name="organizer_type" value="my_ukm" id="radio_my_ukm"
                                   {{ old('organizer_type', 'my_ukm') === 'my_ukm' ? 'checked' : '' }}
                                   onchange="toggleOrganizerForm(this.value)"
                                   class="text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                        </div>
                        <p class="text-[11px] text-slate-600 mt-2.5 leading-relaxed">
                            Kegiatan diajukan secara resmi atas nama <strong>{{ $ukm->name }}</strong>. Surat Permohonan &amp; Surat Balasan SIK akan langsung diterbitkan untuk UKM Anda.
                        </p>
                    </label>

                    <!-- Option 2: Ketik Manual (Kepanitiaan Mandiri / Non-UKM) -->
                    <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/40 border-slate-200 hover:border-slate-300">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-base shadow-xs">✍️</span>
                                <div>
                                    <span class="font-bold text-slate-900 text-sm block">Ketik Manual</span>
                                    <span class="text-[11px] text-indigo-700 font-semibold">Kepanitiaan Mandiri / Non-UKM</span>
                                </div>
                            </div>
                            <input type="radio" name="organizer_type" value="non_ukm" id="radio_non_ukm"
                                   {{ old('organizer_type') === 'non_ukm' ? 'checked' : '' }}
                                   onchange="toggleOrganizerForm(this.value)"
                                   class="text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2.5 leading-relaxed">
                            Pilih ini jika kegiatan ini berupa kepanitiaan bersama atau di luar program kerja {{ $ukm->name }}.
                        </p>
                    </label>
                </div>

                <!-- Input Text Pengetikan Manual (Hanya muncul jika memilih Ketik Manual) -->
                <div id="manual_organizer_container" class="pt-3 border-t border-slate-100 {{ old('organizer_type') === 'non_ukm' ? '' : 'hidden' }}">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Nama Ormawa / Kepanitiaan Penyelenggara (Ketik Manual) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="organizer_name" id="organizer_name_input" value="{{ old('organizer_name') }}"
                           placeholder="Contoh: Panitia Seminar Nasional Informatika 2026 / Dies Natalis..."
                           class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white focus:outline-indigo-600 font-semibold text-slate-800">
                    <p class="text-[11px] text-slate-500 mt-1">Nama ini akan dicantumkan pada lembaran resmi Surat Permohonan &amp; Surat Balasan.</p>
                </div>
            @else
                <!-- Jika Mahasiswa Tidak Memiliki UKM Terdaftar (Ketik Manual) -->
                <input type="hidden" name="organizer_type" value="non_ukm">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Nama Ormawa / Kepanitiaan Penyelenggara <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="organizer_name" value="{{ old('organizer_name') }}" required
                           placeholder="Contoh: Panitia Seminar Nasional Informatika 2026 / HIMA / Paguyuban..."
                           class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white focus:outline-indigo-600 font-semibold text-slate-800">
                    <p class="text-[11px] text-slate-500 mt-1">Nama ini akan dicantumkan pada lembaran resmi Surat Permohonan &amp; Surat Balasan.</p>
                </div>
            @endif
        </div>

        <!-- Card 1.5: Nomor Surat Permohonan Internal Mahasiswa -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-3">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Nomor Surat Permohonan Anda (Internal UKM / Panitia)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Nomor surat permohonan yang Anda buat dari UKM/panitia kepada Rektorat / WR 3.</p>
                </div>
                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200">Opsional</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nomor Surat Pengantar / Permohonan Internal Anda
                </label>
                <input type="text" name="reference_letter_number" value="{{ old('reference_letter_number') }}"
                       placeholder="Contoh: 020/KM/UN58.33.4/2026 (atau biarkan kosong untuk generate otomatis)"
                       class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-mono text-slate-800 font-bold">
                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">
                    Nomor surat ini akan dicantumkan secara resmi dalam Surat Balasan dari Wakil Rektor III: <br>
                    <span class="text-slate-700 italic">"Sehubungan dengan surat Saudara Nomor: <strong>[Nomor Surat Anda]</strong> perihal permohonan izin kegiatan..."</span>
                </p>
            </div>
        </div>

        <!-- Card 2: Pilihan Lingkup SIK (Internal vs Eksternal) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">2. Klasifikasi &amp; Lingkup Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tentukan apakah kegiatan diselenggarakan di dalam lingkungan kampus atau di luar kampus.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Option Internal -->
                <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/30 border-slate-200 hover:border-slate-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-sm">
                                🏢
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">SIK Internal</span>
                                <span class="text-[11px] text-teal-700 font-semibold">Dalam Lingkungan Kampus</span>
                            </div>
                        </div>
                        <input type="radio" name="type" value="internal"
                               class="text-teal-600 focus:ring-teal-500 w-4 h-4"
                               {{ old('type', $defaultType) === 'internal' ? 'checked' : '' }}>
                    </div>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                        Untuk kegiatan yang bertempat di fasilitas/gedung kampus Universitas Siliwangi (Pelatihan, Workshop, Musyawarah, Raker, dll).
                    </p>
                </label>

                <!-- Option Eksternal -->
                <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50/30 border-slate-200 hover:border-slate-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold text-sm">
                                🌐
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">SIK Eksternal</span>
                                <span class="text-[11px] text-purple-700 font-semibold">Luar Kampus / Instansi Mitra</span>
                            </div>
                        </div>
                        <input type="radio" name="type" value="external"
                               class="text-purple-600 focus:ring-purple-500 w-4 h-4"
                               {{ old('type', $defaultType) === 'external' ? 'checked' : '' }}>
                    </div>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                        Untuk kegiatan di luar kampus, pendelegasian lomba/kejuaraan nasional, bakti sosial desa binaan, studi banding, atau kemitraan eksternal.
                    </p>
                </label>
            </div>
        </div>

        <!-- Card 3: Informasi Detail Kegiatan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">3. Informasi Detail Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Nama acara, lokasi spesifik, dan jadwal pelaksanaan.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Kegiatan Resmi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Seminar Nasional Teknologi & Kewirausahaan Pemuda 2026"
                           class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-semibold">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Hubungkan ke Program Kerja Terdaftar (Opsional)
                        </label>
                        <select name="activity_id" class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium text-slate-700">
                            <option value="">-- Bukan dari agenda terjadwal / Mandiri --</option>
                            @foreach($upcomingActivities as $act)
                                <option value="{{ $act->id }}" {{ old('activity_id') == $act->id ? 'selected' : '' }}>
                                    {{ $act->title }} ({{ $act->start_date ? $act->start_date->translatedFormat('d M Y') : '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Lokasi / Tempat Pelaksanaan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="location" value="{{ old('location') }}" required
                               placeholder="Contoh: Gedung PKM Unsil Lt. 2 / Hotel Horison Bandung"
                               class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>
                </div>

                <!-- Tanggal & Jam Pelaksanaan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tanggal Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="start_date" value="{{ old('start_date', now()->addDays(3)->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tanggal Selesai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="end_date" value="{{ old('end_date', now()->addDays(3)->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jam Mulai</label>
                        <input type="time" name="start_time" value="{{ old('start_time', '08:00') }}"
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jam Selesai</label>
                        <input type="time" name="end_time" value="{{ old('end_time', '17:00') }}"
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>
                </div>

                <!-- Peserta & Sasaran -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Estimasi Jumlah Peserta / Delegasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="participant_count" min="1" value="{{ old('participant_count', 50) }}" required
                               placeholder="Contoh: 120"
                               class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Sasaran / Target Peserta
                        </label>
                        <input type="text" name="target_audience" value="{{ old('target_audience') }}"
                               placeholder="Contoh: Seluruh Mahasiswa Unsil &amp; Delegasi BEM Fakultas"
                               class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Deskripsi &amp; Ringkasan Kegiatan
                    </label>
                    <textarea name="description" rows="3"
                              placeholder="Uraikan gambaran umum, latar belakang singkat, dan tujuan dari kegiatan yang diselenggarakan..."
                              class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-medium leading-relaxed">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Card 4: Penanggung Jawab Kegiatan (Ketua Pelaksana) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">4. Penanggung Jawab Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kontak penanggung jawab lapangan untuk koordinasi dengan Bagian Kemahasiswaan &amp; Keamanan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Penanggung Jawab / Ketua Pelaksana <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="person_in_charge_name" value="{{ old('person_in_charge_name', auth()->user()->name) }}" required
                           class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        NIM Penanggung Jawab
                    </label>
                    <input type="text" name="person_in_charge_nim" value="{{ old('person_in_charge_nim', auth()->user()->nip_nim) }}"
                           placeholder="Contoh: 220101001"
                           class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-mono text-slate-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="person_in_charge_phone" value="{{ old('person_in_charge_phone', auth()->user()->phone ?? '08') }}" required
                           placeholder="08123456789"
                           class="w-full px-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-emerald-600 font-mono text-slate-700">
                </div>
            </div>
        </div>

        <!-- Card 5: Dokumen & Berkas Pendukung -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">5. Berkas &amp; Dokumen Pendukung</h2>
                <p class="text-xs text-slate-500 mt-0.5">Unggah berkas resmi untuk mempercepat verifikasi oleh Biro Kemahasiswaan (Maksimal 10 MB per file, PDF/Docx/Gambar).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Proposal / Rundown -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <label class="block text-xs font-bold text-slate-900">
                        Proposal / Rundown Acara
                    </label>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Memuat latar belakang, susunan panitia, dan jadwal kegiatan.
                    </p>
                    <input type="file" name="proposal_file" accept=".pdf,.doc,.docx"
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                </div>

                <!-- Surat Pengantar UKM -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <label class="block text-xs font-bold text-slate-900">
                        Surat Permohonan / Pengantar
                    </label>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Surat resmi bertandatangan Ketua UKM &amp; Dosen Pembimbing.
                    </p>
                    <input type="file" name="cover_letter_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-100 file:text-teal-800 hover:file:bg-teal-200 cursor-pointer">
                </div>

                <!-- Surat Undangan Eksternal -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <label class="block text-xs font-bold text-slate-900">
                        Surat Undangan / Kerjasama
                    </label>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Wajib untuk SIK Eksternal (Surat undangan dari pihak penyelenggara/instansi).
                    </p>
                    <input type="file" name="external_invitation_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-100 file:text-purple-800 hover:file:bg-purple-200 cursor-pointer">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('mahasiswa.permits.index') }}"
               class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Kirim Permohonan SIK</span>
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
    function toggleOrganizerForm(type) {
        const container = document.getElementById('manual_organizer_container');
        const input = document.getElementById('organizer_name_input');
        if (!container) return;

        if (type === 'non_ukm') {
            container.classList.remove('hidden');
            if (input) {
                input.focus();
            }
        } else {
            container.classList.add('hidden');
        }
    }
</script>
@endpush

