<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductCategoryRepositoryInterface;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;

class EloquentProductCategoryRepository implements ProductCategoryRepositoryInterface
{
    public function all(): Collection
    {
        return ProductCategory::all();
    }

    public function allActive(): Collection
    {
        return ProductCategory::where('is_active', true)->get();
    }

    public function find(int $id): ?ProductCategory
    {
        return ProductCategory::find($id);
    }

    public function create(array $data): ProductCategory
    {
        return ProductCategory::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $category = $this->find($id);
        if ($category) {
            return $category->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $category = $this->find($id);
        if ($category) {
            return $category->delete();
        }
        return false;
    }
}
