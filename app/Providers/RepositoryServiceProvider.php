<?php

namespace App\Providers;

use App\Contracts\Repositories\ShiftRepositoryInterface;
use App\Repositories\EloquentShiftRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ShiftRepositoryInterface::class, EloquentShiftRepository::class);
        $this->app->bind(\App\Contracts\Repositories\OutletRepositoryInterface::class, \App\Repositories\EloquentOutletRepository::class);
        $this->app->bind(\App\Contracts\Repositories\ProductCategoryRepositoryInterface::class, \App\Repositories\EloquentProductCategoryRepository::class);
        $this->app->bind(\App\Contracts\Repositories\ProductRepositoryInterface::class, \App\Repositories\EloquentProductRepository::class);
        $this->app->bind(\App\Contracts\Repositories\CustomerRepositoryInterface::class, \App\Repositories\EloquentCustomerRepository::class);
        $this->app->bind(\App\Contracts\Repositories\UserRepositoryInterface::class, \App\Repositories\EloquentUserRepository::class);
        $this->app->bind(\App\Contracts\Repositories\OrderRepositoryInterface::class, \App\Repositories\EloquentOrderRepository::class);
        $this->app->bind(\App\Contracts\Repositories\PaymentRepositoryInterface::class, \App\Repositories\EloquentPaymentRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
