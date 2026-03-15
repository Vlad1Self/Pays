<?php

namespace App\Stock\Providers;

use App\Stock\Application\Contracts\StockRepositoryContract;
use App\Stock\Infrastructure\Persistence\EloquentStockRepository;
use Illuminate\Support\ServiceProvider;

class StockServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockRepositoryContract::class, EloquentStockRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
