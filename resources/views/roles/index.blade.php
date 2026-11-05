@extends('layouts.app')

@section('title', 'Rekapan Peran & Hak Akses (Roles) - Universitas Siliwangi')

@section('body')
<div class="min-h-screen bg-slate-50 text-slate-800 py-6 sm:py-10 px-3 sm:px-6 lg:px-8 selection:bg-emerald-600 selection:text-white">
    <div class="max-w-7xl mx-auto space-y-8">

        <!-- Top Header & Navigation Bar (Pure Clean White Card) -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <span>Arsitektur Peran & Hak Akses Sistem (RBAC)</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Rekapan Peran &amp; Hak Akses Pengguna
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-3xl leading-relaxed">
                    Panduan terpadu 8 peran pengguna pada SIM-UKM Universitas Siliwangi, matriks wewenang modul, serta akses cepat beralih peran (*1-Click Demo Quick Login*) untuk kebutuhan pengujian.
                </p>
            </div>

            <!-- Action Buttons: Clean White & Emerald -->
            <div class="flex items-center gap-3 shrink-0">
                @auth
                    @php
                        $userDashboard = match(auth()->user()->role) {
                            'admin', 'operator', 'bendahara_univ', 'katim_kemahasiswaan', 'wr_3' => route('admin.dashboard'),
                            'dosen', 'pembina' => route('dosen.dashboard'),
                            default => route('mahasiswa.dashboard'),
                        };
                    @endphp
                    <a href="{{ $userDashboard }}"
                       class="px-4 py-2.5 rounded-xl bg-white text-slate-700 hover:text-emerald-700 hover:bg-slate-50 border border-slate-200 shadow-xs transition text-xs font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Ke Dashboard Saya</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 rounded-xl bg-white text-slate-700 hover:text-emerald-700 hover:bg-slate-50 border border-slate-200 shadow-xs transition text-xs font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Halaman Login</span>
                    </a>
                @endauth

                <a href="{{ route('home') }}"
                   class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white shadow-xs transition text-xs font-bold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Portal Publik</span>
                </a>
            </div>
        </div>

        <!-- Section 1: Ringkasan 8 Peran Utama (Clean White Cards Grid) -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <span>8 Peran Utama Pengguna &amp; Akses Demo</span>
                </h2>
                <span class="text-xs text-slate-500 font-medium">Klik tombol untuk langsung beralih peran</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- 1. Super Admin -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                Administrator
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['admin'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Admin Kemahasiswaan</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Pengelola master data UKM, penetapan status aktif/non-aktif, manajemen user, perizinan kegiatan (SIK), dan publikasi profil.
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>admin@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'admin') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-300 hover:border-emerald-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai Admin</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 2. Operator Kemahasiswaan -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-cyan-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-cyan-50 text-cyan-800 border border-cyan-200">
                                Semi Super Admin
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['operator'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Operator Kemahasiswaan</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Validasi berkas pendaftaran UKM, telaah &amp; penerbitan SIK, audit kuitansi/LPJ, serta tambah dan hapus arsip digital ormawa. Data master UKM bersifat read-only dan tidak mengelola akun pengguna.
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>operator@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'operator') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-cyan-50 text-cyan-800 border border-cyan-300 hover:border-cyan-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai Operator</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 3. Katim Kemahasiswaan -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-indigo-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                Pimpinan Tahap 2
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['katim'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Ketua Tim Kemahasiswaan</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Supervisi seluruh modul ormawa (Read-Only pada arsip &amp; master data). Memiliki hierarki validasi lebih tinggi dari Operator: Evaluasi Usulan RAB Tahap 2, telaah SIK Kegiatan, dan validasi ormawa menuju persetujuan Rektorat.
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>katim@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'katim') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-indigo-50 text-indigo-800 border border-indigo-300 hover:border-indigo-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai Katim</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 4. Wakil Rektor III -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                Pengesahan Akhir
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['wr3'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Wakil Rektor III</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Pengawasan eksekutif seluruh modul kampus dalam mode Read-Only dengan kewenangan penuh pada fitur validasi (Disposisi Dana Bantuan Ormawa, Validasi SIK Kegiatan, dan Validasi Pengesahan UKM).
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>wr3@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'wr3') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-purple-50 text-purple-800 border border-purple-300 hover:border-purple-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai WR 3</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 5. Bendahara Universitas (PIC Pelaporan Kegiatan) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-blue-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                PIC Pelaporan Kegiatan &amp; LPJ
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['bendahara'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Bendahara Universitas (PIC Pelaporan Kegiatan)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Penanggung Jawab Utama (PIC) penelaahan dan audit pelaporan kegiatan ormawa. Bertugas memverifikasi kuitansi SPJ pembelanjaan, memvalidasi berkas LPJ, memantau bukti dokumentasi pelaksanaan kegiatan ormawa, serta menyusun rekapitulasi realisasi anggaran tahunan.
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>bendahara@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'bendahara') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-blue-50 text-blue-800 border border-blue-300 hover:border-blue-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai PIC Bendahara</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 6. Dosen Pembina UKM -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-amber-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                Pembimbing UKM
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['dosen'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Dosen Pembina / Pembimbing</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Membimbing khusus UKM binaan sesuai periode kepengurusan aktif. Berwenang memvalidasi legalitas profil UKM dan persetujuan usulan RAB Tahap 1 (Pembina).
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>dosen@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'dosen') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-amber-50 text-amber-800 border border-amber-300 hover:border-amber-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai Pembina</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 7. Mahasiswa (Ketua / Perwakilan Resmi) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-teal-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                Perwakilan Resmi
                            </span>
                            <span class="text-xs font-bold text-slate-400">{{ $stats['mahasiswa'] }} Akun</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Mahasiswa (Ketua UKM)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Penanggung jawab resmi UKM, pengaju proposal dana, pengelola open recruitment, perizinan kegiatan (SIK), dan kas internal.
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Email: <strong>mahasiswa@ukm.ac.id</strong></p>
                            <p>Sandi: <strong>password</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'mahasiswa') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-teal-50 text-teal-800 border border-teal-300 hover:border-teal-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Masuk Sebagai Ketua UKM</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 8. Pengurus Mandat Upload -->
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                Delegasi Modular
                            </span>
                            <span class="text-xs font-bold text-slate-400">Pengurus Inti</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Pengurus Mandat Upload</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Anggota yang diberi mandat khusus oleh Ketua untuk mengunggah berkas kegiatan atau SK &amp; dokumen resmi.
                            </p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 font-mono">
                            <p class="truncate">Dikelola di: <strong>Struktur Organisasi</strong></p>
                            <p>Akses: <strong>Kegiatan &amp; Dokumen</strong></p>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-100">
                        <a href="{{ route('quick-login', 'mahasiswa') }}"
                           class="w-full py-2 px-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 hover:border-slate-400 text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <span>Buka Via Akun Ketua</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Matriks Hak Akses & Wewenang (Pure Clean White Table) -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Matriks Wewenang &amp; Hak Akses Peran</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pemetaan hak akses fungsional modul sistem bagi setiap peran universitas.</p>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                    Standar RBAC Kampus
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3 px-6">Modul / Kapabilitas Sistem</th>
                            <th class="py-3 px-3 text-center">Ketua UKM</th>
                            <th class="py-3 px-3 text-center">Dosen Pembina</th>
                            <th class="py-3 px-3 text-center">Katim Kemhs</th>
                            <th class="py-3 px-3 text-center">WR 3</th>
                            <th class="py-3 px-3 text-center">Bendahara Univ</th>
                            <th class="py-3 px-3 text-center">Operator</th>
                            <th class="py-3 px-3 text-center">Super Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Kelola Profil UKM &amp; Ajukan Publikasi</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Atur Status Aktif / Non-Aktif UKM (Toggle)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Review &amp; Rekomendasi Proposal Dana (Tahap 1)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Evaluasi Usulan RAB Tahap 2 (Ketua Kemahasiswaan)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-indigo-700 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300" title="Operator tidak dapat menyetujui Tahap Katim">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Pengesahan Akhir &amp; Disposisi WR 3 (Tahap 3)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-purple-700 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Kelola Data Master (Kategori &amp; Periode Kepengurusan)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-indigo-700 font-semibold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-purple-700 font-semibold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-cyan-700 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Pencairan Dana &amp; Upload Bukti Transfer</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Validasi &amp; Penerbitan SIK (Surat Izin Kegiatan) Ormawa</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Kelola &amp; Tambah/Hapus Arsip Dokumen Digital Ormawa</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Audit LPJ &amp; Verifikasi Kuitansi SPJ Kegiatan (PIC Utama Pelaporan)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-blue-700 font-black text-base" title="PIC Utama Audit LPJ">&check;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Monitoring Laporan &amp; Bukti Dokumentasi Kegiatan Ormawa</td>
                            <td class="py-3 px-3 text-center text-slate-400 text-[10px]">Unggah Bukti</td>
                            <td class="py-3 px-3 text-center text-slate-400 text-[10px]">Pengawasan</td>
                            <td class="py-3 px-3 text-center text-indigo-700 font-semibold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-purple-700 font-semibold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-blue-700 font-black text-base" title="PIC Penelaahan Dokumentasi">&check;</td>
                            <td class="py-3 px-3 text-center text-cyan-700 font-semibold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Pengawasan Modul (UKM, Galeri, Arsip, Laporan Realisasi)</td>
                            <td class="py-3 px-3 text-center text-slate-400 text-[10px]">UKM Sendiri</td>
                            <td class="py-3 px-3 text-center text-slate-400 text-[10px]">Bimbingan</td>
                            <td class="py-3 px-3 text-center text-emerald-700 font-bold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-purple-700 font-black text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-blue-700 font-bold text-[10px]" title="PIC Pelaporan Kegiatan & Realisasi">PIC Laporan</td>
                            <td class="py-3 px-3 text-center text-cyan-700 font-bold text-[10px]">Read-Only</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-6 font-semibold text-slate-900">Kelola Pengguna, Akun &amp; Hak Akses Sistem (Super Admin Only)</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-slate-300">&minus;</td>
                            <td class="py-3 px-3 text-center text-emerald-600 font-bold text-base">&check;</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Rekapan Daftar Akun Pengguna Terdaftar (Clean White Table + Pagination Page) -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs space-y-4">
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Akun Pengguna Terdaftar ({{ $users->total() }} Akun)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Seluruh akun pengguna terdaftar pada basis data, dilengkapi fasilitas beralih akun satu klik.</p>
                </div>

                <!-- Role Filter Pills: Clean White & Emerald -->
                <div class="flex items-center gap-1.5 flex-wrap text-xs">
                    <a href="{{ route('roles.index') }}"
                       class="px-3 py-1.5 rounded-xl transition text-xs font-bold {{ !$roleFilter ? 'bg-white text-emerald-800 border-2 border-emerald-600 shadow-2xs' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
                        Semua ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('roles.index', ['role' => 'mahasiswa']) }}"
                       class="px-3 py-1.5 rounded-xl transition text-xs font-bold {{ $roleFilter === 'mahasiswa' ? 'bg-white text-teal-800 border-2 border-teal-600 shadow-2xs' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
                        Mahasiswa ({{ $stats['mahasiswa'] }})
                    </a>
                    <a href="{{ route('roles.index', ['role' => 'dosen']) }}"
                       class="px-3 py-1.5 rounded-xl transition text-xs font-bold {{ $roleFilter === 'dosen' ? 'bg-white text-amber-800 border-2 border-amber-600 shadow-2xs' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
                        Dosen ({{ $stats['dosen'] }})
                    </a>
                    <a href="{{ route('roles.index', ['role' => 'staff']) }}"
                       class="px-3 py-1.5 rounded-xl transition text-xs font-bold {{ $roleFilter === 'staff' ? 'bg-white text-emerald-800 border-2 border-emerald-600 shadow-2xs' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
                        Staf &amp; Pimpinan
                    </a>
                </div>
            </div>

            <!-- Search Form -->
            <div class="px-6 pb-2">
                <form action="{{ route('roles.index') }}" method="GET" class="relative max-w-md">
                    @if(request('role'))
                        <input type="hidden" name="role" value="{{ request('role') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NIM/NIP..."
                           class="w-full text-xs pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="py-3 px-6">Pengguna</th>
                            <th class="py-3 px-4">Peran / Role</th>
                            <th class="py-3 px-4">NIM / NIP</th>
                            <th class="py-3 px-4">UKM Ditugaskan</th>
                            <th class="py-3 px-6 text-right">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse($users as $u)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-6">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $u->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($u->name) . '&background=056839&color=fff' }}"
                                             alt="{{ $u->name }}" class="w-9 h-9 rounded-xl object-cover border border-slate-200 shrink-0">
                                        <div>
                                            <p class="font-bold text-slate-900 text-xs">{{ $u->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @php
                                        $badge = $u->getRoleBadge();
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                        <span>{{ $badge['label'] }}</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600">
                                    {{ $u->nip_nim ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-700">
                                    @if($u->ukmAsLeader)
                                        <span class="font-semibold text-teal-800">Ketua {{ $u->ukmAsLeader->name }}</span>
                                    @elseif($u->ukmsAsAdvisor->isNotEmpty())
                                        <span class="text-amber-800">{{ $u->ukmsAsAdvisor->pluck('name')->join(', ') }}</span>
                                    @else
                                        <span class="text-slate-400 italic">{{ $u->department ?? 'Civitas Akademika' }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <a href="{{ route('quick-login', [$u->role, $u->email]) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-300 hover:border-emerald-400 font-bold text-xs shadow-2xs transition"
                                       title="Masuk langsung sebagai akun ini">
                                        <span>Login Cepat</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400 italic">
                                    Tidak ada data pengguna yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Clean White Pagination -->
            <div class="p-4 border-t border-slate-100 bg-white">
                {{ $users->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

