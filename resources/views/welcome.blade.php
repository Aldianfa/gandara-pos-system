<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Roti Gandum Pagi Gandara - Sehat & Hangat Setiap Hari</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="bg-[#FBF9F6] text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-amber-100 selection:text-amber-900">
        
        <!-- Navigation Header -->
        <header class="w-full bg-[#FBF9F6] border-b border-stone-200/60 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/gandara_logo.png') }}" class="h-14 w-auto object-contain" alt="Gandara Bakery Logo">
                    <div>
                        <span class="text-xl font-bold text-stone-900 block tracking-tight">GANDARA</span>
                        <span class="text-[9px] uppercase tracking-wider font-extrabold text-amber-850 block">Roti Gandum Pagi</span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8 text-xs font-bold text-stone-600">
                    <a href="#menu" class="hover:text-amber-800 transition-colors">Varian Roti</a>
                    <a href="#tentang" class="hover:text-amber-800 transition-colors">Tentang Kami</a>
                    <a href="#portal" class="hover:text-amber-800 transition-colors">Portal Staff</a>
                </div>

                <!-- Action Button -->
                <div>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-[#8C5E3C] hover:bg-[#734A2E] text-white text-xs font-bold rounded-xl shadow-sm transition-all duration-200">
                            Buka POS Kasir
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold rounded-xl border border-stone-200 shadow-sm transition-all duration-200">
                            Masuk Portal Kasir
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="flex-grow">
            <!-- Hero Banner -->
            <section class="max-w-7xl mx-auto px-6 py-16 md:py-24 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="space-y-8 text-left">
                    <span class="text-xs uppercase tracking-widest font-black text-amber-800 bg-amber-50 border border-amber-200 px-3.5 py-1.5 rounded-full inline-block">Dipanggang Segar Setiap Pagi</span>
                    
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-stone-900 tracking-tight leading-tight">
                        Kehangatan Alami Roti Gandum Murni
                    </h1>
                    
                    <p class="text-stone-600 text-sm md:text-base leading-relaxed max-w-lg font-medium">
                        Dibuat secara tradisional menggunakan biji gandum pilihan tanpa bahan pengawet. Kami menghadirkan kelezatan roti sehat bertekstur lembut untuk menemani sarapan pagi keluarga Anda.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="#menu" class="px-7 py-3.5 bg-[#8C5E3C] hover:bg-[#734A2E] text-white font-bold rounded-xl text-xs transition-colors shadow-md">
                            Lihat Varian Roti
                        </a>
                        <a href="{{ route('login') }}" class="px-7 py-3.5 bg-white hover:bg-stone-50 text-stone-850 border border-stone-200 font-bold rounded-xl text-xs transition-colors shadow-sm">
                            Masuk Sistem POS
                        </a>
                    </div>
                </div>

                <!-- Hero Image Showcase -->
                <div class="relative">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-stone-200 aspect-[4/3] relative">
                        <img src="{{ asset('images/bakery_login_bg.jpg') }}" class="w-full h-full object-cover" alt="Gandara Bread Showcase">
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/40 to-transparent"></div>
                    </div>
                </div>
            </section>

            <!-- Product Menu Gallery -->
            <section id="menu" class="bg-white border-t border-b border-stone-200/50 py-16">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center space-y-2 mb-12">
                        <h2 class="text-3xl font-extrabold text-stone-900">Roti Favorit Gandara</h2>
                        <p class="text-xs text-stone-500 max-w-md mx-auto">Varian gandum murni bertekstur lembut pilihan pelanggan setia kami setiap harinya.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                        <div class="bg-[#FBF9F6] border border-stone-200/60 rounded-2xl p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-stone-900">Roti Tawar Gandum Murni</h3>
                                <p class="text-xs text-stone-500 mt-2 leading-relaxed">Roti tawar sehat tinggi serat dari biji gandum utuh kupas kulit, sangat cocok untuk menu sarapan harian.</p>
                            </div>
                            <div class="mt-6 flex justify-between items-center border-t border-stone-200/40 pt-4">
                                <span class="text-sm font-black text-stone-900">Rp 18.000</span>
                                <span class="text-[10px] uppercase font-bold text-amber-800 bg-amber-50 px-2 py-1 rounded-md border border-amber-100">Bestseller</span>
                            </div>
                        </div>

                        <div class="bg-[#FBF9F6] border border-stone-200/60 rounded-2xl p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-stone-900">Roti Gandum Kismis Madu</h3>
                                <p class="text-xs text-stone-500 mt-2 leading-relaxed">Kombinasi serat gandum berpadu dengan kismis manis organik yang melimpah dan madu alami pilihan.</p>
                            </div>
                            <div class="mt-6 flex justify-between items-center border-t border-stone-200/40 pt-4">
                                <span class="text-sm font-black text-stone-900">Rp 25.000</span>
                                <span class="text-[10px] uppercase font-bold text-emerald-800 bg-emerald-50 px-2 py-1 rounded-md border border-emerald-100">Rekomendasi</span>
                            </div>
                        </div>

                        <div class="bg-[#FBF9F6] border border-stone-200/60 rounded-2xl p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-stone-900">Roti Sobek Cokelat Gandum</h3>
                                <p class="text-xs text-stone-500 mt-2 leading-relaxed">Roti sobek isi cokelat pasta murni yang meleleh di mulut dengan adonan dasar gandum yang gurih.</p>
                            </div>
                            <div class="mt-6 flex justify-between items-center border-t border-stone-200/40 pt-4">
                                <span class="text-sm font-black text-stone-900">Rp 15.000</span>
                                <span class="text-[10px] uppercase font-bold text-stone-600 bg-stone-100 px-2 py-1 rounded-md">Varian Manis</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Internal Staff Portal -->
            <section id="portal" class="max-w-7xl mx-auto px-6 py-16">
                <div class="bg-stone-900 text-white rounded-3xl p-8 md:p-12 shadow-xl flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="space-y-3 max-w-xl text-left">
                        <span class="text-[10px] uppercase tracking-widest font-black text-amber-400 bg-amber-450/20 px-2.5 py-1 rounded-md border border-amber-400/20 inline-block">Portal Internal Staff</span>
                        <h3 class="text-2xl md:text-3xl font-black tracking-tight">Akses Sistem POS Kasir & Laporan</h3>
                        <p class="text-stone-300 text-xs md:text-sm leading-relaxed">
                            Bagi Kasir, Baker, dan Admin Toko Roti Gandara, silakan masuk ke portal dashboard menggunakan akun Anda untuk mengelola kas, pesanan antrean walk-in, pre-order, dan memantau produksi oven dapur.
                        </p>
                    </div>

                    <div class="w-full md:w-auto shrink-0 flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ route('pos.walk-in') }}" class="px-6 py-3.5 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold rounded-xl text-xs text-center shadow-md transition-colors">
                                Masuk ke Kasir POS
                            </a>
                            <a href="{{ route('reports') }}" class="px-6 py-3.5 bg-stone-800 hover:bg-stone-700 text-white font-bold rounded-xl text-xs text-center border border-stone-700 transition-colors">
                                Buka Laporan Penjualan
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-amber-500 hover:bg-amber-600 text-stone-950 font-black rounded-xl text-xs text-center shadow-md transition-colors">
                                Login Ke Dashboard Portal
                            </a>
                        @endauth
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="w-full border-t border-stone-200/80 bg-white py-8">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between text-xs text-stone-400 font-medium">
                <span>© 2026 Roti Gandum Pagi Gandara. Seluruh hak cipta dilindungi.</span>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="{{ route('login') }}" class="hover:text-stone-600 transition-colors">Portal Kasir</a>
                    <span>·</span>
                    <span>Sistem POS Multi-Outlet</span>
                </div>
            </div>
        </footer>

    </body>
</html>
