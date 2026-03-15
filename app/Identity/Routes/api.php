<?php

use App\Identity\Http\Controllers\LoginController;
use App\Identity\Http\Controllers\RegisterController;
use App\Identity\Http\Controllers\MeController;
use App\Identity\Http\Controllers\LogoutController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/api/auth')->group(function () {
    Route::post('register', RegisterController::class);
    Route::post('login', LoginController::class);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', MeController::class);
        Route::post('logout', LogoutController::class);
    });
});
