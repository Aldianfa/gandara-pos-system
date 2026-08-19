<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Toast Alerts -->
        @if (session()->has('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-md">
                <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center shadow-md">
                <svg class="w-5 h-5 mr-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if (!$activeShift)
                <!-- NO ACTIVE SHIFT STATE -->
                <div class="md:col-span-3 bg-white border border-slate-200 rounded-3xl shadow-xl p-10 flex flex-col items-center justify-center text-center">
                    <div class="p-4 bg-amber-550/10 bg-amber-50 text-amber-600 rounded-full mb-6">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight mb-2">Shift Belum Dibuka</h2>
                    <p class="text-slate-500 max-w-md mb-8">Silakan buka shift kasir terlebih dahulu dengan mengisi saldo awal kas untuk mulai melayani transaksi pelanggan.</p>

                    <form wire:submit.prevent="openShift" class="w-full max-w-sm">
                        <div class="mb-6 text-left">
                            <label for="opening_balance" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Saldo Awal Kasir (IDR)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 font-medium">Rp</span>
                                <input type="number" wire:model="opening_balance" id="opening_balance" placeholder="0" class="block w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300">
                            </div>
                            @error('opening_balance') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5 transition-all duration-200">
                            Buka Shift Sekarang
                        </button>
                    </form>
                </div>
            @else
                <!-- ACTIVE SHIFT STATE -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Queue Status Overview Cards -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Proses Oven</span>
                            <span class="text-2xl font-black text-amber-600 block mt-2">{{ $todayWaitingCount }} Order</span>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Siap Ambil</span>
                            <span class="text-2xl font-black text-emerald-600 block mt-2">{{ $todayReadyCount }} Order</span>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Selesai Hari Ini</span>
                            <span class="text-2xl font-black text-slate-900 block mt-2">{{ $todayCompletedCount }} Order</span>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Omzet Hari Ini</span>
                            <span class="text-base font-black text-slate-900 block mt-2">Rp {{ number_format($todayOmzet, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Queue Monitoring Bar -->
                    @php
                        $totalToday = $todayWaitingCount + $todayReadyCount + $todayCompletedCount;
                        $waitingPct = $totalToday > 0 ? ($todayWaitingCount / $totalToday) * 100 : 0;
                        $readyPct = $totalToday > 0 ? ($todayReadyCount / $totalToday) * 100 : 0;
                        $completedPct = $totalToday > 0 ? ($todayCompletedCount / $totalToday) * 100 : 0;
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-3xl shadow-xl p-8">
                        <h3 class="text-base font-bold text-slate-800 mb-4">Grafik Monitor Antrean Hari Ini</h3>
                        <div class="w-full bg-slate-100 h-6 rounded-full overflow-hidden flex mb-4">
                            <div class="bg-amber-500 h-full transition-all duration-500" style="width: {{ $waitingPct }}%" title="Proses Oven: {{ $todayWaitingCount }} order"></div>
                            <div class="bg-emerald-500 h-full transition-all duration-500" style="width: {{ $readyPct }}%" title="Siap Ambil: {{ $todayReadyCount }} order"></div>
                            <div class="bg-slate-400 h-full transition-all duration-500" style="width: {{ $completedPct }}%" title="Selesai: {{ $todayCompletedCount }} order"></div>
                        </div>
                        <div class="flex items-center space-x-6 text-[11px] font-bold text-slate-650">
                            <div class="flex items-center">
                                <span class="w-2.5 h-2.5 bg-amber-500 rounded-full mr-2"></span>
                                <span>Proses Oven ({{ $todayWaitingCount }})</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full mr-2"></span>
                                <span>Siap Ambil ({{ $todayReadyCount }})</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-2.5 h-2.5 bg-slate-450 rounded-full mr-2"></span>
                                <span>Selesai ({{ $todayCompletedCount }})</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-3xl shadow-xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 border border-emerald-200 text-emerald-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2 animate-ping"></span>
                                    Shift Aktif
                                </span>
                                <h3 class="text-xl font-bold text-slate-800 mt-2">Status POS & Kasir</h3>
                            </div>
                            <span class="text-xs text-slate-400 font-medium">Shift ID: #{{ $activeShift->id }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-50 p-4 border border-slate-100 rounded-2xl">
                                <span class="text-xs text-slate-500 block uppercase tracking-wider mb-1">Outlet</span>
                                <span class="text-base font-bold text-slate-800">{{ $activeShift->outlet->name ?? '-' }} ({{ $activeShift->outlet->code ?? '-' }})</span>
                            </div>
                            <div class="bg-slate-50 p-4 border border-slate-100 rounded-2xl">
                                <span class="text-xs text-slate-500 block uppercase tracking-wider mb-1">Kasir</span>
                                <span class="text-base font-bold text-slate-800">{{ $activeShift->user->name ?? '-' }}</span>
                            </div>
                            <div class="bg-slate-50 p-4 border border-slate-100 rounded-2xl">
                                <span class="text-xs text-slate-500 block uppercase tracking-wider mb-1">Mulai Shift</span>
                                <span class="text-base font-bold text-slate-800">{{ $activeShift->started_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="bg-slate-50 p-4 border border-slate-100 rounded-2xl">
                                <span class="text-xs text-slate-500 block uppercase tracking-wider mb-1">Saldo Awal</span>
                                <span class="text-base font-bold text-amber-600">Rp {{ number_format($activeShift->opening_balance, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Info box -->
                        <div class="mt-8 p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                            <h4 class="text-sm font-bold text-slate-800 mb-2">Tips Penggunaan</h4>
                            <p class="text-slate-500 text-xs leading-relaxed">
                                Untuk melayani penjualan langsung kasir walk-in, silakan buka menu <a href="{{ route('pos.walk-in') }}" class="text-amber-600 font-bold hover:underline">Walk-in POS</a> pada menu bar di atas.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- SIDEBAR - CLOSE SHIFT ACTION -->
                <div class="md:col-span-1">
                    <div class="bg-white border border-slate-200 rounded-3xl shadow-xl p-6 sticky top-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-slate-800">Tutup Shift Kasir</h3>
                            <button wire:click="$toggle('isClosingModalOpen')" class="text-slate-400 hover:text-slate-600 md:hidden">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <p class="text-xs text-slate-500 mb-6">Sebelum menutup shift, harap hitung uang fisik akhir yang ada di laci kasir dan masukkan nominalnya di bawah ini.</p>

                        <form wire:submit.prevent="closeShift({{ $activeShift->id }})">
                            <div class="mb-5">
                                <label for="closing_balance" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Saldo Fisik Akhir (IDR)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 font-medium">Rp</span>
                                    <input type="number" wire:model="closing_balance" id="closing_balance" placeholder="0" class="block w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all duration-300">
                                </div>
                                @error('closing_balance') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 text-white font-bold rounded-2xl shadow-lg hover:shadow-rose-500/10 transform hover:-translate-y-0.5 transition-all duration-200">
                                Tutup Shift Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
