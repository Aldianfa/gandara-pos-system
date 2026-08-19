<?php

namespace App\Livewire\Master;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ReportIndex extends Component
{
    use WithPagination;

    // Filters
    public $startDate;
    public $endDate;
    public $selectedOutletId = '';

    // Active sub-tab: 'summary' (Ringkasan), 'products' (Produk Terlaris), 'shifts' (Riwayat Shift), 'transactions' (Semua Transaksi)
    public $activeReportTab = 'summary';

    public function mount()
    {
        $this->startDate = Carbon::today()->startOfMonth()->format('Y-m-d');
        $this->endDate = Carbon::today()->format('Y-m-d');
    }

    public function updatingStartDate()
    {
        $this->resetPage('shiftsPage');
        $this->resetPage('txPage');
    }

    public function updatingEndDate()
    {
        $this->resetPage('shiftsPage');
        $this->resetPage('txPage');
    }

    public function updatingSelectedOutletId()
    {
        $this->resetPage('shiftsPage');
        $this->resetPage('txPage');
    }

    public function render()
    {
        // Enforce Admin Access
        if (Auth::user()->role !== 'ADMIN') {
            abort(403, 'Unauthorized action.');
        }

        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();
        $outletId = $this->selectedOutletId;

        // 1. FINANCIAL SUMMARY STATS
        $salesQuery = Order::whereBetween('ordered_at', [$start, $end]);
        if (!empty($outletId)) {
            $salesQuery->where('outlet_id', $outletId);
        }

        // Total Omzet (total_amount of completed orders)
        $totalOmzet = (float) (clone $salesQuery)->where('status', 'COMPLETED')->sum('total_amount');
        
        // Count transactions
        $txCount = (clone $salesQuery)->count();
        $walkInCount = (clone $salesQuery)->where('order_type', 'WALK_IN')->count();
        $preOrderCount = (clone $salesQuery)->where('order_type', 'PRE_ORDER')->count();

        // Payments Breakdown
        $paymentsQuery = Payment::whereBetween('paid_at', [$start, $end]);
        if (!empty($outletId)) {
            $paymentsQuery->whereHas('order', function ($q) use ($outletId) {
                $q->where('outlet_id', $outletId);
            });
        }

        $totalCash = (float) (clone $paymentsQuery)->where('payment_method', 'CASH')->sum('amount');
        $totalQris = (float) (clone $paymentsQuery)->where('payment_method', 'QRIS')->sum('amount');
        $totalTransfer = (float) (clone $paymentsQuery)->where('payment_method', 'TRANSFER')->sum('amount');
        $totalRevenue = $totalCash + $totalQris + $totalTransfer;

        // 2. TOP SELLING PRODUCTS
        $topProductsQuery = OrderItem::whereHas('order', function ($q) use ($start, $end, $outletId) {
            $q->whereBetween('ordered_at', [$start, $end])
              ->where('status', 'COMPLETED');
            if (!empty($outletId)) {
                $q->where('outlet_id', $outletId);
            }
        })
        ->select('product_id', 'product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
        ->groupBy('product_id', 'product_name')
        ->orderByDesc('total_qty')
        ->take(10);

        $topProducts = $topProductsQuery->get();

        // 3. SHIFT LOGS PAGINATED
        $shiftsQuery = Shift::with(['user', 'outlet'])->where(function ($q) use ($start, $end) {
            $q->whereBetween('started_at', [$start, $end])
              ->orWhereBetween('ended_at', [$start, $end]);
        });
        if (!empty($outletId)) {
            $shiftsQuery->where('outlet_id', $outletId);
        }
        $shifts = $shiftsQuery->orderBy('started_at', 'desc')->paginate(10, ['*'], 'shiftsPage');

        // 4. ALL TRANSACTIONS LIST
        $txListQuery = Order::with(['customer', 'payments', 'outlet'])
            ->whereBetween('ordered_at', [$start, $end]);
        if (!empty($outletId)) {
            $txListQuery->where('outlet_id', $outletId);
        }
        $transactions = $txListQuery->orderBy('ordered_at', 'desc')->paginate(15, ['*'], 'txPage');

        // Outlets List for filter dropdown
        $outlets = \App\Models\Outlet::orderBy('name')->get();

        return view('livewire.master.report-index', [
            'totalOmzet' => $totalOmzet,
            'txCount' => $txCount,
            'walkInCount' => $walkInCount,
            'preOrderCount' => $preOrderCount,
            'totalCash' => $totalCash,
            'totalQris' => $totalQris,
            'totalTransfer' => $totalTransfer,
            'totalRevenue' => $totalRevenue,
            'topProducts' => $topProducts,
            'shifts' => $shifts,
            'transactions' => $transactions,
            'outlets' => $outlets,
        ])->layout('layouts.app');
    }

    public function getShiftCashReceived($shiftId)
    {
        return (float) DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('orders.shift_id', $shiftId)
            ->where('payments.payment_method', 'CASH')
            ->sum('payments.amount');
    }

    public function getShiftTotalRevenue($shiftId)
    {
        return (float) DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('orders.shift_id', $shiftId)
            ->sum('payments.amount');
    }
}
