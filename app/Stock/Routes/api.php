<?php

use App\Stock\Http\Controllers\AdjustStockController;
use App\Stock\Http\Controllers\GetStockController;
use App\Stock\Http\Controllers\InitStockController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/api/stocks')->middleware('auth:sanctum')->group(function () {
    Route::get('{productId}', GetStockController::class);
    Route::post('{productId}', InitStockController::class);
    Route::patch('{productId}', AdjustStockController::class);
});
