<?php

namespace App\Services;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class PaymentService
{
    protected PaymentRepositoryInterface $paymentRepository;
    protected OrderRepositoryInterface $orderRepository;

    public function __construct(
        PaymentRepositoryInterface $paymentRepository,
        OrderRepositoryInterface $orderRepository
    ) {
        $this->paymentRepository = $paymentRepository;
        $this->orderRepository = $orderRepository;
    }

    /**
     * Memproses pembayaran untuk order.
     */
    public function processPayment(
        int $orderId,
        float $amount,
        string $method, // CASH, QRIS, TRANSFER
        string $type,   // DP, FULL_PAYMENT, SETTLEMENT
        int $receivedBy,
        ?string $notes = null
    ): Payment {
        return DB::transaction(function () use ($orderId, $amount, $method, $type, $receivedBy, $notes) {
            $order = $this->orderRepository->find($orderId);
            if (!$order) {
                throw new Exception("Order tidak ditemukan.");
            }

            if ($order->payment_status === 'PAID') {
                throw new Exception("Order ini sudah lunas.");
            }

            // 1. Simpan data pembayaran
            $payment = $this->paymentRepository->create([
                'order_id' => $orderId,
                'payment_method' => $method,
                'payment_type' => $type,
                'amount' => $amount,
                'paid_at' => Carbon::now(),
                'received_by' => $receivedBy,
                'notes' => $notes,
            ]);

            // 2. Hitung total pembayaran yang sudah masuk
            $payments = $this->paymentRepository->getPaymentsForOrder($orderId);
            $totalPaid = $payments->sum('amount');

            // 3. Update status pembayaran order (PAID / PARTIAL / UNPAID)
            $paymentStatus = 'UNPAID';
            if ($totalPaid >= $order->total_amount) {
                $paymentStatus = 'PAID';
            } elseif ($totalPaid > 0) {
                $paymentStatus = 'PARTIAL';
            }

            $orderData = [
                'payment_status' => $paymentStatus,
            ];

            // 4. Jika dibayar lunas (baik Walk-In maupun Pre-Order), status order menjadi COMPLETED
            if ($paymentStatus === 'PAID') {
                $orderData['status'] = 'COMPLETED';
                $orderData['completed_at'] = Carbon::now();
                $orderData['completed_by'] = $receivedBy;
            }

            $this->orderRepository->update($orderId, $orderData);

            return $payment;
        });
    }
}
