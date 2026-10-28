@extends('layouts.dashboard')

@section('title', 'Formulir Peminjaman Fasilitas')
@section('header_title', 'Pengajuan Peminjaman Sarana & Ruangan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button -->
    <a href="{{ route('mahasiswa.facilities.index') }}"
       class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-emerald-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Kembali ke Daftar Fasilitas</span>
    </a>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <!-- Header -->
        <div class="p-6 sm:p-8 bg-gradient-to-r from-emerald-800 to-teal-800 text-white relative">
            <div class="space-y-1">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-300">Pengajuan Ormawa</span>
                <h3 class="text-lg sm:text-xl font-black">Formulir Peminjaman Fasilitas & Ruangan Kampus</h3>
                <p class="text-xs text-emerald-100">UKM Pemohon: <span class="font-bold text-white">{{ $ukm->name }}</span></p>
            </div>
        </div>

        <!-- Form Body -->
        <form action="{{ route('mahasiswa.facilities.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Conflict Prevention Notice -->
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 text-xs flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="space-y-0.5">
                    <p class="font-extrabold">Ketentuan Validasi Jadwal (Anti-Bentrok):</p>
                    <p class="text-amber-800 leading-relaxed font-medium">
                        Sistem secara otomatis mengecek ketersediaan fasilitas pada rentang tanggal dan jam yang Anda pilih. Pastikan tidak memesan waktu yang bersamaan dengan agenda lain yang sudah disetujui.
                    </p>
                </div>
            </div>

            <!-- 1. Pilih Fasilitas -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Pilih Fasilitas / Ruangan / Alat Kampus <span class="text-rose-500">*</span>
                </label>
                <select name="facility_id" id="facility_id" required
                        class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Pilih Salah Satu Fasilitas --</option>
                    @foreach($facilities as $f)
                        <option value="{{ $f->id }}"
                                {{ (old('facility_id', $selectedFacilityId) == $f->id) ? 'selected' : '' }}
                                data-terms="{{ $f->terms }}"
                                data-location="{{ $f->location }}">
                            [{{ $f->isRoom() ? 'Ruangan' : 'Alat' }}] {{ $f->name }} — {{ $f->location ?? 'Unsil' }} {{ $f->capacity ? "({$f->capacity} Orang)" : '' }}
                        </option>
                    @endforeach
                </select>
                @error('facility_id')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Terkait Program Kerja UKM (Opsional) -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Tautkan dengan Program Kerja UKM <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                </label>
                <select name="activity_id"
                        class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Tidak Ditautkan ke Proker Tertentu --</option>
                    @foreach($activities as $act)
                        <option value="{{ $act->id }}" {{ old('activity_id') == $act->id ? 'selected' : '' }}>
                            {{ $act->title }} ({{ $act->event_date?->format('d/m/Y') ?? 'Belum ada tanggal' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-slate-400">Pilih program kerja yang sudah ada untuk sinkronisasi otomatis dokumentasi kegiatan.</p>
            </div>

            <!-- 3. Nama Kegiatan / Keperluan -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Nama Kegiatan / Keperluan Acara <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="purpose" value="{{ old('purpose') }}" required
                       placeholder="Contoh: Latihan Rutin Teater Semester Ganjil / Seminar AI Kampus"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @error('purpose')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- 4. Rentang Waktu (Mulai & Selesai) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Waktu Mulai Penggunaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    @error('start_time')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Waktu Selesai Penggunaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    @error('end_time')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 5. Data Penanggung Jawab Lapangan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nama Penanggung Jawab Lapangan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="borrower_name" value="{{ old('borrower_name', auth()->user()->name) }}" required
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('borrower_name')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        No. Handphone / WhatsApp Aktif <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="borrower_phone" value="{{ old('borrower_phone', auth()->user()->phone) }}" required
                           placeholder="Contoh: 081234567890"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('borrower_phone')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 6. Upload Surat Permohonan / Rekomendasi -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Upload Surat Izin / Permohonan Peminjaman <span class="text-slate-400 font-normal lowercase">(PDF/JPG, maks 5MB)</span>
                </label>
                <input type="file" name="supporting_document" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800">
                <p class="text-[11px] text-slate-400">Lampirkan surat bertandatangan Ketua UKM atau Pembina untuk mempercepat persetujuan.</p>
                @error('supporting_document')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('mahasiswa.facilities.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-900/25 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Kirim Pengajuan Peminjaman</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

