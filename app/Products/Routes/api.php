<?php

use App\Products\Http\Controllers\CreateProductController;
use App\Products\Http\Controllers\DeleteProductController;
use App\Products\Http\Controllers\GetProductController;
use App\Products\Http\Controllers\ListProductsController;
use App\Products\Http\Controllers\UpdateProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/api/products')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/', ListProductsController::class);
        Route::post('/', CreateProductController::class);
        Route::get('{id}', GetProductController::class);
        Route::put('{id}', UpdateProductController::class);
        Route::delete('{id}', DeleteProductController::class);
    });
});
