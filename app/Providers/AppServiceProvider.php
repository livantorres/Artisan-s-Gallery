<?php

namespace App\Providers;

use App\Interfaces\ProjectRepositoryInterface;
use App\Repositories\ProjectRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Registrar repositorios
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);

        // Registrar servicios
        $this->app->singleton(\App\Services\ImageService::class, function ($app) {
            return new \App\Services\ImageService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar middlewares globales si es necesario
    }
}