<?php

declare(strict_types=1);

namespace App\Orders\Providers;

use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Application\Contracts\OrderItemRepositoryContract;
use App\Orders\Infrastructure\Persistence\EloquentOrderItemRepository;
use App\Orders\Infrastructure\Persistence\EloquentOrderRepository;
use Illuminate\Support\ServiceProvider;

final class OrderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderRepositoryContract::class, EloquentOrderRepository::class);
        $this->app->bind(OrderItemRepositoryContract::class, EloquentOrderItemRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
