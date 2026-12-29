<?php

namespace App\Providers;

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
        View::share('test', 'this is a shared variable?');
        // View::composer('welcome', function ($view) {
        //     $view->with('test', 'this is a variable only for `welcome` view');
        // });
    }
}
