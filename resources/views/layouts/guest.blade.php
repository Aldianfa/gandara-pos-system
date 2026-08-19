<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gandara BMS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-stone-50 text-slate-800 selection:bg-amber-100 selection:text-amber-900">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Side: Interactive Brand Area (Bakery background) -->
            <div class="hidden lg:flex lg:col-span-7 relative overflow-hidden items-end p-12 bg-stone-100 border-r border-stone-200">
                <!-- Background Image with Overlay -->
                <div class="absolute inset-0 bg-cover bg-center z-0 scale-105 hover:scale-100 transition-all duration-[8000ms] ease-out" style="background-image: url('{{ asset('images/bakery_login_bg.jpg') }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/80 via-stone-900/40 to-transparent z-10"></div>
                
                <!-- Content -->
                <div class="relative z-20 max-w-xl">
                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-200 border border-amber-500/30 mb-6">
                        🥐 Gandara BMS v1.0 (MVP)
                    </div>
                    <h1 class="text-5xl font-extrabold text-white tracking-tight leading-tight mb-4">
                        Bakery Order & <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-400">POS Management</span>
                    </h1>
                    <p class="text-stone-200 text-lg leading-relaxed mb-8">
                        Kelola antrean transaksi Walk-in dan pesanan Made by Order (MBO) secara terpusat, pantau antrean produksi dapur, serta catat pembayaran bertahap di banyak outlet sekaligus.
                    </p>
                    
                    <div class="border-t border-white/20 pt-6 flex items-center justify-between">
                        <span class="text-xs text-stone-300 font-medium">© 2026 Gandara Bakery Group. All rights reserved.</span>
                    </div>
                </div>
            </div>

            <!-- Right Side: Auth Form Area -->
            <div class="col-span-1 lg:col-span-5 flex flex-col justify-center items-center p-6 sm:p-12 bg-white relative">
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 w-80 h-80 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-orange-500/5 rounded-full blur-3xl pointer-events-none"></div>

                <div class="w-full max-w-md relative z-10">
                    <!-- Brand Logo for mobile -->
                    <div class="lg:hidden flex flex-col items-center mb-8">
                        <img src="{{ asset('images/gandara_logo.png') }}" class="w-24 h-24 object-contain mb-4" alt="Gandara Logo">
                        <h2 class="text-2xl font-bold text-slate-800">Gandara BMS</h2>
                        <p class="text-slate-500 text-sm">Bakery Order & POS Management</p>
                    </div>

                    <!-- Card Body -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-xl">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
