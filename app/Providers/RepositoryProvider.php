<?php

namespace App\Providers;

use App\Repositories\Beast\BeastRepository;
use App\Repositories\Beast\Interfaces\BeastRepositoryInterface;
use App\Repositories\Cage\CageRepository;
use App\Repositories\Cage\Interfaces\CageRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryProvider extends ServiceProvider
{

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CageRepositoryInterface::class, CageRepository::class);
        $this->app->singleton(BeastRepositoryInterface::class, BeastRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

}
