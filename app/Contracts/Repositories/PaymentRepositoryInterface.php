<?php

namespace App\Contracts\Repositories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;

    public function getPaymentsForOrder(int $orderId): Collection;
}
