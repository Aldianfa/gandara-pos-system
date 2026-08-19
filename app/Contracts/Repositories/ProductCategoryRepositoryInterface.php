<?php

namespace App\Contracts\Repositories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;

interface ProductCategoryRepositoryInterface
{
    public function all(): Collection;

    public function allActive(): Collection;

    public function find(int $id): ?ProductCategory;

    public function create(array $data): ProductCategory;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
