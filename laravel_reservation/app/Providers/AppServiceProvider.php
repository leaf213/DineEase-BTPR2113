<?php

namespace App\Providers;

use App\Support\PhpSessionReader;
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
        View::composer(['layouts.app', 'reservations.*'], function ($view): void {
            $phpSession = PhpSessionReader::read(request());

            $view->with([
                'isAdminSession' => $phpSession['is_admin'],
                'isCustomerLoggedIn' => $phpSession['is_customer'],
                'currentUserName' => $phpSession['full_name'],
                'customerCartCount' => $phpSession['cart_count'],
            ]);
        });
    }
}
