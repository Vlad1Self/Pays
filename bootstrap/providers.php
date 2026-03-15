<?php

return [
    App\AppServiceProvider::class,
    App\Identity\Providers\IdentityServiceProvider::class,
    App\Payments\Providers\PaymentsServiceProvider::class,
    App\Orders\Providers\OrderServiceProvider::class,
    App\Products\Providers\ProductServiceProvider::class,
    App\Providers\TelescopeServiceProvider::class,
    App\Stock\Providers\StockServiceProvider::class,
];
