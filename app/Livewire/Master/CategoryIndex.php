<?php

namespace App\Livewire\Master;

use App\Services\ProductCategoryService;
use Livewire\Component;

class CategoryIndex extends Component
{
    public $categories;
    public $categoryId;
    public $name = '';
    public $description = '';
    public $is_active = true;

    public $isFormOpen = false;
    public $isEditMode = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:255',
        'is_active' => 'boolean',
    ];

    public function render(ProductCategoryService $categoryService)
    {
        $this->categories = $categoryService->getAllCategories();
        return view('livewire.master.category-index')->layout('layouts.app');
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->isFormOpen = true;
    }

    public function openEditForm(int $id, ProductCategoryService $categoryService)
    {
        $this->resetForm();
        $category = $categoryService->getCategory($id);
        if ($category) {
            $this->categoryId = $category->id;
            $this->name = $category->name;
            $this->description = $category->description;
            $this->is_active = $category->is_active;

            $this->isEditMode = true;
            $this->isFormOpen = true;
        }
    }

    public function save(ProductCategoryService $categoryService)
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ];

        try {
            if ($this->isEditMode) {
                $categoryService->updateCategory($this->categoryId, $data);
                session()->flash('success', 'Kategori produk berhasil diupdate.');
            } else {
                $categoryService->createCategory($data);
                session()->flash('success', 'Kategori produk berhasil ditambahkan.');
            }
            $this->isFormOpen = false;
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function delete(int $id, ProductCategoryService $categoryService)
    {
        try {
            $categoryService->deleteCategory($id);
            session()->flash('success', 'Kategori produk berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->categoryId = null;
        $this->name = '';
        $this->description = '';
        $this->is_active = true;
    }
}
