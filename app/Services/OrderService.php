<?php

namespace App\Services;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    protected OrderRepositoryInterface $orderRepository;
    protected ProductRepositoryInterface $productRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Membuat transaksi Walk-in (Pesan langsung, bayar lunas).
     */
    public function createWalkInOrder(
        int $userId,
        int $outletId,
        int $shiftId,
        array $itemsData
    ): Order {
        if (empty($itemsData)) {
            throw new Exception("Keranjang belanja kosong.");
        }

        return DB::transaction(function () use ($userId, $outletId, $shiftId, $itemsData) {
            // 1. Hitung total order dan verifikasi data produk
            $totalAmount = 0;
            $itemsToCreate = [];

            foreach ($itemsData as $item) {
                $product = $this->productRepository->find($item['product_id']);
                if (!$product || !$product->is_active) {
                    throw new Exception("Produk dengan ID {$item['product_id']} tidak aktif atau tidak ditemukan.");
                }

                $quantity = (int) $item['quantity'];
                if ($quantity <= 0) {
                    throw new Exception("Kuantitas produk {$product->name} tidak valid.");
                }

                $subtotal = $product->price * $quantity;
                $totalAmount += $subtotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name, // Snapshot name
                    'unit_price' => $product->price,  // Snapshot price
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            // 2. Generate Order Number
            // Format: ORD-{outlet_code}-{YYYYMMDD}-{sequence}
            $outlet = DB::table('outlets')->find($outletId);
            $outletCode = $outlet ? $outlet->code : 'OUT';
            $todayStr = Carbon::today()->format('Ymd');
            
            $todayOrdersCount = $this->orderRepository->getTodayOrdersCount($outletId);
            $sequence = str_pad($todayOrdersCount + 1, 5, '0', STR_PAD_LEFT);
            $orderNumber = "ORD-{$outletCode}-{$todayStr}-{$sequence}";

            // 3. Generate Queue Number (Walk-in wajib memiliki queue_number)
            // Format: A001, A002, dst.
            $queueStr = str_pad($todayOrdersCount + 1, 3, '0', STR_PAD_LEFT);
            $queueNumber = "A{$queueStr}";

            // 4. Buat record Order
            $order = Order::create([
                'order_number' => $orderNumber,
                'queue_number' => $queueNumber,
                'outlet_id' => $outletId,
                'shift_id' => $shiftId,
                'order_type' => 'WALK_IN',
                'status' => 'WAITING', // Langsung antre produksi
                'payment_status' => 'UNPAID', // Walk-in awal belum bayar
                'total_amount' => $totalAmount,
                'ordered_at' => Carbon::now(),
                'created_by' => $userId,
            ]);

            // 5. Buat record Order Items
            foreach ($itemsToCreate as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            return $order;
        });
    }

    /**
     * Membuat transaksi Pre-Order / MBO (Made by Order).
     */
    public function createPreOrder(
        int $userId,
        int $outletId,
        int $shiftId,
        int $customerId,
        string $pickupDate,
        string $pickupTime,
        array $itemsData,
        float $dpAmount = 0,
        ?string $dpMethod = null
    ): Order {
        if (empty($itemsData)) {
            throw new Exception("Keranjang belanja kosong.");
        }

        return DB::transaction(function () use ($userId, $outletId, $shiftId, $customerId, $pickupDate, $pickupTime, $itemsData, $dpAmount, $dpMethod) {
            // 1. Hitung total order dan verifikasi data produk
            $totalAmount = 0;
            $itemsToCreate = [];

            foreach ($itemsData as $item) {
                $product = $this->productRepository->find($item['product_id']);
                if (!$product || !$product->is_active) {
                    throw new Exception("Produk dengan ID {$item['product_id']} tidak aktif atau tidak ditemukan.");
                }

                $quantity = (int) $item['quantity'];
                if ($quantity <= 0) {
                    throw new Exception("Kuantitas produk {$product->name} tidak valid.");
                }

                $subtotal = $product->price * $quantity;
                $totalAmount += $subtotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            // 2. Tentukan status pembayaran awal berdasarkan nominal DP
            $paymentStatus = 'UNPAID';
            if ($dpAmount >= $totalAmount) {
                $paymentStatus = 'PAID';
            } elseif ($dpAmount > 0) {
                $paymentStatus = 'PARTIAL';
            }

            // 3. Generate Order Number
            $outlet = DB::table('outlets')->find($outletId);
            $outletCode = $outlet ? $outlet->code : 'OUT';
            $todayStr = Carbon::today()->format('Ymd');
            
            $todayOrdersCount = $this->orderRepository->getTodayOrdersCount($outletId);
            $sequence = str_pad($todayOrdersCount + 1, 5, '0', STR_PAD_LEFT);
            $orderNumber = "ORD-{$outletCode}-{$todayStr}-{$sequence}";

            // 4. Buat record Order
            $order = Order::create([
                'order_number' => $orderNumber,
                'queue_number' => null, // Pre-order tidak memiliki queue_number sampai diproduksi
                'outlet_id' => $outletId,
                'shift_id' => $shiftId,
                'customer_id' => $customerId,
                'order_type' => 'PRE_ORDER',
                'status' => 'SCHEDULED', // Status terjadwal untuk masa depan
                'payment_status' => $paymentStatus,
                'total_amount' => $totalAmount,
                'ordered_at' => Carbon::now(),
                'pickup_date' => $pickupDate,
                'pickup_time' => $pickupTime,
                'created_by' => $userId,
            ]);

            // 5. Buat record Order Items
            foreach ($itemsToCreate as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            // 6. Jika ada DP, catat pembayaran awal
            if ($dpAmount > 0 && $dpMethod) {
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $dpMethod,
                    'payment_type' => 'DP',
                    'amount' => $dpAmount,
                    'paid_at' => Carbon::now(),
                    'received_by' => $userId,
                    'notes' => 'Pembayaran DP Pre-Order',
                ]);
            }

            return $order;
        });
    }
}
