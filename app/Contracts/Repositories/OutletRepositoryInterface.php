<?php

namespace App\Contracts\Repositories;

use App\Models\Outlet;
use Illuminate\Database\Eloquent\Collection;

interface OutletRepositoryInterface
{
    public function all(): Collection;

    public function allActive(): Collection;

    public function find(int $id): ?Outlet;

    public function create(array $data): Outlet;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
