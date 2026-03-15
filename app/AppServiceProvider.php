<?php

declare(strict_types=1);

namespace App;

use App\Orders\Application\Contracts\Ports\CreatePaymentToOrder;
use App\Orders\Application\Contracts\Ports\StockAdjustContract;
use App\Orders\Infrastructure\Bridges\OrderReadForPaymentBridge;
use App\Orders\Infrastructure\Bridges\OrderPaymentStatusBridge;
use App\Products\Infrastructure\Persistence\EloquentProductExistsRepository;
use App\Products\Application\Contracts\Ports\StockInitContract;
use App\Payments\Infrastructure\Bridges\CreatePaymentToOrderBridge;
use App\Payments\Application\Contracts\Ports\OrderReadForPaymentContract;
use App\Payments\Application\Contracts\Ports\OrderPaymentStatusContract;
use App\Stock\Infrastructure\Bridges\StockInitBridge;
use App\Stock\Infrastructure\Bridges\StockAdjustBridge;
use App\Stock\Application\Contracts\Ports\ProductExistsContract;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductExistsContract::class, EloquentProductExistsRepository::class);
        $this->app->bind(StockInitContract::class, StockInitBridge::class);
        $this->app->bind(StockAdjustContract::class, StockAdjustBridge::class);
        $this->app->bind(CreatePaymentToOrder::class, CreatePaymentToOrderBridge::class);
        $this->app->bind(OrderPaymentStatusContract::class, OrderPaymentStatusBridge::class);
        $this->app->bind(OrderReadForPaymentContract::class, OrderReadForPaymentBridge::class);
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
