@extends('layouts.dashboard')

@section('title', 'Validasi Akhir - ' . $ukm->name)
@section('header_title', 'Pemeriksaan Akhir & Validasi Publikasi')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto">
    <!-- Back Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.submissions.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar Pengajuan</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500">Status Saat Ini:</span>
            <x-status-badge :status="$ukm->status" />
        </div>
    </div>

    <!-- Admin Action Header Banner -->
    <div class="bg-white rounded-3xl border-2 {{ $ukm->isPendingAdmin() ? 'border-emerald-500 bg-emerald-50/20 shadow-emerald-500/10' : 'border-slate-200' }} p-6 sm:p-8 shadow-md">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-slate-100 shadow-sm shrink-0">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        {{ $ukm->category->name }}
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">{{ $ukm->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Dosen Pembimbing: <strong class="text-slate-800">{{ $ukm->advisor?->name ?? 'Belum Ada' }}</strong> &bull;
                        Ketua Mahasiswa: <strong class="text-slate-800">{{ $ukm->leader?->name ?? 'Belum Ada' }}</strong>
                    </p>
                </div>
            </div>

            <!-- Action Buttons for Admin -->
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <!-- Reject / Return for revision -->
                <button type="button" onclick="document.getElementById('modal-admin-reject').classList.remove('hidden')"
                        class="px-5 py-2.5 rounded-xl border border-rose-300 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Kembalikan / Revisi</span>
                </button>

                <!-- Validate & Publish Button -->
                <button type="button" onclick="document.getElementById('modal-admin-publish').classList.remove('hidden')"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Validasi & Publikasikan ke Publik</span>
                </button>
            </div>
        </div>

        @if($ukm->lecturer_notes)
            <div class="mt-6 p-4 rounded-2xl bg-amber-50/80 border border-amber-200 text-xs">
                <span class="font-bold text-amber-900 block mb-1">Catatan Persetujuan Dosen Pembimbing:</span>
                <p class="text-amber-800 italic">"{{ $ukm->lecturer_notes }}"</p>
            </div>
        @endif
    </div>

    <!-- Stepper Tracker -->
    <x-status-stepper
        :status="$ukm->status"
        :submissionNotes="$ukm->submission_notes"
        :lecturerNotes="$ukm->lecturer_notes"
        :adminNotes="$ukm->admin_notes"
    />

    <!-- Inspection Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <!-- Profil, Visi & Misi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span class="w-2.5 h-6 rounded-full bg-emerald-600"></span>
                    <span>Kelengkapan Dokumen Visi & Misi</span>
                </h3>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Visi</h4>
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 font-medium">
                        {{ $ukm->vision ?? 'Belum ada visi' }}
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Misi</h4>
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 whitespace-pre-line">
                        {{ $ukm->mission ?? 'Belum ada misi' }}
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Deskripsi Lengkap</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $ukm->description ?? $ukm->short_description ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>
            </div>

            <!-- Susunan Kepengurusan -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-6 rounded-full bg-teal-600"></span>
                        <span>Struktur Kepengurusan ({{ $members->count() }} Anggota)</span>
                    </h3>
                    <span class="text-xs font-semibold text-slate-500">Periode: {{ $activePeriod?->name }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($members as $m)
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 flex items-center gap-3">
                            <img src="{{ $m->photo_url }}" alt="{{ $m->name }}" class="w-11 h-11 rounded-xl object-cover shrink-0">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-emerald-700 block truncate">{{ $m->position }}</span>
                                <h5 class="text-xs font-bold text-slate-900 truncate">{{ $m->name }}</h5>
                                <p class="text-[11px] text-slate-400 truncate">{{ $m->department_division }} &bull; {{ $m->nim ?? '-' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-6 text-slate-400 text-xs italic">
                            Belum ada anggota kepengurusan yang dimasukkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Col 3 -->
        <div class="space-y-6">
            <!-- Cover & Banner -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Cover Visual & Banner</h4>
                <div class="h-32 rounded-2xl overflow-hidden bg-slate-800">
                    <img src="{{ $ukm->cover_url }}" alt="Cover" class="w-full h-full object-cover">
                </div>
                <div class="text-xs text-slate-600 space-y-1.5 pt-1">
                    <p><strong>Ruang PKM:</strong> {{ $ukm->room_location ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $ukm->email ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $ukm->phone ?? '-' }}</p>
                </div>
            </div>

            <!-- Riwayat Catatan & Log -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Audit Trail Persetujuan</h4>
                <div class="space-y-3">
                    @forelse($logs as $log)
                        <div class="text-xs pb-3 border-b border-slate-100 last:border-0 last:pb-0">
                            <div class="flex items-center justify-between text-[11px] text-slate-400">
                                <span class="font-bold text-slate-700">{{ $log->user->name }}</span>
                                <span>{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <span class="font-bold text-emerald-700 block mt-0.5">{{ $log->action_label }}</span>
                            @if($log->notes)
                                <p class="text-slate-600 mt-1 italic">"{{ $log->notes }}"</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada riwayat tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Publish -->
<div id="modal-admin-publish" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Validasi & Publikasikan UKM</h3>
        <p class="text-xs text-slate-500 mb-6">
            Profil dan susunan kepengurusan <strong>{{ $ukm->name }}</strong> akan langsung tampil dan dapat diakses oleh publik di website kemahasiswaan.
        </p>

        <form action="{{ route('admin.submissions.publish', $ukm->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Catatan Validasi Admin (Opsional)
                </label>
                <textarea name="notes" rows="3" placeholder="Contoh: Dokumen lengkap dan terverifikasi secara resmi oleh Biro Kemahasiswaan."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-admin-publish').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                    Ya, Sahkan & Publikasikan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reject / Revision -->
<div id="modal-admin-reject" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Kembalikan dengan Catatan Revisi</h3>
        <p class="text-xs text-slate-500 mb-6">
            Status pengajuan akan diubah menjadi 'Perlu Revisi' dan dikembalikan ke mahasiswa pengurus.
        </p>

        <form action="{{ route('admin.submissions.reject', $ukm->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-rose-700 uppercase tracking-wider mb-1.5">
                    Alasan / Catatan Perbaikan dari Kemahasiswaan (Wajib)
                </label>
                <textarea name="notes" rows="4" required placeholder="Tuliskan catatan perbaikan administratif yang perlu dilengkapi..."
                          class="w-full text-xs p-3 rounded-xl border border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-admin-reject').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/30 transition">
                    Kembalikan Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
