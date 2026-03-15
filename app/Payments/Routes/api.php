<?php

use App\Payments\Http\Controllers\CreatePaymentController;
use App\Payments\Http\Controllers\PayPaymentController;
use App\Payments\Http\Controllers\ProviderCallbackController;
use App\Payments\Http\Controllers\SelectPaymentProviderController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/api/payments')->middleware('auth:sanctum')->group(function () {
    Route::post('/', CreatePaymentController::class);
    Route::post('{publicUuid}/provider', SelectPaymentProviderController::class);
    Route::post('{publicUuid}/pay', PayPaymentController::class);
});

Route::prefix('v1/api/payments')->group(function () {
    Route::post('{publicUuid}/provider-callback', ProviderCallbackController::class);
});
