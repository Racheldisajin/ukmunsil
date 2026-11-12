@extends('layouts.dashboard')

@section('title', 'Tinjauan Pengajuan - ' . $ukm->name)
@section('header_title', 'Tinjauan & Validasi Pembimbing')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto">
    <!-- Top Nav Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dosen.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-amber-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Dashboard Dosen</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500">Status Saat Ini:</span>
            <x-status-badge :status="$ukm->status" />
        </div>
    </div>

    <!-- Approval Banner & Action Controls -->
    <div class="bg-white rounded-3xl border-2 {{ $ukm->isPendingLecturer() ? 'border-amber-400 bg-amber-50/20' : 'border-slate-200' }} p-6 sm:p-8 shadow-md">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-slate-100 shadow-sm shrink-0">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $ukm->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Ketua Pengurus: <strong class="text-slate-800">{{ $ukm->leader?->name ?? '-' }}</strong> (NIM: {{ $ukm->leader?->nip_nim ?? '-' }})
                    </p>
                    @if($ukm->submitted_at)
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Diajukan pada: {{ $ukm->submitted_at->translatedFormat('d F Y, H:i') }} WIB ({{ $ukm->submitted_at->diffForHumans() }})
                        </p>
                    @endif
                </div>
            </div>

            <!-- Approval Action Buttons (Only active if pending lecturer) -->
            @if($ukm->isPendingLecturer())
                <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                    <!-- Request Revision Button -->
                    <button type="button" onclick="document.getElementById('modal-reject').classList.remove('hidden')"
                            class="px-5 py-2.5 rounded-xl border border-rose-300 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Minta Revisi ke Mahasiswa</span>
                    </button>

                    <!-- Approve Button -->
                    <button type="button" onclick="document.getElementById('modal-approve').classList.remove('hidden')"
                            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Setujui & Teruskan ke Admin</span>
                    </button>
                </div>
            @else
                <div class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-medium">
                    Tindakan review telah selesai atau status saat ini bukan antrean dosen.
                </div>
            @endif
        </div>

        @if($ukm->submission_notes)
            <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                <span class="font-bold text-slate-800 block mb-1">Catatan Pengantar Mahasiswa:</span>
                <p class="text-slate-600 italic">"{{ $ukm->submission_notes }}"</p>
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

    <!-- Inspection Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Col 1 & 2: Visi, Misi, Deskripsi, Struktur Organisasi -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Profil Visi Misi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span class="w-2.5 h-6 rounded-full bg-amber-500"></span>
                    <span>Pemeriksaan Visi, Misi & Deskripsi</span>
                </h3>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Visi UKM</h4>
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 leading-relaxed font-medium">
                        {{ $ukm->vision ?? 'Belum diisi oleh mahasiswa' }}
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Misi UKM</h4>
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line">
                        {{ $ukm->mission ?? 'Belum diisi oleh mahasiswa' }}
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Deskripsi Lengkap UKM</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $ukm->description ?? $ukm->short_description ?? 'Tidak ada keterangan tambahan.' }}
                    </p>
                </div>
            </div>

            <!-- Struktur Organisasi Diajukan -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-6 rounded-full bg-amber-500"></span>
                        <span>Struktur Kepengurusan Diajukan ({{ $members->count() }} Anggota)</span>
                    </h3>
                    <span class="text-xs font-semibold text-slate-500">Periode {{ $activePeriod?->name }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($members as $m)
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 flex items-center gap-3">
                            <img src="{{ $m->photo_url }}" alt="{{ $m->name }}" class="w-11 h-11 rounded-full object-cover ring-2 ring-amber-500/25 shrink-0">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-amber-700 block truncate">{{ $m->position }}</span>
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

        <!-- Col 3: Sekretariat, Kegiatan, Riwayat Log -->
        <div class="space-y-6">
            <!-- Media Visual & Kontak -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Cover & Identitas</h4>
                <div class="h-28 rounded-2xl overflow-hidden bg-slate-800">
                    <img src="{{ $ukm->cover_url }}" alt="Cover" class="w-full h-full object-cover">
                </div>
                <div class="text-xs text-slate-600 space-y-1.5 pt-2">
                    <p><strong>Ruang:</strong> {{ $ukm->room_location ?? 'Belum ditentukan' }}</p>
                    <p><strong>Email:</strong> {{ $ukm->email ?? '-' }}</p>
                    <p><strong>Instagram:</strong> {{ $ukm->instagram ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $ukm->phone ?? '-' }}</p>
                </div>
            </div>

            <!-- Program Kerja Ringkas -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Program Kerja Diajukan ({{ $activities->count() }})</h4>
                <div class="space-y-3">
                    @forelse($activities as $act)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <span class="font-bold text-slate-900 block truncate">{{ $act->title }}</span>
                            <span class="text-[11px] text-slate-500 block mt-0.5">
                                {{ $act->event_date ? $act->event_date->translatedFormat('j F Y') : 'Jadwal Segera' }} &bull; {{ $act->location ?? 'Kampus' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada kegiatan terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <!-- Approval Logs -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Catatan Riwayat</h4>
                <div class="space-y-3">
                    @forelse($logs as $log)
                        <div class="text-xs pb-3 border-b border-slate-100 last:border-0 last:pb-0">
                            <div class="flex items-center justify-between text-[11px] text-slate-400">
                                <span>{{ $log->user->name }}</span>
                                <span>{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <span class="font-bold text-amber-700 block mt-0.5">{{ $log->action_label }}</span>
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

<!-- Modal Approve -->
<div id="modal-approve" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Setujui Pengajuan UKM</h3>
        <p class="text-xs text-slate-500 mb-6">
            Data akan diteruskan ke <strong>Admin Kemahasiswaan</strong> untuk verifikasi akhir dan penerbitan ke publik.
        </p>

        <form action="{{ route('dosen.ukm.approve', $ukm->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Catatan Rekomendasi untuk Admin (Opsional)
                </label>
                <textarea name="notes" rows="4" placeholder="Contoh: Susunan pengurus dan visi-misi telah saya evaluasi dan telah memenuhi kriteria bimbingan. Disetujui untuk dipublikasikan."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-approve').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                    Ya, Setujui & Teruskan ke Admin
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reject / Request Revision -->
<div id="modal-reject" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Minta Revisi kepada Mahasiswa</h3>
        <p class="text-xs text-slate-500 mb-6">
            Data pengajuan akan dikembalikan ke mahasiswa pengurus UKM dengan catatan perbaikan yang Anda masukkan.
        </p>

        <form action="{{ route('dosen.ukm.reject', $ukm->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-rose-700 uppercase tracking-wider mb-1.5">
                    Catatan Revisi yang Harus Diperbaiki (Wajib)
                </label>
                <textarea name="notes" rows="4" required placeholder="Jelaskan secara detail bagian mana yang harus diperbaiki mahasiswa (misal: visi-misi kurang spesifik, foto anggota belum formal, dll)..."
                          class="w-full text-xs p-3 rounded-xl border border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-reject').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/30 transition">
                    Kirim Catatan Revisi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
