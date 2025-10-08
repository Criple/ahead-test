<?php

namespace App\Providers;

use App\Services\Beast\BeastService;
use App\Services\Beast\Interfaces\BeastServiceInterface;
use App\Services\Cage\CageService;
use App\Services\Cage\Interfaces\CageServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CageServiceInterface::class, CageService::class);
        $this->app->bind(BeastServiceInterface::class, BeastService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
