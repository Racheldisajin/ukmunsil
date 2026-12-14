@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.public')

@section('title', 'Verifikasi Surat Izin Kegiatan (SIK) - Universitas Siliwangi')

@section('content')
<div class="{{ auth()->check() ? 'space-y-6' : 'py-12 space-y-12 bg-slate-50/50' }}">
    <div class="{{ auth()->check() ? 'space-y-6' : 'max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10' }}">

        @if(auth()->check())
            <!-- Dashboard Header (Akun Mahasiswa / Sivitas Akademika) -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                Layanan Resmi Biro Kemahasiswaan
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                Validasi Keabsahan Surat
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Verifikasi Surat Izin Kegiatan (SIK)
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                            Pengecekan dan validasi keaslian Surat Izin Kegiatan ormawa dan UKM internal maupun eksternal di lingkungan Universitas Siliwangi.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        @if(auth()->user()->isMahasiswa())
                            <a href="{{ route('mahasiswa.permits.index') }}"
                               class="px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-2xs transition inline-flex items-center gap-2 whitespace-nowrap">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Daftar SIK Saya</span>
                            </a>
                            <a href="{{ route('mahasiswa.permits.create', ['type' => 'internal']) }}"
                               class="px-4 py-2.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm shadow-emerald-700/20 transition inline-flex items-center gap-2 whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Ajukan SIK Baru</span>
                            </a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.permits.index') }}"
                               class="px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-2xs transition inline-flex items-center gap-2 whitespace-nowrap">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Daftar SIK Kemahasiswaan</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <!-- Hero Header (Tampilan Publik Tamu) -->
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 border border-emerald-300 text-xs font-bold">
                    <span>Layanan Resmi Biro Kemahasiswaan</span>
                </span>
                <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight">Verifikasi Surat Izin Kegiatan (SIK)</h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Portal validasi publik untuk memastikan keaslian Surat Izin Kegiatan ormawa dan UKM internal maupun eksternal di lingkungan Universitas Siliwangi.
                </p>
            </div>
        @endif

        <!-- Verification Search Box -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <form action="{{ route('sik.verify') }}" method="GET" class="space-y-3">
                <label for="sik-search" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Masukkan Nomor Registrasi SIK atau Nama Kegiatan
                </label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" id="sik-search" name="q" value="{{ $search }}"
                               placeholder="Contoh: SIK/KM-UNSIL/2026/XI/001 atau nama agenda"
                               required
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-2xl text-xs sm:text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                    </div>
                    <button type="submit"
                            class="px-6 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm shadow-md shadow-emerald-700/20 transition flex items-center justify-center gap-2 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Cek Validasi</span>
                    </button>
                    @if($searched)
                        <a href="{{ route('sik.verify') }}"
                           class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition flex items-center justify-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
                <p class="text-[11px] text-slate-400">
                    Gunakan nomor registrasi lengkap yang tertera pada lembar surat izin atau pindai kode QR pada dokumen fisik.
                </p>
            </form>
        </div>

        <!-- Verification Results -->
        @if($searched)
            @if($permit)
                <!-- Verified Card -->
                <div class="bg-white rounded-3xl border-2 border-emerald-500 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold text-2xl shadow-xs shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-900 border border-emerald-300 uppercase tracking-wider">
                                    Dokumen Terverifikasi & Sah
                                </span>
                                <h2 class="text-base sm:text-lg font-black text-slate-900 mt-1 font-mono">
                                    {{ $permit->permit_number }}
                                </h2>
                            </div>
                        </div>

                        <div class="text-left sm:text-right text-xs">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $permit->isExternal() ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                                {{ $permit->isExternal() ? 'SIK Eksternal (Luar Kampus)' : 'SIK Internal Kampus' }}
                            </span>
                        </div>
                    </div>

                    <!-- Event Information -->
                    <div class="space-y-4">
                        <div>
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block">Nama Agenda / Kegiatan</span>
                            <h3 class="text-lg font-black text-slate-900 mt-0.5">{{ $permit->title }}</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 pt-2">
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Penyelenggara / Ormawa</span>
                                <p class="text-xs font-bold text-slate-900">{{ $permit->organizer_display }}</p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Lokasi Pelaksanaan</span>
                                <p class="text-xs font-bold text-slate-900">{{ $permit->location }}</p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Jadwal Tanggal</span>
                                <p class="text-xs font-bold text-slate-900">
                                    {{ $permit->start_date ? $permit->start_date->translatedFormat('d M Y') : '-' }}
                                    @if($permit->end_date && $permit->end_date->ne($permit->start_date))
                                        &minus; {{ $permit->end_date->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Waktu Acara</span>
                                <p class="text-xs font-bold text-slate-900">{{ $permit->start_time ?: '08:00' }} &minus; {{ $permit->end_time ?: 'Selesai' }} WIB</p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Penanggung Jawab</span>
                                <p class="text-xs font-bold text-slate-900">{{ $permit->person_in_charge_name }}</p>
                                <p class="text-[10px] font-mono text-slate-500">NIM: {{ $permit->person_in_charge_nim ?: '-' }}</p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Tanggal Penerbitan</span>
                                <p class="text-xs font-bold text-slate-900">{{ $permit->approved_at ? $permit->approved_at->translatedFormat('d F Y') : '-' }}</p>
                                <p class="text-[10px] text-emerald-700 font-semibold">Biro Kemahasiswaan Unsil</p>
                            </div>
                        </div>

                        @if($permit->description)
                            <div class="pt-2">
                                <span class="text-[11px] font-bold text-slate-500 block">Ringkasan Kegiatan:</span>
                                <p class="text-xs text-slate-700 leading-relaxed mt-0.5">{{ $permit->description }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Institutional Validation Footer -->
                    <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2 text-emerald-900 font-semibold">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Surat ini adalah dokumen sah yang diterbitkan melalui Sistem Informasi Ormawa Universitas Siliwangi.</span>
                        </div>
                    </div>
                </div>
            @else
                <!-- Not Found Box -->
                <div class="bg-white rounded-3xl border border-rose-200 p-6 sm:p-8 text-center space-y-3 shadow-xs">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 mx-auto flex items-center justify-center font-bold text-xl">
                        !
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Nomor Registrasi SIK Tidak Ditemukan</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Tidak ditemukan surat izin kegiatan yang sah dengan kata kunci "<strong>{{ $search }}</strong>". Pastikan nomor registrasi telah diketik dengan benar atau surat belum disetujui oleh Kemahasiswaan.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('sik.verify') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            <span>Reset Pencarian</span>
                        </a>
                    </div>
                </div>
            @endif
        @endif

        <!-- Recent Approved Activities Section -->
        @if($recentApprovedPermits->isNotEmpty())
            <div class="space-y-4 pt-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Kegiatan Ormawa Berizin Terkini</h2>
                        <p class="text-xs text-slate-500">Daftar agenda kegiatan ormawa resmi yang telah mengantongi izin dari Biro Kemahasiswaan.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($recentApprovedPermits as $recent)
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs hover:shadow-xs transition space-y-3 flex flex-col justify-between">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $recent->isExternal() ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                                        {{ $recent->isExternal() ? 'Eksternal' : 'Internal' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $recent->approved_at ? $recent->approved_at->translatedFormat('d M Y') : '' }}</span>
                                </div>
                                <h4 class="text-xs font-bold text-slate-900 line-clamp-2">{{ $recent->title }}</h4>
                                <p class="text-[11px] text-slate-500">{{ $recent->organizer_display }}</p>
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500 truncate mr-2">{{ $recent->location }}</span>
                                <a href="{{ route('sik.verify', ['q' => $recent->permit_number]) }}"
                                   class="text-emerald-700 hover:text-emerald-900 font-bold shrink-0">
                                    Verifikasi &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
