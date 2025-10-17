<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\{OrderRepositoryInterface,
    EloquentOrderRepository,
    ProductRepositoryInterface,
    EloquentProductRepository
};

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
    }

    public function boot(): void
    {
    }
}
