<?php

namespace App\Services;

use App\Contracts\Repositories\OutletRepositoryInterface;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Collection;

class OutletService
{
    protected OutletRepositoryInterface $outletRepository;

    public function __construct(OutletRepositoryInterface $outletRepository)
    {
        $this->outletRepository = $outletRepository;
    }

    public function getAllOutlets(): Collection
    {
        return $this->outletRepository->all();
    }

    public function getActiveOutlets(): Collection
    {
        return $this->outletRepository->allActive();
    }

    public function getOutlet(int $id): ?Outlet
    {
        return $this->outletRepository->find($id);
    }

    public function createOutlet(array $data): Outlet
    {
        return $this->outletRepository->create($data);
    }

    public function updateOutlet(int $id, array $data): bool
    {
        return $this->outletRepository->update($id, $data);
    }

    public function deleteOutlet(int $id): bool
    {
        return $this->outletRepository->delete($id);
    }
}
