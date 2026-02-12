<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Models\Header;
use App\Models\Footer;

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
    public function boot(): void {
        view()->composer('*', function ($view) {
            $headerData = Header::first();
            $footerData = Footer::first();
            $view->with([
                'headerData' => $headerData,
                'footerData' => $footerData,
            ]);
        });
    }
}
