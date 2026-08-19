<?php

namespace App\Livewire\Master;

use App\Services\OutletService;
use Livewire\Component;

class OutletIndex extends Component
{
    public $outlets;
    public $outletId;
    public $name = '';
    public $code = '';
    public $address = '';
    public $phone = '';
    public $is_active = true;

    public $isFormOpen = false;
    public $isEditMode = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:10|unique:outlets,code',
        'address' => 'nullable|string',
        'phone' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    public function render(OutletService $outletService)
    {
        $this->outlets = $outletService->getAllOutlets();
        return view('livewire.master.outlet-index')->layout('layouts.app');
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->isFormOpen = true;
    }

    public function openEditForm(int $id, OutletService $outletService)
    {
        $this->resetForm();
        $outlet = $outletService->getOutlet($id);
        if ($outlet) {
            $this->outletId = $outlet->id;
            $this->name = $outlet->name;
            $this->code = $outlet->code;
            $this->address = $outlet->address;
            $this->phone = $outlet->phone;
            $this->is_active = $outlet->is_active;

            $this->isEditMode = true;
            $this->isFormOpen = true;
        }
    }

    public function save(OutletService $outletService)
    {
        $rules = $this->rules;
        if ($this->isEditMode) {
            $rules['code'] = 'required|string|max:10|unique:outlets,code,' . $this->outletId;
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'code' => strtoupper($this->code),
            'address' => $this->address,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
        ];

        try {
            if ($this->isEditMode) {
                $outletService->updateOutlet($this->outletId, $data);
                session()->flash('success', 'Outlet berhasil diupdate.');
            } else {
                $outletService->createOutlet($data);
                session()->flash('success', 'Outlet berhasil ditambahkan.');
            }
            $this->isFormOpen = false;
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function delete(int $id, OutletService $outletService)
    {
        try {
            $outletService->deleteOutlet($id);
            session()->flash('success', 'Outlet berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->outletId = null;
        $this->name = '';
        $this->code = '';
        $this->address = '';
        $this->phone = '';
        $this->is_active = true;
    }
}
