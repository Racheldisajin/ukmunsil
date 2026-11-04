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
<body class="font-sans antialiased bg-slate-50 text-slate-900 selection:bg-emerald-600 selection:text-white flex flex-col min-h-screen">

    <!-- Global Flash Alerts -->
    @if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
        <div class="fixed top-5 right-5 z-50 max-w-md w-full space-y-2 pointer-events-none" id="flash-alerts-container">
            @if(session('success'))
                <div class="pointer-events-auto flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl shadow-lg shadow-emerald-900/5 transition transform duration-300">
                    <svg class="w-5 h-5 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm font-medium flex-1">{{ session('success') }}</div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="pointer-events-auto flex items-start gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl shadow-lg shadow-rose-900/5 transition transform duration-300">
                    <svg class="w-5 h-5 text-rose-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm font-medium flex-1">{{ session('error') }}</div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
                </div>
            @endif

            @if(session('warning'))
                <div class="pointer-events-auto flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl shadow-lg shadow-amber-900/5 transition transform duration-300">
                    <svg class="w-5 h-5 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div class="text-sm font-medium flex-1">{{ session('warning') }}</div>
                    <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="pointer-events-auto flex items-start gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl shadow-lg transition transform duration-300">
                    <svg class="w-5 h-5 text-rose-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm flex-1">
                        <div class="font-bold mb-1">Terdapat kesalahan pengisian:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
                </div>
            @endif
        </div>

        <script>
            setTimeout(() => {
                const el = document.getElementById('flash-alerts-container');
                if (el) {
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 400);
                }
            }, 6000);
        </script>
    @endif

    @yield('body')

    @stack('scripts')
</body>
</html>
