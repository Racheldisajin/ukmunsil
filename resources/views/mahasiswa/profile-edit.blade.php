@extends('layouts.dashboard')

@section('title', 'Edit Profil UKM - ' . $ukm->name)
@section('header_title', 'Edit Data & Profil UKM')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-teal-50 border border-teal-200 rounded-2xl p-4 flex items-start gap-3 text-xs text-teal-900">
        <svg class="w-5 h-5 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <p class="font-bold">Informasi Siklus Persetujuan:</p>
            <p class="mt-0.5 text-teal-800">
                Menyimpan perubahan data profil akan memperbarui data internal UKM Anda. Jika UKM sebelumnya telah tayang di publik atau dalam status revisi, perubahan ini harus diajukan kembali ke Dosen Pembimbing untuk mendapatkan pengesahan.
            </p>
        </div>
    </div>

    <form action="{{ route('mahasiswa.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Bagian 1: Identitas & Media -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span class="w-2.5 h-6 rounded-full bg-teal-600"></span>
                <span>Identitas Utama & Media Visual</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama UKM (Resmi)</label>
                    <input type="text" value="{{ $ukm->name }}" disabled
                           class="w-full text-xs p-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed">
                    <p class="text-[11px] text-slate-400 mt-1">Nama UKM diatur oleh Admin Kemahasiswaan.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori Bidang</label>
                    <input type="text" value="{{ $ukm->category->name }}" disabled
                           class="w-full text-xs p-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed">
                </div>
            </div>

            <div>
                <label for="slogan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Motto / Slogan UKM</label>
                <input type="text" id="slogan" name="slogan" value="{{ old('slogan', $ukm->slogan) }}" placeholder="Contoh: Inovasi Tanpa Batas Menuju Prestasi Juara"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            <div>
                <label for="short_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Ringkas (Ringkasan Katalog)</label>
                <textarea id="short_description" name="short_description" rows="2" placeholder="Ringkasan 1-2 kalimat untuk kartu pencarian..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('short_description', $ukm->short_description) }}</textarea>
            </div>

            <!-- Upload Logo & Cover -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Logo Resmi UKM</label>
                    <div class="flex items-center gap-4">
                        <img src="{{ $ukm->logo_url }}" alt="Logo" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0">
                        <div class="flex-1">
                            <input type="file" name="logo" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP, SVG (Maks. 2MB)</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Cover / Banner</label>
                    <div class="flex items-center gap-4">
                        <img src="{{ $ukm->cover_url }}" alt="Cover" class="w-20 h-14 rounded-xl object-cover border border-slate-200 shrink-0">
                        <div class="flex-1">
                            <input type="file" name="cover_image" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400 mt-1">Landscape min. 1200x500 (Maks. 4MB)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian 2: Visi, Misi, Deskripsi Lengkap -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span class="w-2.5 h-6 rounded-full bg-teal-600"></span>
                <span>Visi, Misi & Gambaran Detail</span>
            </h3>

            <div>
                <label for="vision" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Visi Organisasi</label>
                <textarea id="vision" name="vision" rows="3" required placeholder="Tuliskan cita-cita jangka panjang UKM..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('vision', $ukm->vision) }}</textarea>
            </div>

            <div>
                <label for="mission" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Misi Organisasi</label>
                <textarea id="mission" name="mission" rows="4" required placeholder="Gunakan penomoran atau poin, contoh:&#10;1. Mengadakan pelatihan intensif...&#10;2. Menjalin jejaring kolaborasi..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono">{{ old('mission', $ukm->mission) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tentang UKM (Deskripsi Lengkap)</label>
                <textarea id="description" name="description" rows="5" placeholder="Jelaskan sejarah kegiatan, divisi-divisi, fokus kegiatan dan prestasi..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('description', $ukm->description) }}</textarea>
            </div>

            <div>
                <label for="history" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sejarah Singkat Pendirian</label>
                <textarea id="history" name="history" rows="3" placeholder="Tahun pendirian, inisiator, dan tonggak sejarah utama..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('history', $ukm->history) }}</textarea>
            </div>
        </div>

        <!-- Bagian 3: Sekretariat & Kontak Medsos -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span class="w-2.5 h-6 rounded-full bg-emerald-600"></span>
                <span>Lokasi Sekretariat & Saluran Informasi</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="room_location" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ruang Sekretariat</label>
                    <input type="text" id="room_location" name="room_location" value="{{ old('room_location', $ukm->room_location) }}" placeholder="Contoh: Gedung PKM Lt. 2 Ruang 204"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Resmi UKM</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $ukm->email) }}" placeholder="ukm@univ.ac.id"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">No. Telepon / WhatsApp Humas</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $ukm->phone) }}" placeholder="081234567890"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label for="instagram" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Username Instagram</label>
                    <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $ukm->instagram) }}" placeholder="@ukm_resmi"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label for="youtube" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kanal YouTube</label>
                    <input type="text" id="youtube" name="youtube" value="{{ old('youtube', $ukm->youtube) }}" placeholder="Nama Channel YouTube"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label for="website" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tautan Website (URL)</label>
                    <input type="url" id="website" name="website" value="{{ old('website', $ukm->website) }}" placeholder="https://ukm.univ.ac.id"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('mahasiswa.dashboard') }}" class="px-5 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                &larr; Kembali ke Dashboard
            </a>
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-600/25 transition">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>
</div>
@endsection
