@extends('layouts.dashboard')

@section('title', 'Input SIK Manual (UKM / Non-UKM) - Biro Kemahasiswaan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Back button & Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.permits.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Manajemen SIK</span>
        </a>
        <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
            Pendaftaran Mandiri &amp; Manual
        </span>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-2">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Biro Kemahasiswaan &amp; Alumni</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Input &amp; Pendaftaran Surat Izin Kegiatan (SIK) Manual
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-2xl">
            Fasilitas bagi Staf Kemahasiswaan untuk mendaftarkan dan menerbitkan SIK secara langsung, baik untuk <strong>UKM Terdaftar</strong> maupun <strong>Organisasi Non-UKM / Kepanitiaan Mahasiswa (pengetikan manual)</strong> yang belum terdaftar di master UKM.
        </p>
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
    <form action="{{ route('admin.permits.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Card 1: Penyelenggara Kegiatan (UKM vs Non-UKM Manual) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">1. Penyelenggara Kegiatan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih apakah kegiatan diselenggarakan oleh UKM terdaftar atau entitas Non-UKM (pengetikan manual).</p>
                </div>
                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200">Wajib Diisi</span>
            </div>

            <!-- Radio Selection: UKM vs Manual Non-UKM -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Option 1: UKM Terdaftar -->
                <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/40 border-slate-200 hover:border-slate-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">UKM Terdaftar</span>
                                <span class="text-[11px] text-emerald-700 font-semibold">Pilih dari Master UKM</span>
                            </div>
                        </div>
                        <input type="radio" name="organizer_type" value="ukm" id="admin_radio_ukm"
                               onchange="toggleAdminOrganizer(this.value)"
                               class="text-emerald-600 focus:ring-emerald-500 w-4 h-4"
                               {{ old('organizer_type', 'ukm') === 'ukm' ? 'checked' : '' }}>
                    </div>
                    <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                        Pilih salah satu Unit Kegiatan Mahasiswa (UKM) yang terdaftar resmi di basis data kampus.
                    </p>
                </label>

                <!-- Option 2: Non-UKM / Pengetikan Manual -->
                <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/40 border-slate-200 hover:border-slate-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-sm">
                                <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">Non-UKM / Pengetikan Manual</span>
                                <span class="text-[11px] text-indigo-700 font-semibold">Ketik Manual Nama Penyelenggara</span>
                            </div>
                        </div>
                        <input type="radio" name="organizer_type" value="non_ukm" id="admin_radio_non_ukm"
                               onchange="toggleAdminOrganizer(this.value)"
                               class="text-indigo-600 focus:ring-indigo-500 w-4 h-4"
                               {{ old('organizer_type') === 'non_ukm' ? 'checked' : '' }}>
                    </div>
                    <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                        Kepanitiaan mandiri, Himpunan Mahasiswa (HIMA), BEM, Paguyuban, atau komunitas kampus lainnya.
                    </p>
                </label>

                <!-- Container If UKM Selected -->
                <div id="admin_ukm_container" class="sm:col-span-2 pt-2 {{ old('organizer_type', 'ukm') === 'ukm' ? '' : 'hidden' }}">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Pilih Unit Kegiatan Mahasiswa (UKM) <span class="text-rose-500">*</span>
                    </label>
                    <select name="ukm_id" class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-semibold text-slate-800">
                        <option value="">Pilih UKM Terdaftar ({{ $ukms->count() }} UKM)</option>
                        @foreach($ukms as $u)
                            <option value="{{ $u->id }}" {{ old('ukm_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Container If Non-UKM Manual Selected -->
                <div id="admin_manual_container" class="sm:col-span-2 pt-2 space-y-3 {{ old('organizer_type', 'ukm') === 'non_ukm' ? '' : 'hidden' }}">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Penyelenggara / Ormawa / Kepanitiaan (Ketik Manual) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="organizer_name" value="{{ old('organizer_name') }}"
                               placeholder="Contoh: Himpunan Mahasiswa Informatika / Panitia Dies Natalis Unsil / Paguyuban..."
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white focus:outline-indigo-600 font-semibold text-slate-800">
                        <p class="text-[11px] text-slate-500 mt-1">Nama ini akan dicantumkan secara resmi pada lembaran cetak SIK.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Entitas</label>
                            <select name="organizer_category" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-indigo-600 font-medium text-slate-700">
                                <option value="non_ukm" {{ old('organizer_category') === 'non_ukm' ? 'selected' : '' }}>Organisasi Non-UKM / Lembaga Kampus</option>
                                <option value="kepanitiaan" {{ old('organizer_category') === 'kepanitiaan' ? 'selected' : '' }}>Kepanitiaan Khusus / Ad-Hoc</option>
                                <option value="ormawa_lain" {{ old('organizer_category') === 'ormawa_lain' ? 'selected' : '' }}>Ormawa / Komunitas Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Periode Tahun Akademik</label>
                            <select name="period_id" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-indigo-600 font-medium text-slate-700">
                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}" {{ (old('period_id', $activePeriod?->id) == $period->id) ? 'selected' : '' }}>
                                        {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Lingkup Kegiatan (Internal vs Eksternal) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">2. Lingkup &amp; Lokasi Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tentukan apakah kegiatan diselenggarakan di dalam lingkungan kampus atau luar kampus.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/30 border-slate-200 hover:border-slate-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-sm">
                                <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">SIK Internal</span>
                                <span class="text-[11px] text-teal-700 font-semibold">Dalam Lingkungan Kampus</span>
                            </div>
                        </div>
                        <input type="radio" name="type" value="internal"
                               class="text-teal-600 focus:ring-teal-500 w-4 h-4"
                               {{ old('type', 'internal') === 'internal' ? 'checked' : '' }}>
                    </div>
                </label>

                <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50/30 border-slate-200 hover:border-slate-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold text-sm">
                                <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">SIK Eksternal</span>
                                <span class="text-[11px] text-purple-700 font-semibold">Luar Kampus / Instansi Mitra</span>
                            </div>
                        </div>
                        <input type="radio" name="type" value="external"
                               class="text-purple-600 focus:ring-purple-500 w-4 h-4"
                               {{ old('type') === 'external' ? 'checked' : '' }}>
                    </div>
                </label>
            </div>
        </div>

        <!-- Card 3: Rincian Kegiatan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">3. Rincian &amp; Jadwal Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Informasi inti agenda acara yang akan diselenggarakan.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nama / Judul Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Seminar Nasional Kecerdasan Buatan &amp; Robotika 2026"
                           class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-semibold text-slate-800">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Tempat / Lokasi Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="location" value="{{ old('location') }}" required
                           placeholder="Contoh: Gedung Rektorat Lt. 2 / Auditorium Utama Unsil / Hotel Santika..."
                           class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tanggal Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" required
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tanggal Selesai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" required
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Waktu Mulai (Opsional)</label>
                        <input type="text" name="start_time" value="{{ old('start_time', '08:00') }}" placeholder="Contoh: 08:00 WIB"
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Waktu Selesai (Opsional)</label>
                        <input type="text" name="end_time" value="{{ old('end_time', '16:00') }}" placeholder="Contoh: 16:00 WIB / Selesai"
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Estimasi Jumlah Peserta <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="participant_count" value="{{ old('participant_count', 50) }}" required min="1"
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sasaran / Target Peserta</label>
                        <input type="text" name="target_audience" value="{{ old('target_audience', 'Mahasiswa Universitas Siliwangi & Umum') }}"
                               placeholder="Contoh: Seluruh Mahasiswa Unsil, Pelajar Se-Jawa Barat..."
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi &amp; Gambaran Acara</label>
                    <textarea name="description" rows="3" placeholder="Tuliskan latar belakang singkat dan tujuan kegiatan..."
                              class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Card 4: Penanggung Jawab Kegiatan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">4. Penanggung Jawab Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kontak darurat dan koordinator lapangan acara.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Lengkap PJ <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="person_in_charge_name" value="{{ old('person_in_charge_name', auth()->user()->name) }}" required
                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIM / NIP PJ</label>
                    <input type="text" name="person_in_charge_nim" value="{{ old('person_in_charge_nim') }}" placeholder="Contoh: 217006001"
                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor HP / WhatsApp <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="person_in_charge_phone" value="{{ old('person_in_charge_phone') }}" required placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">
                </div>
            </div>
        </div>

        <!-- Card 5: Berkas Lampiran Dokumen (Opsional) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">5. Berkas &amp; Lampiran (Opsional)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Bila pemohon melampirkan berkas fisik proposal atau surat pengantar resmi.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <span class="text-xs font-bold text-slate-800 block">Proposal Kegiatan</span>
                    <input type="file" name="proposal_file" accept=".pdf,.doc,.docx"
                           class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300">
                </div>
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <span class="text-xs font-bold text-slate-800 block">Surat Pengantar</span>
                    <input type="file" name="cover_letter_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300">
                </div>
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <span class="text-xs font-bold text-slate-800 block">Undangan Eksternal</span>
                    <input type="file" name="external_invitation_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300">
                </div>
            </div>
        </div>

        <!-- Card 6: Pengaturan Validasi & Penerbitan Surat -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">6. Pengaturan Persetujuan &amp; Nomor SIK</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tentukan apakah SIK ini langsung diterbitkan atau disimpan sebagai antrean penelaahan.</p>
            </div>

            <div class="space-y-4" x-data="{ directApprove: true }">
                <label class="flex items-start gap-3 p-4 rounded-2xl border-2 border-emerald-500 bg-emerald-50/20 cursor-pointer">
                    <input type="checkbox" name="direct_approve" value="1" x-model="directApprove"
                           class="mt-0.5 rounded text-emerald-700 focus:ring-emerald-500 w-4 h-4" checked>
                    <div>
                        <span class="text-xs font-bold text-slate-900 block">Langsung Terbitkan SIK Resmi (Status: Disetujui / Approved)</span>
                        <span class="text-[11px] text-slate-500">Sistem akan otomatis menerbitkan nomor registrasi SIK dan surat siap langsung dicetak.</span>
                    </div>
                </label>

                <div x-show="directApprove" x-transition class="space-y-3 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nomor Surat Dinas Resmi (Input Manual)
                        </label>
                        <input type="text" name="custom_permit_number" value="{{ old('custom_permit_number') }}"
                               placeholder="Masukkan nomor surat manual (Contoh: 0192/UN58/KM.01.00/2026)"
                               class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-mono text-slate-800">
                        <p class="text-[10px] text-slate-400 mt-1">Masukkan nomor surat dinas keluar secara manual sesuai nomor agenda TU Kemahasiswaan.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Disposisi Kemahasiswaan (Opsional)</label>
                    <textarea name="admin_notes" rows="2" placeholder="Catatan rekomendasi fasilitas atau izin kegiatan..."
                              class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 bg-white focus:outline-emerald-600 font-medium text-slate-800">{{ old('admin_notes', 'SIK didaftarkan dan diterbitkan secara resmi oleh Bagian Kemahasiswaan.') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.permits.index') }}"
               class="px-5 py-2.5 rounded-2xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white text-xs font-bold shadow-md shadow-emerald-950/20 transition flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Simpan &amp; Terbitkan SIK</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleAdminOrganizer(type) {
        const ukmContainer = document.getElementById('admin_ukm_container');
        const manualContainer = document.getElementById('admin_manual_container');
        if (!ukmContainer || !manualContainer) return;

        if (type === 'ukm') {
            ukmContainer.classList.remove('hidden');
            manualContainer.classList.add('hidden');
        } else {
            ukmContainer.classList.add('hidden');
            manualContainer.classList.remove('hidden');
        }
    }
</script>
@endpush

