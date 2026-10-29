@extends('layouts.app')

@section('title', 'Masuk Portal UKM - Universitas Siliwangi')

@section('body')
<div class="min-h-screen bg-slate-100/90 flex items-center justify-center py-4 sm:py-10 px-3 sm:px-6 lg:px-8 relative overflow-hidden selection:bg-emerald-600 selection:text-white">

    <!-- Ambient Subtle Background Glows -->
    <div class="absolute -top-40 -right-40 w-72 sm:w-[32rem] h-72 sm:h-[32rem] bg-emerald-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-72 sm:w-[32rem] h-72 sm:h-[32rem] bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(#05683908_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>

    <!-- MAIN DUAL-PANEL AUTH CONTAINER (FULLY RESPONSIVE) -->
    <div class="relative w-full max-w-5xl bg-white rounded-2xl sm:rounded-3xl shadow-xl sm:shadow-2xl shadow-slate-300/70 border border-slate-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12 z-10 transition-all my-auto">

        <!-- ========================================================================= -->
        <!-- LEFT PANEL: CAMPUS SHOWCASE & INSTITUTIONAL IDENTITY                      -->
        <!-- ========================================================================= -->
        <div class="relative lg:col-span-5 bg-gradient-to-br from-emerald-800 via-teal-850 to-emerald-900 p-5 sm:p-8 lg:p-10 flex flex-col justify-between text-white overflow-hidden">
            
            <!-- Campus Photography Background Overlay with Subtle Zoom -->
            <img src="{{ asset('images/hero/hero-1.jpg') }}" alt="Kampus Universitas Siliwangi" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-30 scale-105 filter saturate-150 transition-transform duration-1000">

            <!-- Decorative Ambient Radial Glow -->
            <div class="absolute -top-24 -left-24 w-60 sm:w-72 h-60 sm:h-72 bg-emerald-400/25 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-60 sm:w-72 h-60 sm:h-72 bg-amber-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <!-- Top Header & University Crest -->
            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="group block shrink-0">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-1.5 sm:p-2 flex items-center justify-center shadow-lg group-hover:scale-105 transition">
                            <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" class="w-full h-full object-contain filter drop-shadow">
                        </div>
                    </a>
                    <div class="min-w-0">
                        <h2 class="text-xs sm:text-sm font-extrabold tracking-tight text-white truncate">Universitas Siliwangi</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-300 truncate">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
                            Biro Kemahasiswaan & Alumni
                        </span>
                    </div>
                </div>

                <div class="mt-4 sm:mt-8 lg:mt-12">
                    <span class="inline-block px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[10px] sm:text-[11px] font-bold text-amber-300 uppercase tracking-wider mb-2 sm:mb-3">
                        Portal Profiling 33 UKM
                    </span>
                    <h3 class="text-lg sm:text-2xl lg:text-3xl font-extrabold text-white leading-tight">
                        Wadah Eksplorasi, Karakter & Prestasi Mahasiswa
                    </h3>
                    <p class="mt-2 sm:mt-3 text-xs sm:text-sm text-emerald-100/85 leading-relaxed font-normal hidden sm:block">
                        Akses resmi bagi Pengurus Ormawa, Dosen Pembina, dan Administrator untuk verifikasi data, pelaporan kegiatan, serta akreditasi unit kegiatan mahasiswa.
                    </p>
                </div>
            </div>

            <!-- Bottom Showcase: Stats & Trust Badge (Visible on tablet & desktop, compact on mobile) -->
            <div class="relative z-10 mt-4 sm:mt-8 space-y-3 sm:space-y-4">
                <!-- 3-Column Highlights -->
                <div class="grid grid-cols-3 gap-1.5 sm:gap-2 p-2 sm:p-3.5 rounded-xl sm:rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-inner">
                    <div class="text-center">
                        <span class="block text-base sm:text-xl font-extrabold text-amber-300">33</span>
                        <span class="text-[9px] sm:text-[10px] text-emerald-100 uppercase tracking-wider font-semibold">UKM Aktif</span>
                    </div>
                    <div class="text-center border-x border-white/15">
                        <span class="block text-base sm:text-xl font-extrabold text-amber-300">5</span>
                        <span class="text-[9px] sm:text-[10px] text-emerald-100 uppercase tracking-wider font-semibold">Bidang</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-base sm:text-xl font-extrabold text-amber-300">100%</span>
                        <span class="text-[9px] sm:text-[10px] text-emerald-100 uppercase tracking-wider font-semibold">Digital</span>
                    </div>
                </div>

                <!-- Footer Tagline -->
                <div class="hidden sm:flex items-center justify-between text-[11px] text-emerald-200/80 px-1 pt-1">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.351-.166-2.001A11.954 11.954 0 0110 1.944z" clip-rule="evenodd"/></svg>
                        Terenkripsi SSL 256-Bit
                    </span>
                    <span>UPT TIK UNSIL</span>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- RIGHT PANEL: INTERACTIVE LOGIN FORM & ROLE SELECTOR                       -->
        <!-- ========================================================================= -->
        <div class="lg:col-span-7 p-4 sm:p-8 lg:p-10 flex flex-col justify-between bg-white relative">

            <!-- Top Action Row -->
            <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <span class="text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider">Otentikasi Akun</span>
                </div>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-emerald-800 transition flex items-center gap-1.5 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Beranda Publik</span>
                </a>
            </div>

            <!-- Login Content Area -->
            <div class="my-auto py-3 sm:py-4">
                <div>
                    <h1 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Datang Kembali
                    </h1>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500">
                        Pilih peran Anda atau masukkan kredensial akun kampus untuk masuk ke dashboard.
                    </p>
                </div>

                <!-- Interactive Role Switcher Tabs (Fills sample data instantly) -->
                <div class="mt-4 sm:mt-5">
                    <label class="block text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5 sm:mb-2">
                        Pilih Peran Pengguna:
                    </label>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-1 p-1 bg-slate-100 rounded-xl sm:rounded-2xl border border-slate-200">
                        <button type="button" id="tab-mahasiswa" onclick="selectRole('mahasiswa', 'mahasiswa@ukm.ac.id')"
                                class="role-tab active py-1.5 px-1 rounded-lg text-[10px] font-bold transition flex flex-col items-center justify-center bg-white text-emerald-900 shadow-xs border border-emerald-500/20">
                            <span></span>
                            <span class="truncate">Mahasiswa</span>
                        </button>
                        <button type="button" id="tab-pembina" onclick="selectRole('pembina', 'dosen@ukm.ac.id')"
                                class="role-tab py-1.5 px-1 rounded-lg text-[10px] font-semibold transition flex flex-col items-center justify-center text-slate-600 hover:text-slate-900">
                            <span></span>
                            <span class="truncate">Pembina</span>
                        </button>
                        <button type="button" id="tab-operator" onclick="selectRole('operator', 'operator@ukm.ac.id')"
                                class="role-tab py-1.5 px-1 rounded-lg text-[10px] font-semibold transition flex flex-col items-center justify-center text-slate-600 hover:text-slate-900">
                            <span></span>
                            <span class="truncate">Operator</span>
                        </button>
                        <button type="button" id="tab-bendahara" onclick="selectRole('bendahara', 'bendahara@ukm.ac.id')"
                                class="role-tab py-1.5 px-1 rounded-lg text-[10px] font-semibold transition flex flex-col items-center justify-center text-slate-600 hover:text-slate-900">
                            <span></span>
                            <span class="truncate">Bendahara</span>
                        </button>
                        <button type="button" id="tab-katim" onclick="selectRole('katim', 'katim@ukm.ac.id')"
                                class="role-tab py-1.5 px-1 rounded-lg text-[10px] font-semibold transition flex flex-col items-center justify-center text-slate-600 hover:text-slate-900">
                            <span></span>
                            <span class="truncate">Ketua Tim Mahasiswa</span>
                        </button>
                        <button type="button" id="tab-wr3" onclick="selectRole('wr3', 'wr3@ukm.ac.id')"
                                class="role-tab py-1.5 px-1 rounded-lg text-[10px] font-semibold transition flex flex-col items-center justify-center text-slate-600 hover:text-slate-900">
                            <span></span>
                            <span class="truncate">Warek 3</span>
                        </button>
                    </div>
                </div>

                <!-- Native Login Form -->
                <form class="mt-4 sm:mt-5 space-y-3.5 sm:space-y-4" action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 sm:mb-1.5">
                            Alamat Email Kampus
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 sm:pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                            </div>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   value="{{ old('email', 'mahasiswa@ukm.ac.id') }}"
                                   placeholder="nama@ukm.ac.id atau nama@unsil.ac.id"
                                   class="appearance-none block w-full pl-9 sm:pl-10 pr-3 sm:pr-4 py-2 sm:py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 focus:bg-white text-xs sm:text-sm transition">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-1 sm:mb-1.5">
                            <label for="password" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Kata Sandi
                            </label>
                            <a href="javascript:void(0)" onclick="alert('Untuk bantuan reset kata sandi, silakan hubungi Administrator Kemahasiswaan.')" class="text-[11px] sm:text-xs font-semibold text-emerald-700 hover:text-emerald-800 transition">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 sm:pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   value="password"
                                   placeholder="••••••••"
                                   class="appearance-none block w-full pl-9 sm:pl-10 pr-10 sm:pr-11 py-2 sm:py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-700 focus:bg-white text-xs sm:text-sm transition">
                            <button type="button"
                                    onclick="togglePasswordVisibility()"
                                    class="absolute inset-y-0 right-0 pr-3 sm:pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition"
                                    title="Lihat kata sandi">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Hint -->
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                            <span class="text-[11px] sm:text-xs">Ingat saya di perangkat ini</span>
                        </label>
                        <span class="text-slate-400 text-[10px] sm:text-[11px]">Sesi aktif 30 hari</span>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1 sm:pt-2">
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-2.5 sm:py-3 px-4 rounded-xl text-white text-xs sm:text-sm font-bold bg-gradient-to-r from-emerald-700 via-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 shadow-md shadow-emerald-900/20 hover:shadow-lg transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-700">
                            <span>Masuk ke Akun Portal</span>
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

                <!-- 1-Click Fast Direct Sandbox Access (All 6 Roles) - Clean White Theme -->
                <div class="mt-4 sm:mt-5 pt-3 sm:pt-4 border-t border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Akses Cepat Demo Peran:
                        </span>
                        <a href="{{ route('roles.index') }}" class="text-[10px] sm:text-[11px] text-emerald-700 hover:text-emerald-900 font-bold hover:underline flex items-center gap-1">
                            <span>Buka Rekapan Halaman Peran</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                        <!-- Quick Mahasiswa -->
                        <a href="{{ route('quick-login', 'mahasiswa') }}"
                           class="p-2 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 transition text-center group shadow-2xs">
                            <span class="block text-[11px] font-bold text-slate-800 group-hover:text-emerald-900">Mahasiswa</span>
                            <span class="text-[9px] text-slate-500 group-hover:text-emerald-700 truncate block">Pengurus UKM (RAB/LPJ)</span>
                        </a>

                        <!-- Quick Pembina -->
                        <a href="{{ route('quick-login', 'dosen') }}"
                           class="p-2 rounded-xl bg-white hover:bg-amber-50 border border-slate-200 hover:border-amber-300 transition text-center group shadow-2xs">
                            <span class="block text-[11px] font-bold text-slate-800 group-hover:text-amber-900">Pembina UKM</span>
                            <span class="text-[9px] text-slate-500 group-hover:text-amber-700 truncate block">Persetujuan Tahap 1</span>
                        </a>

                        <!-- Quick Operator -->
                        <a href="{{ route('quick-login', 'operator') }}"
                           class="p-2 rounded-xl bg-white hover:bg-teal-50 border border-slate-200 hover:border-teal-300 transition text-center group shadow-2xs">
                            <span class="block text-[11px] font-bold text-slate-800 group-hover:text-teal-900">Operator Kemhs</span>
                            <span class="text-[9px] text-slate-500 group-hover:text-teal-700 truncate block">Persetujuan & Realisasi</span>
                        </a>

                        <!-- Quick Bendahara Univ -->
                        <a href="{{ route('quick-login', 'bendahara') }}"
                           class="p-2 rounded-xl bg-white hover:bg-blue-50 border border-slate-200 hover:border-blue-300 transition text-center group shadow-2xs">
                            <span class="block text-[11px] font-bold text-slate-800 group-hover:text-blue-900">Bendahara Univ</span>
                            <span class="text-[9px] text-slate-500 group-hover:text-blue-700 truncate block">Audit Dana & LPJ</span>
                        </a>

                        <!-- Quick Katim -->
                        <a href="{{ route('quick-login', 'katim') }}"
                           class="p-2 rounded-xl bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 transition text-center group shadow-2xs">
                            <span class="block text-[11px] font-bold text-slate-800 group-hover:text-indigo-900">Ketua Tim Kemahasiswaan</span>
                            <span class="text-[9px] text-slate-500 group-hover:text-indigo-700 truncate block">Monitoring Eksekutif</span>
                        </a>

                        <!-- Quick WR 3 -->
                        <a href="{{ route('quick-login', 'wr3') }}"
                           class="p-2 rounded-xl bg-white hover:bg-purple-50 border border-slate-200 hover:border-purple-300 transition text-center group shadow-2xs">
                            <span class="block text-[11px] font-bold text-slate-800 group-hover:text-purple-900">Wakil Rektor 3</span>
                            <span class="text-[9px] text-slate-500 group-hover:text-purple-700 truncate block">Pengesahan Akhir Tahun</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright & Helpdesk -->
            <div class="pt-3 sm:pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-[10px] sm:text-[11px] text-slate-400 gap-1 sm:gap-0 text-center sm:text-left">
                <span>&copy; {{ date('Y') }} Universitas Siliwangi</span>
                <span>Bantuan: <a href="mailto:tik@unsil.ac.id" class="text-emerald-700 hover:underline">tik@unsil.ac.id</a></span>
            </div>
        </div>

    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }
    }

    function selectRole(role, email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';

        const tabs = ['mahasiswa', 'pembina', 'operator', 'bendahara', 'katim', 'wr3'];
        tabs.forEach(function(r) {
            const tabBtn = document.getElementById('tab-' + r);
            if (tabBtn) {
                if (r === role) {
                    tabBtn.className = 'role-tab active py-1.5 px-1 rounded-lg text-[10px] font-bold transition flex flex-col items-center justify-center bg-white text-emerald-900 shadow-xs border border-emerald-500/20';
                } else {
                    tabBtn.className = 'role-tab py-1.5 px-1 rounded-lg text-[10px] font-semibold transition flex flex-col items-center justify-center text-slate-600 hover:text-slate-900';
                }
            }
        });
    }
</script>
@endsection
