<?php

namespace App\Livewire\Master;

use App\Services\ProductCategoryService;
use App\Services\ProductService;
use Livewire\Component;

class ProductIndex extends Component
{
    public $products;
    public $categories;
    public $productId;
    public $category_id = '';
    public $name = '';
    public $sku = '';
    public $price = '';
    public $is_active = true;

    public $isFormOpen = false;
    public $isEditMode = false;

    protected $rules = [
        'category_id' => 'required|exists:product_categories,id',
        'name' => 'required|string|max:255',
        'sku' => 'required|string|max:50|unique:products,sku',
        'price' => 'required|numeric|min:0',
        'is_active' => 'boolean',
    ];

    public function render(ProductService $productService, ProductCategoryService $categoryService)
    {
        $this->products = $productService->getAllProducts();
        $this->categories = $categoryService->getActiveCategories();
        return view('livewire.master.product-index')->layout('layouts.app');
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->isFormOpen = true;
    }

    public function openEditForm(int $id, ProductService $productService)
    {
        $this->resetForm();
        $product = $productService->getProduct($id);
        if ($product) {
            $this->productId = $product->id;
            $this->category_id = $product->category_id;
            $this->name = $product->name;
            $this->sku = $product->sku;
            $this->price = $product->price;
            $this->is_active = $product->is_active;

            $this->isEditMode = true;
            $this->isFormOpen = true;
        }
    }

    public function save(ProductService $productService)
    {
        $rules = $this->rules;
        if ($this->isEditMode) {
            $rules['sku'] = 'required|string|max:50|unique:products,sku,' . $this->productId;
        }

        $this->validate($rules);

        $data = [
            'category_id' => $this->category_id,
            'name' => $this->name,
            'sku' => strtoupper($this->sku),
            'price' => (float) $this->price,
            'is_active' => $this->is_active,
        ];

        try {
            if ($this->isEditMode) {
                $productService->updateProduct($this->productId, $data);
                session()->flash('success', 'Produk berhasil diupdate.');
            } else {
                $productService->createProduct($data);
                session()->flash('success', 'Produk berhasil ditambahkan.');
            }
            $this->isFormOpen = false;
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function delete(int $id, ProductService $productService)
    {
        try {
            $productService->deleteProduct($id);
            session()->flash('success', 'Produk berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->productId = null;
        $this->category_id = '';
        $this->name = '';
        $this->sku = '';
        $this->price = '';
        $this->is_active = true;
    }
}
