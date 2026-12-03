<?php

namespace App\Providers;

use App\Models\Service;
use App\Support\AppDateTime;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useTailwind();

        date_default_timezone_set(AppDateTime::timezone());

        View::composer('layouts.app', function ($view): void {
            $view->with(
                'bookingPrograms',
                Service::query()->active()->get(['id', 'title'])
            );
        });
    }
}
