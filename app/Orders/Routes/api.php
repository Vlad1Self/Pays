<?php

use App\Orders\Http\Controllers\CreateOrderController;
use App\Orders\Http\Controllers\AddOrderItemController;
use App\Orders\Http\Controllers\CancelOrderController;
use App\Orders\Http\Controllers\PlaceOrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/api/orders')->middleware('auth:sanctum')->group(function () {
    Route::post('/', CreateOrderController::class);
    Route::post('{publicUuid}/items', AddOrderItemController::class);
    Route::post('{publicUuid}/place', PlaceOrderController::class);
    Route::post('{publicUuid}/cancel', CancelOrderController::class);
});
