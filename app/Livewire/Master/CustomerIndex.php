<?php

namespace App\Livewire\Master;

use App\Services\CustomerService;
use Livewire\Component;

class CustomerIndex extends Component
{
    public $customers;
    public $customerId;
    public $name = '';
    public $phone = '';
    public $whatsapp_number = '';
    public $notes = '';

    public $isFormOpen = false;
    public $isEditMode = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'whatsapp_number' => 'nullable|string|max:20',
        'notes' => 'nullable|string',
    ];

    public function render(CustomerService $customerService)
    {
        $this->customers = $customerService->getAllCustomers();
        return view('livewire.master.customer-index')->layout('layouts.app');
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->isFormOpen = true;
    }

    public function openEditForm(int $id, CustomerService $customerService)
    {
        $this->resetForm();
        $customer = $customerService->getCustomer($id);
        if ($customer) {
            $this->customerId = $customer->id;
            $this->name = $customer->name;
            $this->phone = $customer->phone;
            $this->whatsapp_number = $customer->whatsapp_number;
            $this->notes = $customer->notes;

            $this->isEditMode = true;
            $this->isFormOpen = true;
        }
    }

    public function save(CustomerService $customerService)
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
            'whatsapp_number' => $this->whatsapp_number ?: $this->phone,
            'notes' => $this->notes,
        ];

        try {
            if ($this->isEditMode) {
                $customerService->updateCustomer($this->customerId, $data);
                session()->flash('success', 'Data pelanggan berhasil diupdate.');
            } else {
                $customerService->createCustomer($data);
                session()->flash('success', 'Data pelanggan berhasil ditambahkan.');
            }
            $this->isFormOpen = false;
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function delete(int $id, CustomerService $customerService)
    {
        try {
            $customerService->deleteCustomer($id);
            session()->flash('success', 'Pelanggan berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->customerId = null;
        $this->name = '';
        $this->phone = '';
        $this->whatsapp_number = '';
        $this->notes = '';
    }
}
