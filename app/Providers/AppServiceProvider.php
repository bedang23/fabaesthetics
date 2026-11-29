<?php

namespace App\Providers;

use App\Support\Catalog;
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
        // Treatment menu + clinic profile for every public page
        View::composer(['layouts.*', 'partials.*', 'site.*', 'errors.*', 'errors::*'], function ($view) {
            $view->with('navGroups', Catalog::groups());
            $view->with('clinic', config('clinic'));
        });
        Paginator::defaultView('partials.pagination');
    }
}
