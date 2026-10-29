@extends('layouts.dashboard')

@section('title', 'Daftarkan UKM Baru')
@section('header_title', 'Pendaftaran UKM Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.ukms.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar UKM</span>
        </a>
    </div>

    <form action="{{ route('admin.ukms.store') }}" method="POST" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        @csrf

        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Formulir Pendaftaran Unit Kegiatan Mahasiswa</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama UKM Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: UKM Seni Tari Tradisional"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori UKM</label>
                <select name="category_id" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Awal</label>
                <select name="status" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft (Mahasiswa akan mengisi data)</option>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Langsung Publikasikan (Aktif)</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Non-Aktif / Dibekukan</option>
                </select>
            </div>
        </div>

        <!-- Perwakilan Mahasiswa (1 Orang) & Dosen Pembina (Bisa Lebih Dari 1) -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
            <!-- Penanggung Jawab / Perwakilan Mahasiswa (Tepat 1 Orang) -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Perwakilan Mahasiswa UKM (Ketua / Penanggung Jawab)
                    </label>
                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                        1 Mahasiswa / UKM
                    </span>
                </div>
                <select name="leader_id" class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Tetapkan Nanti --</option>
                    @foreach($students as $mhs)
                        @php
                            $ledUkm = $mhs->ukmAsLeader ? $mhs->ukmAsLeader->name : null;
                        @endphp
                        <option value="{{ $mhs->id }}" {{ old('leader_id') == $mhs->id ? 'selected' : '' }}>
                            {{ $mhs->name }} (NIM: {{ $mhs->nip_nim ?? '-' }})
                            @if($ledUkm)
                                [Saat ini memimpin: {{ $ledUkm }}]
                            @endif
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-slate-500 mt-1">
                    Masing-masing UKM hanya diberikan <strong>1 perwakilan mahasiswa</strong> untuk memegang hak akses akun dan pengelolaan dashboard UKM.
                </p>
            </div>

            <!-- Dosen Pembina / Pembimbing (Bisa Lebih dari 1 Orang) -->
            <div class="p-4 bg-amber-50/50 rounded-2xl border border-amber-200">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider">
                            Dosen Pembina / Pembimbing UKM
                        </label>
                        <p class="text-[11px] text-amber-800 mt-0.5">
                            Dosen bina bisa <strong>lebih dari 1 orang</strong>. Semua dosen terpilih berhak meninjau, menyetujui, dan menerima laporan pengajuan UKM ini.
                        </p>
                    </div>
                    <span class="text-[10px] font-bold text-amber-900 bg-amber-200/80 px-2.5 py-0.5 rounded-full shrink-0">
                        Multi-Dosen Pembina
                    </span>
                </div>

                <div class="max-h-48 overflow-y-auto space-y-2 pr-1 border border-amber-200/80 bg-white rounded-xl p-3" style="max-height: 12rem; overflow-y: auto;">
                    @forelse($lecturers as $lec)
                        <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-amber-50/60 cursor-pointer transition text-xs">
                            <input type="checkbox" name="advisor_ids[]" value="{{ $lec->id }}"
                                   {{ (is_array(old('advisor_ids')) && in_array($lec->id, old('advisor_ids'))) || old('advisor_id') == $lec->id ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-slate-900 block truncate">{{ $lec->name }}</span>
                                <span class="text-[11px] text-slate-500">NIP: {{ $lec->nip_nim ?? '-' }} &bull; {{ $lec->department ?? 'Dosen Universitas' }}</span>
                            </div>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 italic py-2 text-center">Belum ada akun Dosen terdaftar di sistem.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Motto / Slogan</label>
            <input type="text" name="slogan" value="{{ old('slogan') }}" placeholder="Slogan singkat..."
                   class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Ringkas</label>
            <textarea name="short_description" rows="2" placeholder="Gambaran umum profil UKM..."
                      class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('short_description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ruang Sekretariat</label>
                <input type="text" name="room_location" value="{{ old('room_location') }}" placeholder="Contoh: Gd. PKM Lt. 2 Ruang 205"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email UKM</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="ukm@univ.ac.id"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
            <a href="{{ route('admin.ukms.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                Daftarkan UKM
            </button>
        </div>
    </form>
</div>
@endsection
