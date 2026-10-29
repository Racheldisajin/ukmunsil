@extends('layouts.dashboard')

@section('title', 'Pendaftar Calon Anggota UKM')
@section('header_title', 'Seleksi & Pendaftar Anggota Baru')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ukm->isRecruiting() ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-slate-100 text-slate-600 border border-slate-300' }}">
                    {{ $ukm->isRecruiting() ? 'Oprec Aktif' : 'Oprec Ditutup' }}
                </span>
                <span class="text-xs text-slate-500 font-medium">
                    UKM: <strong class="text-slate-800">{{ $ukm->name }}</strong>
                </span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Manajemen Rekrutmen Anggota Baru</h2>
            <p class="text-xs text-slate-500 mt-1">
                Atur jadwal pendaftaran, tinjau berkas calon anggota, jadwalkan wawancara/audisi, dan konfirmasi kader baru.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <!-- Button Atur Oprec -->
            <button type="button" onclick="document.getElementById('modal-settings').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Pengaturan Oprec UKM</span>
            </button>

            <!-- Export CSV -->
            <a href="{{ route('mahasiswa.applicants.export', ['status' => request('status'), 'q' => request('q')]) }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Unduh Data (CSV)</span>
            </a>

            <!-- Form Publik Link -->
            <a href="{{ route('oprec.show', $ukm->slug) }}" target="_blank"
               class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Form Pendaftaran Publik</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Metric 5 Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <a href="{{ route('mahasiswa.applicants.index') }}"
           class="p-4 sm:p-5 rounded-3xl bg-white border {{ !request('status') ? 'border-slate-900 ring-2 ring-slate-900/20' : 'border-slate-200' }} shadow-xs hover:border-slate-400 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Total Pendaftar</span>
            <div class="text-2xl font-black text-slate-900">{{ $stats['total'] }}</div>
            <span class="text-[11px] text-slate-500">Semua berkas masuk</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'pending']) }}"
           class="p-4 sm:p-5 rounded-3xl bg-white border {{ request('status') === 'pending' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:border-amber-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 block mb-1">Seleksi Berkas</span>
            <div class="text-2xl font-black text-amber-600">{{ $stats['pending'] }}</div>
            <span class="text-[11px] text-slate-500">Perlu ditinjau</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'interview']) }}"
           class="p-4 sm:p-5 rounded-3xl bg-white border {{ request('status') === 'interview' ? 'border-indigo-500 ring-2 ring-indigo-500/20' : 'border-slate-200' }} shadow-xs hover:border-indigo-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-600 block mb-1">Tahap Wawancara</span>
            <div class="text-2xl font-black text-indigo-600">{{ $stats['interview'] }}</div>
            <span class="text-[11px] text-slate-500">Jadwal wawancara</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'accepted']) }}"
           class="p-4 sm:p-5 rounded-3xl bg-white border {{ request('status') === 'accepted' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:border-emerald-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 block mb-1">Diterima Lolos</span>
            <div class="text-2xl font-black text-emerald-700">{{ $stats['accepted'] }}</div>
            <span class="text-[11px] text-slate-500">Kader resmi baru</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'rejected']) }}"
           class="p-4 sm:p-5 rounded-3xl bg-white border {{ request('status') === 'rejected' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:border-rose-300 transition block col-span-2 sm:col-span-1">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-600 block mb-1">Tidak Lolos</span>
            <div class="text-2xl font-black text-rose-600">{{ $stats['rejected'] }}</div>
            <span class="text-[11px] text-slate-500">Belum memenuhi</span>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Status Tabs (Wrap Nyaman, Bebas Scrollbar Terpotong) -->
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('mahasiswa.applicants.index') }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ !request('status') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua ({{ $stats['total'] }})
            </a>
            <a href="{{ route('mahasiswa.applicants.index', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950 font-black' : 'text-slate-600 hover:bg-slate-100' }}">
                Seleksi Berkas ({{ $stats['pending'] }})
            </a>
            <a href="{{ route('mahasiswa.applicants.index', ['status' => 'interview']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ request('status') === 'interview' ? 'bg-indigo-600 text-white font-bold' : 'text-slate-600 hover:bg-slate-100' }}">
                Wawancara ({{ $stats['interview'] }})
            </a>
            <a href="{{ route('mahasiswa.applicants.index', ['status' => 'accepted']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ request('status') === 'accepted' ? 'bg-emerald-700 text-white font-bold' : 'text-slate-600 hover:bg-slate-100' }}">
                Diterima ({{ $stats['accepted'] }})
            </a>
            <a href="{{ route('mahasiswa.applicants.index', ['status' => 'rejected']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ request('status') === 'rejected' ? 'bg-rose-600 text-white font-bold' : 'text-slate-600 hover:bg-slate-100' }}">
                Ditolak ({{ $stats['rejected'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('mahasiswa.applicants.index') }}" method="GET" class="w-full md:w-72 flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative w-full">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM, jurusan..."
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            @if(request('q'))
                <a href="{{ route('mahasiswa.applicants.index', ['status' => request('status')]) }}"
                   class="px-2.5 py-2 rounded-xl text-xs text-slate-400 hover:text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </form>
    </div>

    <!-- Applicants List / Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                        <th class="py-4 px-6">Calon Anggota</th>
                        <th class="py-4 px-4">Kontak (WA / Email)</th>
                        <th class="py-4 px-4">Jurusan & Semester</th>
                        <th class="py-4 px-4">Berkas & Minat Divisi</th>
                        <th class="py-4 px-4">Status & Wawancara</th>
                        <th class="py-4 px-6 text-right">Aksi & Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applicants as $app)
                        @php $badge = $app->getStatusBadgeDetails(); @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Name & NIM -->
                            <td class="py-4 px-6">
                                <div class="font-extrabold text-slate-900 text-sm">{{ $app->name }}</div>
                                <div class="text-[11px] text-emerald-800 font-semibold font-mono mt-0.5">NIM: {{ $app->nim }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">Daftar: {{ $app->created_at->diffForHumans() }}</div>
                            </td>

                            <!-- Phone & Email -->
                            <td class="py-4 px-4 space-y-1">
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $app->phone);
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($app->name) }},%20kami%20dari%20pengurus%20{{ urlencode($ukm->name) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-emerald-700 hover:text-emerald-900 font-bold hover:underline">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.995.545 1.761.79 2.796.791 3.181 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.77-5.768-5.778zm7.398 5.766c-.002 4.078-3.321 7.398-7.399 7.398-1.29 0-2.253-.327-3.266-.867l-3.623.95.967-3.535c-.604-1.054-.943-2.222-.943-3.946.002-4.078 3.322-7.399 7.4-7.399 4.078 0 7.398 3.322 7.399 7.4-1.935 0 0 0 0 0z"/></svg>
                                    <span>{{ $app->phone }}</span>
                                </a>
                                <div class="text-[11px] text-slate-500 truncate max-w-[180px]">{{ $app->email }}</div>
                            </td>

                            <!-- Academic -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $app->department ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $app->faculty ?? 'Fakultas' }} &bull; Smt {{ $app->semester ?? '-' }}</div>
                            </td>

                            <!-- Berkas & Division -->
                            <td class="py-4 px-4 max-w-xs space-y-1.5">
                                @if($app->division_preference)
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700">
                                        Pilihan: {{ $app->division_preference }}
                                    </span>
                                @endif

                                <div class="flex items-center gap-2 pt-0.5">
                                    @if($app->ktm_path)
                                        <a href="{{ $app->ktm_url }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 hover:underline">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>Lihat KTM</span>
                                        </a>
                                    @endif
                                    @if($app->cv_path)
                                        <a href="{{ $app->cv_url }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-700 hover:underline">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Unduh CV</span>
                                        </a>
                                    @endif
                                </div>

                                @if($app->reason)
                                    <p class="text-[10px] text-slate-500 line-clamp-1 italic" title="{{ $app->reason }}">
                                        "{{ $app->reason }}"
                                    </p>
                                @endif
                            </td>

                            <!-- Status Badge & Interview Detail -->
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                                    {{ $badge['label'] }}
                                </span>

                                @if($app->isInterview() && $app->interview_schedule)
                                    <div class="mt-1 text-[10px] text-indigo-900 font-semibold">
                                        Wawancara: {{ $app->interview_schedule->format('d M H:i') }}
                                        <span class="text-slate-400 block">{{ $app->interview_location }}</span>
                                    </div>
                                @endif

                                @if($app->notes)
                                    <div class="text-[10px] text-slate-500 mt-1 italic max-w-[150px] truncate" title="{{ $app->notes }}">
                                        Catatan: {{ $app->notes }}
                                    </div>
                                @endif
                            </td>

                            <!-- Action Buttons -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Jadwalkan Wawancara Button -->
                                    <button type="button" onclick="openInterviewModal({{ $app->id }}, '{{ addslashes($app->name) }}', '{{ $app->interview_schedule ? $app->interview_schedule->format('Y-m-d\TH:i') : '' }}', '{{ addslashes($app->interview_location ?? '') }}', '{{ addslashes($app->interview_notes ?? '') }}')"
                                            class="p-2 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition inline-flex items-center gap-1"
                                            title="Jadwalkan Wawancara">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Wawancara</span>
                                    </button>

                                    @if($app->status !== 'accepted')
                                        <!-- Terima Modal Trigger -->
                                        <button type="button" onclick="openAcceptModal({{ $app->id }}, '{{ addslashes($app->name) }}', '{{ addslashes($app->division_preference ?? '') }}')"
                                                class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center gap-1 shadow-xs"
                                                title="Terima Kandidat">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Lolos</span>
                                        </button>
                                    @endif

                                    @if($app->status !== 'rejected')
                                        <!-- Tolak Modal Trigger -->
                                        <button type="button" onclick="openRejectModal({{ $app->id }}, '{{ addslashes($app->name) }}')"
                                                class="p-1.5 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 font-bold text-xs transition"
                                                title="Tolak Pendaftaran">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    @endif

                                    <!-- Delete Button -->
                                    <form action="{{ route('mahasiswa.applicants.destroy', $app->id) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip pendaftar {{ addslashes($app->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Berkas">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 text-xs">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <span class="font-bold text-slate-700 block text-sm">Tidak ada calon anggota ditemukan</span>
                                <span class="text-[11px] text-slate-500 mt-1 block">Calon anggota yang mendaftar via web publik akan otomatis muncul di sini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applicants->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $applicants->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Pengaturan Oprec UKM -->
<div id="modal-settings" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-extrabold text-slate-900">Pengaturan Gelombang Rekrutmen</h3>
            <button type="button" onclick="document.getElementById('modal-settings').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('mahasiswa.applicants.settings.update') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <!-- Switch Buka/Tutup Pendaftaran -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div>
                    <strong class="text-xs font-bold text-slate-900 block">Status Pembukaan Pendaftaran</strong>
                    <span class="text-[11px] text-slate-500">Aktifkan untuk membuka pendaftaran di portal publik kampus.</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_recruitment_open" value="1" class="sr-only peer" {{ $ukm->is_recruitment_open ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>

            <!-- Judul Rekrutmen -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Judul / Tema Gelombang Rekrutmen <span class="text-rose-500">*</span></label>
                <input type="text" name="recruitment_title" value="{{ old('recruitment_title', $ukm->recruitment_title ?: 'Open Recruitment Anggota Baru UKM ' . $ukm->name) }}" required
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
            </div>

            <!-- Periode Pendaftaran -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tanggal Mulai Buka</label>
                    <input type="date" name="recruitment_start_date" value="{{ old('recruitment_start_date', $ukm->recruitment_start_date ? $ukm->recruitment_start_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Batas Akhir Pendaftaran</label>
                    <input type="date" name="recruitment_end_date" value="{{ old('recruitment_end_date', $ukm->recruitment_end_date ? $ukm->recruitment_end_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                </div>
            </div>

            <!-- Kontak PIC WhatsApp -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp Narahubung / PIC Panitia</label>
                <input type="text" name="recruitment_contact" value="{{ old('recruitment_contact', $ukm->recruitment_contact ?: $ukm->phone) }}" placeholder="Contoh: 081234567890"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">
                <span class="text-[11px] text-slate-400 mt-1 block">Nomor ini akan menjadi tombol chat langsung bagi calon pendaftar.</span>
            </div>

            <!-- Persyaratan Pendaftaran -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Ketentuan & Syarat Khusus UKM</label>
                <textarea name="recruitment_requirements" rows="4" placeholder="Tuliskan syarat pendaftaran per poin..."
                          class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs">{{ old('recruitment_requirements', $ukm->recruitment_requirements) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-settings').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Jadwalkan Wawancara -->
<div id="modal-interview" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative border border-slate-200">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Jadwalkan Wawancara / Audisi</h3>
        <p class="text-xs text-slate-500 mb-4">Atur waktu dan lokasi untuk calon anggota: <strong id="interview-applicant-name" class="text-slate-800"></strong>.</p>

        <form id="form-interview" action="" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="interview">

            <div>
                <label class="block font-bold text-slate-700 mb-1">Tanggal & Jam Wawancara <span class="text-rose-500">*</span></label>
                <input type="datetime-local" name="interview_schedule" id="interview-schedule-input" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 text-xs">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Tempat / Ruangan / Tautan Virtual Meeting <span class="text-rose-500">*</span></label>
                <input type="text" name="interview_location" id="interview-location-input" required placeholder="Contoh: Gedung PKM Lantai 2 / Google Meet: https://meet.google.com/..."
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 text-xs">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Instruksi / Catatan untuk Kandidat</label>
                <textarea name="interview_notes" id="interview-notes-input" rows="3" placeholder="Contoh: Harap membawa portofolio cetak dan mengenakan pakaian rapi berkerah..."
                          class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeInterviewModal()"
                        class="px-4 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition shadow-xs">
                    Simpan & Publikasikan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Terima Pendaftar -->
<div id="modal-accept" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-slate-200">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Terima Calon Anggota</h3>
        <p class="text-xs text-slate-500 mb-4">Konfirmasi kelolosan untuk <strong id="accept-applicant-name" class="text-slate-800"></strong>.</p>

        <form id="form-accept" action="" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="accepted">

            <div>
                <label class="block font-bold text-slate-700 mb-1">Catatan Kelolosan / Pengumuman</label>
                <textarea name="notes" rows="2" placeholder="Selamat! Anda dinyatakan lolos seleksi..."
                          class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 text-xs"></textarea>
            </div>

            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="add_to_structure" value="1" checked
                           class="rounded text-emerald-600 focus:ring-emerald-500 mt-0.5">
                    <div class="text-[11px] leading-relaxed text-emerald-950">
                        <strong class="block font-bold">Otomatis Masukkan ke Bagan Struktur Organisasi</strong>
                        Kandidat akan didaftarkan sebagai anggota kepengurusan periode aktif.
                    </div>
                </label>

                <div class="pt-2 border-t border-emerald-200/60">
                    <label class="block font-bold text-emerald-950 text-[11px] mb-1">Jabatan di Organisasi</label>
                    <input type="text" name="position" id="accept-position-input" placeholder="Contoh: Anggota Divisi Humas"
                           class="w-full px-2.5 py-1.5 rounded-lg border border-emerald-300 bg-white text-xs">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeAcceptModal()"
                        class="px-3.5 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-xs">
                    Konfirmasi Terima
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tolak Pendaftar -->
<div id="modal-reject" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-slate-200">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Tolak Pendaftaran</h3>
        <p class="text-xs text-slate-500 mb-4">Nyatakan tidak lolos untuk <strong id="reject-applicant-name" class="text-slate-800"></strong>.</p>

        <form id="form-reject" action="" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="rejected">

            <div>
                <label class="block font-bold text-slate-700 mb-1">Alasan Penolakan</label>
                <textarea name="notes" rows="3" required placeholder="Mohon maaf, kuota divisi telah penuh..."
                          class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeRejectModal()"
                        class="px-3.5 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold transition shadow-xs">
                    Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openInterviewModal(id, name, schedule, location, notes) {
        document.getElementById('interview-applicant-name').textContent = name;
        document.getElementById('interview-schedule-input').value = schedule || '';
        document.getElementById('interview-location-input').value = location || '';
        document.getElementById('interview-notes-input').value = notes || '';
        document.getElementById('form-interview').action = '/mahasiswa/applicants/' + id + '/status';
        document.getElementById('modal-interview').classList.remove('hidden');
    }

    function closeInterviewModal() {
        document.getElementById('modal-interview').classList.add('hidden');
    }

    function openAcceptModal(id, name, division) {
        document.getElementById('accept-applicant-name').textContent = name;
        document.getElementById('accept-position-input').value = division ? 'Anggota ' + division : 'Anggota Pengurus';
        document.getElementById('form-accept').action = '/mahasiswa/applicants/' + id + '/status';
        document.getElementById('modal-accept').classList.remove('hidden');
    }

    function closeAcceptModal() {
        document.getElementById('modal-accept').classList.add('hidden');
    }

    function openRejectModal(id, name) {
        document.getElementById('reject-applicant-name').textContent = name;
        document.getElementById('form-reject').action = '/mahasiswa/applicants/' + id + '/status';
        document.getElementById('modal-reject').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('modal-reject').classList.add('hidden');
    }
</script>
@endsection
