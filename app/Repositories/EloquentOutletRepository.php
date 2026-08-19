<?php

namespace App\Repositories;

use App\Contracts\Repositories\OutletRepositoryInterface;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Collection;

class EloquentOutletRepository implements OutletRepositoryInterface
{
    public function all(): Collection
    {
        return Outlet::all();
    }

    public function allActive(): Collection
    {
        return Outlet::where('is_active', true)->get();
    }

    public function find(int $id): ?Outlet
    {
        return Outlet::find($id);
    }

    public function create(array $data): Outlet
    {
        return Outlet::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $outlet = $this->find($id);
        if ($outlet) {
            return $outlet->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $outlet = $this->find($id);
        if ($outlet) {
            return $outlet->delete();
        }
        return false;
    }
}
