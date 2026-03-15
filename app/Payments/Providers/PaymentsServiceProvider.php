<?php

declare(strict_types=1);

namespace App\Payments\Providers;

use App\Payments\Application\Contracts\PaymentProviderContract;
use App\Payments\Application\Contracts\Ports\PaymentProviderRegistryContract;
use App\Payments\Application\Contracts\PaymentRepositoryContract;
use App\Payments\Infrastructure\Persistence\EloquentPaymentRepository;
use App\Payments\Infrastructure\Providers\FakePaymentProvider;
use App\Payments\Infrastructure\Providers\PaymentProviderFactory;
use App\Payments\Infrastructure\Providers\StripePaymentProvider;
use Illuminate\Support\ServiceProvider;

final class PaymentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentRepositoryContract::class, EloquentPaymentRepository::class);
        $this->app->bind(PaymentProviderContract::class, FakePaymentProvider::class);
        $this->app->singleton(PaymentProviderFactory::class, function ($app) {
            return new PaymentProviderFactory(
                $app->make(FakePaymentProvider::class),
                $app->make(StripePaymentProvider::class)
            );
        });
        $this->app->bind(PaymentProviderRegistryContract::class, PaymentProviderFactory::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
