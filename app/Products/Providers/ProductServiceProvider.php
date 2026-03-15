<?php

namespace App\Products\Providers;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Infrastructure\Persistence\EloquentProductRepository;
use Illuminate\Support\ServiceProvider;

class ProductServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductRepositoryContract::class, EloquentProductRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
