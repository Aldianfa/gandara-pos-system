<?php

namespace App\Repositories;

use App\Contracts\Repositories\ShiftRepositoryInterface;
use App\Models\Shift;

class EloquentShiftRepository implements ShiftRepositoryInterface
{
    public function findActiveShiftForUser(int $userId): ?Shift
    {
        return Shift::where('user_id', $userId)
            ->where('status', 'OPEN')
            ->first();
    }

    public function find(int $id): ?Shift
    {
        return Shift::find($id);
    }

    public function create(array $data): Shift
    {
        return Shift::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $shift = $this->find($id);
        if ($shift) {
            return $shift->update($data);
        }
        return false;
    }
}
