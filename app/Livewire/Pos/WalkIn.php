<?php

namespace App\Livewire\Pos;

use App\Services\ProductCategoryService;
use App\Services\ProductService;
use App\Services\OrderService;
use App\Services\ShiftService;
use App\Services\PaymentService;
use App\Contracts\Repositories\OrderRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class WalkIn extends Component
{
    use WithPagination;

    // Tab state: 'new' (Transaksi Baru / POS Grid), 'queues' (Antrean & Pembayaran)
    public $activeTab = 'new';

    // TAB 1: NEW ORDER PROPERTIES
    public $search = '';
    public $selectedCategory = '';
    public $cart = [];

    // Order Editing Mode (if not null, we are editing this order ID in the POS grid)
    public $editingOrderId = null;

    // Success Modal Summary (New Order Created / Printed Receipt)
    public $lastOrderId = null;
    public $isSuccessModalOpen = false;

    // TAB 2: ACTIVE QUEUES LIST & SEARCH
    public $queueSearch = '';

    // DIRECT PAYMENT MODAL STATE
    public $isPayModalOpen = false;
    public $payOrderId = null;
    public $payMethod = 'CASH';
    public $payAmountPaid = 0;
    public $payNotes = '';

    public function render(ProductService $productService, ProductCategoryService $categoryService, ShiftService $shiftService)
    {
        $user = Auth::user();
        $activeShift = $shiftService->getActiveShift($user->id);

        // TAB 1: Load Catalog Products
        $productsQuery = \App\Models\Product::where('is_active', true);
        if (!empty($this->search)) {
            $productsQuery->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%");
            });
        }
        if (!empty($this->selectedCategory)) {
            $productsQuery->where('category_id', $this->selectedCategory);
        }
        $products = $productsQuery->with('category')->get();

        $categories = $categoryService->getActiveCategories();

        // TAB 2: Load Unpaid Active Queues
        $todayQueues = collect();
        if ($activeShift && $user->outlet_id) {
            $queuesQuery = \App\Models\Order::where('outlet_id', $user->outlet_id)
                ->whereDate('ordered_at', \Carbon\Carbon::today())
                ->where('payment_status', '!=', 'PAID')
                ->with(['items', 'customer']);

            if (!empty($this->queueSearch)) {
                $queuesQuery->where(function ($q) {
                    $q->where('queue_number', 'like', "%{$this->queueSearch}%")
                      ->orWhere('order_number', 'like', "%{$this->queueSearch}%");
                });
            }

            $todayQueues = $queuesQuery->orderBy('ordered_at', 'desc')->paginate(9, ['*'], 'queuesPage');
        }

        // TAB 3: Load Today's Pre-Orders (scheduled for pickup today, unpaid or partial)
        $todayPreOrders = collect();
        if ($activeShift && $user->outlet_id) {
            $preOrdersQuery = \App\Models\Order::where('outlet_id', $user->outlet_id)
                ->where('order_type', 'PRE_ORDER')
                ->whereDate('pickup_date', \Carbon\Carbon::today())
                ->whereIn('payment_status', ['UNPAID', 'PARTIAL'])
                ->with(['items', 'customer', 'payments']);

            if (!empty($this->queueSearch)) {
                $preOrdersQuery->where(function ($q) {
                    $q->where('order_number', 'like', "%{$this->queueSearch}%")
                      ->orWhereHas('customer', function($c) {
                          $c->where('name', 'like', "%{$this->queueSearch}%")
                            ->orWhere('phone', 'like', "%{$this->queueSearch}%");
                      });
                });
            }

            $todayPreOrders = $preOrdersQuery->orderBy('pickup_time', 'asc')->paginate(9, ['*'], 'preordersPage');
        }

        // Resolving dynamic Eloquent structures
        $lastOrder = null;
        if ($this->lastOrderId) {
            $lastOrder = app(OrderRepositoryInterface::class)->find($this->lastOrderId);
        }

        $payOrder = null;
        if ($this->payOrderId) {
            $payOrder = app(OrderRepositoryInterface::class)->find($this->payOrderId);
        }

        $editingOrder = null;
        if ($this->editingOrderId) {
            $editingOrder = app(OrderRepositoryInterface::class)->find($this->editingOrderId);
        }

        return view('livewire.pos.walk-in', [
            'products' => $products,
            'categories' => $categories,
            'activeShift' => $activeShift,
            'todayQueues' => $todayQueues,
            'todayPreOrders' => $todayPreOrders,
            'selectedOrder' => null, // cleaned legacy properties
            'lastOrder' => $lastOrder,
            'payOrder' => $payOrder,
            'editingOrder' => $editingOrder,
        ])->layout('layouts.app');
    }

    // ==========================================
    // CATALOG & CART METHODS (POS)
    // ==========================================

    public function addToCart(int $productId, ProductService $productService)
    {
        $product = $productService->getProduct($productId);
        if (!$product) return;

        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $this->cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => $product->price,
                'quantity' => 1,
                'notes' => '',
            ];
        }
    }

    public function incrementQuantity(int $productId)
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        }
    }

    public function decrementQuantity(int $productId)
    {
        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['quantity'] > 1) {
                $this->cart[$productId]['quantity']--;
            } else {
                unset($this->cart[$productId]);
            }
        }
    }

    public function removeFromCart(int $productId)
    {
        if (isset($this->cart[$productId])) {
            unset($this->cart[$productId]);
        }
    }

    public function getCartTotal()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    // Checkout: Creates order (in normal mode) or updates order (in editing mode)
    public function checkout(OrderService $orderService, ShiftService $shiftService)
    {
        $user = Auth::user();
        $activeShift = $shiftService->getActiveShift($user->id);

        if (!$activeShift) {
            session()->flash('error', 'Anda harus membuka shift sebelum melakukan transaksi.');
            return;
        }

        $total = $this->getCartTotal();
        if ($total <= 0) {
            session()->flash('error', 'Keranjang belanja masih kosong.');
            return;
        }

        try {
            if ($this->editingOrderId) {
                // Save changes to existing order
                $this->saveOrderChanges();
            } else {
                // Create a new unpaid Walk-in order
                $order = $orderService->createWalkInOrder(
                    $user->id,
                    $user->outlet_id,
                    $activeShift->id,
                    array_values($this->cart)
                );

                $this->lastOrderId = $order->id;
                $this->isSuccessModalOpen = true;
                $this->cart = [];
                session()->flash('success', 'Order antrean Walk-in berhasil dibuat.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses order: ' . $e->getMessage());
        }
    }

    public function closeSuccessModal()
    {
        $this->isSuccessModalOpen = false;
        $this->lastOrderId = null;
    }

    // ==========================================
    // ORDER EDITING ACTIONS (LOAD TO CART)
    // ==========================================

    public function startEditingOrder(int $orderId)
    {
        $order = \App\Models\Order::with('items')->find($orderId);
        if (!$order) {
            session()->flash('error', 'Order tidak ditemukan.');
            return;
        }

        $this->editingOrderId = $orderId;
        $this->cart = [];
        
        foreach ($order->items as $item) {
            $product = \App\Models\Product::find($item->product_id);
            $this->cart[$item->product_id] = [
                'product_id' => $item->product_id,
                'name' => $item->product_name,
                'sku' => $product ? $product->sku : '',
                'price' => $item->unit_price,
                'quantity' => $item->quantity,
                'notes' => $item->notes ?? '',
            ];
        }

        $this->activeTab = 'new';
        session()->flash('success', 'Memuat item antrean ' . $order->queue_number . ' ke layar POS. Silakan tambah/kurang item.');
    }

    public function cancelEditingOrder()
    {
        $this->cart = [];
        $this->editingOrderId = null;
        $this->activeTab = 'queues';
    }

    private function saveOrderChanges()
    {
        if (!$this->editingOrderId) return;

        DB::transaction(function () {
            $order = \App\Models\Order::find($this->editingOrderId);
            if (!$order) return;

            // Delete old items
            $order->items()->delete();

            // Insert new items from active cart
            $totalAmount = 0;
            foreach ($this->cart as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $totalAmount += $subtotal;

                \App\Models\OrderItem::create([
                    'order_id' => $this->editingOrderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?: null,
                ]);
            }

            $order->total_amount = $totalAmount;
            $order->save();
        });

        $this->cart = [];
        $this->editingOrderId = null;
        $this->activeTab = 'queues';
        session()->flash('success', 'Perubahan antrean berhasil disimpan.');
    }

    // ==========================================
    // PAYMENT PROCESS (MODAL FLOW)
    // ==========================================

    public function openPayModal(int $orderId)
    {
        $order = \App\Models\Order::with('payments')->find($orderId);
        if ($order) {
            $this->payOrderId = $orderId;
            
            // Sisa pelunasan = total - dp paid
            $dpPaid = $order->payments->where('payment_type', 'DP')->sum('amount');
            $remaining = $order->total_amount - $dpPaid;

            $this->payAmountPaid = $remaining;
            $this->payMethod = 'CASH';
            $this->payNotes = '';
            $this->isPayModalOpen = true;
        }
    }

    public function closePayModal()
    {
        $this->isPayModalOpen = false;
        $this->payOrderId = null;
    }

    public function processPayment(PaymentService $paymentService)
    {
        $user = Auth::user();
        $order = \App\Models\Order::with('payments')->find($this->payOrderId);

        if (!$order) {
            session()->flash('error', 'Order tidak ditemukan.');
            return;
        }

        $dpPaid = $order->payments->where('payment_type', 'DP')->sum('amount');
        $remaining = $order->total_amount - $dpPaid;

        if ($this->payMethod === 'CASH' && (float)$this->payAmountPaid < $remaining) {
            session()->flash('error', 'Jumlah uang tunai dibayarkan kurang dari sisa pelunasan.');
            return;
        }

        try {
            $type = $order->order_type === 'PRE_ORDER' ? 'SETTLEMENT' : 'FULL_PAYMENT';
            $notes = $this->payNotes ?: ($order->order_type === 'PRE_ORDER' ? 'Pelunasan Pre-Order' : 'Pembayaran Walk-in POS');

            $paymentService->processPayment(
                $this->payOrderId,
                (float) $remaining,
                $this->payMethod,
                $type,
                $user->id,
                $notes
            );

            $identifier = $order->queue_number ?: $order->order_number;
            session()->flash('success', 'Pembayaran antrean/order ' . $identifier . ' berhasil diproses.');
            
            $this->isPayModalOpen = false;
            $this->payOrderId = null;
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }
}
