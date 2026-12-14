<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Portal Profiling UKM') - Universitas Siliwangi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsil.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-[#f7faf8] text-slate-900 selection:bg-emerald-700 selection:text-white flex flex-col min-h-screen">

    <!-- Global Flash Alerts -->
    @if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
        <div class="fixed top-4 right-4 left-4 sm:left-auto z-[60] sm:max-w-md w-auto space-y-2.5 pointer-events-none" id="flash-alerts-container" role="region" aria-live="polite" aria-label="Notifikasi Status">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pointer-events-auto relative overflow-hidden flex items-start gap-3 p-4 bg-white border border-emerald-200 text-emerald-950 rounded-2xl shadow-xl shadow-emerald-950/10">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="text-xs sm:text-sm font-medium flex-1 leading-relaxed pt-0.5">{{ session('success') }}</div>
                    <button type="button" @click="show = false" aria-label="Tutup notifikasi sukses" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition shrink-0">&times;</button>
                    <div class="absolute bottom-0 left-0 h-0.5 bg-emerald-600 animate-toast-progress"></div>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pointer-events-auto relative overflow-hidden flex items-start gap-3 p-4 bg-white border border-rose-200 text-rose-950 rounded-2xl shadow-xl shadow-rose-950/10">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="text-xs sm:text-sm font-medium flex-1 leading-relaxed pt-0.5">{{ session('error') }}</div>
                    <button type="button" @click="show = false" aria-label="Tutup notifikasi galat" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition shrink-0">&times;</button>
                    <div class="absolute bottom-0 left-0 h-0.5 bg-rose-600 animate-toast-progress"></div>
                </div>
            @endif

            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pointer-events-auto relative overflow-hidden flex items-start gap-3 p-4 bg-white border border-amber-200 text-amber-950 rounded-2xl shadow-xl shadow-amber-950/10">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="text-xs sm:text-sm font-medium flex-1 leading-relaxed pt-0.5">{{ session('warning') }}</div>
                    <button type="button" @click="show = false" aria-label="Tutup peringatan" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition shrink-0">&times;</button>
                    <div class="absolute bottom-0 left-0 h-0.5 bg-amber-500 animate-toast-progress"></div>
                </div>
            @endif

            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pointer-events-auto relative overflow-hidden flex items-start gap-3 p-4 bg-white border border-rose-200 text-rose-950 rounded-2xl shadow-xl shadow-rose-950/10">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="text-xs sm:text-sm flex-1 pt-0.5">
                        <div class="font-bold mb-1">Terdapat kesalahan pengisian:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-800">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" @click="show = false" aria-label="Tutup daftar kesalahan" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition shrink-0">&times;</button>
                </div>
            @endif
        </div>

        <script>
            setTimeout(() => {
                const el = document.getElementById('flash-alerts-container');
                if (el) {
                    el.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-8px)';
                    setTimeout(() => el.remove(), 350);
                }
            }, 6000);
        </script>
    @endif

    @yield('body')

    @stack('scripts')
</body>
</html>
