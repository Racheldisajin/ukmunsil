@extends('layouts.app')

@section('title', 'Masuk Portal UKM - Universitas Siliwangi')

@section('body')
<div class="min-h-screen bg-[#f4f7f5] flex items-center justify-center py-4 sm:py-10 px-3 sm:px-6 lg:px-8 relative overflow-hidden selection:bg-emerald-700 selection:text-white">

    <!-- MAIN DUAL-PANEL AUTH CONTAINER -->
    <div class="relative w-full max-w-5xl bg-white rounded-2xl sm:rounded-3xl shadow-xl shadow-emerald-950/10 border border-slate-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12 z-10 my-auto">

        <!-- LEFT PANEL: CAMPUS SHOWCASE & INSTITUTIONAL IDENTITY -->
        <div class="relative lg:col-span-5 bg-gradient-to-br from-[#022614] via-[#033c20] to-[#056839] p-5 sm:p-8 lg:p-10 flex flex-col justify-between text-white overflow-hidden">
            <img src="{{ asset('images/hero/hero-1.jpg') }}" alt="Kampus Universitas Siliwangi" width="900" height="1200" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-25">

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="group block shrink-0">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white/10 border border-white/20 p-1.5 sm:p-2 flex items-center justify-center shadow-lg group-hover:scale-105 transition">
                            <img src="{{ asset('images/logo-unsil.png') }}" alt="Universitas Siliwangi" width="40" height="40" class="w-full h-full object-contain">
                        </div>
                    </a>
                    <div class="min-w-0">
                        <h2 class="text-xs sm:text-sm font-extrabold tracking-tight text-white truncate">Universitas Siliwangi</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-200 truncate">
                            Biro Kemahasiswaan &amp; Alumni
                        </span>
                    </div>
                </div>

                <div class="mt-5 sm:mt-8 lg:mt-12">
                    <p class="text-[11px] sm:text-xs font-bold text-amber-300 uppercase tracking-wider mb-2">
                        Portal Profiling 33 UKM
                    </p>
                    <h3 class="text-lg sm:text-2xl lg:text-[1.75rem] font-extrabold text-white leading-tight">
                        Wadah Eksplorasi, Karakter &amp; Prestasi Mahasiswa
                    </h3>
                    <p class="mt-2.5 sm:mt-3 text-xs sm:text-sm text-emerald-100/85 leading-relaxed font-normal hidden sm:block">
                        Akses resmi bagi Pengurus Ormawa, Dosen Pembimbing, dan Administrator untuk verifikasi data, pengajuan SIK, serta pelaporan dana kegiatan.
                    </p>
                </div>
            </div>

            <!-- Bottom Showcase -->
            <div class="relative z-10 mt-5 sm:mt-8 space-y-3 sm:space-y-4">
                <div class="grid grid-cols-3 gap-2 p-3 sm:p-4 rounded-2xl bg-white/10 border border-white/15">
                    <div class="text-center">
                        <span class="block text-base sm:text-xl font-extrabold text-amber-300 tabular-nums-kpi">33</span>
                        <span class="text-[10px] text-emerald-100 uppercase tracking-wider font-semibold">Unit UKM</span>
                    </div>
                    <div class="text-center border-x border-white/15">
                        <span class="block text-base sm:text-xl font-extrabold text-amber-300 tabular-nums-kpi">7</span>
                        <span class="text-[10px] text-emerald-100 uppercase tracking-wider font-semibold">Kategori</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-base sm:text-xl font-extrabold text-amber-300">Terpadu</span>
                        <span class="text-[10px] text-emerald-100 uppercase tracking-wider font-semibold">SIK &amp; LPJ</span>
                    </div>
                </div>

                <div class="hidden sm:flex items-center justify-between text-[11px] text-emerald-200/85 px-1 pt-1">
                    <span>Portal Tata Kelola Ormawa</span>
                    <span>UPT TIK UNSIL</span>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL: INTERACTIVE LOGIN FORM & ROLE SELECTOR -->
        <div class="lg:col-span-7 p-5 sm:p-8 lg:p-10 flex flex-col justify-between bg-white relative" x-data="{ showHelp: false }">

            <!-- Top Action Row -->
            <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                <span class="text-[11px] sm:text-xs font-bold text-slate-600 uppercase tracking-wider">Otentikasi Akun</span>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-800 transition flex items-center gap-1.5 group py-1">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Beranda Publik</span>
                </a>
            </div>

            <!-- Login Content Area -->
            <div class="my-auto py-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Datang Kembali
                    </h1>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500">
                        Pilih peran Anda atau masukkan kredensial akun kampus untuk masuk ke dashboard.
                    </p>
                </div>

                <!-- Interactive Role Switcher Grid (Readable 2x3 / 3x2 without text squishing) -->
                <div class="mt-5">
                    <span class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-2">
                        Pilih Peran Pengguna:
                    </span>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 p-1.5 bg-slate-100/90 rounded-2xl border border-slate-200">
                        <button type="button" id="tab-mahasiswa" onclick="selectRole('mahasiswa', 'mahasiswa@ukm.ac.id')" aria-pressed="true"
                                class="role-tab active py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-bold transition flex items-center justify-center bg-white text-emerald-950 shadow-xs border border-emerald-600/25">
                            <span>Mahasiswa</span>
                        </button>
                        <button type="button" id="tab-pembina" onclick="selectRole('pembina', 'dosen@ukm.ac.id')" aria-pressed="false"
                                class="role-tab py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-semibold transition flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-white/60">
                            <span>Dosen Pembina</span>
                        </button>
                        <button type="button" id="tab-operator" onclick="selectRole('operator', 'operator@ukm.ac.id')" aria-pressed="false"
                                class="role-tab py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-semibold transition flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-white/60">
                            <span>Operator</span>
                        </button>
                        <button type="button" id="tab-bendahara" onclick="selectRole('bendahara', 'bendahara@ukm.ac.id')" aria-pressed="false"
                                class="role-tab py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-semibold transition flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-white/60">
                            <span>Bendahara</span>
                        </button>
                        <button type="button" id="tab-katim" onclick="selectRole('katim', 'katim@ukm.ac.id')" aria-pressed="false"
                                class="role-tab py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-semibold transition flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-white/60">
                            <span>Ketua Tim</span>
                        </button>
                        <button type="button" id="tab-wr3" onclick="selectRole('wr3', 'wr3@ukm.ac.id')" aria-pressed="false"
                                class="role-tab py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-semibold transition flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-white/60">
                            <span>Warek 3</span>
                        </button>
                    </div>
                </div>

                <!-- Native Login Form -->
                <form class="mt-5 space-y-4" action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email Kampus
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                            </div>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   value="{{ old('email', 'mahasiswa@ukm.ac.id') }}"
                                   placeholder="nama@ukm.ac.id atau nama@unsil.ac.id"
                                   class="ui-control appearance-none block w-full pl-10 pr-4 py-2.5 min-h-[44px] bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:bg-white text-xs sm:text-sm">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Kata Sandi
                            </label>
                            <button type="button" @click="showHelp = !showHelp" :aria-expanded="showHelp.toString()" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 hover:underline transition">
                                Lupa kata sandi?
                            </button>
                        </div>

                        <div x-show="showHelp" x-cloak x-transition
                             class="mb-2.5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed">
                            Untuk bantuan reset kata sandi akun ormawa atau staf, silakan hubungi <strong>Administrator Kemahasiswaan</strong> di Gedung Rektorat Lt. 1 atau email ke <a href="mailto:kemahasiswaan@unsil.ac.id" class="underline font-bold">kemahasiswaan@unsil.ac.id</a>.
                        </div>

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   value="password"
                                   placeholder="Masukkan kata sandi"
                                   class="ui-control appearance-none block w-full pl-10 pr-11 py-2.5 min-h-[44px] bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:bg-white text-xs sm:text-sm">
                            <button type="button"
                                    onclick="togglePasswordVisibility()"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-800 transition"
                                    title="Lihat kata sandi">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Hint -->
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label for="remember-device" class="flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                            <input id="remember-device" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                            <span class="text-xs">Ingat saya di perangkat ini</span>
                        </label>
                        <span class="text-slate-400 text-[11px]">Sesi aktif 30 hari</span>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                                class="btn-tactile w-full flex items-center justify-center gap-2 py-3 px-4 min-h-[44px] rounded-xl text-white text-sm font-bold bg-gradient-to-r from-emerald-700 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 shadow-md shadow-emerald-950/20 hover:shadow-lg transition transform hover:-translate-y-0.5">
                            <span>Masuk ke Akun Portal</span>
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bottom Copyright & Helpdesk -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 gap-1 sm:gap-0 text-center sm:text-left">
                <span>&copy; {{ date('Y') }} Universitas Siliwangi</span>
                <span>Bantuan: <a href="mailto:tik@unsil.ac.id" class="text-emerald-700 font-semibold hover:underline">tik@unsil.ac.id</a></span>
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
                const isSelected = (r === role);
                tabBtn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                if (isSelected) {
                    tabBtn.className = 'role-tab active py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-bold transition flex items-center justify-center bg-white text-emerald-950 shadow-xs border border-emerald-600/25';
                } else {
                    tabBtn.className = 'role-tab py-2 px-2.5 min-h-[38px] rounded-xl text-xs font-semibold transition flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-white/60';
                }
            }
        });
    }
</script>
@endsection
