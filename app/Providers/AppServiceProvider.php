<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::macro('crud', function ($name, $controller) {
            // Dropdown endpoint
            Route::get("{$name}/get-for-dropdown", [$controller, 'getForDropdown']);

            // Custom soft delete / restore routes matching the front-end stores
            Route::patch("{$name}/trash/{id}", [$controller, 'trash']);
            Route::patch("{$name}/restore/{id}", [$controller, 'restore']);

            // Standard CRUD API endpoints
            Route::get($name, [$controller, 'index']);
            Route::post($name, [$controller, 'store']);
            Route::get("{$name}/{id}", [$controller, 'show']);
            Route::put("{$name}/{id}", [$controller, 'update']);
            Route::delete("{$name}/{id}", [$controller, 'destroy']);
        });
    }
}
