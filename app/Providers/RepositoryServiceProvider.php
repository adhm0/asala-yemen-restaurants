<?php

namespace App\Providers;

use App\Repositories\Contracts\BranchRepository;
use App\Repositories\Contracts\MenuRepository;
use App\Repositories\Eloquent\EloquentBranchRepository;
use App\Repositories\Eloquent\EloquentMenuRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(MenuRepository::class, EloquentMenuRepository::class);
        $this->app->bind(BranchRepository::class, EloquentBranchRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
