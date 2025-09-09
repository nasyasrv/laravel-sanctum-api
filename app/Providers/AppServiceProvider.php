<?php

namespace App\Providers;

use App\Services\WorkerService;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\CustomerService;
use Illuminate\Support\ServiceProvider;
use App\Contracts\Interfaces\WorkerInterface;
use App\Contracts\Interfaces\ProductInterface;
use App\Contracts\Interfaces\CategoryInterface;
use App\Contracts\Interfaces\CustomerInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CategoryInterface::class, CategoryService::class);
        $this->app->bind(CustomerInterface::class, CustomerService::class);
        $this->app->bind(WorkerInterface::class, WorkerService::class);
        $this->app->bind(ProductInterface::class, ProductService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
