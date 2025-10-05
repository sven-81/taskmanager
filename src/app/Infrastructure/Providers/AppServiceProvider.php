<?php

namespace App\Infrastructure\Providers;

use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

/** @codeCoverageIgnore */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TaskRepositoryPort::class, TaskRepository::class);
    }


    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive(); // oder useBootstrapFour()
    }
}
