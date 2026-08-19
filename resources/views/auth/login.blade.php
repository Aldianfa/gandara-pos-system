<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Selamat Datang Kembali</h2>
        <p class="text-slate-500 text-sm mt-1">Masuk dengan akun Anda untuk mengelola POS dan pesanan hari ini.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Alamat Email</label>
            <div class="relative">
                <input id="email" 
                       class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300" 
                       type="email" 
                       name="email" 
                       :value="old('email')" 
                       placeholder="nama@gandara.com"
                       required 
                       autofocus 
                       autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-600" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-amber-600 hover:text-amber-500 transition-colors" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password" 
                       class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300"
                       type="password"
                       name="password"
                       placeholder="••••••••"
                       required 
                       autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-600" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" 
                   type="checkbox" 
                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 w-4 h-4 cursor-pointer" 
                   name="remember">
            <label for="remember_me" class="ms-2 text-sm text-slate-500 cursor-pointer select-none">Ingat sesi masuk saya</label>
        </div>

        <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/10 transform hover:-translate-y-0.5 transition-all duration-200 mt-2">
            Masuk ke Dashboard
        </button>
    </form>
</x-guest-layout>
