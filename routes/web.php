<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Cashier\Dashboard as CashierDashboard;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', CashierDashboard::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Data Routes
    Route::prefix('master')->name('master.')->group(function () {
        Route::get('/outlets', \App\Livewire\Master\OutletIndex::class)->name('outlets');
        Route::get('/categories', \App\Livewire\Master\CategoryIndex::class)->name('categories');
        Route::get('/products', \App\Livewire\Master\ProductIndex::class)->name('products');
        Route::get('/customers', \App\Livewire\Master\CustomerIndex::class)->name('customers');
        Route::get('/users', \App\Livewire\Master\UserIndex::class)->name('users');
    });

    // POS & Order Routes
    Route::get('/pos/walk-in', \App\Livewire\Pos\WalkIn::class)->name('pos.walk-in');
    Route::get('/pos/pre-order', \App\Livewire\Pos\PreOrder::class)->name('pos.pre-order');
    Route::get('/reports', \App\Livewire\Master\ReportIndex::class)->name('reports');
});

require __DIR__.'/auth.php';
