@extends('layouts.public')

@section('title', 'Pendaftaran Calon Anggota - ' . $ukm->name)

@section('content')
<div class="space-y-10 pb-24">

    <!-- Top Banner -->
    <div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-slate-900 py-14 sm:py-16 text-white border-b border-emerald-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs font-semibold text-emerald-200/80 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('oprec.index') }}" class="hover:text-white transition">Portal Oprec</a>
                <span>/</span>
                <span class="text-white">{{ $ukm->name }}</span>
            </nav>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex items-center gap-4 sm:gap-5">
                    <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover ring-2 ring-white/20 shadow-md shrink-0">
                    <div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-400/20 text-amber-300 border border-amber-300/30">
                            {{ $ukm->category->name }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black mt-2">{{ $ukm->name }}</h1>
                        <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">{{ $ukm->recruitment_title ?: 'Penerimaan Anggota Baru' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('oprec.check-status') }}"
                       class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cek Status Seleksi Anda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content 2 Columns -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
                <div class="font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Terdapat beberapa kesalahan pengisian form:</span>
                </div>
                <ul class="list-disc list-inside text-rose-700 pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Left Column: Syarat, Jadwal & Narahubung (5 cols) -->
            <div class="lg:col-span-5 space-y-6">

                <!-- Timeline & Periode Card -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2 pb-3 border-b border-slate-100">
                        <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Jadwal & Periode Seleksi</span>
                    </h3>

                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-500 font-medium">Buka Pendaftaran:</span>
                            <strong class="text-slate-900">{{ $ukm->recruitment_start_date ? $ukm->recruitment_start_date->translatedFormat('d M Y') : 'Sekarang' }}</strong>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                            <span class="font-medium">Batas Terakhir:</span>
                            <strong class="font-bold">{{ $ukm->recruitment_end_date ? $ukm->recruitment_end_date->translatedFormat('d M Y, H:i') . ' WIB' : 'Ditutup Sewaktu-waktu' }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Persyaratan & Ketentuan Card -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2 pb-3 border-b border-slate-100">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Persyaratan Calon Anggota</span>
                    </h3>

                    <div class="text-xs text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-2xl border border-slate-200">
                        {{ $ukm->recruitment_requirements ?: "1. Mahasiswa aktif Universitas Siliwangi.\n2. Berkomitmen aktif mengikuti program kerja dan agenda kegiatan organisasi.\n3. Bersedia menaati AD/ART dan tata tertib UKM.\n4. Mengisi formulir pendaftaran secara jujur dan lengkap." }}
                    </div>
                </div>

                <!-- Narahubung / Contact Person -->
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl border border-emerald-200 p-6 shadow-xs space-y-3">
                    <h3 class="font-extrabold text-emerald-950 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Pusat Bantuan & Narahubung Panitia</span>
                    </h3>
                    <p class="text-xs text-emerald-900 leading-relaxed">
                        Jika Anda memiliki kendala teknis atau pertanyaan seputar tahapan seleksi di {{ $ukm->name }}, hubungi panitia melalui:
                    </p>
                    <div class="pt-1">
                        @php
                            $contactPhone = preg_replace('/[^0-9]/', '', $ukm->recruitment_contact ?: $ukm->phone ?: '081234567890');
                            if (str_starts_with($contactPhone, '0')) {
                                $contactPhone = '62' . substr($contactPhone, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ $contactPhone }}?text=Halo%20Panitia%20Oprec%20{{ urlencode($ukm->name) }},%20saya%20ingin%20bertanya%20mengenai%20pendaftaran"
                           target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-sm transition">
                            <span>Hubungi via WhatsApp</span>
                            <span>({{ $ukm->recruitment_contact ?: $ukm->phone ?: 'Panitia Oprec' }})</span>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Right Column: Form Pendaftaran (7 cols) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl border-2 border-slate-200 p-6 sm:p-8 shadow-md">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                            Formulir Resmi
                        </span>
                        <h2 class="text-xl font-black text-slate-900 mt-2">Pendaftaran Calon Anggota Baru</h2>
                        <p class="text-xs text-slate-500 mt-1">Lengkapi data pribadi dan informasi akademik Anda dengan benar.</p>
                    </div>

                    <form action="{{ route('ukm.apply', $ukm->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Mahasiswa <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required placeholder="Contoh: Muhammad Rizky Pratama"
                                   class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                        </div>

                        <!-- NIM & No WhatsApp Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">NIM (Nomor Induk Mahasiswa) <span class="text-rose-500">*</span></label>
                                <input type="text" name="nim" value="{{ old('nim', auth()->user()?->nip_nim) }}" required placeholder="Contoh: 220102030"
                                       class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span></label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required placeholder="Contoh: 081234567890"
                                       class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                            </div>
                        </div>

                        <!-- Email Aktif -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif (Email Kampus / Pribadi) <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required placeholder="Contoh: rizky@student.unsil.ac.id"
                                   class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                        </div>

                        <!-- Fakultas, Jurusan & Semester Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Fakultas</label>
                                <input type="text" name="faculty" value="{{ old('faculty') }}" placeholder="Fakultas Teknik"
                                       class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jurusan / Prodi</label>
                                <input type="text" name="department" value="{{ old('department') }}" placeholder="Informatika"
                                       class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Semester</label>
                                <input type="number" name="semester" min="1" max="14" value="{{ old('semester', 1) }}"
                                       class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                            </div>
                        </div>

                        <!-- Preferensi Divisi / Minat Bidang -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Preferensi Divisi / Bidang Minat yang Diinginkan</label>
                            <input type="text" name="division_preference" value="{{ old('division_preference') }}" placeholder="Contoh: Divisi Acara, Humas, Desain Grafis, Atlet Tanding, dll."
                                   class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Tuliskan divisi atau minat yang ingin Anda tekuni di {{ $ukm->name }}.</span>
                        </div>

                        <!-- Alasan / Motivasi Bergabung -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Motivasi & Alasan Ingin Bergabung</label>
                            <textarea name="reason" rows="3" placeholder="Ceritakan motivasi Anda, pengalaman sebelumnya, atau harapan yang ingin dicapai..."
                                      class="w-full p-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">{{ old('reason') }}</textarea>
                        </div>

                        <!-- Berkas Lampiran: KTM & CV/Portofolio -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    <span>Scan / Foto KTM / Bukti Mahasiswa</span>
                                    <span class="text-slate-400 font-normal">(Opsional)</span>
                                </label>
                                <input type="file" name="ktm" accept=".jpg,.jpeg,.png,.pdf"
                                       class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-slate-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800">
                                <span class="text-[10px] text-slate-400 block mt-1">Format: JPG, PNG, atau PDF (Maks. 2MB)</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    <span>CV / Portofolio / Berkas Pendukung</span>
                                    <span class="text-slate-400 font-normal">(Opsional)</span>
                                </label>
                                <input type="file" name="cv" accept=".pdf,.doc,.docx"
                                       class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-slate-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-700 file:text-white hover:file:bg-slate-800">
                                <span class="text-[10px] text-slate-400 block mt-1">Format: PDF atau DOCX (Maks. 5MB)</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                            <button type="submit"
                                    class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-emerald-950/20 transition flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Kirim Formulir Pendaftaran</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

