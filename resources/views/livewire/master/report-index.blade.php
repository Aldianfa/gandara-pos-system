<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 space-y-4 md:space-y-0">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Laporan & Statistik Penjualan</h1>
                <p class="text-sm text-slate-500 mt-1">Pantau performa keuangan toko, produk terlaris, dan log shift kasir secara real-time.</p>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-end">
                <div>
                    <label for="startDate" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                    <input type="date" wire:model.live="startDate" id="startDate" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                </div>
                <div>
                    <label for="endDate" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Selesai</label>
                    <input type="date" wire:model.live="endDate" id="endDate" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                </div>
                <div>
                    <label for="selectedOutletId" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Outlet</label>
                    <select wire:model.live="selectedOutletId" id="selectedOutletId" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        <option value="">Semua Outlet</option>
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Sub-Tabs Navigation for Reports -->
        <div class="flex items-center space-x-2 bg-slate-100 p-1.5 rounded-2xl w-max mb-6">
            <button wire:click="$set('activeReportTab', 'summary')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $activeReportTab === 'summary' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                Ringkasan Omzet
            </button>
            <button wire:click="$set('activeReportTab', 'products')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $activeReportTab === 'products' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                Roti Terlaris
            </button>
            <button wire:click="$set('activeReportTab', 'shifts')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $activeReportTab === 'shifts' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                Riwayat Shift Kasir
            </button>
            <button wire:click="$set('activeReportTab', 'transactions')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $activeReportTab === 'transactions' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                Daftar Transaksi
            </button>
        </div>

        <!-- TAB CONTENT AREA -->
        @if ($activeReportTab === 'summary')
            <!-- 1. SUMMARY PANEL -->
            <div class="space-y-8">
                <!-- Financial Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[140px]">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Omzet Penjualan</span>
                        <div class="mt-4">
                            <span class="text-3xl font-black text-slate-950">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</span>
                            <span class="block text-[11px] text-slate-400 mt-1 font-semibold">Berdasarkan order status selesai</span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[140px]">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Penerimaan Uang</span>
                        <div class="mt-4">
                            <span class="text-3xl font-black text-emerald-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                            <span class="block text-[11px] text-slate-400 mt-1 font-semibold">Total kas terkumpul (DP + Pelunasan)</span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[140px]">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Jumlah Transaksi POS</span>
                        <div class="mt-4">
                            <span class="text-3xl font-black text-slate-950">{{ $txCount }} Transaksi</span>
                            <span class="block text-[11px] text-slate-400 mt-1 font-semibold">Total antrean masuk periode ini</span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[140px]">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Rasio Tipe Transaksi</span>
                        <div class="mt-4 flex items-center justify-between text-xs font-bold text-slate-700">
                            <div>
                                <span class="text-lg font-black text-slate-950">{{ $walkInCount }}</span>
                                <span class="block text-[10px] text-slate-400 font-semibold">Walk-in</span>
                            </div>
                            <div class="border-l border-slate-200 h-8"></div>
                            <div>
                                <span class="text-lg font-black text-slate-950">{{ $preOrderCount }}</span>
                                <span class="block text-[10px] text-slate-400 font-semibold">Pre-Order</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payments breakdown statistics -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm max-w-xl">
                    <h3 class="text-base font-extrabold text-slate-800 mb-6">Penerimaan Berdasarkan Metode Pembayaran</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center text-xs font-bold mb-1.5">
                                <span class="text-slate-600">Tunai / Cash</span>
                                <span class="text-slate-900">Rp {{ number_format($totalCash, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-amber-500 h-full rounded-full" style="width: {{ $totalRevenue > 0 ? ($totalCash / $totalRevenue) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center text-xs font-bold mb-1.5">
                                <span class="text-slate-600">QRIS</span>
                                <span class="text-slate-900">Rp {{ number_format($totalQris, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $totalRevenue > 0 ? ($totalQris / $totalRevenue) * 100 : 0 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center text-xs font-bold mb-1.5">
                                <span class="text-slate-600">Transfer Bank</span>
                                <span class="text-slate-900">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-blue-500 h-full rounded-full" style="width: {{ $totalRevenue > 0 ? ($totalTransfer / $totalRevenue) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif ($activeReportTab === 'products')
            <!-- 2. TOP PRODUCTS LIST -->
            <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-base font-extrabold text-slate-800">10 Varian Roti Terlaris</h3>
                    <span class="text-xs text-slate-400 font-semibold">Diurutkan dari total kuantitas order terbanyak</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Peringkat</th>
                                <th class="px-6 py-4">Nama Produk / Roti</th>
                                <th class="px-6 py-4 text-center">Kuantitas Terjual</th>
                                <th class="px-6 py-4 text-right">Total Nilai Penjualan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                            @forelse($topProducts as $index => $prod)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-[10px] font-bold {{ $index === 0 ? 'bg-amber-100 text-amber-800' : ($index === 1 ? 'bg-slate-200 text-slate-800' : ($index === 2 ? 'bg-orange-100 text-orange-850' : 'bg-slate-50 text-slate-500')) }}">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-900">{{ $prod->product_name }}</td>
                                    <td class="px-6 py-4 text-center font-bold text-slate-900">{{ $prod->total_qty }} pcs</td>
                                    <td class="px-6 py-4 text-right font-black text-slate-950">Rp {{ number_format($prod->total_sales, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">Belum ada data penjualan roti selesai untuk periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @elseif ($activeReportTab === 'shifts')
            <!-- 3. SHIFT HISTORY LOGS -->
            <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100">
                    <h3 class="text-base font-extrabold text-slate-800">Catatan Audit Shift Kasir</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Kasir / Staff</th>
                                <th class="px-6 py-4">Outlet</th>
                                <th class="px-6 py-4">Waktu Buka / Tutup</th>
                                <th class="px-6 py-4 text-right">Modal Awal</th>
                                <th class="px-6 py-4 text-right">Kas Diterima</th>
                                <th class="px-6 py-4 text-right">Selisih Kas</th>
                                <th class="px-6 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                            @forelse($shifts as $sf)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $sf->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5 font-normal">{{ $sf->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $sf->outlet->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-slate-500">
                                        <div>Buka: {{ $sf->started_at->format('d M Y H:i') }}</div>
                                        <div class="mt-0.5 text-[10px]">Tutup: {{ $sf->ended_at ? $sf->ended_at->format('d M Y H:i') : 'Aktif / Belum Tutup' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($sf->opening_balance, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-emerald-700">Rp {{ number_format($this->getShiftCashReceived($sf->id), 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if($sf->ended_at)
                                            @php
                                                $cashReceived = $this->getShiftCashReceived($sf->id);
                                                $expectedCash = $sf->opening_balance + $cashReceived;
                                                $diff = $sf->closing_balance - $expectedCash;
                                            @endphp
                                            @if($diff === 0)
                                                <span class="text-emerald-700">Cocok (Rp0)</span>
                                            @elseif($diff > 0)
                                                <span class="text-amber-600">Surplus (+Rp{{ number_format($diff, 0, ',', '.') }})</span>
                                            @else
                                                <span class="text-rose-600">Kurang (Rp{{ number_format($diff, 0, ',', '.') }})</span>
                                            @endif
                                        @else
                                            <span class="text-slate-400 font-normal">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($sf->ended_at)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">CLOSED</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 animate-pulse">ACTIVE</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">Tidak ada log shift tercatat dalam periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $shifts->links() }}
                </div>
            </div>

        @elseif ($activeReportTab === 'transactions')
            <!-- 4. TRANSACTIONS LIST REGISTRY -->
            <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-base font-extrabold text-slate-800">Daftar Transaksi Lengkap</h3>
                    <span class="text-xs text-slate-400 font-semibold">Menampilkan semua order walk-in dan pre-order</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Nomor Order / Antrean</th>
                                <th class="px-6 py-4">Customer</th>
                                <th class="px-6 py-4">Waktu Order</th>
                                <th class="px-6 py-4">Tipe</th>
                                <th class="px-6 py-4 text-right">Total Tagihan</th>
                                <th class="px-6 py-4 text-center">Status Bayar</th>
                                <th class="px-6 py-4 text-center">Status Oven</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                            @forelse($transactions as $tx)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $tx->order_number }}</div>
                                        @if($tx->queue_number)
                                            <div class="text-[10px] text-amber-600 mt-0.5">Antrean: #{{ $tx->queue_number }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-900">
                                        {{ $tx->customer ? $tx->customer->name : 'Pelanggan Walk-in' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $tx->ordered_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tx->order_type === 'WALK_IN' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }}">
                                            {{ $tx->order_type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-black text-slate-950">
                                        Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($tx->payment_status === 'PAID')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">LUNAS</span>
                                        @elseif($tx->payment_status === 'PARTIAL')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-800">DP (SEBAGIAN)</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">BELUM BAYAR</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($tx->status === 'COMPLETED')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-650">SELESAI</span>
                                        @elseif($tx->status === 'READY')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">SIAP AMBIL</span>
                                        @elseif($tx->status === 'WAITING')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">PROSES OVEN</span>
                                        @elseif($tx->status === 'SCHEDULED')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">TERJADWAL</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">Tidak ada transaksi ditemukan untuk filter saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
