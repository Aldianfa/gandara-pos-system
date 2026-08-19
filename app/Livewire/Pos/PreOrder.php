<?php

namespace App\Livewire\Pos;

use App\Services\ProductCategoryService;
use App\Services\ProductService;
use App\Services\OrderService;
use App\Services\ShiftService;
use App\Services\CustomerService;
use App\Contracts\Repositories\OrderRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PreOrder extends Component
{
    // Search & Catalog
    public $search = '';
    public $selectedCategory = '';
    public $cart = [];

    // Customer Selection / Registration
    public $isNewCustomer = false;
    public $selectedCustomerId = '';
    public $customerName = '';
    public $customerPhone = '';
    public $customerNotes = '';

    // Pre-Order Scheduling Details
    public $pickup_date = '';
    public $pickup_time = '';

    // Down Payment (DP)
    public $dp_amount = 0;
    public $dp_method = 'CASH';

    // Success Modal Receipt
    public $lastOrderId = null;
    public $isSuccessModalOpen = false;

    public function mount()
    {
        // Default pickup date to tomorrow
        $this->pickup_date = \Carbon\Carbon::tomorrow()->format('Y-m-d');
        $this->pickup_time = '12:00';
    }

    public function render(
        ProductService $productService,
        ProductCategoryService $categoryService,
        ShiftService $shiftService,
        CustomerService $customerService
    ) {
        $user = Auth::user();
        $activeShift = $shiftService->getActiveShift($user->id);

        // Catalog Products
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

        // Customers list
        $customers = $customerService->getAllCustomers();

        $lastOrder = null;
        if ($this->lastOrderId) {
            $lastOrder = app(OrderRepositoryInterface::class)->find($this->lastOrderId);
        }

        return view('livewire.pos.pre-order', [
            'products' => $products,
            'categories' => $categories,
            'customers' => $customers,
            'activeShift' => $activeShift,
            'lastOrder' => $lastOrder,
        ])->layout('layouts.app');
    }

    // ==========================================
    // CART METHODS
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

    // ==========================================
    // SUBMIT PRE-ORDER
    // ==========================================

    public function savePreOrder(
        OrderService $orderService,
        CustomerService $customerService,
        ShiftService $shiftService
    ) {
        $user = Auth::user();
        $activeShift = $shiftService->getActiveShift($user->id);

        if (!$activeShift) {
            session()->flash('error', 'Anda harus membuka shift sebelum membuat pre-order.');
            return;
        }

        $total = $this->getCartTotal();
        if ($total <= 0) {
            session()->flash('error', 'Keranjang belanja pre-order masih kosong.');
            return;
        }

        // Validate pickup time & date
        $pickupAt = "{$this->pickup_date} {$this->pickup_time}:00";
        if (\Carbon\Carbon::parse($pickupAt)->isBefore(\Carbon\Carbon::now())) {
            session()->flash('error', 'Waktu pengambilan pre-order tidak boleh di masa lampau.');
            return;
        }

        // Validate customer selection
        $customerId = null;
        if ($this->isNewCustomer) {
            $this->validate([
                'customerName' => 'required|string|max:255',
                'customerPhone' => 'required|string|max:20',
            ]);

            try {
                $customer = $customerService->createCustomer([
                    'name' => $this->customerName,
                    'phone' => $this->customerPhone,
                    'whatsapp_number' => $this->customerPhone,
                    'notes' => $this->customerNotes ?: 'Didaftarkan via Pre-Order POS',
                ]);
                $customerId = $customer->id;
            } catch (\Exception $e) {
                session()->flash('error', 'Gagal mendaftarkan pelanggan baru: ' . $e->getMessage());
                return;
            }
        } else {
            $this->validate([
                'selectedCustomerId' => 'required|exists:customers,id',
            ]);
            $customerId = (int) $this->selectedCustomerId;
        }

        // Validate DP amount
        if ($this->dp_amount > $total) {
            session()->flash('error', 'Jumlah DP tidak boleh melebihi total tagihan belanja.');
            return;
        }

        try {
            $order = $orderService->createPreOrder(
                $user->id,
                $user->outlet_id,
                $activeShift->id,
                $customerId,
                $this->pickup_date,
                $this->pickup_time,
                array_values($this->cart),
                (float) $this->dp_amount,
                $this->dp_amount > 0 ? $this->dp_method : null
            );

            $this->lastOrderId = $order->id;
            $this->isSuccessModalOpen = true;

            // Reset inputs & cart
            $this->cart = [];
            $this->isNewCustomer = false;
            $this->selectedCustomerId = '';
            $this->customerName = '';
            $this->customerPhone = '';
            $this->customerNotes = '';
            $this->dp_amount = 0;
            $this->dp_method = 'CASH';

            session()->flash('success', 'Pre-Order / booking berhasil dijadwalkan.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membuat pre-order: ' . $e->getMessage());
        }
    }

    public function closeSuccessModal()
    {
        $this->isSuccessModalOpen = false;
        $this->lastOrderId = null;
    }
}
