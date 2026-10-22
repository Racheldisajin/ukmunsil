@extends('layouts.dashboard')

@section('title', 'Pendaftar Calon Anggota UKM')
@section('header_title', 'Seleksi & Pendaftar Anggota Baru')

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    Open Recruitment
                </span>
                <span class="text-xs text-slate-500 font-medium">
                    UKM: <strong class="text-slate-800">{{ $ukm->name }}</strong>
                </span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Pendaftar Calon Anggota Baru</h2>
            <p class="text-xs text-slate-500 mt-1">
                Kelola berkas pendaftaran calon anggota baru yang mendaftar melalui portal publik UKM.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <a href="{{ route('mahasiswa.applicants.export', ['status' => request('status'), 'q' => request('q')]) }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Unduh Data (CSV / Excel)</span>
            </a>
            <a href="{{ route('ukm.show', $ukm->slug) }}" target="_blank"
               class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat Form Publik</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Metric Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('mahasiswa.applicants.index') }}"
           class="p-5 rounded-3xl bg-white border {{ !request('status') ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:border-emerald-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Total Pendaftar</span>
            <div class="text-2xl font-black text-slate-900">{{ $stats['total'] }}</div>
            <span class="text-[11px] text-slate-500">Semua riwayat pendaftaran</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'pending']) }}"
           class="p-5 rounded-3xl bg-white border {{ request('status') === 'pending' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:border-amber-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 block mb-1">Menunggu Seleksi</span>
            <div class="text-2xl font-black text-amber-600">{{ $stats['pending'] }}</div>
            <span class="text-[11px] text-slate-500">Perlu ditinjau pengurus</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'accepted']) }}"
           class="p-5 rounded-3xl bg-white border {{ request('status') === 'accepted' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:border-emerald-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 block mb-1">Diterima Lolos</span>
            <div class="text-2xl font-black text-emerald-700">{{ $stats['accepted'] }}</div>
            <span class="text-[11px] text-slate-500">Kader resmi baru</span>
        </a>

        <a href="{{ route('mahasiswa.applicants.index', ['status' => 'rejected']) }}"
           class="p-5 rounded-3xl bg-white border {{ request('status') === 'rejected' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:border-rose-300 transition block">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-600 block mb-1">Tidak Lolos / Ditolak</span>
            <div class="text-2xl font-black text-rose-600">{{ $stats['rejected'] }}</div>
            <span class="text-[11px] text-slate-500">Belum memenuhi syarat</span>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto w-full md:w-auto text-xs font-bold no-scrollbar">
            <a href="{{ route('mahasiswa.applicants.index') }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ !request('status') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua ({{ $stats['total'] }})
            </a>
            <a href="{{ route('mahasiswa.applicants.index', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-xl transition shrink-0 {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950 font-black' : 'text-slate-600 hover:bg-slate-100' }}">
                Pending ({{ $stats['pending'] }})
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
                        <th class="py-4 px-4">Pilihan Divisi & Motivasi</th>
                        <th class="py-4 px-4">Status Seleksi</th>
                        <th class="py-4 px-6 text-right">Aksi & Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applicants as $app)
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
                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-emerald-700 hover:text-emerald-900 font-bold hover:underline">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.995.545 1.761.79 2.796.791 3.181 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.77-5.768-5.778zm7.398 5.766c-.002 4.078-3.321 7.398-7.399 7.398-1.29 0-2.253-.327-3.266-.867l-3.623.95.967-3.535c-.604-1.054-.943-2.222-.943-3.946.002-4.078 3.322-7.399 7.4-7.399 4.078 0 7.398 3.322 7.399 7.4-1.935 0 0 0 0 0z"/></svg>
                                    <span>{{ $app->phone }}</span>
                                </a>
                                <div class="text-[11px] text-slate-500 truncate max-w-[180px]">{{ $app->email }}</div>
                            </td>

                            <!-- Academic -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $app->department ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $app->faculty ?? 'Fakultas' }} &bull; Semester {{ $app->semester ?? '-' }}</div>
                            </td>

                            <!-- Division & Reason -->
                            <td class="py-4 px-4 max-w-xs">
                                @if($app->division_preference)
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 mb-1">
                                        Minat: {{ $app->division_preference }}
                                    </span>
                                @endif
                                <p class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed italic" title="{{ $app->reason }}">
                                    "{{ $app->reason ?? 'Tidak mencantumkan alasan khusus.' }}"
                                </p>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-4 px-4">
                                @if($app->status === 'accepted')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Diterima Lolos</span>
                                    </span>
                                @elseif($app->status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Tidak Lolos</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        <span>Menunggu Seleksi</span>
                                    </span>
                                @endif

                                @if($app->notes)
                                    <div class="text-[10px] text-slate-500 mt-1 italic max-w-[150px] truncate" title="{{ $app->notes }}">
                                        Catatan: {{ $app->notes }}
                                    </div>
                                @endif
                            </td>

                            <!-- Action Buttons -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($app->status !== 'accepted')
                                        <!-- Terima Modal Trigger -->
                                        <button type="button" onclick="openAcceptModal({{ $app->id }}, '{{ addslashes($app->name) }}', '{{ addslashes($app->division_preference ?? '') }}')"
                                                class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center gap-1 shadow-xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Terima</span>
                                        </button>
                                    @endif

                                    @if($app->status !== 'rejected')
                                        <!-- Tolak Modal Trigger -->
                                        <button type="button" onclick="openRejectModal({{ $app->id }}, '{{ addslashes($app->name) }}')"
                                                class="px-2.5 py-1.5 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 font-bold text-xs transition inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Tolak</span>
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
                <textarea name="notes" rows="2" placeholder="Selamat! Anda dinyatakan lolos seleksi berkas..."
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
