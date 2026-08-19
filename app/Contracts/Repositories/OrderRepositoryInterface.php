<?php

namespace App\Contracts\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function find(int $id): ?Order;

    public function create(array $data): Order;

    public function update(int $id, array $data): bool;

    public function getTodayOrdersCount(int $outletId): int;

    public function getTodayOrders(int $outletId): Collection;

    public function getWaitingOrders(int $outletId): Collection;

    public function getReadyOrders(int $outletId): Collection;
}
