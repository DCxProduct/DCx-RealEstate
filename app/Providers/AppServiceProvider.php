<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::defaultView('vendor.pagination.custom');
        \Illuminate\Support\Facades\View::composer('shared.wishlist-button', \App\View\Composers\WishlistButtonComposer::class);
        \Illuminate\Support\Facades\Blade::if('adminCan', fn (string $module, string $action = 'view') =>
            \App\Support\AdminAccess::allows(auth('admin')->user(), $module, $action));
        \Illuminate\Support\Facades\Blade::if('adminRoute', fn (string $route) =>
            \App\Support\AdminAccess::allowsRoute(auth('admin')->user(), $route));
    }
}
