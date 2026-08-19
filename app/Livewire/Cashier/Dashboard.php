<?php

namespace App\Livewire\Cashier;

use App\Services\ShiftService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $opening_balance = '';
    public $closing_balance = '';
    
    public $isOpeningModalOpen = false;
    public $isClosingModalOpen = false;

    protected $rules = [
        'opening_balance' => 'required|numeric|min:0',
        'closing_balance' => 'required|numeric|min:0',
    ];

    public function render(ShiftService $shiftService)
    {
        $user = Auth::user();
        $activeShift = $shiftService->getActiveShift($user->id);

        $todayWaitingCount = 0;
        $todayReadyCount = 0;
        $todayCompletedCount = 0;
        $todayOmzet = 0;

        if ($user->outlet_id) {
            $todayOrders = \App\Models\Order::where('outlet_id', $user->outlet_id)
                ->whereDate('ordered_at', \Carbon\Carbon::today());
            
            $todayWaitingCount = (clone $todayOrders)->where('status', 'WAITING')->count();
            $todayReadyCount = (clone $todayOrders)->where('status', 'READY')->count();
            $todayCompletedCount = (clone $todayOrders)->where('status', 'COMPLETED')->count();
            $todayOmzet = (float) (clone $todayOrders)->where('status', 'COMPLETED')->sum('total_amount');
        }

        return view('livewire.cashier.dashboard', [
            'activeShift' => $activeShift,
            'user' => $user,
            'todayWaitingCount' => $todayWaitingCount,
            'todayReadyCount' => $todayReadyCount,
            'todayCompletedCount' => $todayCompletedCount,
            'todayOmzet' => $todayOmzet,
        ])->layout('layouts.app');
    }

    public function openShift(ShiftService $shiftService)
    {
        $this->validateOnly('opening_balance');

        try {
            $user = Auth::user();
            if (!$user->outlet_id) {
                session()->flash('error', 'User Anda tidak terhubung ke outlet manapun.');
                return;
            }

            $shiftService->openShift($user->id, $user->outlet_id, (float) $this->opening_balance);
            
            $this->opening_balance = '';
            session()->flash('success', 'Shift berhasil dibuka.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function closeShift(ShiftService $shiftService, int $shiftId)
    {
        $this->validateOnly('closing_balance');

        try {
            $shiftService->closeShift($shiftId, (float) $this->closing_balance);
            
            $this->closing_balance = '';
            session()->flash('success', 'Shift berhasil ditutup.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }
}
