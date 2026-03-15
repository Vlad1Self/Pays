<?php

namespace App\Identity\Providers;

use Illuminate\Support\ServiceProvider;
use App\Identity\Application\Contracts\UserRepositoryContract;
use App\Identity\Infrastructure\Persistence\EloquentUserRepository;
use App\Identity\Infrastructure\Auth\SanctumTokenManager;
use App\Identity\Application\Contracts\TokenManagerContract;

class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryContract::class, EloquentUserRepository::class);
        $this->app->bind(TokenManagerContract::class, SanctumTokenManager::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
