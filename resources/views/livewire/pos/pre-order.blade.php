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
                <p class="text-slate-500 max-w-md mb-8">Kasir wajib membuka shift aktif sebelum dapat melayani pencatatan Pre-Order / MBO.</p>
                <a href="{{ route('dashboard') }}" class="py-3 px-8 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/20 transition-all duration-200">
                    Buka Shift Sekarang
                </a>
            </div>
        @else
            <!-- MAIN PRE-ORDER GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- LEFT COLUMN: PRODUCTS SELECTION (7/12) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-extrabold text-slate-900">Katalog Roti Pre-Order</h2>
                            <span class="text-xs text-slate-400 font-medium">Pilih item untuk dijadwalkan</span>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <input type="text" wire:model.live="search" placeholder="Cari roti manis, roti tawar, SKU..." class="block w-full pl-12 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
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
                            <button wire:click="addToCart({{ $product->id }})" class="group bg-white border border-slate-200 hover:border-amber-400 rounded-3xl p-5 text-left shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-h-[150px] relative overflow-hidden">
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

                <!-- RIGHT COLUMN: PRE-ORDER BOOKING PANEL (5/12) -->
                <div class="lg:col-span-5 bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden flex flex-col justify-between sticky top-6">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="text-lg font-bold text-slate-800">Form Pre-Order / Booking</h3>
                        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-xs font-semibold">{{ count($cart) }} Items</span>
                    </div>

                    <!-- Cart items inside pre-order sidebar -->
                    <div class="p-6 divide-y divide-slate-100 overflow-y-auto max-h-[220px] border-b border-slate-50">
                        @forelse($cart as $item)
                            <div class="py-3 flex justify-between items-start space-x-3 text-sm">
                                <div class="flex-grow">
                                    <div class="font-bold text-slate-800 leading-tight">{{ $item['name'] }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">Rp {{ number_format($item['price'], 0, ',', '.') }} × {{ $item['quantity'] }}</div>
                                    <input type="text" wire:model.blur="cart.{{ $item['product_id'] }}.notes" placeholder="Catatan roti..." class="mt-2 block w-full px-2.5 py-1 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                </div>
                                <div class="flex flex-col items-end justify-between min-h-[56px] flex-shrink-0">
                                    <span class="font-bold text-slate-900">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                    <div class="flex items-center space-x-1.5 mt-2">
                                        <button wire:click="decrementQuantity({{ $item['product_id'] }})" class="p-1 text-slate-500 bg-slate-50 hover:bg-slate-100 rounded-lg">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"></path></svg>
                                        </button>
                                        <span class="text-xs font-bold text-slate-700 w-4 text-center">{{ $item['quantity'] }}</span>
                                        <button wire:click="incrementQuantity({{ $item['product_id'] }})" class="p-1 text-slate-500 bg-slate-50 hover:bg-slate-100 rounded-lg">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-2 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                <p class="text-xs">Keranjang belanja pre-order kosong.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Scheduling & Customer & DP Form Area -->
                    <form wire:submit.prevent="savePreOrder" class="p-6 bg-slate-50 space-y-4">
                        <!-- 1. PICKUP DATETIME SCHEDULER -->
                        <div>
                            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block mb-2">1. Jadwal Pengambilan (Pickup)</span>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="pickup_date" class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggal</label>
                                    <input type="date" wire:model="pickup_date" id="pickup_date" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                                </div>
                                <div>
                                    <label for="pickup_time" class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Jam</label>
                                    <input type="time" wire:model="pickup_time" id="pickup_time" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                                </div>
                            </div>
                        </div>

                        <!-- 2. CUSTOMER SELECTION -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">2. Data Pelanggan</span>
                                <button type="button" wire:click="$toggle('isNewCustomer')" class="text-[10px] font-bold text-amber-600 hover:underline">
                                    {{ $isNewCustomer ? 'Pilih Pelanggan Terdaftar' : 'Daftarkan Pelanggan Baru' }}
                                </button>
                            </div>

                            @if ($isNewCustomer)
                                <div class="space-y-3 bg-white p-3 rounded-2xl border border-slate-200">
                                    <div>
                                        <input type="text" wire:model="customerName" placeholder="Nama Pelanggan (contoh: Budi)" class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-1 focus:ring-amber-500">
                                        @error('customerName') <span class="text-[10px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <input type="text" wire:model="customerPhone" placeholder="No. Telepon / WA (contoh: 0812345678)" class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-1 focus:ring-amber-500">
                                        @error('customerPhone') <span class="text-[10px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @else
                                <select wire:model="selectedCustomerId" class="block w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                                    <option value="">-- Cari / Pilih Customer --</option>
                                    @foreach($customers as $cust)
                                        <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->phone ?? 'no-phone' }})</option>
                                    @endforeach
                                </select>
                                @error('selectedCustomerId') <span class="text-[10px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            @endif
                        </div>

                        <!-- 3. DOWN PAYMENT (DP) -->
                        <div class="border-t border-slate-200 pt-3">
                            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block mb-2">3. Uang Muka / DP</span>
                            
                            <div class="grid grid-cols-2 gap-3 items-end">
                                <div>
                                    <label for="dp_amount" class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nominal Uang Muka (IDR)</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-xs font-semibold">Rp</span>
                                        <input type="number" wire:model.live="dp_amount" id="dp_amount" class="block w-full pl-8 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                                    </div>
                                </div>
                                @if($dp_amount > 0)
                                    <div>
                                        <label for="dp_method" class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Metode Bayar DP</label>
                                        <select wire:model="dp_method" id="dp_method" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-slate-800 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                                            <option value="CASH">Tunai</option>
                                            <option value="QRIS">QRIS</option>
                                            <option value="TRANSFER">Transfer</option>
                                        </select>
                                    </div>
                                @endif
                            </div>

                            <!-- Quick DP buttons -->
                            <div class="grid grid-cols-4 gap-1 mt-2">
                                <button type="button" wire:click="$set('dp_amount', 0)" class="py-1 text-[9px] font-bold bg-slate-200 hover:bg-slate-350 text-slate-600 rounded-lg">Tanpa DP</button>
                                <button type="button" wire:click="$set('dp_amount', 20000)" class="py-1 text-[9px] font-bold bg-slate-200 hover:bg-slate-350 text-slate-600 rounded-lg">Rp20.000</button>
                                <button type="button" wire:click="$set('dp_amount', 50000)" class="py-1 text-[9px] font-bold bg-slate-200 hover:bg-slate-350 text-slate-600 rounded-lg">Rp50.000</button>
                                <button type="button" wire:click="$set('dp_amount', {{ $this->getCartTotal() }})" class="py-1 text-[9px] font-bold bg-slate-200 hover:bg-slate-350 text-slate-600 rounded-lg">Lunas</button>
                            </div>
                        </div>

                        <!-- Summary computations details -->
                        <div class="border-t border-dashed border-slate-200 pt-3 space-y-1.5 text-xs">
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-500">Total Tagihan:</span>
                                <span class="text-slate-900 font-bold">Rp {{ number_format($this->getCartTotal(), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-medium text-amber-700">
                                <span>DP yang dibayar:</span>
                                <span>Rp {{ number_format((float) $dp_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-extrabold text-slate-800">
                                <span>Sisa Pelunasan (saat ambil):</span>
                                <span class="text-rose-600">Rp {{ number_format(max(0, $this->getCartTotal() - (float) $dp_amount), 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5 transition-all duration-200 text-sm">
                            Simpan & Jadwalkan Pre-Order
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- CHECKOUT SUCCESS RECEIPT SUMMARY MODAL -->
        @if ($isSuccessModalOpen && $lastOrder)
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                <div class="bg-white border border-slate-200 rounded-3xl w-full max-w-sm shadow-2xl p-6 relative animate-scale-up">
                    <div class="text-center space-y-4">
                        <div class="mx-auto w-12 h-12 bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800">Pre-Order Terjadwal</h4>
                        <p class="text-slate-500 text-xs font-medium">Tanda Terima Booking Pre-Order / MBO</p>
                    </div>

                    <!-- Struk Mockup Container -->
                    <div class="mt-6 p-4 bg-slate-50 border border-slate-200 rounded-2xl font-mono text-xs space-y-3 text-slate-700">
                        <div class="text-center border-b border-dashed border-slate-200 pb-2">
                            <div class="font-extrabold text-sm uppercase text-slate-800">GANDARA BAKERY</div>
                            <div class="text-[10px] text-slate-400">{{ $lastOrder->outlet->name ?? '-' }}</div>
                        </div>

                        <!-- Date & Time of pickup -->
                        <div class="text-center py-2 bg-amber-50 rounded-xl border border-amber-100 my-2">
                            <span class="text-amber-800 text-[10px] uppercase block tracking-wider font-sans font-bold">Jadwal Ambil (Pickup)</span>
                            <span class="text-base font-black text-amber-900 block my-0.5">{{ $lastOrder->pickup_date ? $lastOrder->pickup_date->format('d M Y') : '-' }}</span>
                            <span class="text-xs font-bold text-amber-950 block">Jam {{ $lastOrder->pickup_time ? \Carbon\Carbon::parse($lastOrder->pickup_time)->format('H:i') : '-' }}</span>
                        </div>

                        <div class="border-t border-b border-dashed border-slate-200 py-2 space-y-1 text-[10px]">
                            <div>No. Order: {{ $lastOrder->order_number }}</div>
                            <div>Pelanggan: <span class="font-bold text-slate-800">{{ $lastOrder->customer->name ?? '-' }}</span></div>
                            <div>Kontak/WA: {{ $lastOrder->customer->phone ?? '-' }}</div>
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
                                <span>TOTAL BELANJA</span>
                                <span class="text-slate-950">Rp {{ number_format($lastOrder->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-normal text-slate-500">
                                <span>Uang Muka / DP</span>
                                <span class="text-emerald-700">Rp {{ number_format($lastOrder->payments->first()->amount ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-rose-700">
                                <span>SISA PELUNASAN</span>
                                <span>Rp {{ number_format($lastOrder->total_amount - ($lastOrder->payments->first()->amount ?? 0), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-normal text-[9px] text-slate-400 pt-1">
                                <span>Status Bayar</span>
                                <span class="uppercase font-bold text-slate-600">{{ $lastOrder->payment_status }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-2">
                        <button onclick="window.print()" class="flex-grow py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors flex items-center justify-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak Struk Booking
                        </button>
                        <button wire:click="closeSuccessModal" class="flex-grow py-3 px-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-xl text-xs shadow-md transition-all">
                            Transaksi Baru
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
