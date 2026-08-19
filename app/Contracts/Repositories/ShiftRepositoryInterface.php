<?php

namespace App\Contracts\Repositories;

use App\Models\Shift;

interface ShiftRepositoryInterface
{
    public function findActiveShiftForUser(int $userId): ?Shift;

    public function find(int $id): ?Shift;

    public function create(array $data): Shift;

    public function update(int $id, array $data): bool;
}
