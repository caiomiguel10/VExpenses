<?php

namespace App\Providers;

use App\Contracts\Http\BookScraperContract;
use App\Contracts\Repository\BookRepositoryContract;
use App\Contracts\Repository\ScrapeExecutionRepositoryContract;
use App\Repository\BookRepository;
use App\Repository\ScrapeExecutionRepository;
use App\Services\BookScraperService;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            BookScraperContract::class,
            BookScraperService::class
        );

        $this->app->bind(
            BookRepositoryContract::class,
           BookRepository::class
        );

        $this->app->bind(
            ScrapeExecutionRepositoryContract::class,
            ScrapeExecutionRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
