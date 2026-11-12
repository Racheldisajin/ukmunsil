@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun & Biodata Pribadi')
@section('header_title', 'Pengaturan Biodata & Keamanan Akun')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Flash & Validation Feedback -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-black text-base leading-none">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-black text-base leading-none">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs shadow-2xs space-y-1">
            <p class="font-extrabold flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Periksa kembali isian formulir Anda:</span>
            </p>
            <ul class="list-disc pl-6 space-y-0.5 font-medium text-rose-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Hero Profile & Role Overview Card -->
    <div class="bg-white rounded-3xl border {{ $theme['card_border'] }} shadow-xs overflow-hidden">
        <div class="h-1.5 w-full bg-gradient-to-r {{ $theme['accent_gradient'] }}"></div>
        <div class="p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 {{ $theme['card_bg'] }}">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <!-- Circular Avatar Showcase -->
                <div class="relative shrink-0 w-fit">
                    <div class="rounded-full p-1 bg-white ring-2 {{ $theme['ring'] }} shadow-sm">
                        <img id="account-hero-avatar-preview"
                             src="{{ $user->getAvatarUrl($roleDetails) }}"
                             alt="{{ $user->name }}"
                             class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover block">
                    </div>
                    <span class="absolute bottom-1 right-1 w-5 h-5 rounded-full {{ $theme['dot'] }} ring-4 ring-white shadow-xs"
                          title="{{ $roleDetails['title'] }}"></span>
                </div>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide border shadow-2xs {{ $roleDetails['badge_classes'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $roleDetails['dot_class'] }} shrink-0"></span>
                            <span>{{ $roleDetails['short_badge'] }}</span>
                        </span>
                        @if(!empty($roleDetails['ukm_name']))
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white text-slate-700 border border-slate-200 shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 shrink-0"></span>
                                <span>{{ $roleDetails['ukm_name'] }}</span>
                            </span>
                        @endif
                    </div>

                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight truncate">
                        {{ $user->name }}
                    </h2>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600 font-medium">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $user->email }}</span>
                        </span>
                        @if($user->nip_nim)
                            <span class="inline-flex items-center gap-1.5 font-mono">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                                <span>{{ $user->nip_nim }}</span>
                            </span>
                        @endif
                        @if($user->department)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                <span>{{ $user->department }}</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            @if($hasCustomAvatar)
                <form action="{{ route('account.avatar.destroy') }}" method="POST" class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Gunakan Avatar Inisial</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Personal Biodata Form -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full {{ $theme['dot'] }}"></span>
                        <span>Biodata Pribadi Pemilik Akun</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui identitas pribadi, foto profil lingkaran, dan informasi kontak aktif Anda.</p>
                </div>
            </div>

            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Circular Photo Upload Picker -->
                <div class="p-4 rounded-2xl bg-slate-50/90 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="relative shrink-0 w-fit">
                        <div class="rounded-full p-0.5 bg-white ring-2 {{ $theme['ring'] }} shadow-2xs">
                            <img id="account-form-avatar-preview"
                                 src="{{ $user->getAvatarUrl($roleDetails) }}"
                                 alt="{{ $user->name }}"
                                 class="w-16 h-16 rounded-full object-cover block">
                        </div>
                    </div>
                    <div class="flex-1 min-w-0 space-y-1.5">
                        <label for="account-avatar-input" class="block text-xs font-extrabold text-slate-800">
                            Foto Profil Pribadi
                        </label>
                        <input type="file"
                               id="account-avatar-input"
                               name="avatar"
                               accept="image/jpeg,image/png,image/webp"
                               onchange="previewAccountAvatar(this)"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border file:border-emerald-200 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 cursor-pointer">
                        <p class="text-[11px] text-slate-500">Format JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB. Tampil otomatis dalam bingkai lingkaran.</p>
                        @error('avatar')
                            <p class="text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           required
                           maxlength="150"
                           value="{{ old('name', $user->name) }}"
                           placeholder="Masukkan nama lengkap beserta gelar jika ada"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    @error('name')
                        <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           required
                           maxlength="150"
                           value="{{ old('email', $user->email) }}"
                           placeholder="nama@unsil.ac.id"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    <p class="text-[11px] text-slate-500 mt-1">Digunakan untuk login sistem dan penerimaan notifikasi email.</p>
                    @error('email')
                        <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIM/NIP & Phone -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nip_nim" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ $identityLabel }}
                        </label>
                        <input type="text"
                               id="nip_nim"
                               name="nip_nim"
                               maxlength="50"
                               value="{{ old('nip_nim', $user->nip_nim) }}"
                               placeholder="{{ $user->isStudent() ? 'Contoh: 237006001' : 'Contoh: 198207222008122003' }}"
                               class="w-full text-xs p-3 rounded-xl border border-slate-300 bg-white text-slate-900 font-mono focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                        @error('nip_nim')
                            <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor WhatsApp / HP
                        </label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               maxlength="30"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="Contoh: 081234567890"
                               class="w-full text-xs p-3 rounded-xl border border-slate-300 bg-white text-slate-900 font-mono focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                        @error('phone')
                            <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Department / Unit -->
                <div>
                    <label for="department" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ $departmentLabel }}
                    </label>
                    <input type="text"
                           id="department"
                           name="department"
                           maxlength="100"
                           value="{{ old('department', $user->department) }}"
                           placeholder="{{ $user->isStudent() ? 'Contoh: Teknik Informatika - Fakultas Teknik' : 'Contoh: Biro Akademik & Kemahasiswaan' }}"
                           class="w-full text-xs p-3 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    @error('department')
                        <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Simpan Biodata Pribadi</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Password Security + Read-Only Role Status -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Password Card -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs">
                <div class="border-b border-slate-100 pb-4 mb-5">
                    <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <span>Keamanan &amp; Kata Sandi</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ubah kata sandi login pribadi Anda secara berkala untuk menjaga keamanan akun.</p>
                </div>

                <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   required
                                   placeholder="Masukkan kata sandi saat ini"
                                   class="w-full text-xs p-3 pr-10 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <button type="button"
                                    onclick="togglePasswordField('current_password')"
                                    class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-700"
                                    aria-label="Tampilkan atau sembunyikan kata sandi saat ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="new_password"
                                   name="password"
                                   required
                                   minlength="6"
                                   placeholder="Minimal 6 karakter"
                                   class="w-full text-xs p-3 pr-10 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <button type="button"
                                    onclick="togglePasswordField('new_password')"
                                    class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-700"
                                    aria-label="Tampilkan atau sembunyikan kata sandi baru">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   minlength="6"
                                   placeholder="Ulangi kata sandi baru"
                                   class="w-full text-xs p-3 pr-10 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <button type="button"
                                    onclick="togglePasswordField('password_confirmation')"
                                    class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-700"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition inline-flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Read-Only Role & Permission Context -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full {{ $theme['emblem_bg'] }} border {{ $theme['ring_subtle'] }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Status Peran Sistem (Read-Only)</span>
                        <h4 class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $roleDetails['title'] }}</h4>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $roleDetails['permissions_summary'] }}</p>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 leading-relaxed">
                    Peran akses sistem dan penugasan UKM dikelola oleh <strong class="text-slate-800">Administrator Kemahasiswaan</strong> (atau Ketua UKM melalui menu Struktur Organisasi), sedangkan biodata pribadi dan kata sandi dapat Anda ubah mandiri kapan saja.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewAccountAvatar(input) {
        if (!input.files || !input.files[0]) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            const heroPreview = document.getElementById('account-hero-avatar-preview');
            const formPreview = document.getElementById('account-form-avatar-preview');

            if (heroPreview && event.target?.result) {
                heroPreview.src = event.target.result;
            }
            if (formPreview && event.target?.result) {
                formPreview.src = event.target.result;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }

    function togglePasswordField(inputId) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }

        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection

