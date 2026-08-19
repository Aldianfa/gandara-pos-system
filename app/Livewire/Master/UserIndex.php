<?php

namespace App\Livewire\Master;

use App\Services\OutletService;
use App\Services\UserService;
use Livewire\Component;

class UserIndex extends Component
{
    public $users;
    public $outlets;
    public $userId;
    public $outlet_id = '';
    public $name = '';
    public $email = '';
    public $phone = '';
    public $role = 'KASIR';
    public $password = '';
    public $is_active = true;

    public $isFormOpen = false;
    public $isEditMode = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'phone' => 'nullable|string|max:20',
        'role' => 'required|in:ADMIN,KASIR,BAKER',
        'outlet_id' => 'nullable|exists:outlets,id',
        'password' => 'required|string|min:8',
        'is_active' => 'boolean',
    ];

    public function render(UserService $userService, OutletService $outletService)
    {
        $this->users = $userService->getAllUsers();
        $this->outlets = $outletService->getActiveOutlets();
        return view('livewire.master.user-index')->layout('layouts.app');
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->isFormOpen = true;
    }

    public function openEditForm(int $id, UserService $userService)
    {
        $this->resetForm();
        $user = $userService->getUser($id);
        if ($user) {
            $this->userId = $user->id;
            $this->outlet_id = $user->outlet_id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->role = $user->role;
            $this->is_active = $user->is_active;

            $this->isEditMode = true;
            $this->isFormOpen = true;
        }
    }

    public function save(UserService $userService)
    {
        $rules = $this->rules;
        if ($this->isEditMode) {
            $rules['email'] = 'required|email|max:255|unique:users,email,' . $this->userId;
            $rules['password'] = 'nullable|string|min:8';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'outlet_id' => $this->role === 'ADMIN' ? null : ($this->outlet_id ?: null),
            'is_active' => $this->is_active,
        ];

        if (!empty($this->password)) {
            $data['password'] = $this->password;
        }

        try {
            if ($this->isEditMode) {
                $userService->updateUser($this->userId, $data);
                session()->flash('success', 'User/Staff berhasil diupdate.');
            } else {
                $userService->createUser($data);
                session()->flash('success', 'User/Staff berhasil ditambahkan.');
            }
            $this->isFormOpen = false;
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function delete(int $id, UserService $userService)
    {
        try {
            $userService->deleteUser($id);
            session()->flash('success', 'User/Staff berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->userId = null;
        $this->outlet_id = '';
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->role = 'KASIR';
        $this->password = '';
        $this->is_active = true;
    }
}
