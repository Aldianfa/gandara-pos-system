<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function find(int $id): ?Order
    {
        return Order::with(['items', 'payments', 'customer', 'creator', 'completer'])->find($id);
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $order = Order::find($id);
        if ($order) {
            return $order->update($data);
        }
        return false;
    }

    public function getTodayOrdersCount(int $outletId): int
    {
        return Order::where('outlet_id', $outletId)
            ->whereDate('ordered_at', Carbon::today())
            ->count();
    }

    public function getTodayOrders(int $outletId): Collection
    {
        return Order::where('outlet_id', $outletId)
            ->whereDate('ordered_at', Carbon::today())
            ->with(['customer', 'payments'])
            ->orderBy('ordered_at', 'desc')
            ->get();
    }

    public function getWaitingOrders(int $outletId): Collection
    {
        return Order::where('outlet_id', $outletId)
            ->where('status', 'WAITING')
            ->whereDate('ordered_at', Carbon::today())
            ->with(['items'])
            ->orderBy('ordered_at', 'asc')
            ->get();
    }

    public function getReadyOrders(int $outletId): Collection
    {
        return Order::where('outlet_id', $outletId)
            ->where('status', 'READY')
            ->whereDate('ordered_at', Carbon::today())
            ->with(['items'])
            ->orderBy('ready_at', 'asc')
            ->get();
    }
}
