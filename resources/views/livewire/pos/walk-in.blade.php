<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Toast Alerts -->
        @if (session()->has('success'))
            <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        @if(!$activeShift)
            <!-- SHIFT SECURITY GUARD BLOCKED STATE -->
            <div class="bg-white border border-slate-200 rounded-3xl shadow-xl p-12 text-center flex flex-col items-center justify-center">
                <div class="p-4 bg-amber-50 text-amber-600 rounded-full mb-6 border border-amber-100">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight mb-2">Shift Belum Dibuka</h3>
                <p class="text-slate-500 max-w-md mb-8">Kasir wajib membuka shift aktif sebelum dapat melayani transaksi pembayaran POS Walk-in.</p>
                <a href="{{ route('dashboard') }}" class="py-3 px-8 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/20 transition-all duration-200">
                    Buka Shift Sekarang
                </a>
            </div>
        @else
            <!-- TABS NAVIGATION: STEP 1 -> STEP 2 FLOW -->
            <div class="flex items-center space-x-2 bg-slate-100 p-1.5 rounded-2xl w-max mb-6">
                <button wire:click="$set('activeTab', 'new')" class="flex items-center space-x-2 px-6 py-2.5 rounded-xl text-sm font-bold transition-all {{ $activeTab === 'new' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                    <span class="text-amber-550">1.</span>
                    <span>Buat Pesanan Baru</span>
                </button>
                <button wire:click="$set('activeTab', 'queues')" class="flex items-center space-x-2 px-6 py-2.5 rounded-xl text-sm font-bold transition-all relative {{ $activeTab === 'queues' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                    <span class="text-amber-550">2.</span>
                    <span>Proses Bayar Antrean</span>
                    @if(count($todayQueues) > 0)
                        <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-sm">{{ count($todayQueues) }}</span>
                    @endif
                </button>
                <button wire:click="$set('activeTab', 'preorders')" class="flex items-center space-x-2 px-6 py-2.5 rounded-xl text-sm font-bold transition-all relative {{ $activeTab === 'preorders' ? 'bg-white text-slate-900 shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                    <span class="text-amber-550">3.</span>
                    <span>Pelunasan Pre-Order</span>
                    @if(count($todayPreOrders) > 0)
                        <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-sm">{{ count($todayPreOrders) }}</span>
                    @endif
                </button>
            </div>

            <!-- MAIN GRID CONTENT BASED ON ACTIVE TAB -->
            @if ($activeTab === 'new')
                <!-- TAB 1: CREATE OR EDIT ORDER -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- LEFT COLUMN: PRODUCTS SELECTION (8/12) -->
                    <div class="lg:col-span-8 space-y-6">
                        @if($editingOrderId && $editingOrder)
                            <!-- ORDER EDITING WARNING BANNER -->
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex justify-between items-center shadow-sm">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-amber-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <span class="text-sm font-bold">Mode Edit: Mengubah Pesanan Antrean #{{ $editingOrder->queue_number }} ({{ $editingOrder->order_number }})</span>
                                </div>
                                <button wire:click="cancelEditingOrder" class="px-3 py-1 bg-amber-200 hover:bg-amber-300 text-amber-950 font-bold rounded-lg text-xs transition-colors">
                                    Batalkan Edit
                                </button>
                            </div>
                        @endif

                        <!-- Filters & Search Bar -->
                        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input type="text" wire:model.live="search" placeholder="Cari nama roti, SKU, atau kategori..." class="block w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                            </div>

                            <!-- Horizontal Categories pills scroll -->
                            <div class="flex items-center space-x-2 overflow-x-auto pb-2 scrollbar-none">
                                <button wire:click="$set('selectedCategory', '')" class="whitespace-nowrap px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ empty($selectedCategory) ? 'bg-amber-500 text-white shadow-md' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}">
                                    Semua Kategori
                                </button>
                                @foreach($categories as $category)
                                    <button wire:click="$set('selectedCategory', '{{ $category->id }}')" class="whitespace-nowrap px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $selectedCategory == $category->id ? 'bg-amber-500 text-white shadow-md' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}">
                                        {{ $category->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Products Grid -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($products as $product)
                                <button wire:click="addToCart({{ $product->id }})" class="group bg-white border border-slate-200 hover:border-amber-400 rounded-3xl p-5 text-left shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-h-[160px] relative overflow-hidden">
                                    <span class="text-[10px] uppercase tracking-wider text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded-md mb-2 w-max">{{ $product->category->name ?? '-' }}</span>
                                    
                                    <div>
                                        <h4 class="font-extrabold text-slate-800 leading-tight group-hover:text-amber-600 transition-colors text-base">{{ $product->name }}</h4>
                                        <span class="text-xs text-slate-400 font-mono mt-1 block">{{ $product->sku }}</span>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between w-full">
                                        <span class="text-base font-black text-slate-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <span class="p-1.5 bg-slate-50 group-hover:bg-amber-500 group-hover:text-white rounded-xl text-slate-400 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: SHOPPING CART PANEL (4/12) -->
                    <div class="lg:col-span-4 bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden flex flex-col justify-between sticky top-6">
                        <!-- Title & Header -->
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                            <h3 class="text-lg font-bold text-slate-800">{{ $editingOrderId ? 'Detail Edit Pesanan' : 'Keranjang Belanja' }}</h3>
                            <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-xs font-semibold">{{ count($cart) }} Roti</span>
                        </div>

                        <!-- Cart Item Rows List -->
                        <div class="p-6 divide-y divide-slate-100 overflow-y-auto max-h-[320px] flex-grow">
                            @forelse($cart as $item)
                                <div class="py-4 first:pt-0 last:pb-0 flex justify-between items-start space-x-3">
                                    <div class="flex-grow">
                                        <div class="font-bold text-slate-800 text-sm leading-tight">{{ $item['name'] }}</div>
                                        <div class="text-xs text-slate-400 mt-1 font-semibold">Rp {{ number_format($item['price'], 0, ',', '.') }} × {{ $item['quantity'] }}</div>
                                        
                                        <!-- Notes text input -->
                                        <input type="text" wire:model.blur="cart.{{ $item['product_id'] }}.notes" placeholder="Catatan item..." class="mt-2 block w-full px-2.5 py-1 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                    </div>
                                    <div class="flex flex-col items-end justify-between min-h-[64px]">
                                        <span class="text-sm font-bold text-slate-900">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                        
                                        <!-- Incrementor action buttons -->
                                        <div class="flex items-center space-x-1.5 mt-2">
                                            <button wire:click="decrementQuantity({{ $item['product_id'] }})" class="p-1 text-slate-500 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"></path></svg>
                                            </button>
                                            <span class="text-xs font-bold text-slate-700 w-4 text-center">{{ $item['quantity'] }}</span>
                                            <button wire:click="incrementQuantity({{ $item['product_id'] }})" class="p-1 text-slate-500 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    <p class="text-sm">Silakan pilih produk di kiri.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Checkout Details Panel (Sticky bottom) -->
                        <div class="p-6 bg-slate-50 border-t border-slate-100 space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-500 text-sm font-semibold">Total Belanja</span>
                                <span class="text-2xl font-black text-slate-900">Rp {{ number_format($this->getCartTotal(), 0, ',', '.') }}</span>
                            </div>

                            @if($editingOrderId)
                                <button wire:click="checkout" class="w-full py-4 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5 transition-all duration-200">
                                    Simpan Perubahan Order
                                </button>
                            @else
                                <button wire:click="checkout" class="w-full py-4 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5 transition-all duration-200">
                                    Simpan Order & Cetak Antrean
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

            @elseif ($activeTab === 'queues')
                <!-- TAB 2: ACTIVE QUEUES LIST -->
                <div class="space-y-6">
                    <!-- Search bar specifically for queues -->
                    <div class="bg-white border border-slate-200 rounded-3xl p-4 shadow-sm max-w-xl">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <input type="text" wire:model.live="queueSearch" placeholder="Cari nomor antrean (contoh: A001)..." class="block w-full pl-12 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- Today's Unpaid Active Queues Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($todayQueues as $ord)
                            <div class="bg-white border border-slate-200 hover:border-slate-350 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[200px] relative transition-all duration-250">
                                <div>
                                    <div class="flex items-center justify-between w-full mb-3">
                                        <div>
                                            <span class="text-3xl font-black text-slate-900 tracking-tight block">{{ $ord->queue_number ?: 'PRE-ORDER' }}</span>
                                            <span class="text-xs font-bold text-slate-700 mt-1 block">Pelanggan: {{ $ord->customer ? $ord->customer->name : 'Walk-in' }}</span>
                                        </div>
                                        <div>
                                            @if($ord->status === 'READY')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 animate-pulse">SIAP AMBIL</span>
                                            @elseif($ord->status === 'WAITING')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">PROSES OVEN</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="text-xs font-mono text-slate-400 mb-2">{{ $ord->order_number }}</div>
                                    <div class="text-[11px] font-semibold text-slate-500">Antrean masuk: {{ $ord->ordered_at->format('H:i') }} ({{ $ord->ordered_at->diffForHumans() }})</div>
                                </div>

                                <!-- Items List summary -->
                                <div class="my-4 py-2 border-t border-b border-slate-100 space-y-1 text-xs text-slate-600">
                                    @foreach($ord->items->take(3) as $it)
                                        <div class="flex justify-between">
                                            <span>{{ $it->product_name }}</span>
                                            <span class="font-bold text-slate-800">x{{ $it->quantity }}</span>
                                        </div>
                                    @endforeach
                                    @if($ord->items->count() > 3)
                                        <div class="text-[10px] text-slate-400 italic">+ {{ $ord->items->count() - 3 }} item lainnya...</div>
                                    @endif
                                </div>

                                <div class="flex justify-between items-center w-full mb-4">
                                    <span class="text-xs text-slate-500 font-semibold">Total Tagihan</span>
                                    <span class="text-lg font-black text-slate-900">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</span>
                                </div>

                                <!-- CASHIER ACTIONS ON CARD -->
                                <div class="grid grid-cols-2 gap-2 mt-2 pt-3 border-t border-slate-50">
                                    <button wire:click="startEditingOrder({{ $ord->id }})" class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs flex items-center justify-center transition-colors">
                                        Ubah Roti
                                    </button>
                                    <button wire:click="openPayModal({{ $ord->id }})" class="py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs flex items-center justify-center transition-colors shadow-sm shadow-emerald-500/10">
                                        Bayar
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-16 text-center text-slate-400 bg-white border border-slate-200 rounded-3xl shadow-sm">
                                <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                <p class="text-sm">Tidak ada transaksi antrean belum dibayar hari ini.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination Links -->
                    <div class="mt-6">
                        {{ $todayQueues->links() }}
                    </div>
                </div>

            @elseif ($activeTab === 'preorders')
                <!-- TAB 3: TODAY'S PRE-ORDERS PICKUP & SETTLEMENT -->
                <div class="space-y-6">
                    <!-- Search bar specifically for pre-orders -->
                    <div class="bg-white border border-slate-200 rounded-3xl p-4 shadow-sm max-w-xl">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <input type="text" wire:model.live="queueSearch" placeholder="Cari nama customer, nomor order, telepon..." class="block w-full pl-12 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- Today's Pre-Orders Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($todayPreOrders as $ord)
                            @php
                                $dpPaid = $ord->payments->where('payment_type', 'DP')->sum('amount');
                                $remaining = $ord->total_amount - $dpPaid;
                            @endphp
                            <div class="bg-white border border-slate-200 hover:border-slate-350 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[220px] relative transition-all duration-250">
                                <div>
                                    <div class="flex items-center justify-between w-full mb-3">
                                        <div>
                                            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Ambil Jam: {{ $ord->pickup_time ? \Carbon\Carbon::parse($ord->pickup_time)->format('H:i') : '-' }}</span>
                                            <span class="text-xl font-black text-slate-900 tracking-tight mt-1 block">Pelanggan: {{ $ord->customer ? $ord->customer->name : '-' }}</span>
                                        </div>
                                        <div>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">PRE-ORDER</span>
                                        </div>
                                    </div>

                                    <div class="text-xs font-mono text-slate-450 mb-2">{{ $ord->order_number }}</div>
                                    <div class="text-[11px] font-semibold text-slate-500">Telepon/WA: {{ $ord->customer ? $ord->customer->phone : '-' }}</div>
                                </div>

                                <!-- Items List summary -->
                                <div class="my-4 py-2 border-t border-b border-slate-100 space-y-1 text-xs text-slate-650">
                                    @foreach($ord->items->take(3) as $it)
                                        <div class="flex justify-between">
                                            <span>{{ $it->product_name }}</span>
                                            <span class="font-bold text-slate-800">x{{ $it->quantity }}</span>
                                        </div>
                                    @endforeach
                                    @if($ord->items->count() > 3)
                                        <div class="text-[10px] text-slate-400 italic">+ {{ $ord->items->count() - 3 }} item lainnya...</div>
                                    @endif
                                </div>

                                <!-- Financial details -->
                                <div class="space-y-1.5 text-xs border-b border-slate-50 pb-3 mb-4">
                                    <div class="flex justify-between text-slate-500">
                                        <span>Total Tagihan:</span>
                                        <span>Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-emerald-700 font-semibold">
                                        <span>DP Sudah Masuk:</span>
                                        <span>Rp {{ number_format($dpPaid, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-rose-700 font-black text-sm">
                                        <span>Sisa Pelunasan:</span>
                                        <span>Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <!-- CASHIER ACTIONS ON PRE-ORDER CARD -->
                                <div class="grid grid-cols-2 gap-2 mt-2 pt-3 border-t border-slate-50">
                                    <button wire:click="startEditingOrder({{ $ord->id }})" class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs flex items-center justify-center transition-colors">
                                        Ubah Roti
                                    </button>
                                    <button wire:click="openPayModal({{ $ord->id }})" class="py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs flex items-center justify-center transition-colors shadow-sm shadow-emerald-500/10">
                                        Bayar Sisa
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-16 text-center text-slate-400 bg-white border border-slate-200 rounded-3xl shadow-sm">
                                <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                <p class="text-sm">Tidak ada jadwal pengambilan pre-order hari ini.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination Links -->
                    <div class="mt-6">
                        {{ $todayPreOrders->links() }}
                    </div>
                </div>
            @endif
        @endif

        <!-- CHECKOUT SUCCESS RECEIPT SUMMARY MODAL (Tab 1) -->
        @if ($isSuccessModalOpen && $lastOrder)
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                <div class="bg-white border border-slate-200 rounded-3xl w-full max-w-sm shadow-2xl p-6 relative animate-scale-up">
                    <div class="text-center space-y-4">
                        <div class="mx-auto w-12 h-12 bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800">Order Berhasil Dibuat</h4>
                        <p class="text-slate-500 text-xs font-medium">Struk Antrean Penjualan Walk-in</p>
                    </div>

                    <!-- Struk Mockup Container -->
                    <div class="mt-6 p-4 bg-slate-50 border border-slate-200 rounded-2xl font-mono text-xs space-y-3 text-slate-700">
                        <div class="text-center border-b border-dashed border-slate-200 pb-2">
                            <div class="font-extrabold text-sm uppercase text-slate-800">GANDARA BAKERY</div>
                            <div class="text-[10px] text-slate-400">{{ $lastOrder->outlet->name ?? '-' }}</div>
                        </div>

                        <!-- Big Queue Number Indicator -->
                        <div class="text-center py-2">
                            <span class="text-slate-400 text-[10px] uppercase block tracking-wider font-sans font-bold">Nomor Antrean</span>
                            <span class="text-4xl font-black text-slate-900 block my-1">{{ $lastOrder->queue_number }}</span>
                            <span class="text-[10px] text-amber-600 font-semibold bg-amber-50 border border-amber-100 rounded-full px-2 py-0.5">Status: WAITING</span>
                        </div>

                        <div class="border-t border-b border-dashed border-slate-200 py-2 space-y-1 text-[10px]">
                            <div>No. Order: {{ $lastOrder->order_number }}</div>
                            <div>Tanggal: {{ $lastOrder->ordered_at->format('d/m/Y H:i') }}</div>
                            <div>Kasir: {{ Auth::user()->name }}</div>
                        </div>

                        <!-- Items list -->
                        <div class="space-y-1.5 pt-1 text-[10px]">
                            @foreach ($lastOrder->items as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->product_name }} (x{{ $item->quantity }})</span>
                                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-dashed border-slate-200 pt-2 space-y-1 text-[10px] font-bold">
                            <div class="flex justify-between">
                                <span>TOTAL</span>
                                <span class="text-slate-950">Rp {{ number_format($lastOrder->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-normal text-slate-500">
                                <span>Status Pembayaran</span>
                                <span class="text-rose-600">UNPAID (Bayar saat pickup)</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-2">
                        <button onclick="window.print()" class="flex-grow py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors flex items-center justify-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Print Struk
                        </button>
                        <button wire:click="closeSuccessModal" class="flex-grow py-3 px-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-xl text-xs shadow-md transition-all">
                            Kembali
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- PROCESS PAYMENT MODAL DIALOG (Tab 2 & 3) -->
        @if ($isPayModalOpen && $payOrder)
            @php
                $dpPaid = $payOrder->payments->where('payment_type', 'DP')->sum('amount');
                $remaining = $payOrder->total_amount - $dpPaid;
            @endphp
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                <div class="bg-white border border-slate-200 rounded-3xl w-full max-w-md shadow-2xl p-6 relative animate-scale-up">
                    <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Pembayaran Kasir</span>
                            <h3 class="text-xl font-black text-slate-800">{{ $payOrder->queue_number ? 'Antrean ' . $payOrder->queue_number : 'Pre-Order ' . $payOrder->order_number }}</h3>
                        </div>
                        <button wire:click="closePayModal" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <!-- Receipt Details inside pay modal -->
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl mb-4 text-xs font-mono space-y-2 text-slate-700">
                        <div class="font-bold text-slate-800 mb-1">Rincian Roti:</div>
                        @foreach ($payOrder->items as $it)
                            <div class="flex justify-between">
                                <span>{{ $it->product_name }} (x{{ $it->quantity }})</span>
                                <span>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        
                        <div class="border-t border-dashed border-slate-250 pt-2 flex justify-between font-bold text-slate-700">
                            <span>TOTAL BELANJA</span>
                            <span>Rp {{ number_format($payOrder->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($payOrder->order_type === 'PRE_ORDER')
                            <div class="flex justify-between text-emerald-800">
                                <span>DP SUDAH DIBAYAR</span>
                                <span>Rp {{ number_format($dpPaid, 0, ',', '.') }}</span>
                            </div>
                            <div class="border-t border-dashed border-slate-250 pt-2 flex justify-between font-black text-rose-700 text-sm">
                                <span>SISA PELUNASAN</span>
                                <span>Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <form wire:submit.prevent="processPayment" class="space-y-4">
                        <!-- Select Payment Method -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Pilih Metode Pembayaran</label>
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" wire:click="$set('payMethod', 'CASH')" class="py-2.5 rounded-xl border text-xs font-bold transition-all {{ $payMethod === 'CASH' ? 'border-amber-500 bg-amber-50 text-amber-700 font-extrabold shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                                    Tunai
                                </button>
                                <button type="button" wire:click="$set('payMethod', 'QRIS')" class="py-2.5 rounded-xl border text-xs font-bold transition-all {{ $payMethod === 'QRIS' ? 'border-amber-500 bg-amber-50 text-amber-700 font-extrabold shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                                    QRIS
                                </button>
                                <button type="button" wire:click="$set('payMethod', 'TRANSFER')" class="py-2.5 rounded-xl border text-xs font-bold transition-all {{ $payMethod === 'TRANSFER' ? 'border-amber-500 bg-amber-50 text-amber-700 font-extrabold shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                                    Transfer
                                </button>
                            </div>
                        </div>

                        @if ($payMethod === 'CASH')
                            <div>
                                <label for="payAmountPaid" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nominal Uang Tunai Diterima</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 font-semibold text-xs">Rp</span>
                                    <input type="number" wire:model.live="payAmountPaid" id="payAmountPaid" class="block w-full pl-8 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-sm">
                                </div>

                                <!-- quick buttons -->
                                <div class="grid grid-cols-4 gap-1.5 mt-2">
                                    <button type="button" wire:click="$set('payAmountPaid', {{ $remaining }})" class="py-1 text-[10px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">Pas</button>
                                    <button type="button" wire:click="$set('payAmountPaid', 20000)" class="py-1 text-[10px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">20k</button>
                                    <button type="button" wire:click="$set('payAmountPaid', 50000)" class="py-1 text-[10px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">50k</button>
                                    <button type="button" wire:click="$set('payAmountPaid', 100000)" class="py-1 text-[10px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">100k</button>
                                </div>

                                @if ((float)$payAmountPaid > $remaining)
                                    <div class="flex justify-between items-center text-xs font-semibold p-2.5 bg-amber-50 border border-amber-100 rounded-xl mt-3 text-amber-800">
                                        <span>Kembalian untuk Customer:</span>
                                        <span class="font-extrabold">Rp {{ number_format((float)$payAmountPaid - $remaining, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div>
                            <label for="payNotes" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Catatan Tambahan (Optional)</label>
                            <input type="text" wire:model="payNotes" id="payNotes" placeholder="Contoh: uang kembalian didonasikan" class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 text-xs">
                        </div>

                        <div class="pt-2 flex space-x-2">
                            <button type="button" wire:click="closePayModal" class="flex-grow py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors">
                                Batalkan
                            </button>
                            <button type="submit" class="flex-grow py-3 px-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-xl text-xs shadow-md transition-all">
                                Konfirmasi & Bayar Lunas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
