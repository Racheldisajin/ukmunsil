@extends('layouts.public')

@section('title', 'Cek Status Pendaftaran Calon Anggota UKM')

@section('content')
<div class="space-y-10 pb-20 max-w-4xl mx-auto px-4 sm:px-6 pt-10">

    <!-- Header Section -->
    <div class="text-center space-y-3">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            Pelacakan Status Transparan
        </span>
        <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight">
            Pantau Hasil Seleksi & Wawancara UKM
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto leading-relaxed">
            Masukkan Nomor Induk Mahasiswa (NIM) Anda untuk melihat progres peninjauan berkas, jadwal tes/wawancara, serta pengumuman kelulusan.
        </p>
    </div>

    <!-- Search Box -->
    <div class="bg-white rounded-3xl border-2 border-emerald-500/30 p-6 sm:p-8 shadow-md">
        <form action="{{ route('oprec.check-status') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative w-full">
                <input type="text" name="nim" value="{{ $nim }}" required placeholder="Ketikkan NIM Anda (Contoh: 220102030)..."
                       class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 text-xs sm:text-sm font-bold text-slate-900">
                <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
            </div>
            <button type="submit"
                    class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white font-bold text-xs sm:text-sm shadow-md transition shrink-0 flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Periksa Status</span>
            </button>
        </form>
    </div>

    <!-- Results Section -->
    @if($nim !== '')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">
                    Hasil Pencarian untuk NIM: <span class="text-emerald-800">{{ $nim }}</span>
                </h2>
                <span class="text-xs text-slate-500 font-medium">Ditemukan {{ $applications->count() }} Pendaftaran</span>
            </div>

            @forelse($applications as $app)
                @php
                    $badge = $app->getStatusBadgeDetails();
                @endphp
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">

                    <!-- Top Card Info -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-4">
                            <img src="{{ $app->ukm->logo_url }}" alt="{{ $app->ukm->name }}" class="w-14 h-14 rounded-2xl object-cover ring-2 ring-slate-100 shrink-0">
                            <div>
                                <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">{{ $app->ukm->category->name }}</span>
                                <h3 class="text-lg font-black text-slate-900">{{ $app->ukm->name }}</h3>
                                <p class="text-xs text-slate-500">Mendaftar pada: {{ $app->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>

                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                            {{ $badge['label'] }}
                        </span>
                    </div>

                    <!-- Detail Data Pendaftar -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Nama Lengkap</span>
                            <span class="font-bold text-slate-900">{{ $app->name }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Jurusan / Fakultas</span>
                            <span class="font-bold text-slate-900">{{ $app->department ?? '-' }} ({{ $app->faculty ?? '-' }})</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Pilihan Divisi</span>
                            <span class="font-bold text-emerald-700">{{ $app->division_preference ?? 'Umum' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Kontak WA</span>
                            <span class="font-bold text-slate-900">{{ $app->phone }}</span>
                        </div>
                    </div>

                    <!-- Interview / Schedule Highlight (If in interview status) -->
                    @if($app->isInterview())
                        <div class="p-5 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-950 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-ping"></span>
                                <h4 class="font-extrabold text-sm text-indigo-900">Jadwal Wawancara / Audisi Anda Telah Ditetapkan!</h4>
                            </div>

                            <p class="text-xs text-indigo-900/90 leading-relaxed">
                                Selamat! Berkas pendaftaran Anda telah ditinjau dan dinyatakan memenuhi kualifikasi awal. Anda diundang untuk mengikuti sesi wawancara/audisi dengan rincian berikut:
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-1">
                                <div class="p-3 bg-white/80 backdrop-blur-xs rounded-xl border border-indigo-100">
                                    <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-wider block">Waktu Pelaksanaan:</span>
                                    <strong class="text-sm font-black text-slate-900">
                                        {{ $app->interview_schedule ? $app->interview_schedule->translatedFormat('l, d F Y - H:i') . ' WIB' : 'Akan dihubungi via WhatsApp' }}
                                    </strong>
                                </div>

                                <div class="p-3 bg-white/80 backdrop-blur-xs rounded-xl border border-indigo-100">
                                    <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-wider block">Lokasi / Ruang / Link:</span>
                                    <strong class="text-sm font-black text-slate-900">
                                        {{ $app->interview_location ?: 'Gedung PKM / Ruang UKM Terkait' }}
                                    </strong>
                                </div>
                            </div>

                            @if($app->interview_notes)
                                <div class="text-xs p-3 bg-white/60 rounded-xl text-indigo-900">
                                    <strong>Instruksi Tambahan dari Panitia:</strong>
                                    <p class="italic mt-0.5">"{{ $app->interview_notes }}"</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Accepted Highlight -->
                    @if($app->isAccepted())
                        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 space-y-2">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h4 class="font-extrabold text-sm text-emerald-900">Selamat! Anda Dinyatakan Lolos Seleksi Anggota Baru</h4>
                            </div>
                            <p class="text-xs text-emerald-900/90 leading-relaxed">
                                Selamat bergabung menjadi keluarga besar <strong>{{ $app->ukm->name }}</strong>. Harap nantikan pengarahan perdana atau hubungi narahubung UKM untuk jadwal pelantikan dan diklat anggota baru.
                            </p>
                            @if($app->notes)
                                <div class="text-xs p-3 bg-white/60 rounded-xl text-emerald-900 mt-2">
                                    <strong>Catatan Kepengurusan:</strong>
                                    <p class="italic mt-0.5">"{{ $app->notes }}"</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Rejected Highlight -->
                    @if($app->isRejected())
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-700 space-y-2">
                            <h4 class="font-bold text-xs text-slate-900">Hasil Peninjauan Berkas</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Terima kasih atas partisipasi dan minat Anda untuk bergabung di {{ $app->ukm->name }}. Berdasarkan pertimbangan kuota dan tahapan seleksi, saat ini Anda belum dapat lolos ke tahapan berikutnya. Tetap semangat dalam berkarya dan mengembangkan potensi di kesempatan berikutnya!
                            </p>
                            @if($app->notes)
                                <div class="text-xs p-3 bg-white rounded-xl border border-slate-200 text-slate-700">
                                    <strong>Catatan Evaluasi:</strong>
                                    <p class="italic mt-0.5">"{{ $app->notes }}"</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Pending Highlight -->
                    @if($app->isPending())
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-950 text-xs space-y-1">
                            <strong class="font-bold block">Status: Sedang Dalam Proses Peninjauan Berkas</strong>
                            <p class="text-amber-900/80">
                                Berkas formulir pendaftaran Anda telah diterima di sistem dan sedang dalam antrean evaluasi oleh tim seleksi pengurus {{ $app->ukm->name }}. Jadwal wawancara akan diperbarui di halaman ini segera setelah verifikasi selesai.
                            </p>
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-3xl border border-slate-200 p-8 space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Tidak Ditemukan Riwayat Pendaftaran</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">
                        Tidak ada riwayat pendaftaran calon anggota dengan NIM <strong>{{ $nim }}</strong>. Pastikan NIM yang Anda masukkan sudah sesuai.
                    </p>
                    <a href="{{ route('oprec.index') }}" class="inline-block mt-2 px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition">
                        Lihat Daftar Oprec yang Sedang Dibuka
                    </a>
                </div>
            @endforelse
        </div>
    @endif

</div>
@endsection

